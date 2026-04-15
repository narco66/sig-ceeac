<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Workflow history ──────────────────────────────────
        Schema::create('workflow_histories', function (Blueprint $table) {
            $table->id();
            $table->morphs('workflowable');  // layer, dataset, document, project…
            $table->unsignedBigInteger('user_id');
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->text('comment')->nullable();
            $table->timestamp('transitioned_at')->useCurrent();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->index('transitioned_at');
        });

        // ── Download log ─────────────────────────────────────
        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->morphs('downloadable');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->timestamp('downloaded_at')->useCurrent();

            $table->index('user_id');
        });

        // ── API access logs ───────────────────────────────────
        Schema::create('api_access_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('endpoint', 300);
            $table->string('method', 10);
            $table->unsignedSmallInteger('response_code')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->timestamp('accessed_at')->useCurrent();

            $table->index('user_id');
            $table->index('accessed_at');
        });

        // ── User layer permissions (beyond Spatie role) ───────
        Schema::create('user_layer_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('sig_layer_id');
            $table->boolean('can_view')->default(true);
            $table->boolean('can_download')->default(false);
            $table->boolean('can_edit')->default(false);
            $table->timestamp('granted_at')->useCurrent();
            $table->unsignedBigInteger('granted_by')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->unique(['user_id', 'sig_layer_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_layer_permissions');
        Schema::dropIfExists('api_access_logs');
        Schema::dropIfExists('download_logs');
        Schema::dropIfExists('workflow_histories');
    }
};
