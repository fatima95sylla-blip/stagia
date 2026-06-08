<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('evaluateur_id')->constrained('users')->onDelete('cascade');
            $table->enum('type_evaluateur', ['encadreur', 'entreprise', 'universite']);
            $table->decimal('note_finale', 4, 2)->nullable();
            $table->text('commentaire_general')->nullable();
            $table->text('points_forts')->nullable();
            $table->text('points_ameliorer')->nullable();
            $table->boolean('appreciation_generale')->nullable()->comment('true=recommande, false=non recommande');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};