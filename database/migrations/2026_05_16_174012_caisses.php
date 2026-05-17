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
        Schema::create('caisses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();
        $table->decimal('montant_ouverture', 12, 2);
        $table->decimal('montant_cloture', 12, 2)->nullable();
        $table->decimal('net', 12, 2)->nullable();
        $table->enum('statut', ['ouverte', 'cloturee'])->default('ouverte');
        $table->timestamp('opened_at')->useCurrent();
        $table->timestamp('closed_at')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caisses');
    }
};
