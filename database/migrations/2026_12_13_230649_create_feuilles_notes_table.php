<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feuilles_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('session_examen_id')->constrained('sessions_examen')->cascadeOnDelete();
            $table->foreignId('uploader_id')->constrained('users')->cascadeOnDelete();
            $table->string('fichier_path');
            $table->string('fichier_type', 16); // pdf|jpg|png
            $table->unsignedSmallInteger('ocr_confiance')->nullable(); // 0-100
            $table->string('statut', 32)->default('uploaded');
            $table->text('ocr_texte_brut')->nullable();
            $table->text('erreur')->nullable();
            $table->timestamp('ocr_demarre_a')->nullable();
            $table->timestamp('ocr_termine_a')->nullable();
            $table->timestamps();

            $table->index(['statut', 'created_at']);
            $table->index(['module_id', 'session_examen_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feuilles_notes');
    }
};
