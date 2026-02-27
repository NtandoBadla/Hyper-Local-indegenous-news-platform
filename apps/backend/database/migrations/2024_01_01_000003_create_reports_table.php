<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ward_id')->constrained()->cascadeOnDelete();
            $table->enum('original_language', ['zu', 'xh', 'en']);
            $table->string('title');
            $table->text('body');
            $table->enum('status', ['citizen', 'developing', 'verified', 'disputed'])->default('citizen');
            $table->json('ai_tags')->nullable();
            $table->decimal('neutrality_score', 3, 2)->nullable();
            $table->timestamps();

            $table->index(['ward_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
