<?php

namespace App\Services;

class FotoRequeridaService
{
    /**
     * Genera el listado de fotos requeridas para un tipo de actividad.
     * 
     * @param string $tipoActividad
     * @return array
     */
    public static function generarListadoFotos(string $tipoActividad): array
    {
        $fotosPorActividad = [
            // INVENTARIO - Sin fotos
            'REGISTRO_ELEMENTO' => [],

            // CORRECTIVO
            'MEDICION_IDENTIFICACION' => [
                ['nombreFoto' => 'Foto OTDR', 'tipoFoto' => 'OTDR_INICIAL'],
            ],
            'SOLO_FUSION' => [
                ['nombreFoto' => 'Foto cubierta abierta', 'tipoFoto' => 'CUBIERTA_EMPALME'],
                ['nombreFoto' => 'Foto cables entrada', 'tipoFoto' => 'CABLES_ENTRADA_EMPALME'],
                ['nombreFoto' => 'Foto cable central', 'tipoFoto' => 'CABLE_SALIDA_EMPALME'],
                ['nombreFoto' => 'Foto cubierta instalada', 'tipoFoto' => 'CUBIERTA_EMPALME'],
            ],
            'NUEVA_CUBIERTA_RESERVA' => [
                ['nombreFoto' => 'Foto del corte', 'tipoFoto' => 'AVERIA'],
                ['nombreFoto' => 'Foto reserva', 'tipoFoto' => 'RESERVA'],
                ['nombreFoto' => 'Foto cables entrada', 'tipoFoto' => 'CABLES_ENTRADA_EMPALME'],
                ['nombreFoto' => 'Foto cable central', 'tipoFoto' => 'CABLE_SALIDA_EMPALME'],
                ['nombreFoto' => 'Foto cubierta instalada', 'tipoFoto' => 'CUBIERTA_EMPALME'],
            ],
            'NUEVA_CUBIERTA_REEMPLAZO_CABLE' => [
                ['nombreFoto' => 'Foto del corte', 'tipoFoto' => 'AVERIA'],
                ['nombreFoto' => 'Foto reserva', 'tipoFoto' => 'RESERVA'],
                ['nombreFoto' => 'Foto cables entrada cubierta', 'tipoFoto' => 'CABLES_ENTRADA_EMPALME'],
                ['nombreFoto' => 'Foto cable central', 'tipoFoto' => 'CABLE_SALIDA_EMPALME'],
                ['nombreFoto' => 'Foto cubierta instalada', 'tipoFoto' => 'CUBIERTA_EMPALME'],
            ],
            'DOS_CUBIERTAS_TRAMO_CABLE' => [
                ['nombreFoto' => 'Foto del corte', 'tipoFoto' => 'AVERIA'],
                ['nombreFoto' => 'Foto reserva cubierta 1', 'tipoFoto' => 'RESERVA'],
                ['nombreFoto' => 'Foto cables entrada cubierta 1', 'tipoFoto' => 'CABLES_ENTRADA_EMPALME'],
                ['nombreFoto' => 'Foto cubierta 1 instalada', 'tipoFoto' => 'CUBIERTA_EMPALME'],
                ['nombreFoto' => 'Foto cables entrada cubierta 2', 'tipoFoto' => 'CABLES_ENTRADA_EMPALME'],
                ['nombreFoto' => 'Foto cable central cubierta 2', 'tipoFoto' => 'CABLE_SALIDA_EMPALME'],
                ['nombreFoto' => 'Foto cubierta 2 instalada', 'tipoFoto' => 'CUBIERTA_EMPALME'],
            ],
            'REEMPLAZO_SWITCH' => [
                ['nombreFoto' => 'Foto switch viejo', 'tipoFoto' => 'GENERAL'],
                ['nombreFoto' => 'Foto serial switch nuevo', 'tipoFoto' => 'GENERAL'],
                ['nombreFoto' => 'Foto switch instalado', 'tipoFoto' => 'GENERAL'],
                ['nombreFoto' => 'Foto marquilla enlace', 'tipoFoto' => 'GENERAL'],
            ],
            'REEMPLAZO_MOD_SFP' => [
                ['nombreFoto' => 'Foto módulo SFP viejo', 'tipoFoto' => 'GENERAL'],
                ['nombreFoto' => 'Foto módulo SFP nuevo', 'tipoFoto' => 'GENERAL'],
            ],

            // ADECUACION
            'ADECUACION_EMPALME' => [
                ['nombreFoto' => 'Foto cubierta antes', 'tipoFoto' => 'CUBIERTA_EMPALME'],
                ['nombreFoto' => 'Foto cubierta después', 'tipoFoto' => 'CUBIERTA_EMPALME'],
                ['nombreFoto' => 'Foto abcisado entrada', 'tipoFoto' => 'CABLES_ENTRADA_EMPALME'],
                ['nombreFoto' => 'Foto abcisado salida', 'tipoFoto' => 'CABLE_SALIDA_EMPALME'],
            ],
            'ADECUACION_VANO' => [
                ['nombreFoto' => 'Foto vano antes', 'tipoFoto' => 'GENERAL'],
                ['nombreFoto' => 'Foto vano después', 'tipoFoto' => 'GENERAL'],
            ],

            // OPTIMIZACION - Sin fotos predefinidas
            'ELIMINAR_EMPALME' => [],
            'EDITAR_EMPALME' => [],

            // CIERRE (aplica a todos excepto INVENTARIO)
            'CIERRE' => [
                ['nombreFoto' => 'Foto OTDR final', 'tipoFoto' => 'OTDR_FINAL'],
            ],
        ];

        return $fotosPorActividad[$tipoActividad] ?? [];
    }

    /**
     * Verifica si una actividad requiere fotos.
     * 
     * @param string $tipoActividad
     * @return bool
     */
    public static function requiereFotos(string $tipoActividad): bool
    {
        $fotos = self::generarListadoFotos($tipoActividad);
        return count($fotos) > 0;
    }

    /**
     * Verifica si una orden es de tipo INVENTARIO (no requiere fotos).
     * 
     * @param string $tipoOrden
     * @return bool
     */
    public static function esInventario(string $tipoOrden): bool
    {
        return $tipoOrden === 'INVENTARIO';
    }
}
