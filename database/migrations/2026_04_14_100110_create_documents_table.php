<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('uploaded_by');
            $table->unsignedBigInteger('organisation_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('domain_id')->nullable();
            $table->string('title', 300);
            $table->string('reference', 80)->nullable()->comment('Numéro de référence officiel');
            $table->text('description')->nullable();
            $table->enum('type', [
                'report', 'map', 'protocol', 'standard', 'guide',
                'technical_note', 'dataset_doc', 'legal', 'presentation', 'other',
            ])->default('other');
            $table->enum('status', [
                'draft', 'submitted', 'under_review', 'validated',
                'rejected', 'published', 'archived',
            ])->default('draft');
            $table->enum('access_type', ['open', 'restricted', 'confidential'])->default('restricted');
            $table->string('file_path', 500)->nullable();
            $table->string('file_name', 300)->nullable();
            $table->string('file_mime', 100)->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->string('file_hash', 64)->nullable();
            $table->string('language', 10)->default('fr');
            $table->date('document_date')->nullable();
            $table->date('publication_date')->nullable();
            $table->string('author', 200)->nullable();
            $table->integer('version')->default(1);
            $table->unsignedBigInteger('parent_version_id')->nullable();
            $table->integer('download_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->text('validation_notes')->nullable();
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('uploaded_by')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('organisation_id')->references('id')->on('organisations')->nullOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            $table->foreign('domain_id')->references('id')->on('thematic_domains')->nullOnDelete();
            $table->foreign('parent_version_id')->references('id')->on('documents')->nullOnDelete();
            $table->foreign('validated_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['status', 'access_type']);
            $table->index(['type', 'status']);
            $table->index('uploaded_by');
        });

        // Document ↔ countries
        Schema::create('document_country', function (Blueprint $table) {
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('country_id');
            $table->primary(['document_id', 'country_id']);
            $table->foreign('document_id')->references('id')->on('documents')->cascadeOnDelete();
            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_country');
        Schema::dropIfExists('documents');
    }
};
