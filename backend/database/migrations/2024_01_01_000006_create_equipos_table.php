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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id('idEquipo');
            $table->string('marcaModelo', 50)->nullable();
            $table->string('edificio', 50)->nullable();
            $table->enum('tipo', ['switch', 'router', 'server', 'firewall'])->notNullable();
            $table->enum('capa', ['L2', 'L3', 'L2+3'])->nullable();
            $table->string('direccion', 100)->nullable();
            $table->double('latitud')->notNullable();
            $table->double('longitud')->notNullable();
            $table->unsignedInteger('idOrganismo')->nullable();
            $table->enum('estado', ['activo', 'pasivo'])->notNullable()->default('activo');
            $table->timestamps();

            $table->foreign('idOrganismo')->references('idOrganismo')->on('organismos')->onDelete('set null');
            $table->index('idOrganismo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
