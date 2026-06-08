<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blockchain_records', function (Blueprint $table) {
            $table->id();
            $table->string('hash_sha256')->unique();
            $table->string('hash_precedent')->nullable();
            $table->string('signature')->default('SHA256WITHRSA');
            $table->bigInteger('nonce');
            $table->string('merkle_root')->nullable();
            $table->morphs('recordable');
            $table->string('type')->default('convention');
            $table->timestamp('date_horodatage');
            $table->enum('statut', ['valide', 'corrompu', 'en_attente'])->default('valide');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blockchain_records');
    }
};