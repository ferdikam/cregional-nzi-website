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
        Schema::create('marches', function (Blueprint $table) {
            $table->id();$table->string('title');
            $table->string('slug')->unique();
            $table->string('reference')->unique();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('type'); // Enum MarcheType
            $table->string('status')->default('draft'); // Enum MarcheStatus
            $table->string('categorie')->nullable(); // Travaux, Fournitures, Services, Études
            $table->decimal('budget_estime', 15, 2)->nullable();
            $table->string('currency')->default('XOF');
            $table->date('date_publication')->nullable();
            $table->date('date_limite')->nullable();
            $table->time('heure_limite')->nullable();
            $table->date('date_ouverture')->nullable();
            $table->string('lieu_depot')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_telephone')->nullable();
            $table->string('attributaire')->nullable();
            $table->decimal('montant_attribution', 15, 2)->nullable();
            $table->date('date_attribution')->nullable();
            $table->text('motif_annulation')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('downloads_count')->default(0);
            $table->json('lots')->nullable(); // Pour les marchés avec plusieurs lots
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'status']);
            $table->index('date_limite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marches');
    }
};
