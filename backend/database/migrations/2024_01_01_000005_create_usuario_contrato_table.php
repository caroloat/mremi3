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
        Schema::create('usuario_contrato', function (Blueprint $table) {
            $table->unsignedInteger('idUsuario')->notNullable();
            $table->unsignedInteger('idContrato')->notNullable();
            $table->primary(['idUsuario', 'idContrato']);

            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('idContrato')->references('idContrato')->on('contratos')->onDelete('cascade');
            $table->index('idUsuario');
            $table->index('idContrato');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_contrato');
    }
};
