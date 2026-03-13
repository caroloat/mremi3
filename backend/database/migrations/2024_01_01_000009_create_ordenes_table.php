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
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id('idOrden');
            $table->unsignedInteger('idUsuario')->notNullable()->comment('registrador asignado');
            $table->unsignedInteger('idContrato')->notNullable();
            $table->unsignedInteger('idEnlace')->notNullable();
            $table->enum('tipoOrden', ['INVENTARIO', 'CORRECTIVO', 'ADECUACION', 'OPTIMIZACION'])->notNullable();
            $table->enum('estadoOrden', ['creada', 'ejecucion', 'cerrada', 'aprobada'])->notNullable()->default('creada');
            $table->date('fechaApertura')->notNullable();
            $table->date('fechaCierre')->nullable();
            $table->decimal('kmEjecutados', 10, 3)->nullable()->comment('para ADECUACION preventivo por km');
            $table->enum('tipoCierreOrden', [
                'IDENTIFICACION', 'SOLO_FUSION', 'NUEVA_CUBIERTA_RESERVA',
                'NUEVA_CUBIERTA_REEMPLAZO_CABLE', 'DOS_CUBIERTAS_TRAMO_CABLE',
                'MOD_SFP', 'SWITCH', 'ADECUACION_EMPALME', 'ADECUACION_VANO',
                'INVENTARIO', 'OPTIMIZACION'
            ])->nullable();
            $table->decimal('costoCalculado', 12, 2)->nullable()->comment('calculado automáticamente al cerrar');
            $table->string('materialesAdicionales', 100)->nullable();
            $table->integer('mtsCableAdicional')->nullable();
            $table->decimal('costoCableAdicional', 12, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios');
            $table->foreign('idContrato')->references('idContrato')->on('contratos');
            $table->foreign('idEnlace')->references('idEnlace')->on('enlaces');
            $table->index('idUsuario');
            $table->index('idContrato');
            $table->index('idEnlace');
            $table->index('estadoOrden');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordenes');
    }
};
