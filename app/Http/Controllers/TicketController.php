<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Ticket;
use App\Models\CategoriaTicket;
use App\Models\Notificacion;
use App\Models\Usuario;
use App\Services\CentrifugoService;

class TicketController extends Controller
{
    public function crear()
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        $persona = Persona::find(session('persona_id'));
        $categorias = CategoriaTicket::all();

        return view('tickets.crear', compact('persona', 'categorias'));
    }

    public function guardar(Request $request)
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'categoria_ticket_id' => 'required|exists:categorias_ticket,id',
            'descripcion' => 'required|min:10',
        ]);

        $ultimoTicket = Ticket::latest('id')->first();

        $numero = $ultimoTicket ? $ultimoTicket->id + 1 : 1;

        $numeroTicket = 'TIC-' . date('Y') . '-' . str_pad($numero, 4, '0', STR_PAD_LEFT);

        $ticket = Ticket::create([
            'numero_ticket' => $numeroTicket,
            'persona_id' => session('persona_id'),
            'categoria_ticket_id' => $request->categoria_ticket_id,
            'descripcion' => $request->descripcion,
            'estado' => 'en_proceso',
        ]);
        
        $categoria = CategoriaTicket::with('area.encargados')
            ->find($request->categoria_ticket_id);

        if ($categoria && $categoria->area) {
            $centrifugo = new CentrifugoService();

            foreach ($categoria->area->encargados as $encargado) {
                $notificacion = Notificacion::create([
                    'usuario_id' => $encargado->id,
                    'ticket_id' => $ticket->id,
                    'titulo' => 'Nuevo ticket recibido',
                    'mensaje' => 'Se creó el ticket ' . $ticket->numero_ticket . ' para el área ' . $categoria->area->nombre,
                    'leido' => false,
                ]);

                $centrifugo->publicar('notificaciones_' . $encargado->id, [
                    'notificacion_id' => $notificacion->id,
                    'ticket_id' => $ticket->id,
                    'numero_ticket' => $ticket->numero_ticket,
                    'titulo' => $notificacion->titulo,
                    'mensaje' => $notificacion->mensaje,
                    'area' => $categoria->area->nombre,
                    'categoria' => $categoria->nombre,
                ]);
            }
        }
        return redirect()
            ->route('tickets.crear')
            ->with('success', 'Ticket creado correctamente. Tu número de ticket es: ' . $ticket->numero_ticket);
    }
    public function verificar()
        {
            return view('tickets.verificar');
        }

        public function buscarEstado(Request $request)
        {
            $request->validate([
                'identificador' => 'required',
                'numero_ticket' => 'required',
            ]);

            $ticket = Ticket::with(['persona', 'categoria'])
                ->where('numero_ticket', $request->numero_ticket)
                ->whereHas('persona', function ($query) use ($request) {
                    $query->where('ci', $request->identificador)
                        ->orWhere('correo_institucional', $request->identificador);
                })
                ->first();

            if (!$ticket) {
                return back()->withErrors([
                    'ticket' => 'No se encontró ningún ticket con esos datos.'
                ])->withInput();
            }

            return view('tickets.estado', compact('ticket'));
        }
}