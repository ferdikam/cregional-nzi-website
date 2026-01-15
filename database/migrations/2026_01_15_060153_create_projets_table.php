<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->id();$table->string('title');
            $table->string('slug')->unique();
            $table->string('reference')->unique()->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('category'); // Enum ProjetCategory
            $table->string('status')->default('draft');
            $table->decimal('budget', 15, 2)->nullable();
            $table->string('currency')->default('XOF');
            $table->integer('progress')->default(0); // 0-100
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->string('maitre_ouvrage')->nullable();
            $table->string('maitre_oeuvre')->nullable();
            $table->string('partenaire')->nullable(); // Bailleur de fonds
            $table->string('localisation')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->json('objectifs')->nullable();
            $table->json('resultats')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category', 'status']);
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
