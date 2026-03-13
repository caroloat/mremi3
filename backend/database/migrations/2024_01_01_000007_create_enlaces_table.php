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
        Schema::create('enlaces', function (Blueprint $table) {
            $table->id('idEnlace');
            $table->unsignedInteger('idprtgEnlace')->nullable();
            $table->string('enlace', 100)->notNullable();
            $table->enum('tipoEnlace', ['TR', 'ACCESO', 'LB'])->notNullable();
            $table->string('dirIPEnlace', 16)->nullable();
            $table->string('infoEnlace', 255)->nullable();
            $table->integer('distEnlace')->nullable()->comment('distancia en metros');
            $table->unsignedInteger('switchA')->notNullable();
            $table->string('puertoA', 10)->nullable();
            $table->string('dirIPA', 20)->nullable();
            $table->unsignedInteger('switchB')->notNullable();
            $table->string('puertoB', 10)->nullable();
            $table->string('dirIPB', 20)->nullable();
            $table->timestamps();

            $table->foreign('switchA')->references('idEquipo')->on('equipos');
            $table->foreign('switchB')->references('idEquipo')->on('equipos');
            $table->index('switchA');
            $table->index('switchB');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enlaces');
    }
};
