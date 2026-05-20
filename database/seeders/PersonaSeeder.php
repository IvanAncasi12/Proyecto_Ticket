<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class PersonaSeeder extends Seeder
{
    public function run(): void
    {
        $personas = [
            [
                'ci' => '1234567',
                'nombres' => 'Juan Carlos',
                'apellidos' => 'Mamani Flores',
                'cargo' => 'Estudiante',
                'correo_institucional' => 'juan.mamani@utic.edu.bo',
                'carrera_unidad' => 'Ingeniería de Sistemas',
                'celular' => '76543210',
            ],
            [
                'ci' => '7654321',
                'nombres' => 'Maria Elena',
                'apellidos' => 'Quispe Rojas',
                'cargo' => 'Docente',
                'correo_institucional' => 'maria.quispe@utic.edu.bo',
                'carrera_unidad' => 'Administración',
                'celular' => '71234567',
            ],
        ];

        foreach ($personas as $data) {
            $persona = Persona::create($data);

            // Usuario generado desde nombre y apellido
            $primerNombre = strtolower(explode(' ', $persona->nombres)[0]);
            $primerApellido = strtolower(explode(' ', $persona->apellidos)[0]);

            $usuarioGenerado = $primerNombre . '.' . $primerApellido;

            // Contraseña generada desde el CI
            $passwordGenerada = $persona->ci;

            Usuario::create([
                'persona_id' => $persona->id,
                'usuario' => $usuarioGenerado,
                'password' => Hash::make($passwordGenerada),
            ]);
        }
    }
}