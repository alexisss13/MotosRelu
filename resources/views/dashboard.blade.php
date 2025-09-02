<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modo administrador') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 flex justify-between">
                    
                    <div class="text-center">
                        <a href="{{ route('moto.index') }}">
                            <i class="fas fa-motorcycle text-blue-500 text-4xl mb-2"></i>
                            <p>{{ __('Inventario de motos') }}</p>
                        </a>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('marca.index') }}">
                            <i class="fas fa-tags text-yellow-500 text-4xl mb-2"></i>
                            <p>{{ __('Marca') }}</p>
                        </a>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('modelo.index') }}">
                            <i class="material-icons text-red-500 text-4xl mb-2">sports_motorsports</i>
                            <p>{{ __('Modelo') }}</p>
                        </a>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('compras.index') }}">
                            <i class="fas fa-shopping-cart text-green-500 text-4xl mb-2"></i>
                            <p>{{ __('Compras') }}</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
