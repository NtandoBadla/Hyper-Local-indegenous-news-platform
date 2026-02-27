<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');
        
        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('municipality');
            $table->string('province');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE wards ADD COLUMN geometry GEOMETRY(POLYGON, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('wards');
    }
};
