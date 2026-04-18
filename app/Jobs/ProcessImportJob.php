<?php

namespace App\Jobs;

use App\Enums\ImportStatus;
use App\Models\ImportJob;
use App\Services\ImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout   = 600;   // 10 min max
    public int $tries     = 1;     // Pas de retry automatique (données partiellement insérées)
    public int $maxExceptions = 1;

    public function __construct(public readonly ImportJob $importJob) {}

    public function handle(ImportService $service): void
    {
        // Si annulé entre la création et le traitement
        if ($this->importJob->status === ImportStatus::Cancelled) {
            return;
        }

        Log::info("ProcessImportJob: démarrage job #{$this->importJob->id}");

        $service->process($this->importJob);

        Log::info("ProcessImportJob: terminé job #{$this->importJob->id} — statut: {$this->importJob->fresh()->status->value}");
    }

    public function failed(\Throwable $e): void
    {
        Log::error("ProcessImportJob: job #{$this->importJob->id} a échoué dans la queue", [
            'error' => $e->getMessage(),
        ]);

        $this->importJob->update([
            'status'        => ImportStatus::Failed,
            'error_message' => 'Erreur système : ' . $e->getMessage(),
            'completed_at'  => now(),
        ]);
    }
}
