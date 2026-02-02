<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Paquetes Vacacionales') }}
            </h2>
            @auth
                {{-- SIN usar canManagePackages() --}}
                @if(in_array(auth()->user()->rol, ['admin', 'advanced']))
                    <a href="{{ route('vacaciones.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                        Crear Nuevo Paquete
                    </a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtros -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Filtrar Paquetes</h3>
                    <form method="GET" action="{{ route('vacaciones.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Filtro por País -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">País</label>
                            <input type="text" name="pais" value="{{ request('pais') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Ej: España">
                        </div>

                        <!-- Filtro por Tipo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                            <select name="tipo" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Todos los tipos</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}" {{ request('tipo') == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filtro por Precio Mínimo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio Mínimo (€)</label>
                            <input type="number" name="precio_min" value="{{ request('precio_min') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="0" step="0.01" min="0">
                        </div>

                        <!-- Filtro por Precio Máximo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio Máximo (€)</label>
                            <input type="number" name="precio_max" value="{{ request('precio_max') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="10000" step="0.01" min="0">
                        </div>

                        <!-- Botones -->
                        <div class="md:col-span-4 flex gap-2">
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                                Aplicar Filtros
                            </button>
                            <a href="{{ route('vacaciones.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300">
                                Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Listado de Vacaciones -->
            @if($vacaciones->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($vacaciones as $vacacion)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <!-- Imagen -->
                            @if($vacacion->fotos->count() > 0)
                                <img src="{{ asset('storage/' . $vacacion->fotos->first()->ruta) }}" 
                                     alt="{{ $vacacion->titulo }}"
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-400 text-sm">Sin imagen</span>
                                </div>
                            @endif

                            <!-- Contenido -->
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $vacacion->titulo }}</h3>
                                    <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">
                                        {{ $vacacion->tipo->nombre }}
                                    </span>
                                </div>

                                <p class="text-gray-600 text-sm mb-4">
                                    {{ $vacacion->pais }}
                                </p>

                                <p class="text-gray-700 text-sm mb-4 line-clamp-3">
                                    {{ Str::limit($vacacion->descripcion, 120) }}
                                </p>

                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="text-2xl font-bold text-indigo-600">
                                            €{{ number_format($vacacion->precio_por_persona, 2) }}
                                        </span>
                                        <span class="text-sm text-gray-500">/persona</span>
                                    </div>
                                    <a href="{{ route('vacaciones.show', $vacacion) }}" 
                                       class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm">
                                        Ver Detalles
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="mt-6">
                    {{ $vacaciones->links() }}
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-500 text-lg">No se encontraron paquetes vacacionales con los filtros aplicados.</p>
                    <a href="{{ route('vacaciones.index') }}" class="text-indigo-600 hover:underline mt-2 inline-block">
                        Ver todos los paquetes
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>