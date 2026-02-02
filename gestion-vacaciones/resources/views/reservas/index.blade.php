<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Reservas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($reservas->count() > 0)
                <div class="space-y-4">
                    @foreach($reservas as $reserva)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 flex flex-col md:flex-row gap-4">
                                <!-- Imagen -->
                                @if($reserva->vacacion->fotos->count() > 0)
                                    <img src="{{ asset('storage/' . $reserva->vacacion->fotos->first()->ruta) }}" 
                                         alt="{{ $reserva->vacacion->titulo }}"
                                         class="w-full md:w-48 h-32 object-cover rounded">
                                @else
                                    <div class="w-full md:w-48 h-32 bg-gray-200 rounded flex items-center justify-center">
                                        <span class="text-gray-400 text-sm">Sin imagen</span>
                                    </div>
                                @endif

                                <!-- Información -->
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                        {{ $reserva->vacacion->titulo }}
                                    </h3>
                                    <div class="flex flex-wrap gap-2 mb-2">
                                        <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">
                                            {{ $reserva->vacacion->tipo->nombre }}
                                        </span>
                                        <span class="text-gray-600 text-sm">
                                            {{ $reserva->vacacion->pais }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 mb-2">
                                        Reservado el {{ $reserva->created_at->format('d/m/Y') }}
                                    </p>
                                    <p class="text-lg font-bold text-indigo-600">
                                        €{{ number_format($reserva->vacacion->precio_por_persona, 2) }} /persona
                                    </p>
                                </div>

                                <!-- Acciones -->
                                <div class="flex flex-col gap-2 justify-center">
                                    <a href="{{ route('vacaciones.show', $reserva->vacacion) }}" 
                                       class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-center text-sm">
                                        Ver Detalles
                                    </a>
                                    <x-delete-confirmation-modal 
                                        id="delete-reserva-{{ $reserva->id }}"
                                        title="¿Cancelar esta reserva?"
                                        message="Se cancelará tu reserva de '{{ $reserva->vacacion->titulo }}'. Esta acción no se puede deshacer."
                                        confirmText="Sí, cancelar"
                                        cancelText="No, mantener"
                                        :action="route('reservas.destroy', $reserva)"
                                    >
                                        <x-slot name="trigger">
                                            <button 
                                                type="button"
                                                x-on:click="$dispatch('open-delete-modal', 'delete-reserva-{{ $reserva->id }}')"
                                                class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm transition-colors"
                                            >
                                                Cancelar Reserva
                                            </button>
                                        </x-slot>
                                    </x-delete-confirmation-modal>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="mt-6">
                    {{ $reservas->links() }}
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-500 text-lg mb-4">No tienes reservas aún.</p>
                    <a href="{{ route('vacaciones.index') }}" 
                       class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 inline-block">
                        Explorar Paquetes
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>