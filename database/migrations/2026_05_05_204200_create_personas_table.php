<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
{
    Schema::create('personas', function (Blueprint $table) {
        $table->id();

        $table->string('ci')->unique();
        $table->string('nombres');
        $table->string('apellidos');
        $table->string('cargo')->nullable();
        $table->string('correo_institucional')->unique();
        $table->string('carrera_unidad')->nullable();
        $table->string('celular')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
