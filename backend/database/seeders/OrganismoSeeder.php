<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organismo;

class OrganismoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organismos = [
            ['nombre' => 'Contabilidad', 'descripcion' => 'Departamento de Contabilidad Municipal'],
            ['nombre' => 'Recursos Humanos', 'descripcion' => 'Departamento de Recursos Humanos'],
            ['nombre' => 'Secretaría General', 'descripcion' => 'Secretaría General del Municipio'],
            ['nombre' => 'Hacienda', 'descripcion' => 'Departamento de Hacienda'],
            ['nombre' => 'Planeación', 'descripcion' => 'Departamento de Planeación Municipal'],
            ['nombre' => 'Educación', 'descripcion' => 'Secretaría de Educación'],
            ['nombre' => 'Salud', 'descripcion' => 'Secretaría de Salud'],
            ['nombre' => 'Infraestructura', 'descripcion' => 'Secretaría de Infraestructura'],
        ];

        foreach ($organismos as $organismo) {
            Organismo::create($organismo);
        }
    }
}
