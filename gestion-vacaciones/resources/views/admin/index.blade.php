<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Gestión de Usuarios</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nombre
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Email
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Rol
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Registro
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($users as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $user->id }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $user->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $user->email }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form method="POST" action="{{ route('admin.users.update-role', $user) }}" 
                                                  class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <select name="rol" 
                                                        class="rounded-md border-gray-300 text-sm"
                                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                                        onchange="this.form.submit()">
                                                    <option value="user" {{ $user->rol === 'user' ? 'selected' : '' }}>
                                                        User
                                                    </option>
                                                    <option value="advanced" {{ $user->rol === 'advanced' ? 'selected' : '' }}>
                                                        Advanced
                                                    </option>
                                                    <option value="admin" {{ $user->rol === 'admin' ? 'selected' : '' }}>
                                                        Admin
                                                    </option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($user->id !== auth()->id())
                                                <x-delete-confirmation-modal 
                                                    id="delete-user-{{ $user->id }}"
                                                    title="¿Eliminar usuario?"
                                                    message="El usuario '{{ $user->name }}' ({{ $user->email }}) será eliminado permanentemente junto con todos sus datos."
                                                    confirmText="Eliminar usuario"
                                                    :action="route('admin.users.destroy', $user)"
                                                >
                                                    <x-slot name="trigger">
                                                        <button 
                                                            type="button"
                                                            x-on:click="$dispatch('open-delete-modal', 'delete-user-{{ $user->id }}')"
                                                            class="text-red-600 hover:text-red-900 transition-colors"
                                                        >
                                                            Eliminar
                                                        </button>
                                                    </x-slot>
                                                </x-delete-confirmation-modal>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>