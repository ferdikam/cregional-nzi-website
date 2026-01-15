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
        Schema::create('membres', function (Blueprint $table) {
            $table->id();
            $table->string('civilite')->nullable(); // M., Mme, Dr., etc.
            $table->string('nom');
            $table->string('prenoms');
            $table->string('slug')->unique();
            $table->string('fonction'); // Président, Vice-Président, Secrétaire, Conseiller
            $table->string('commission')->nullable(); // Commission d'appartenance
            $table->string('parti_politique')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->text('biographie')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->date('debut_mandat')->nullable();
            $table->date('fin_mandat')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_bureau')->default(false); // Membre du bureau exécutif
            $table->boolean('is_active')->default(true);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_bureau', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
