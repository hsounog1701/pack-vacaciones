<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $vacacion->titulo }}
            </h2>
            @auth
                {{-- SIN usar canManagePackages() --}}
                @if(in_array(auth()->user()->rol, ['admin', 'advanced']))
                    <div class="flex gap-2">
                        <a href="{{ route('vacaciones.edit', $vacacion) }}" 
                           class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">
                            Editar
                        </a>
                        <x-delete-confirmation-modal 
                            id="delete-vacacion-{{ $vacacion->id }}"
                            title="¿Eliminar este paquete?"
                            message="Esta acción eliminará el paquete '{{ $vacacion->titulo }}' y todos sus datos asociados permanentemente."
                            confirmText="Sí, eliminar"
                            :action="route('vacaciones.destroy', $vacacion)"
                        >
                            <x-slot name="trigger">
                                <button 
                                    type="button"
                                    x-on:click="$dispatch('open-delete-modal', 'delete-vacacion-{{ $vacacion->id }}')"
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors"
                                >
                                    Eliminar
                                </button>
                            </x-slot>
                        </x-delete-confirmation-modal>
                    </div>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensajes de éxito/error -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Columna Principal -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Galería de Fotos -->
                    @if($vacacion->fotos->count() > 0)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <img src="{{ asset('storage/' . $vacacion->fotos->first()->ruta) }}" 
                                 alt="{{ $vacacion->titulo }}"
                                 class="w-full h-96 object-cover">
                            
                            @if($vacacion->fotos->count() > 1)
                                <div class="p-4 grid grid-cols-4 gap-2">
                                    @foreach($vacacion->fotos->skip(1) as $foto)
                                        <img src="{{ asset('storage/' . $foto->ruta) }}" 
                                             alt="{{ $vacacion->titulo }}"
                                             class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Descripción -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-xl font-semibold mb-4">Descripción</h3>
                        <p class="text-gray-700 whitespace-pre-line">{{ $vacacion->descripcion }}</p>
                    </div>

                    <!-- Comentarios -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-xl font-semibold mb-4">Comentarios</h3>

                        <!-- Formulario de comentario (solo usuarios autenticados QUE HAN RESERVADO) -->
                        @auth
                            @if($yaReservado)
                                <form method="POST" action="{{ route('comentarios.store', $vacacion) }}" class="mb-6">
                                    @csrf
                                    <textarea name="texto" rows="3" 
                                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="Escribe tu comentario..." required></textarea>
                                    @error('texto')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                    <button type="submit" class="mt-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                                        Publicar Comentario
                                    </button>
                                </form>
                            @else
                                <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <p class="text-yellow-800">
                                        <span class="font-semibold">Debes reservar este paquete</span> antes de poder dejar un comentario.
                                    </p>
                                </div>
                            @endif
                        @else
                            <p class="text-gray-500 mb-6">
                                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Inicia sesión</a> 
                                para dejar un comentario.
                            </p>
                        @endauth

                        <!-- Lista de comentarios -->
                        @if($vacacion->comentarios->count() > 0)
                            <div class="space-y-4">
                                @foreach($vacacion->comentarios as $comentario)
                                    <div class="border-l-4 border-indigo-500 pl-4 py-2">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $comentario->user->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $comentario->created_at->diffForHumans() }}</p>
                                            </div>
                                            @auth
                                                {{-- SIN usar isAdmin() --}}
                                                @if(auth()->id() === $comentario->iduser || auth()->user()->rol === 'admin')
                                                    <x-delete-confirmation-modal 
                                                        id="delete-comentario-{{ $comentario->id }}"
                                                        title="¿Eliminar comentario?"
                                                        message="El comentario de {{ $comentario->user->name }} será eliminado permanentemente."
                                                        confirmText="Eliminar"
                                                        :action="route('comentarios.destroy', $comentario)"
                                                    >
                                                        <x-slot name="trigger">
                                                            <button 
                                                                type="button"
                                                                x-on:click="$dispatch('open-delete-modal', 'delete-comentario-{{ $comentario->id }}')"
                                                                class="text-red-600 hover:text-red-800 text-sm transition-colors"
                                                            >
                                                                Eliminar
                                                            </button>
                                                        </x-slot>
                                                    </x-delete-confirmation-modal>
                                                @endif
                                            @endauth
                                        </div>
                                        <p class="text-gray-700 mt-2">{{ $comentario->texto }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">Aún no hay comentarios. ¡Sé el primero!</p>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Información del Paquete -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="mb-4">
                            <span class="text-3xl font-bold text-indigo-600">
                                €{{ number_format($vacacion->precio_por_persona, 2) }}
                            </span>
                            <span class="text-gray-600">/persona</span>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="flex items-center text-gray-700">
                                <span class="font-semibold mr-2">Tipo:</span>
                                <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-sm">
                                    {{ $vacacion->tipo->nombre }}
                                </span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <span class="font-semibold mr-2">País:</span>
                                <span>{{ $vacacion->pais }}</span>
                            </div>
                        </div>

                        @auth
                            @if($yaReservado)
                                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                    Ya has reservado este paquete
                                </div>
                            @else
                                <form method="POST" action="{{ route('reservas.store', $vacacion) }}">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold">
                                        Reservar Ahora
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" 
                               class="block w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-semibold text-center">
                                Inicia sesión para reservar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>