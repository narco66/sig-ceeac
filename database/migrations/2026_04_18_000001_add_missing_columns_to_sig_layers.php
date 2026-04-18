<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sig_layers', function (Blueprint $table) {
            $table->integer('srid')->default(4326)->after('geometry_type')
                  ->comment('EPSG code du système de référence spatial');
            $table->unsignedBigInteger('view_count')->default(0)->after('file_size_bytes');
            $table->unsignedBigInteger('download_count')->default(0)->after('view_count');
        });
    }

    public function down(): void
    {
        Schema::table('sig_layers', function (Blueprint $table) {
            $table->dropColumn(['srid', 'view_count', 'download_count']);
        });
    }
};
