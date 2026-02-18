<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('direcciones', function (Blueprint $table) {
            $table->id();
            $table->string('calle', 50);
            $table->string('colonia', 50);
            $table->string('ciudad', 50);
            $table->string('estado', 50);
            $table->string('pais', 50);
            $table->string('numeroExterior', 10);
            $table->string('numeroInterior', 10)->nullable();
            $table->string('codigoPostal', 5);
            $table->unsignedBigInteger('persona_id');

            $table->foreign('persona_id')->references('id')->on('personas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direcciones');
    }
};
