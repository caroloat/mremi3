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
        Schema::create('contratos', function (Blueprint $table) {
            $table->id('idContrato');
            $table->string('numeroContrato', 32)->notNullable();
            $table->string('numeroProceso', 32)->nullable();
            $table->decimal('monto', 15, 2)->nullable();
            $table->string('contratista', 100)->nullable();
            $table->string('urlContrato', 255)->nullable();
            $table->string('urlEstudiosPrevios', 255)->nullable();
            $table->string('urlOfertaEconomica', 255)->nullable();
            $table->date('fechaInicio')->nullable();
            $table->date('fechaFinal')->nullable();
            $table->string('supervisor', 64)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};
