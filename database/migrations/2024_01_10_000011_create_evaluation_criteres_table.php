<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_criteres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained('evaluations')->onDelete('cascade');
            $table->string('critere');
            $table->decimal('note', 4, 2);
            $table->decimal('poids', 5, 2)->default(25.00)->comment('pourcentage');
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });

        Schema::create('evaluation_grilles', function (Blueprint $table) {
            $table->id();
            $table->string('critere');
            $table->string('categorie')->default('general');
            $table->decimal('poids_defaut', 5, 2)->default(25.00);
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_criteres');
        Schema::dropIfExists('evaluation_grilles');
    }
};