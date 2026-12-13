<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semestres', function (Blueprint $table) {
            $table->id();
            $table->string('code', 8);
            $table->foreignId('niveau_id')->constrained('niveaux')->cascadeOnDelete();
            $table->unsignedSmallInteger('ordre');
            $table->timestamps();

            $table->unique(['code', 'niveau_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semestres');
    }
};
