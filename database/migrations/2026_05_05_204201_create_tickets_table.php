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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();

        $table->string('numero_ticket')->unique();

        $table->foreignId('persona_id')
              ->constrained('personas')
              ->onDelete('cascade');

        $table->foreignId('categoria_ticket_id')
              ->constrained('categorias_ticket')
              ->onDelete('cascade');

        $table->text('descripcion');

        $table->enum('estado', [
            'en_proceso',
            'arreglado',
            'terminado'
        ])->default('en_proceso');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
