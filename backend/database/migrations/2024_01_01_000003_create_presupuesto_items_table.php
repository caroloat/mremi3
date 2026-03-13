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
        Schema::create('presupuesto_items', function (Blueprint $table) {
            $table->id('idItem');
            $table->unsignedInteger('idContrato')->notNullable();
            $table->enum('tipoCierre', [
                'IDENTIFICACION',
                'SOLO_FUSION',
                'NUEVA_CUBIERTA_RESERVA',
                'NUEVA_CUBIERTA_REEMPLAZO_CABLE',
                'DOS_CUBIERTAS_TRAMO_CABLE',
                'MOD_SFP',
                'SWITCH',
                'ADECUACION_EMPALME',
                'ADECUACION_VANO',
                'INVENTARIO',
                'OPTIMIZACION'
            ])->notNullable();
            $table->decimal('costoUnitario', 12, 2)->notNullable();
            $table->enum('unidad', ['POR_KM', 'POR_EVENTO'])->notNullable();
            $table->timestamps();

            $table->foreign('idContrato')->references('idContrato')->on('contratos')->onDelete('cascade');
            $table->index('idContrato');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presupuesto_items');
    }
};
