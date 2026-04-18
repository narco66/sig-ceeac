<?php

namespace App\Services;

use App\Enums\ImportStatus;
use App\Models\ImportJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * ImportService — ETL géospatial (GeoJSON, CSV, Shapefile ZIP, GPKG, KML)
 *
 * Flux :
 *   1. validateFile()     — vérification format/lisibilité
 *   2. previewColumns()   — aperçu des colonnes (pour le mapping)
 *   3. process()          — insertion PostGIS réelle (appelé par le Job)
 */
class ImportService
{
    private const MAX_ERRORS = 100;
    private const BATCH_SIZE = 500;

    // ── Point d'entrée principal ──────────────────────────────────────────────

    public function process(ImportJob $job): void
    {
        $job->update([
            'status'     => ImportStatus::Processing,
            'started_at' => now(),
        ]);

        try {
            $path = Storage::disk('local')->path($job->source_file_path);

            match ($job->source_format) {
                'geojson'   => $this->processGeoJson($job, $path),
                'csv'       => $this->processCsv($job, $path),
                'shapefile' => $this->processShapefile($job, $path),
                'gpkg'      => $this->processOgr($job, $path, 'gpkg'),
                'kml'       => $this->processOgr($job, $path, 'kml'),
                default     => throw new \RuntimeException("Format « {$job->source_format} » non supporté."),
            };

            $job->update([
                'status'       => ImportStatus::Completed,
                'progress_pct' => 100,
                'completed_at' => now(),
            ]);

        } catch (\Throwable $e) {
            Log::error("ImportJob #{$job->id} failed: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            $job->update([
                'status'        => ImportStatus::Failed,
                'error_message' => $e->getMessage(),
                'completed_at'  => now(),
            ]);
        }
    }

    // ── GeoJSON ───────────────────────────────────────────────────────────────

    private function processGeoJson(ImportJob $job, string $filePath): void
    {
        $content = file_get_contents($filePath);
        $geojson = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Fichier GeoJSON invalide : ' . json_last_error_msg());
        }

        $features = $geojson['features'] ?? ($geojson['type'] === 'Feature' ? [$geojson] : []);

        if (empty($features)) {
            throw new \RuntimeException('Aucune entité (feature) trouvée dans le GeoJSON.');
        }

        $total  = count($features);
        $table  = $this->resolveTargetTable($job);
        $errors = [];
        $imported = 0;
        $failed = 0;

        $job->update(['total_features' => $total]);

        $this->ensureTargetTable($job, $table, $features[0]['properties'] ?? []);

        $batch = [];
        foreach ($features as $i => $feature) {
            try {
                $geom = $feature['geometry'] ?? null;
                if (! $geom) {
                    $errors[] = "Ligne {$i}: géométrie manquante — ignorée.";
                    $failed++;
                    continue;
                }

                $geomJson  = json_encode($geom);
                $props     = $feature['properties'] ?? [];
                $mapping   = $job->column_mapping ?? [];

                $row = $this->mapProperties($props, $mapping, $job);
                $row['import_job_id'] = $job->id;
                $row['imported_at']   = now()->toDateTimeString();

                // Geometry is inserted separately via a raw UPDATE after bulk insert
                $batch[] = ['row' => $row, 'geomJson' => $geomJson];
                $imported++;

                if (count($batch) >= self::BATCH_SIZE) {
                    $this->insertGeoJsonBatch($table, $batch, $job->srid);
                    $batch = [];
                    $job->update([
                        'imported_features' => $imported,
                        'failed_features'   => $failed,
                        'progress_pct'      => (int) ($imported / $total * 95),
                    ]);
                }
            } catch (\Throwable $e) {
                $failed++;
                if (count($errors) < self::MAX_ERRORS) {
                    $errors[] = "Feature {$i}: " . $e->getMessage();
                }
            }
        }

        if (! empty($batch)) {
            $this->insertGeoJsonBatch($table, $batch, $job->srid);
        }

        $job->update([
            'imported_features' => $imported,
            'failed_features'   => $failed,
            'errors'            => $errors ?: null,
        ]);
    }

    // ── CSV ───────────────────────────────────────────────────────────────────

    private function processCsv(ImportJob $job, string $filePath): void
    {
        $delimiter = $job->csv_delimiter ?: ',';
        $lonCol    = $job->csv_lon_column;
        $latCol    = $job->csv_lat_column;
        $encoding  = $job->csv_encoding ?: 'UTF-8';

        if (! $lonCol || ! $latCol) {
            throw new \RuntimeException(
                'Colonnes longitude/latitude non spécifiées. Configurez csv_lon_column et csv_lat_column.'
            );
        }

        // Convert file to UTF-8 if needed
        $workingPath = $filePath;
        $tmpConverted = null;
        if (strtoupper($encoding) !== 'UTF-8') {
            $tmpConverted = tempnam(sys_get_temp_dir(), 'sig_csv_');
            $this->convertFileEncoding($filePath, $tmpConverted, $encoding, 'UTF-8');
            $workingPath = $tmpConverted;
        }

        try {
            $handle = fopen($workingPath, 'r');
            if (! $handle) {
                throw new \RuntimeException("Impossible d'ouvrir le fichier CSV.");
            }

            $headers = fgetcsv($handle, 0, $delimiter);
            if (! $headers) {
                fclose($handle);
                throw new \RuntimeException('CSV vide ou en-tête manquante.');
            }

            $headers  = array_map('trim', $headers);
            $lonIndex = array_search($lonCol, $headers);
            $latIndex = array_search($latCol, $headers);

            if ($lonIndex === false || $latIndex === false) {
                fclose($handle);
                throw new \RuntimeException(
                    "Colonnes « {$lonCol} » / « {$latCol} » introuvables. Colonnes disponibles : " . implode(', ', $headers)
                );
            }

            $table    = $this->resolveTargetTable($job);
            $errors   = [];
            $imported = 0;
            $failed   = 0;
            $batch    = [];
            $lineNum  = 1;

            $total = max(1, $this->countCsvRows($workingPath, $delimiter));
            $job->update(['total_features' => $total]);

            $this->ensureCsvTable($job, $table, $headers, $lonCol, $latCol);

            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $lineNum++;
                try {
                    if (count($row) < count($headers)) {
                        $row = array_pad($row, count($headers), null);
                    }
                    $data = array_combine($headers, $row);
                    $lon  = (float) ($data[$lonCol] ?? 0);
                    $lat  = (float) ($data[$latCol] ?? 0);

                    if ($lon < -180 || $lon > 180 || $lat < -90 || $lat > 90) {
                        throw new \InvalidArgumentException("Coordonnées invalides : lon={$lon}, lat={$lat}");
                    }

                    unset($data[$lonCol], $data[$latCol]);
                    $mapping = $job->column_mapping ?? [];
                    $record  = $this->mapProperties($data, $mapping, $job);
                    $record['import_job_id'] = $job->id;
                    $record['imported_at']   = now()->toDateTimeString();

                    $batch[] = ['row' => $record, 'lon' => $lon, 'lat' => $lat];
                    $imported++;

                    if (count($batch) >= self::BATCH_SIZE) {
                        $this->insertCsvBatch($table, $batch, $job->srid);
                        $batch = [];
                        $job->update([
                            'imported_features' => $imported,
                            'failed_features'   => $failed,
                            'progress_pct'      => (int) ($imported / $total * 95),
                        ]);
                    }
                } catch (\Throwable $e) {
                    $failed++;
                    if (count($errors) < self::MAX_ERRORS) {
                        $errors[] = "Ligne {$lineNum}: " . $e->getMessage();
                    }
                }
            }

            fclose($handle);

            if (! empty($batch)) {
                $this->insertCsvBatch($table, $batch, $job->srid);
            }

            $job->update([
                'imported_features' => $imported,
                'failed_features'   => $failed,
                'errors'            => $errors ?: null,
            ]);
        } finally {
            if ($tmpConverted && file_exists($tmpConverted)) {
                unlink($tmpConverted);
            }
        }
    }

    // ── Shapefile / GPKG / KML via ogr2ogr ────────────────────────────────────

    private function processShapefile(ImportJob $job, string $zipPath): void
    {
        $tmpDir = sys_get_temp_dir() . '/sig_import_' . $job->id . '_' . uniqid();
        mkdir($tmpDir, 0755, true);

        try {
            $zip = new \ZipArchive();
            if ($zip->open($zipPath) !== true) {
                throw new \RuntimeException('Impossible d\'ouvrir le fichier ZIP.');
            }
            $zip->extractTo($tmpDir);
            $zip->close();

            // Recherche récursive du .shp (peut être dans un sous-dossier)
            $shpFiles = $this->findFilesRecursive($tmpDir, '*.shp');
            if (empty($shpFiles)) {
                throw new \RuntimeException('Aucun fichier .shp trouvé dans le ZIP.');
            }

            $shpPath = $shpFiles[0];
            $this->processOgr($job, $shpPath, 'shapefile');

        } finally {
            $this->rmdirRecursive($tmpDir);
        }
    }

    private function processOgr(ImportJob $job, string $filePath, string $format): void
    {
        exec('ogr2ogr --version 2>&1', $output, $returnCode);
        if ($returnCode !== 0) {
            throw new \RuntimeException(
                "ogr2ogr n'est pas installé sur ce serveur. " .
                "Installez GDAL/OGR pour importer des fichiers {$format}. " .
                "Alternativement, convertissez votre fichier en GeoJSON ou CSV."
            );
        }

        $dbHost = config('database.connections.pgsql.host');
        $dbPort = config('database.connections.pgsql.port', 5432);
        $dbName = config('database.connections.pgsql.database');
        $dbUser = config('database.connections.pgsql.username');
        $dbPass = config('database.connections.pgsql.password');
        $table  = $this->resolveTargetTable($job);

        $pgConn = "PG:host={$dbHost} port={$dbPort} dbname={$dbName} user={$dbUser}";

        $cmd = sprintf(
            'ogr2ogr -f "PostgreSQL" %s %s -nln %s -t_srs EPSG:4326 -overwrite 2>&1',
            escapeshellarg($pgConn),
            escapeshellarg($filePath),
            escapeshellarg($table)
        );

        // Pass password via environment variable to avoid exposure in process list
        $env = array_merge($_ENV, ['PGPASSWORD' => $dbPass]);
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $proc = proc_open($cmd, $descriptors, $pipes, null, $env);

        if (! is_resource($proc)) {
            throw new \RuntimeException('Impossible de lancer ogr2ogr.');
        }

        fclose($pipes[0]);
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($proc);

        if ($exitCode !== 0) {
            throw new \RuntimeException('ogr2ogr a échoué : ' . trim($stderr ?: $stdout));
        }

        $count = DB::table($table)->count();
        $job->update([
            'total_features'    => $count,
            'imported_features' => $count,
        ]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function resolveTargetTable(ImportJob $job): string
    {
        if ($job->target_table) {
            return $job->target_table;
        }
        if ($job->layer) {
            return 'layer_' . strtolower(preg_replace('/[^a-z0-9]/i', '_', $job->layer->code));
        }
        return 'import_' . $job->id;
    }

    private function ensureTargetTable(ImportJob $job, string $table, array $sampleProps): void
    {
        if (DB::getSchemaBuilder()->hasTable($table)) return;

        $cols = ['id SERIAL PRIMARY KEY'];

        foreach (array_keys($sampleProps) as $col) {
            $safeName = '"' . preg_replace('/[^a-z0-9_]/i', '_', mb_strtolower($col)) . '"';
            $cols[] = "{$safeName} TEXT";
        }

        $cols[] = '"geom" GEOMETRY(Geometry, ' . $job->srid . ')';
        $cols[] = '"import_job_id" INTEGER';
        $cols[] = '"imported_at" TIMESTAMP';

        $ddl = 'CREATE TABLE IF NOT EXISTS "' . $table . '" (' . implode(', ', $cols) . ')';
        DB::statement($ddl);
        DB::statement("CREATE INDEX IF NOT EXISTS idx_{$table}_geom ON \"{$table}\" USING GIST (geom)");
    }

    private function ensureCsvTable(ImportJob $job, string $table, array $headers, string $lonCol, string $latCol): void
    {
        if (DB::getSchemaBuilder()->hasTable($table)) return;

        $cols = ['id SERIAL PRIMARY KEY'];
        foreach ($headers as $col) {
            if ($col === $lonCol || $col === $latCol) continue;
            $safeName = '"' . preg_replace('/[^a-z0-9_]/i', '_', mb_strtolower($col)) . '"';
            $cols[] = "{$safeName} TEXT";
        }
        $cols[] = '"geom" GEOMETRY(Point, ' . $job->srid . ')';
        $cols[] = '"import_job_id" INTEGER';
        $cols[] = '"imported_at" TIMESTAMP';

        $ddl = 'CREATE TABLE IF NOT EXISTS "' . $table . '" (' . implode(', ', $cols) . ')';
        DB::statement($ddl);
        DB::statement("CREATE INDEX IF NOT EXISTS idx_{$table}_geom ON \"{$table}\" USING GIST (geom)");
    }

    private function mapProperties(array $props, array $mapping, ImportJob $job): array
    {
        $result = [];
        foreach ($props as $key => $value) {
            $targetKey = $mapping[$key] ?? preg_replace('/[^a-z0-9_]/i', '_', mb_strtolower($key));
            $result[$targetKey] = is_array($value) ? json_encode($value) : (string) ($value ?? '');
        }
        return $result;
    }

    /**
     * Batch insert for GeoJSON features.
     * Inserts attributes first, then updates geometry via parameterized SQL.
     */
    private function insertGeoJsonBatch(string $table, array $batch, int $srid): void
    {
        if (empty($batch)) return;

        foreach ($batch as $item) {
            $row      = $item['row'];
            $geomJson = $item['geomJson'];

            // Insert scalar attributes, then update geometry with parameterized query
            $row['geom'] = null;
            DB::table($table)->insert($row);

            $id = DB::table($table)->max('id');
            DB::statement(
                "UPDATE \"{$table}\" SET geom = ST_SetSRID(ST_GeomFromGeoJSON(?), ?) WHERE id = ?",
                [$geomJson, $srid, $id]
            );
        }
    }

    /**
     * Batch insert for CSV rows (point geometry).
     */
    private function insertCsvBatch(string $table, array $batch, int $srid): void
    {
        if (empty($batch)) return;

        foreach ($batch as $item) {
            $row = $item['row'];
            $lon = $item['lon'];
            $lat = $item['lat'];

            $row['geom'] = null;
            DB::table($table)->insert($row);

            $id = DB::table($table)->max('id');
            DB::statement(
                "UPDATE \"{$table}\" SET geom = ST_SetSRID(ST_MakePoint(?, ?), ?) WHERE id = ?",
                [$lon, $lat, $srid, $id]
            );
        }
    }

    private function countCsvRows(string $filePath, string $delimiter): int
    {
        $handle = fopen($filePath, 'r');
        $count  = 0;
        fgetcsv($handle, 0, $delimiter); // skip header
        while (fgetcsv($handle, 0, $delimiter) !== false) {
            $count++;
        }
        fclose($handle);
        return $count;
    }

    /**
     * Convert a file from one encoding to UTF-8.
     */
    private function convertFileEncoding(string $source, string $dest, string $fromEnc, string $toEnc): void
    {
        $content   = file_get_contents($source);
        $converted = mb_convert_encoding($content, $toEnc, $fromEnc);
        file_put_contents($dest, $converted);
    }

    /**
     * Recursively find files matching a glob pattern.
     */
    private function findFilesRecursive(string $dir, string $pattern): array
    {
        $results = [];

        // Search in root first
        $results = array_merge($results, glob("{$dir}/{$pattern}") ?: []);

        // Then search subdirectories
        foreach (glob("{$dir}/*", GLOB_ONLYDIR) ?: [] as $subDir) {
            $results = array_merge($results, $this->findFilesRecursive($subDir, $pattern));
        }

        return $results;
    }

    private function rmdirRecursive(string $dir): void
    {
        if (! is_dir($dir)) return;
        foreach (scandir($dir) as $item) {
            if ($item === '.' || $item === '..') continue;
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            is_dir($path) ? $this->rmdirRecursive($path) : unlink($path);
        }
        rmdir($dir);
    }

    // ── Pré-analyse / aperçu ─────────────────────────────────────────────────

    public function previewColumns(ImportJob $job): array
    {
        $path = Storage::disk('local')->path($job->source_file_path);

        return match ($job->source_format) {
            'geojson' => $this->previewGeoJsonColumns($path),
            'csv'     => $this->previewCsvColumns($path, $job->csv_delimiter ?: ','),
            default   => [],
        };
    }

    private function previewGeoJsonColumns(string $path): array
    {
        $content  = file_get_contents($path);
        $geojson  = json_decode($content, true);
        $features = $geojson['features'] ?? [];
        if (empty($features)) return [];
        $first = $features[0]['properties'] ?? [];
        return array_keys($first);
    }

    private function previewCsvColumns(string $path, string $delimiter): array
    {
        $handle  = fopen($path, 'r');
        $headers = fgetcsv($handle, 0, $delimiter) ?: [];
        fclose($handle);
        return array_map('trim', $headers);
    }

    public function validateFile(string $filePath, string $format): array
    {
        $errors = [];

        if (! file_exists($filePath)) {
            return ['Fichier introuvable.'];
        }

        match ($format) {
            'geojson'   => $this->validateGeoJson($filePath, $errors),
            'csv'       => $this->validateCsv($filePath, $errors),
            'shapefile' => $this->validateZip($filePath, $errors),
            default     => null,
        };

        return $errors;
    }

    private function validateGeoJson(string $path, array &$errors): void
    {
        $content = file_get_contents($path);
        $data    = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $errors[] = 'JSON invalide : ' . json_last_error_msg();
            return;
        }
        $type = $data['type'] ?? '';
        if (! in_array($type, ['FeatureCollection', 'Feature'])) {
            $errors[] = "Type GeoJSON non supporté : « {$type} ». Attendu : FeatureCollection.";
        }
        $count = count($data['features'] ?? []);
        if ($count === 0) {
            $errors[] = 'Aucune entité trouvée dans le fichier.';
        }
    }

    private function validateCsv(string $path, array &$errors): void
    {
        $handle = fopen($path, 'r');
        $row    = fgetcsv($handle);
        fclose($handle);
        if (! $row || count($row) < 2) {
            $errors[] = 'CSV invalide ou trop peu de colonnes.';
        }
    }

    private function validateZip(string $path, array &$errors): void
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            $errors[] = 'Fichier ZIP invalide ou corrompu.';
            return;
        }
        $hasShp = false;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            if (str_ends_with(strtolower($zip->getNameIndex($i)), '.shp')) {
                $hasShp = true;
                break;
            }
        }
        $zip->close();
        if (! $hasShp) {
            $errors[] = 'Aucun fichier .shp trouvé dans le ZIP. Assurez-vous d\'inclure .shp, .dbf et .prj.';
        }
    }
}
