<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View; 
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    /**
     * Panel de administración
     */
    public function index()
    {
        try {
            $users = User::orderBy('created_at', 'desc')->paginate(20);
            return view('admin.index', compact('users'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar usuarios: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar rol de usuario
     */
    public function updateRole(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes cambiar tu propio rol.');
        }

        $validated = $request->validate([
            'rol' => ['required', Rule::in(['admin', 'advanced', 'user'])],
        ]);

        try {
            $user->update(['rol' => $validated['rol']]);

            return back()->with('success', "Rol actualizado a '{$validated['rol']}' exitosamente.");
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar el rol: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar usuario
     */
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        try {
            $user->delete();

            return back()->with('success', 'Usuario eliminado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }
}