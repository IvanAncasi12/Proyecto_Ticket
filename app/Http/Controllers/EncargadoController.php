<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Ticket;
use App\Models\Notificacion;

class EncargadoController extends Controller
{
    public function dashboard()
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        if (!in_array('encargado', session('roles', []))) {
            return redirect()->route('dashboard');
        }

        $usuario = Usuario::with('areas')->find(session('usuario_id'));

        $areaIds = $usuario->areas->pluck('id')->toArray();

        $tickets = Ticket::with(['persona', 'categoria.area'])
            ->where('archivado', false)
            ->whereHas('categoria', function ($query) use ($areaIds) {
                $query->whereIn('area_id', $areaIds);
            })
            ->latest()
            ->get();

        $notificaciones = Notificacion::with(['ticket.persona', 'ticket.categoria.area'])
            ->where('usuario_id', session('usuario_id'))
            ->where('leido', false)
            ->latest()
            ->get();

        $notificacionesNoLeidas = $notificaciones->count();

        return view('encargado.dashboard', compact(
            'usuario',
            'tickets',
            'notificaciones',
            'notificacionesNoLeidas'
        ));
    }
    public function verTicket($id)
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        if (!in_array('encargado', session('roles', []))) {
            return redirect()->route('dashboard');
        }

        $usuario = Usuario::with('areas')->find(session('usuario_id'));
        $areaIds = $usuario->areas->pluck('id')->toArray();

        $ticket = Ticket::with(['persona', 'categoria.area'])
            ->where('id', $id)
            ->whereHas('categoria', function ($query) use ($areaIds) {
                $query->whereIn('area_id', $areaIds);
            })
            ->firstOrFail();

        Notificacion::where('usuario_id', session('usuario_id'))
            ->where('ticket_id', $ticket->id)
            ->update([
                'leido' => true,
            ]);
            
        return view('encargado.ticket-detalle', compact('ticket'));
    }

    public function actualizarEstado(Request $request, $id)
        {
            if (!session()->has('usuario_id')) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sesión expirada. Vuelve a iniciar sesión.'
                    ], 401);
                }

                return redirect()->route('login');
            }

            if (!in_array('encargado', session('roles', []))) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No tienes permiso para actualizar este ticket.'
                    ], 403);
                }

                return redirect()->route('dashboard');
            }

            $request->validate([
                'estado' => 'required|in:en_proceso,arreglado,terminado',
            ]);

            $usuario = Usuario::with('areas')->find(session('usuario_id'));
            $areaIds = $usuario->areas->pluck('id')->toArray();

            $ticket = Ticket::where('id', $id)
                ->whereHas('categoria', function ($query) use ($areaIds) {
                    $query->whereIn('area_id', $areaIds);
                })
                ->firstOrFail();

            $ticket->update([
                'estado' => $request->estado,
            ]);

            $estadoTexto = match ($ticket->estado) {
                'en_proceso' => 'En proceso',
                'arreglado' => 'Arreglado',
                'terminado' => 'Terminado',
                default => $ticket->estado,
            };

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Estado del ticket actualizado correctamente.',
                    'estado' => $ticket->estado,
                    'estado_texto' => $estadoTexto,
                    'ticket_id' => $ticket->id,
                ]);
            }

            return redirect()
                ->route('encargado.ticket.detalle', $ticket->id)
                ->with('success', 'Estado del ticket actualizado correctamente.');
        }
    public function marcarNotificacionLeida(Request $request, $id)
        {
            if (!session()->has('usuario_id')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión expirada.'
                ], 401);
            }

            $notificacion = Notificacion::where('id', $id)
                ->where('usuario_id', session('usuario_id'))
                ->firstOrFail();

            $notificacion->update([
                'leido' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notificación marcada como leída.',
                'notificacion_id' => $notificacion->id,
            ]);
        }
    public function archivarTicket(Request $request, $id)
        {
            if (!session()->has('usuario_id')) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sesión expirada.'
                    ], 401);
                }

                return redirect()->route('login');
            }

            if (!in_array('encargado', session('roles', []))) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No tienes permiso para archivar este ticket.'
                    ], 403);
                }

                return redirect()->route('dashboard');
            }

            $usuario = Usuario::with('areas')->find(session('usuario_id'));
            $areaIds = $usuario->areas->pluck('id')->toArray();

            $ticket = Ticket::where('id', $id)
                ->whereHas('categoria', function ($query) use ($areaIds) {
                    $query->whereIn('area_id', $areaIds);
                })
                ->firstOrFail();

            if ($ticket->estado !== 'terminado') {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Solo se pueden archivar tickets terminados.'
                    ], 422);
                }

                return redirect()
                    ->route('encargado.dashboard')
                    ->with('error', 'Solo se pueden archivar tickets terminados.');
            }

            $ticket->update([
                'archivado' => true,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ticket archivado correctamente.',
                    'ticket_id' => $ticket->id,
                ]);
            }

            return redirect()
                ->route('encargado.dashboard')
                ->with('success', 'Ticket archivado correctamente.');
        }
}