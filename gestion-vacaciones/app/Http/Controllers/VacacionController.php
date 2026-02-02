<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Tipo;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View; 
use Illuminate\Http\RedirectResponse;

class VacacionController extends Controller
{
    public function index(Request $request) : View
    {
        try {
            $query = Vacacion::with(['tipo', 'fotos']);

            if ($request->filled('pais')) {
                $query->where('pais', 'LIKE', "%{$request->pais}%");
            }

            if ($request->filled('tipo')) {
                $query->where('idtipo', $request->tipo);
            }

            if ($request->filled('precio_min')) {
                $query->where('precio_por_persona', '>=', $request->precio_min);
            }

            if ($request->filled('precio_max')) {
                $query->where('precio_por_persona', '<=', $request->precio_max);
            }

            $ordenamiento = $request->get('orden', 'created_at');
            $direccion = $request->get('direccion', 'desc');
            $query->orderBy($ordenamiento, $direccion);
            $vacaciones = $query->paginate(3)->appends($request->all());

            $tipos = Tipo::all();

            return view('vacaciones.index', compact('vacaciones', 'tipos'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar las vacaciones: ' . $e->getMessage());
        }
    }

    public function show(Vacacion $vacacion) : View
    {
        try {
            $vacacion->load(['tipo', 'fotos', 'comentarios.user']);
            
            $yaReservado = false;
            if (auth()->check()) {
                $yaReservado = $vacacion->reservas()
                    ->where('iduser', auth()->id())
                    ->exists();
            }

            return view('vacaciones.show', compact('vacacion', 'yaReservado'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar los detalles: ' . $e->getMessage());
        }
    }

    public function create() : View
    {
        $tipos = Tipo::all();
        return view('vacaciones.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'precio_por_persona' => 'required|numeric|min:0',
            'idtipo' => 'required|exists:tipos,id',
            'pais' => 'required|string|max:100',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'precio_por_persona.required' => 'El precio es obligatorio.',
            'precio_por_persona.numeric' => 'El precio debe ser un número.',
            'idtipo.exists' => 'El tipo seleccionado no es válido.',
            'fotos.*.image' => 'Todos los archivos deben ser imágenes.',
            'fotos.*.max' => 'Las imágenes no pueden superar los 2MB.',
        ]);
        
        try {
            $vacacion = Vacacion::create($validated);

            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $foto) {
                    $ruta = $foto->store('vacaciones', 'public');
                    Foto::create([
                        'idvacacion' => $vacacion->id,
                        'ruta' => $ruta,
                    ]);
                }
            }

            return redirect()->route('vacaciones.show', $vacacion)
                ->with('success', 'Paquete vacacional creado exitosamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear el paquete: ' . $e->getMessage());
        }
    }

    public function edit(Vacacion $vacacion) : View
    {
        $tipos = Tipo::all();
        $vacacion->load('fotos');
        return view('vacaciones.edit', compact('vacacion', 'tipos'));
    }

    public function update(Request $request, Vacacion $vacacion)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'precio_por_persona' => 'required|numeric|min:0',
            'idtipo' => 'required|exists:tipos,id',
            'pais' => 'required|string|max:100',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'eliminar_fotos' => 'nullable|array',
            'eliminar_fotos.*' => 'exists:fotos,id',
        ]);

        try {
            $vacacion->update($validated);

            if ($request->has('eliminar_fotos')) {
                $fotosEliminar = Foto::whereIn('id', $request->eliminar_fotos)
                    ->where('idvacacion', $vacacion->id)
                    ->get();

                foreach ($fotosEliminar as $foto) {
                    Storage::disk('public')->delete($foto->ruta);
                    $foto->delete();
                }
            }

            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $foto) {
                    $ruta = $foto->store('vacaciones', 'public');
                    Foto::create([
                        'idvacacion' => $vacacion->id,
                        'ruta' => $ruta,
                    ]);
                }
            }

            return redirect()->route('vacaciones.show', $vacacion)
                ->with('success', 'Paquete actualizado exitosamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar el paquete: ' . $e->getMessage());
        }
    }

    public function destroy(Vacacion $vacacion) 
    {
        try {
            foreach ($vacacion->fotos as $foto) {
                Storage::disk('public')->delete($foto->ruta);
            }

            $vacacion->delete();

            return redirect()->route('vacaciones.index')
                ->with('success', 'Paquete eliminado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar el paquete: ' . $e->getMessage());
        }
    }
}