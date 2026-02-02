<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Vacacion;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\View\View; 
use Illuminate\Http\RedirectResponse;

class ComentarioController extends Controller
{
    public function store(Request $request, Vacacion $vacacion)
    {
        $tieneReserva = Reserva::where('iduser', auth()->id())
            ->where('idvacacion', $vacacion->id)
            ->exists();

        if (!$tieneReserva) {
            return back()->with('error', 'Debes reservar este paquete antes de poder comentar.');
        }

        $validated = $request->validate([
            'texto' => 'required|string|min:3|max:1000',
        ], [
            'texto.required' => 'El comentario no puede estar vacío.',
            'texto.min' => 'El comentario debe tener al menos 3 caracteres.',
            'texto.max' => 'El comentario no puede superar los 1000 caracteres.',
        ]);

        try {
            Comentario::create([
                'iduser' => auth()->id(),
                'idvacacion' => $vacacion->id,
                'texto' => $validated['texto'],
            ]);

            return back()->with('success', 'Comentario publicado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al publicar el comentario: ' . $e->getMessage());
        }
    }

    public function destroy(Comentario $comentario)
    {
        try {
            $user = auth()->user();
            
            // Verificar permisos
            if ($comentario->iduser !== $user->id && $user->rol !== 'admin') {
                abort(403, 'No puedes eliminar este comentario.');
            }

            $comentario->delete();

            return back()->with('success', 'Comentario eliminado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar el comentario: ' . $e->getMessage());
        }
    }
}