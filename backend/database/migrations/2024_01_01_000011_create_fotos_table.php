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
        Schema::create('fotos', function (Blueprint $table) {
            $table->id('idFoto');
            $table->unsignedInteger('idActividad')->notNullable();
            $table->string('nombreFoto', 100)->notNullable()->comment('ej: Foto cubierta abierta');
            $table->enum('tipoFoto', [
                'OTDR_INICIAL', 'OTDR_FINAL', 'AVERIA', 'CABLES_ENTRADA_EMPALME',
                'CABLE_SALIDA_EMPALME', 'CUBIERTA_EMPALME', 'RESERVA',
                'ROLLO_CABLE', 'GIRO', 'GENERAL'
            ])->notNullable();
            $table->string('urlFoto', 255)->nullable()->comment('NULL cuando el slot fue creado pero aún no se ha subido');
            $table->enum('estadoFoto', ['pendiente', 'aprobada', 'rechazada'])->notNullable()->default('pendiente');
            $table->string('comentarioRechazo', 255)->nullable();
            $table->dateTime('fechaSubida')->useCurrent();
            $table->unsignedInteger('idUsuarioSubio')->notNullable();
            $table->dateTime('fechaAprobado')->nullable();
            $table->unsignedInteger('idUsuarioAprobo')->nullable();
            $table->timestamps();

            $table->foreign('idActividad')->references('idActividad')->on('actividades')->onDelete('cascade');
            $table->foreign('idUsuarioSubio')->references('idUsuario')->on('usuarios');
            $table->foreign('idUsuarioAprobo')->references('idUsuario')->on('usuarios')->onDelete('set null');
            $table->index('idActividad');
            $table->index('estadoFoto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
