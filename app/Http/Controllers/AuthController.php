<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Ticket;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required',
            'password' => 'required',
        ]);

        $usuario = Usuario::with(['persona', 'roles'])
            ->where('usuario', $request->usuario)
            ->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return back()
                ->withErrors([
                    'login' => 'Usuario o contraseña incorrectos.',
                ])
                ->withInput();
        }

        $roles = $usuario->roles->pluck('nombre')->toArray();

        session([
            'usuario_id' => $usuario->id,
            'persona_id' => $usuario->persona->id,
            'nombre_completo' => $usuario->persona->nombres . ' ' . $usuario->persona->apellidos,
            'roles' => $roles,
        ]);

        $esAdministrador = in_array('administrador', $roles);
        $esEncargado = in_array('encargado', $roles);
        $esUsuarioNormal = !$esAdministrador && !$esEncargado;

        if ($esUsuarioNormal && (int) $usuario->debe_cambiar_password === 1) {
            return redirect()->route('password.cambiar');
        }

        if ($esAdministrador) {
            return redirect()->route('admin.dashboard');
        }

        if ($esEncargado) {
            return redirect()->route('encargado.dashboard');
        }

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        $usuario = Usuario::with('roles')->find(session('usuario_id'));

        if (!$usuario) {
            session()->flush();
            return redirect()->route('login');
        }

        $roles = session('roles', []);

        $esAdministrador = in_array('administrador', $roles);
        $esEncargado = in_array('encargado', $roles);
        $esUsuarioNormal = !$esAdministrador && !$esEncargado;

        if ($esUsuarioNormal && (int) $usuario->debe_cambiar_password === 1) {
            return redirect()->route('password.cambiar');
        }

        $misTickets = Ticket::with(['categoria.area'])
            ->where('persona_id', session('persona_id'))
            ->latest()
            ->get();

        return view('dashboard', compact('misTickets'));
    }

    public function mostrarCambiarPassword()
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        $usuario = Usuario::with('roles')->find(session('usuario_id'));

        if (!$usuario) {
            session()->flush();
            return redirect()->route('login');
        }

        $roles = session('roles', []);

        $esAdministrador = in_array('administrador', $roles);
        $esEncargado = in_array('encargado', $roles);
        $esUsuarioNormal = !$esAdministrador && !$esEncargado;

        if (!$esUsuarioNormal) {
            if ($esAdministrador) {
                return redirect()->route('admin.dashboard');
            }

            if ($esEncargado) {
                return redirect()->route('encargado.dashboard');
            }

            return redirect()->route('dashboard');
        }

        if ((int) $usuario->debe_cambiar_password !== 1) {
            return redirect()->route('dashboard');
        }

        return view('auth.cambiar-password');
    }

    public function guardarCambiarPassword(Request $request)
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'password_actual' => 'required',
            'password_nueva' => 'required|min:6|confirmed',
        ], [
            'password_actual.required' => 'La contraseña actual es obligatoria.',
            'password_nueva.required' => 'La nueva contraseña es obligatoria.',
            'password_nueva.min' => 'La nueva contraseña debe tener mínimo 6 caracteres.',
            'password_nueva.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $usuario = Usuario::find(session('usuario_id'));

        if (!$usuario) {
            session()->flush();
            return redirect()->route('login');
        }

        if (!Hash::check($request->password_actual, $usuario->password)) {
            return back()
                ->withErrors([
                    'password_actual' => 'La contraseña actual no es correcta.',
                ])
                ->withInput();
        }

        if (Hash::check($request->password_nueva, $usuario->password)) {
            return back()
                ->withErrors([
                    'password_nueva' => 'La nueva contraseña no puede ser igual a la contraseña actual.',
                ])
                ->withInput();
        }

        $usuario->update([
            'password' => Hash::make($request->password_nueva),
            'debe_cambiar_password' => false,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Contraseña actualizada correctamente.');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }
}