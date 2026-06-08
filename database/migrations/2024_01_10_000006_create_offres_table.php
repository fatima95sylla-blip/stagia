<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->text('missions')->nullable();
            $table->text('profil_recherche')->nullable();
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->string('lieu');
            $table->enum('type', ['stage', 'alternance', 'emploi'])->default('stage');
            $table->string('domaine');
            $table->integer('duree')->comment('duree en mois');
            $table->decimal('remuneration', 12, 0)->nullable()->comment('en GNF');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->date('date_limite');
            $table->integer('nombre_postes')->default(1);
            $table->enum('statut', ['active', 'expiree', 'pourvue', 'en_pause'])->default('active');
            $table->json('competences_requises')->nullable();
            $table->string('niveau_requis')->nullable();
            $table->integer('vues')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};