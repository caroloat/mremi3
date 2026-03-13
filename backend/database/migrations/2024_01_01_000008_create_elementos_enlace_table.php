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
        Schema::create('elementos_enlace', function (Blueprint $table) {
            $table->id('idElemento');
            $table->unsignedInteger('idEnlace')->notNullable();
            $table->enum('infraestructura', ['POSTE', 'RECAMARA', 'CUARTO'])->nullable();
            $table->enum('tipoElemento', [
                'SWITCH', 'ROUTER', 'ODF', 'CAJA_OB', 'EMPALME',
                'EMP_DERIVACION', 'RESERVA', 'PASO'
            ])->notNullable();
            $table->string('direccion', 100)->nullable();
            $table->string('puntoReferencia', 100)->nullable();
            $table->double('latitud')->notNullable();
            $table->double('longitud')->notNullable();
            $table->string('cableEntrada', 50)->nullable();
            $table->integer('abcisaEntrada')->nullable();
            $table->string('bufferEntrada', 20)->nullable();
            $table->integer('hiloEntrada')->nullable();
            $table->string('cableSalida', 50)->nullable();
            $table->integer('abcisaSalida')->nullable();
            $table->string('bufferSalida', 20)->nullable();
            $table->integer('hiloSalida')->nullable();
            $table->string('puertoSW', 20)->nullable()->comment('solo para SWITCH/ROUTER');
            $table->integer('cantidadCable')->nullable()->comment('solo para RESERVA');
            $table->integer('orden_secuencia')->notNullable()->comment('posición del elemento en el trayecto');
            $table->boolean('eliminado')->default(0)->comment('soft delete para auditoría');
            $table->timestamps();

            $table->foreign('idEnlace')->references('idEnlace')->on('enlaces')->onDelete('cascade');
            $table->index('idEnlace');
            $table->index('orden_secuencia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('elementos_enlace');
    }
};
