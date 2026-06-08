<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('offre_id')->constrained('offres')->onDelete('cascade');
            $table->enum('statut', ['soumise', 'en_revue', 'entretien', 'acceptee', 'refusee', 'retiree'])->default('soumise');
            $table->text('lettre_motivation')->nullable();
            $table->string('cv')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('date_entretien')->nullable();
            $table->string('lieu_entretien')->nullable();
            $table->text('commentaires_entretien')->nullable();
            $table->integer('etape_actuelle')->default(1)->comment('1=soumise, 2=en_revue, 3=entretien, 4=acceptee');
            $table->timestamps();
            $table->unique(['etudiant_id', 'offre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};