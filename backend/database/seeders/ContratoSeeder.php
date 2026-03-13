<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contrato;
use App\Models\PresupuestoItem;

class ContratoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear contrato de ejemplo
        $contrato = Contrato::create([
            'numeroContrato' => 'CT-2024-001',
            'numeroProceso' => 'PROC-2024-001',
            'monto' => 500000000.00,
            'contratista' => 'Fibra Óptica SAS',
            'urlContrato' => null,
            'urlEstudiosPrevios' => null,
            'urlOfertaEconomica' => null,
            'fechaInicio' => '2024-01-01',
            'fechaFinal' => '2024-12-31',
            'supervisor' => 'Ing. Carlos Rodríguez',
        ]);

        // Crear items de presupuesto para el contrato
        $presupuestoItems = [
            // Preventivo (POR_KM)
            ['tipoCierre' => 'ADECUACION_EMPALME', 'costoUnitario' => 15000.00, 'unidad' => 'POR_KM'],
            ['tipoCierre' => 'ADECUACION_VANO', 'costoUnitario' => 12000.00, 'unidad' => 'POR_KM'],
            
            // Correctivos (POR_EVENTO)
            ['tipoCierre' => 'IDENTIFICACION', 'costoUnitario' => 50000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'SOLO_FUSION', 'costoUnitario' => 80000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'NUEVA_CUBIERTA_RESERVA', 'costoUnitario' => 120000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'NUEVA_CUBIERTA_REEMPLAZO_CABLE', 'costoUnitario' => 150000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'DOS_CUBIERTAS_TRAMO_CABLE', 'costoUnitario' => 200000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'MOD_SFP', 'costoUnitario' => 90000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'SWITCH', 'costoUnitario' => 350000.00, 'unidad' => 'POR_EVENTO'],
            
            // Otros
            ['tipoCierre' => 'INVENTARIO', 'costoUnitario' => 30000.00, 'unidad' => 'POR_EVENTO'],
            ['tipoCierre' => 'OPTIMIZACION', 'costoUnitario' => 40000.00, 'unidad' => 'POR_EVENTO'],
        ];

        foreach ($presupuestoItems as $item) {
            PresupuestoItem::create([
                'idContrato' => $contrato->idContrato,
                'tipoCierre' => $item['tipoCierre'],
                'costoUnitario' => $item['costoUnitario'],
                'unidad' => $item['unidad'],
            ]);
        }
    }
}
