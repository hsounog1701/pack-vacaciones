<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Paquete Vacacional') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('vacaciones.update', $vacacion) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Título -->
                    <div class="mb-4">
                        <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                        <input type="text" name="titulo" id="titulo" 
                               value="{{ old('titulo', $vacacion->titulo) }}" required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('titulo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="mb-4">
                        <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción *</label>
                        <textarea name="descripcion" id="descripcion" rows="5" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('descripcion', $vacacion->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Grid para 3 campos -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Precio -->
                        <div>
                            <label for="precio_por_persona" class="block text-sm font-medium text-gray-700 mb-1">Precio/Persona (€) *</label>
                            <input type="number" name="precio_por_persona" id="precio_por_persona" 
                                   value="{{ old('precio_por_persona', $vacacion->precio_por_persona) }}" 
                                   step="0.01" min="0" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('precio_por_persona')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipo -->
                        <div>
                            <label for="idtipo" class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
                            <select name="idtipo" id="idtipo" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Selecciona un tipo</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}" 
                                            {{ old('idtipo', $vacacion->idtipo) == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('idtipo')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- País -->
                        <div>
                            <label for="pais" class="block text-sm font-medium text-gray-700 mb-1">País *</label>
                            <input type="text" name="pais" id="pais" 
                                   value="{{ old('pais', $vacacion->pais) }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('pais')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Fotos Existentes -->
                    @if($vacacion->fotos->count() > 0)
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fotos Actuales</label>
                            <div class="grid grid-cols-4 gap-2">
                                @foreach($vacacion->fotos as $foto)
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $foto->ruta) }}" 
                                             alt="Foto"
                                             class="w-full h-24 object-cover rounded">
                                        <label class="absolute top-1 right-1 bg-white rounded px-2 py-1 text-xs cursor-pointer hover:bg-red-100">
                                            <input type="checkbox" name="eliminar_fotos[]" value="{{ $foto->id }}" class="mr-1">
                                            Eliminar
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Nuevas Fotos -->
                    <div class="mb-6">
                        <label for="fotos" class="block text-sm font-medium text-gray-700 mb-1">Agregar Nuevas Fotos</label>
                        <input type="file" name="fotos[]" id="fotos" multiple accept="image/*"
                               class="w-full border border-gray-300 rounded-md p-2">
                        <p class="text-sm text-gray-500 mt-1">Puedes seleccionar múltiples imágenes (máx. 2MB cada una)</p>
                        @error('fotos.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="flex gap-2">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                            Actualizar Paquete
                        </button>
                        <a href="{{ route('vacaciones.show', $vacacion) }}" 
                           class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>