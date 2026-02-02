@props([
    'title' => '¿Estás seguro?',
    'message' => 'Esta acción no se puede deshacer.',
    'confirmText' => 'Eliminar',
    'cancelText' => 'Cancelar'
])

{{-- 
    Componente Modal de Confirmación de Eliminación
    Uso:
    <x-delete-confirmation-modal 
        id="unique-modal-id"
        title="¿Eliminar este elemento?"
        message="Esta acción eliminará el elemento permanentemente."
        :action="route('resource.destroy', $resource)"
    />
    
    Para abrir el modal, usar el botón con: x-on:click="$dispatch('open-delete-modal', 'unique-modal-id')"
--}}

<div 
    x-data="{ 
        open: false,
        modalId: '{{ $attributes->get('id', 'delete-modal-' . uniqid()) }}'
    }"
    x-on:open-delete-modal.window="if ($event.detail === modalId) open = true"
    x-on:keydown.escape.window="open = false"
    {{ $attributes->except(['id', 'action']) }}
>
    {{-- Trigger Button Slot --}}
    {{ $trigger ?? '' }}

    {{-- Modal Overlay --}}
    <template x-teleport="body">
        <div
            x-show="open"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto"
            style="display: none;"
        >
            {{-- Backdrop --}}
            <div 
                class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
                x-on:click="open = false"
            ></div>

            {{-- Modal Content --}}
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="open"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                    class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-2xl transition-all"
                    x-on:click.stop
                >
                    {{-- Close Button --}}
                    <button 
                        type="button"
                        x-on:click="open = false"
                        class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 transition-colors"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <div class="p-6">
                        {{-- Icon --}}
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 mb-4">
                            <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>

                        {{-- Title --}}
                        <h3 class="text-xl font-bold text-gray-900 text-center mb-2">
                            {{ $title }}
                        </h3>

                        {{-- Message --}}
                        <p class="text-gray-600 text-center mb-6">
                            {{ $message }}
                        </p>

                        {{-- Actions --}}
                        <div class="flex gap-3">
                            <button
                                type="button"
                                x-on:click="open = false"
                                class="flex-1 px-4 py-2.5 text-sm font-semibold text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all duration-200"
                            >
                                {{ $cancelText }}
                            </button>
                            
                            <form 
                                method="POST" 
                                action="{{ $attributes->get('action') }}"
                                class="flex-1"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-red-600 to-red-700 rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 shadow-lg shadow-red-500/25"
                                >
                                    {{ $confirmText }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
