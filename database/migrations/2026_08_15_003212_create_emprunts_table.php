<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('materiel_id')->constrained('materiels')->cascadeOnDelete();
            $table->date('date_emprunt');
            $table->date('date_prevue_retour');
            $table->date('date_effective_retour')->nullable();
            $table->enum('statut', ['en_cours', 'retourne'])->default('en_cours');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};