<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conventions', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->text('contenu')->nullable();
            $table->boolean('signe_etudiant')->default(false);
            $table->timestamp('date_signature_etudiant')->nullable();
            $table->boolean('signe_entreprise')->default(false);
            $table->timestamp('date_signature_entreprise')->nullable();
            $table->boolean('signe_universite')->default(false);
            $table->timestamp('date_signature_universite')->nullable();
            $table->enum('statut', ['en_attente', 'signee', 'validee', 'refusee'])->default('en_attente');
            $table->string('hash_blockchain')->nullable();
            $table->timestamp('date_hash')->nullable();
            $table->string('document')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conventions');
    }
};