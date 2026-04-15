<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_user_id');
            $table->unsignedBigInteger('organisation_id')->nullable();
            $table->unsignedBigInteger('domain_id')->nullable();
            $table->string('code', 40)->unique();
            $table->string('title', 250);
            $table->text('description')->nullable();
            $table->text('objectives')->nullable();
            $table->enum('status', [
                'draft', 'active', 'on_hold', 'completed', 'cancelled', 'archived',
            ])->default('draft');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 18, 2)->nullable();
            $table->string('currency_code', 3)->default('USD');
            $table->boolean('is_public')->default(false);
            $table->unsignedBigInteger('progress_percent')->default(0);
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('lead_user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('organisation_id')->references('id')->on('organisations')->nullOnDelete();
            $table->foreign('domain_id')->references('id')->on('thematic_domains')->nullOnDelete();
            $table->index(['status', 'priority']);
        });

        // Project team members
        Schema::create('project_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->string('role', 80)->default('member');
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();

            $table->unique(['project_id', 'user_id']);
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        // Project ↔ countries
        Schema::create('project_country', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('country_id');
            $table->primary(['project_id', 'country_id']);
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
        });

        // Project ↔ layers
        Schema::create('project_layer', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('sig_layer_id');
            $table->primary(['project_id', 'sig_layer_id']);
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_layer');
        Schema::dropIfExists('project_country');
        Schema::dropIfExists('project_members');
        Schema::dropIfExists('projects');
    }
};
