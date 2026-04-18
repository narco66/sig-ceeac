<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datasets', function (Blueprint $table) {
            // ISO 19115 metadata fields
            $table->jsonb('keywords')->nullable()->after('description')
                  ->comment('Mots-clés (tableau JSON)');
            $table->text('lineage')->nullable()->after('keywords')
                  ->comment('ISO 19115 : généalogie / provenance des données');
            $table->text('data_quality')->nullable()->after('lineage')
                  ->comment('Notes sur la qualité des données');

            // File fields (complement file_path already existing)
            $table->string('file_original_name', 255)->nullable()->after('file_path');
            $table->string('file_mime_type', 100)->nullable()->after('file_original_name');

            // Statistics
            $table->unsignedBigInteger('feature_count')->nullable()->after('download_count')
                  ->comment('Nombre d\'entités / lignes');
        });
    }

    public function down(): void
    {
        Schema::table('datasets', function (Blueprint $table) {
            $table->dropColumn([
                'keywords', 'lineage', 'data_quality',
                'file_original_name', 'file_mime_type',
                'feature_count',
            ]);
        });
    }
};
