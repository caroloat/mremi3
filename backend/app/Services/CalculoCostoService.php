<?php

namespace App\Services;

use App\Models\Orden;
use App\Models\PresupuestoItem;

class CalculoCostoService
{
    /**
     * Calcula el costo de una orden al momento del cierre.
     * 
     * @param Orden $orden
     * @return float
     */
    public static function calcularCosto(Orden $orden): float
    {
        $contrato = $orden->contrato;
        $tipoCierre = $orden->tipoCierreOrden;
        
        if (!$tipoCierre) {
            return 0.0;
        }

        // Buscar el item de presupuesto correspondiente
        $item = PresupuestoItem::where('idContrato', $contrato->idContrato)
            ->where('tipoCierre', $tipoCierre)
            ->first();

        if (!$item) {
            return 0.0;
        }

        // Si es ADECUACION, se calcula por KM ejecutados
        if ($orden->tipoOrden === 'ADECUACION' && $item->unidad === 'POR_KM') {
            $kmEjecutados = $orden->kmEjecutados ?? 0;
            return (float)($kmEjecutados * $item->costoUnitario);
        }

        // Para los demás tipos (CORRECTIVO, OPTIMIZACION, INVENTARIO), es POR_EVENTO
        return (float)$item->costoUnitario;
    }

    /**
     * Verifica si un tipo de cierre tiene costo por KM.
     * 
     * @param int $idContrato
     * @param string $tipoCierre
     * @return bool
     */
    public static function esPorKm(int $idContrato, string $tipoCierre): bool
    {
        $item = PresupuestoItem::where('idContrato', $idContrato)
            ->where('tipoCierre', $tipoCierre)
            ->first();

        return $item && $item->unidad === 'POR_KM';
    }

    /**
     * Obtiene el costo unitario para un tipo de cierre.
     * 
     * @param int $idContrato
     * @param string $tipoCierre
     * @return float
     */
    public static function getCostoUnitario(int $idContrato, string $tipoCierre): float
    {
        $item = PresupuestoItem::where('idContrato', $idContrato)
            ->where('tipoCierre', $tipoCierre)
            ->first();

        return $item ? (float)$item->costoUnitario : 0.0;
    }
}
