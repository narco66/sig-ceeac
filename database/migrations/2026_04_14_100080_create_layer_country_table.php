<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pivot: layers ↔ countries
        Schema::create('layer_country', function (Blueprint $table) {
            $table->unsignedBigInteger('sig_layer_id');
            $table->unsignedBigInteger('country_id');
            $table->primary(['sig_layer_id', 'country_id']);
            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->cascadeOnDelete();
            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
        });

        // Pivot: layers ↔ tags (future feature)
        Schema::create('layer_tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sig_layer_id');
            $table->string('tag', 80);
            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->cascadeOnDelete();
            $table->index(['sig_layer_id', 'tag']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layer_tags');
        Schema::dropIfExists('layer_country');
    }
};
