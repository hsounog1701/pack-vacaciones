<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Vacacion;
use Illuminate\Http\Request;
use Illuminate\View\View; 
use Illuminate\Http\RedirectResponse;

class ReservaController extends Controller
{
    public function store(Request $request, Vacacion $vacacion)
    {
        try {
            $existeReserva = Reserva::where('iduser', auth()->id())
                ->where('idvacacion', $vacacion->id)
                ->exists();

            if ($existeReserva) {
                return back()->with('warning', 'Ya has reservado este paquete.');
            }

            Reserva::create([
                'iduser' => auth()->id(),
                'idvacacion' => $vacacion->id,
            ]);

            return back()->with('success', '¡Reserva realizada exitosamente!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al realizar la reserva: ' . $e->getMessage());
        }
    }

    public function index()
    {
        try {
            $reservas = Reserva::with(['vacacion.fotos', 'vacacion.tipo'])
                ->where('iduser', auth()->id())
                ->orderBy('created_at', 'desc')
                ->paginate(5);

            return view('reservas.index', compact('reservas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar las reservas: ' . $e->getMessage());
        }
    }

    public function destroy(Reserva $reserva)
    {
        try {
            if ($reserva->iduser !== auth()->id()) {
                abort(403, 'No puedes cancelar esta reserva.');
            }
            $reserva->delete();

            return back()->with('success', 'Reserva cancelada exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cancelar la reserva: ' . $e->getMessage());
        }
    }
}