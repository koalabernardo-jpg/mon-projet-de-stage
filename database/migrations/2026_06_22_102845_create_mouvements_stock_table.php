<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('magasin_id')->constrained('magasins');
            $table->foreignId('materiel_id')->constrained('materiels');
            $table->enum('type_mouvement', ['entree', 'sortie']);
            $table->integer('quantite');
            $table->string('motif', 255)->nullable();
            $table->timestamp('date_mouvement')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};