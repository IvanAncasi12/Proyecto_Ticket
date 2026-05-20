<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Area;
use Illuminate\Support\Facades\Hash;

class UsuarioEspecialSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMINISTRADOR
        |--------------------------------------------------------------------------
        */
        $personaAdmin = Persona::firstOrCreate(
            ['ci' => '9000001'],
            [
                'nombres' => 'Administrador',
                'apellidos' => 'Sistema',
                'cargo' => 'Administrador',
                'correo_institucional' => 'admin@utic.edu.bo',
                'carrera_unidad' => 'Administración',
                'celular' => '70000001',
            ]
        );

        $admin = Usuario::firstOrCreate(
            ['usuario' => 'admin.sistema'],
            [
                'persona_id' => $personaAdmin->id,
                'password' => Hash::make('9000001'),
            ]
        );

        $rolAdmin = Rol::where('nombre', 'administrador')->first();

        if ($rolAdmin) {
            $admin->roles()->syncWithoutDetaching([$rolAdmin->id]);
        }

        /*
        |--------------------------------------------------------------------------
        | ENCARGADO REDES
        |--------------------------------------------------------------------------
        */
        $this->crearEncargado(
            ci: '9000002',
            nombres: 'Encargado',
            apellidos: 'Redes',
            usuario: 'encargado.redes',
            password: '9000002',
            correo: 'redes@utic.edu.bo',
            areaNombre: 'Redes e infraestructura'
        );

        /*
        |--------------------------------------------------------------------------
        | ENCARGADO CPD / DATACENTER
        |--------------------------------------------------------------------------
        */
        $this->crearEncargado(
            ci: '9000003',
            nombres: 'Encargado',
            apellidos: 'CPD',
            usuario: 'encargado.cpd',
            password: '9000003',
            correo: 'cpd@utic.edu.bo',
            areaNombre: 'CPD / Datacenter'
        );

        /*
        |--------------------------------------------------------------------------
        | ENCARGADO DBA
        |--------------------------------------------------------------------------
        */
        $this->crearEncargado(
            ci: '9000004',
            nombres: 'Encargado',
            apellidos: 'DBA',
            usuario: 'encargado.dba',
            password: '9000004',
            correo: 'dba@utic.edu.bo',
            areaNombre: 'DBA'
        );

        /*
        |--------------------------------------------------------------------------
        | ENCARGADO SOPORTE
        |--------------------------------------------------------------------------
        */
        $this->crearEncargado(
            ci: '9000005',
            nombres: 'Encargado',
            apellidos: 'Soporte',
            usuario: 'encargado.soporte',
            password: '9000005',
            correo: 'soporte@utic.edu.bo',
            areaNombre: 'Mantenimiento / Soporte técnico'
        );
    }

    private function crearEncargado(
        string $ci,
        string $nombres,
        string $apellidos,
        string $usuario,
        string $password,
        string $correo,
        string $areaNombre
    ): void {
        $persona = Persona::firstOrCreate(
            ['ci' => $ci],
            [
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'cargo' => 'Encargado de área',
                'correo_institucional' => $correo,
                'carrera_unidad' => $areaNombre,
                'celular' => '70000000',
            ]
        );

        $usuarioCreado = Usuario::firstOrCreate(
            ['usuario' => $usuario],
            [
                'persona_id' => $persona->id,
                'password' => Hash::make($password),
            ]
        );

        $rolEncargado = Rol::where('nombre', 'encargado')->first();

        if ($rolEncargado) {
            $usuarioCreado->roles()->syncWithoutDetaching([$rolEncargado->id]);
        }

        $area = Area::where('nombre', $areaNombre)->first();

        if ($area) {
            $usuarioCreado->areas()->syncWithoutDetaching([$area->id]);
        }
    }
}