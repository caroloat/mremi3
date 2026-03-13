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
        Schema::create('actividades', function (Blueprint $table) {
            $table->id('idActividad');
            $table->unsignedInteger('idOrden')->notNullable();
            $table->unsignedInteger('idElemento')->nullable()->comment('elemento afectado, si aplica');
            $table->enum('tipoActividad', [
                // INVENTARIO
                'REGISTRO_ELEMENTO',
                // CORRECTIVO
                'MEDICION_IDENTIFICACION', 'SOLO_FUSION', 'NUEVA_CUBIERTA_RESERVA',
                'NUEVA_CUBIERTA_REEMPLAZO_CABLE', 'DOS_CUBIERTAS_TRAMO_CABLE',
                'REEMPLAZO_SWITCH', 'REEMPLAZO_MOD_SFP',
                // ADECUACION
                'ADECUACION_EMPALME', 'ADECUACION_VANO',
                // OPTIMIZACION
                'ELIMINAR_EMPALME', 'EDITAR_EMPALME',
                // SIEMPRE AL FINAL
                'CIERRE'
            ])->notNullable();
            $table->enum('causaFalla', [
                'FALLA_EQUIPO', 'MODULO_SFP', 'PATCHCORD', 'EMPALME_ABIERTO',
                'ATENUACION', 'CORTE_FIBRA'
            ])->nullable()->comment('solo para CORRECTIVO');
            $table->enum('fuenteFalla', [
                'ENERGIA', 'VANDALISMO', 'NATURALEZA', 'OPERADOR'
            ])->nullable()->comment('solo para CORRECTIVO');
            $table->text('descripcion')->nullable();
            $table->dateTime('fechaActividad')->useCurrent();
            $table->unsignedInteger('idUsuario')->notNullable()->comment('quien registró');
            $table->timestamps();

            $table->foreign('idOrden')->references('idOrden')->on('ordenes')->onDelete('cascade');
            $table->foreign('idElemento')->references('idElemento')->on('elementos_enlace')->onDelete('set null');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios');
            $table->index('idOrden');
            $table->index('idElemento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
