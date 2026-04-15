<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrative_levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->unsignedTinyInteger('level')->comment('1=National, 2=Région, 3=Département, 4=Commune, 5=Village...');
            $table->string('name', 100)->comment('Ex: Province, Région, Département');
            $table->string('name_local', 100)->nullable()->comment('Nom dans la langue locale');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
            $table->unique(['country_id', 'level']);
            $table->index(['country_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrative_levels');
    }
};
