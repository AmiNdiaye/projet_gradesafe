<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliberations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete();
            $table->foreignId('promotion_id')->constrained('promotions')->cascadeOnDelete();
            $table->foreignId('semestre_id')->constrained('semestres')->cascadeOnDelete();
            $table->foreignId('annee_academique_id')->constrained('annees_academiques')->cascadeOnDelete();
            $table->decimal('moyenne', 5, 2)->nullable();
            $table->string('mention')->nullable();
            $table->string('decision');
            $table->text('commentaire')->nullable();
            $table->foreignId('delibere_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('delibere_le')->nullable();
            $table->timestamps();

            $table->unique(['etudiant_id', 'semestre_id', 'annee_academique_id'], 'deliberations_unique');
            $table->index(['promotion_id', 'semestre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliberations');
    }
};
