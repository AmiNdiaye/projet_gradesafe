<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 24)->unique();
            $table->string('intitule');
            $table->foreignId('filiere_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semestre_id')->constrained('semestres')->cascadeOnDelete();
            $table->unsignedTinyInteger('credits_ects')->default(3);
            $table->unsignedTinyInteger('coefficient')->default(1);
            $table->decimal('poids_cc', 3, 2)->default(0.40);
            $table->decimal('poids_exam', 3, 2)->default(0.60);
            $table->decimal('note_eliminatoire', 5, 2)->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->index(['filiere_id', 'semestre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
