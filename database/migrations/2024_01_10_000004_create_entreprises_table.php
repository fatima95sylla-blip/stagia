<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nom');
            $table->string('secteur')->nullable();
            $table->string('taille')->nullable();
            $table->text('description')->nullable();
            $table->string('site_web')->nullable();
            $table->string('logo')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->default('Guinee');
            $table->string('telephone')->nullable();
            $table->string('email_contact')->nullable();
            $table->string('rccm')->nullable();
            $table->string('nif')->nullable();
            $table->boolean('verifiee')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};