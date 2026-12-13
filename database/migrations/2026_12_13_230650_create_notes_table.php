<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feuille_id')->nullable()->constrained('feuilles_notes')->nullOnDelete();
            $table->foreignId('etudiant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('session_examen_id')->constrained('sessions_examen')->cascadeOnDelete();
            $table->decimal('note_cc', 5, 2)->nullable();
            $table->decimal('note_exam', 5, 2)->nullable();
            $table->decimal('moyenne', 5, 2)->nullable();
            $table->string('statut', 32)->default('brouillon');
            $table->text('raison_rejet')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();

            $table->unique(['etudiant_id', 'module_id', 'session_examen_id'], 'note_unique');
            $table->index(['statut', 'module_id']);
            $table->index(['etudiant_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
