<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Usuario;
use App\Models\Area;
use App\Models\CategoriaTicket;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        if (!in_array('administrador', session('roles', []))) {
            return redirect()->route('dashboard');
        }

        $totalTickets = Ticket::count();
        $ticketsProceso = Ticket::where('estado', 'en_proceso')->count();
        $ticketsArreglados = Ticket::where('estado', 'arreglado')->count();
        $ticketsTerminados = Ticket::where('estado', 'terminado')->count();

        $totalUsuarios = Usuario::count();
        $totalAreas = Area::count();
        $totalCategorias = CategoriaTicket::count();

        $areas = Area::all();

        $ticketsQuery = Ticket::with(['persona', 'categoria.area'])
            ->where('archivado', false)
            ->latest();

        if ($request->filled('estado')) {
            $ticketsQuery->where('estado', $request->estado);
        }

        if ($request->filled('area_id')) {
            $ticketsQuery->whereHas('categoria', function ($query) use ($request) {
                $query->where('area_id', $request->area_id);
            });
        }
        if ($request->filled('buscar')) {
                $buscar = $request->buscar;

                $ticketsQuery->where(function ($query) use ($buscar) {
                    $query->where('numero_ticket', 'like', '%' . $buscar . '%')
                        ->orWhereHas('persona', function ($q) use ($buscar) {
                            $q->where('ci', 'like', '%' . $buscar . '%')
                                ->orWhere('correo_institucional', 'like', '%' . $buscar . '%')
                                ->orWhere('nombres', 'like', '%' . $buscar . '%')
                                ->orWhere('apellidos', 'like', '%' . $buscar . '%');
                        });
                });
            }

        $tickets = $ticketsQuery->get();

        return view('admin.dashboard', compact(
            'totalTickets',
            'ticketsProceso',
            'ticketsArreglados',
            'ticketsTerminados',
            'totalUsuarios',
            'totalAreas',
            'totalCategorias',
            'tickets',
            'areas'
        ));
    }
    public function verTicket($id)
        {
            if (!session()->has('usuario_id')) {
                return redirect()->route('login');
            }

            if (!in_array('administrador', session('roles', []))) {
                return redirect()->route('dashboard');
            }

            $ticket = Ticket::with(['persona', 'categoria.area'])
                ->findOrFail($id);

            return view('admin.ticket-detalle', compact('ticket'));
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

            if (!in_array('administrador', session('roles', []))) {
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

            $ticket = Ticket::findOrFail($id);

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
                ->route('admin.ticket.detalle', $ticket->id)
                ->with('success', 'Estado del ticket actualizado correctamente.');
        }
    public function archivarTicket(Request $request, $id)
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

            if (!in_array('administrador', session('roles', []))) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No tienes permiso para archivar tickets.'
                    ], 403);
                }

                return redirect()->route('dashboard');
            }

            $ticket = Ticket::findOrFail($id);

            if ($ticket->estado !== 'terminado') {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Solo se pueden archivar tickets terminados.'
                    ], 422);
                }

                return redirect()
                    ->route('admin.dashboard')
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
                ->route('admin.dashboard')
                ->with('success', 'Ticket archivado correctamente.');
        }
}