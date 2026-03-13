<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipo;
use App\Models\Enlace;
use App\Models\ElementoEnlace;

class EquipoEnlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear equipos de ejemplo (Switches y Routers)
        $switch1 = Equipo::create([
            'marcaModelo' => 'Cisco Catalyst 9300',
            'edificio' => 'Edificio Principal',
            'tipo' => 'switch',
            'capa' => 'L3',
            'direccion' => 'Carrera 5 #10-20',
            'latitud' => 4.6097,
            'longitud' => -74.0817,
            'idOrganismo' => null,
            'estado' => 'activo',
        ]);

        $switch2 = Equipo::create([
            'marcaModelo' => 'Cisco Catalyst 9200',
            'edificio' => 'Anexo Contabilidad',
            'tipo' => 'switch',
            'capa' => 'L2',
            'direccion' => 'Carrera 6 #11-30',
            'latitud' => 4.6127,
            'longitud' => -74.0797,
            'idOrganismo' => 1, // Contabilidad
            'estado' => 'activo',
        ]);

        $router1 = Equipo::create([
            'marcaModelo' => 'MikroTik CCR1036',
            'edificio' => 'Centro de Datos',
            'tipo' => 'router',
            'capa' => 'L3',
            'direccion' => 'Calle 12 #4-50',
            'latitud' => 4.6077,
            'longitud' => -74.0837,
            'idOrganismo' => null,
            'estado' => 'activo',
        ]);

        // Crear enlace entre switch1 y switch2
        $enlace = Enlace::create([
            'idprtgEnlace' => null,
            'enlace' => 'ENL-CONTABILIDAD-001',
            'tipoEnlace' => 'ACCESO',
            'dirIPEnlace' => '192.168.1.0/30',
            'infoEnlace' => 'Enlace fibra óptica a Contabilidad',
            'distEnlace' => 450,
            'switchA' => $switch1->idEquipo,
            'puertoA' => 'Gi1/0/1',
            'dirIPA' => '192.168.1.1',
            'switchB' => $switch2->idEquipo,
            'puertoB' => 'Gi1/0/24',
            'dirIPB' => '192.168.1.2',
        ]);

        // Crear elementos del enlace (simulando trayecto)
        $elementos = [
            [
                'infraestructura' => 'CUARTO',
                'tipoElemento' => 'ODF',
                'direccion' => 'Sala de comunicaciones Edificio Principal',
                'latitud' => 4.6099,
                'longitud' => -74.0815,
                'orden_secuencia' => 1,
            ],
            [
                'infraestructura' => 'POSTE',
                'tipoElemento' => 'EMPALME',
                'direccion' => 'Carrera 5 con Calle 11',
                'latitud' => 4.6107,
                'longitud' => -74.0810,
                'cableEntrada' => 'FO-144-G652D',
                'abcisaEntrada' => 12,
                'bufferEntrada' => 'AZUL',
                'hiloEntrada' => 1,
                'cableSalida' => 'FO-144-G652D',
                'abcisaSalida' => 12,
                'bufferSalida' => 'AZUL',
                'hiloSalida' => 1,
                'orden_secuencia' => 2,
            ],
            [
                'infraestructura' => 'POSTE',
                'tipoElemento' => 'RESERVA',
                'direccion' => 'Carrera 5 con Calle 12',
                'latitud' => 4.6115,
                'longitud' => -74.0805,
                'cantidadCable' => 20,
                'orden_secuencia' => 3,
            ],
            [
                'infraestructura' => 'RECAMARA',
                'tipoElemento' => 'CAJA_OB',
                'direccion' => 'Frente edificio Contabilidad',
                'latitud' => 4.6123,
                'longitud' => -74.0800,
                'cableEntrada' => 'FO-144-G652D',
                'abcisaEntrada' => 12,
                'bufferEntrada' => 'AZUL',
                'hiloEntrada' => 1,
                'orden_secuencia' => 4,
            ],
            [
                'infraestructura' => 'CUARTO',
                'tipoElemento' => 'ODF',
                'direccion' => 'Sala de comunicaciones Anexo Contabilidad',
                'latitud' => 4.6125,
                'longitud' => -74.0798,
                'cableEntrada' => 'FO-144-G652D',
                'abcisaEntrada' => 12,
                'bufferEntrada' => 'AZUL',
                'hiloEntrada' => 1,
                'orden_secuencia' => 5,
            ],
        ];

        foreach ($elementos as $elem) {
            ElementoEnlace::create([
                'idEnlace' => $enlace->idEnlace,
                'infraestructura' => $elem['infraestructura'],
                'tipoElemento' => $elem['tipoElemento'],
                'direccion' => $elem['direccion'] ?? null,
                'puntoReferencia' => null,
                'latitud' => $elem['latitud'],
                'longitud' => $elem['longitud'],
                'cableEntrada' => $elem['cableEntrada'] ?? null,
                'abcisaEntrada' => $elem['abcisaEntrada'] ?? null,
                'bufferEntrada' => $elem['bufferEntrada'] ?? null,
                'hiloEntrada' => $elem['hiloEntrada'] ?? null,
                'cableSalida' => $elem['cableSalida'] ?? null,
                'abcisaSalida' => $elem['abcisaSalida'] ?? null,
                'bufferSalida' => $elem['bufferSalida'] ?? null,
                'hiloSalida' => $elem['hiloSalida'] ?? null,
                'puertoSW' => null,
                'cantidadCable' => $elem['cantidadCable'] ?? null,
                'orden_secuencia' => $elem['orden_secuencia'],
                'eliminado' => 0,
            ]);
        }
    }
}
