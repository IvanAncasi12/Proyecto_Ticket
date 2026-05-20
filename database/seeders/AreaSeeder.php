<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'nombre' => 'Mantenimiento / Soporte técnico',
                'descripcion' => 'Área encargada del soporte técnico y mantenimiento de equipos.',
            ],
            [
                'nombre' => 'Proyectos y desarrollo de software',
                'descripcion' => 'Área encargada del desarrollo, mantenimiento y soporte de sistemas.',
            ],
            [
                'nombre' => 'Redes e infraestructura',
                'descripcion' => 'Área encargada de redes, conectividad e infraestructura tecnológica.',
            ],
            [
                'nombre' => 'Soporte y problemas de acceso',
                'descripcion' => 'Área encargada de cuentas, accesos, contraseñas y plataformas.',
            ],
            [
                'nombre' => 'CPD / Datacenter',
                'descripcion' => 'Área encargada del centro de datos, servidores y servicios críticos.',
            ],
            [
                'nombre' => 'DBA',
                'descripcion' => 'Área encargada de administración y soporte de bases de datos.',
            ],
            [
                'nombre' => 'Administración',
                'descripcion' => 'Área encargada de la administración general del sistema.',
            ],
        ];

        foreach ($areas as $area) {
            Area::firstOrCreate(
                ['nombre' => $area['nombre']],
                ['descripcion' => $area['descripcion']]
            );
        }
    }
}