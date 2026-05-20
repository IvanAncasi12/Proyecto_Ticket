<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CategoriaTicket;
use App\Models\Area;

class CategoriaTicketSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Mantenimiento / Soporte técnico',
                'descripcion' => 'Problemas con computadoras, impresoras, equipos tecnológicos o mantenimiento técnico.',
                'area' => 'Mantenimiento / Soporte técnico',
            ],
            [
                'nombre' => 'Proyectos y desarrollo de software',
                'descripcion' => 'Solicitudes de sistemas, desarrollo de software, mejoras o soporte de aplicaciones.',
                'area' => 'Proyectos y desarrollo de software',
            ],
            [
                'nombre' => 'Redes e infraestructura',
                'descripcion' => 'Problemas de internet, red, cableado, servidores o infraestructura tecnológica.',
                'area' => 'Redes e infraestructura',
            ],
            [
                'nombre' => 'Soporte y problemas de acceso',
                'descripcion' => 'Problemas con cuentas, contraseñas, accesos a plataformas o correo institucional.',
                'area' => 'Soporte y problemas de acceso',
            ],
            [
                'nombre' => 'CPD / Datacenter',
                'descripcion' => 'Problemas relacionados con servidores, datacenter, servicios críticos o infraestructura central.',
                'area' => 'CPD / Datacenter',
            ],
            [
                'nombre' => 'DBA',
                'descripcion' => 'Problemas relacionados con bases de datos, consultas, respaldos o administración de datos.',
                'area' => 'DBA',
            ],
        ];

        foreach ($categorias as $categoria) {
            $area = Area::where('nombre', $categoria['area'])->first();

            CategoriaTicket::updateOrCreate(
                ['nombre' => $categoria['nombre']],
                [
                    'descripcion' => $categoria['descripcion'],
                    'area_id' => $area ? $area->id : null,
                ]
            );
        }
    }
}