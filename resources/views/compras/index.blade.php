<x-layout>
    @include('layouts.navigation2')
    <div class="container mx-auto px-6 py-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($ventas as $venta) <!-- Cambio aquí -->
                <div class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg transition-shadow">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">ID Ventas: {{ $venta->id_cliente }}</h3>
                    </div>

                    <!-- Información del cliente -->
                    <p class="text-lg text-gray-700"><strong>Nombre:</strong> {{ $venta->nombre_cliente }}</p>
                    <p class="text-lg text-gray-700"><strong>Apellido:</strong> {{ $venta->apellido_cliente }}</p>
                    <p class="text-lg text-gray-700"><strong>Email:</strong> {{ $venta->email_cliente }}</p>
                    <p class="text-lg text-gray-700"><strong>Teléfono:</strong> {{ $venta->telefono_cliente }}</p>
                    <p class="text-lg text-gray-700"><strong>DNI:</strong> {{ $venta->dni_cliente }}</p>
                    <p class="text-lg text-gray-700"><strong>Departamento:</strong> {{ $venta->departamento }}</p>
                    <p class="text-lg text-gray-700"><strong>Provincia:</strong> {{ $venta->provincia }}</p>
                    <p class="text-lg text-gray-700"><strong>Distrito:</strong> {{ $venta->distrito }}</p>

                    <!-- Información de la moto -->
                    <p class="text-lg text-gray-700"><strong>Marca:</strong> {{ $venta->moto->modelo->marca->nombre_marca }}</p>
                    <p class="text-lg text-gray-700"><strong>Modelo:</strong> {{ $venta->moto->modelo->nombre_modelo }}</p>
                    <p class="text-lg text-gray-700"><strong>Precio:</strong> ${{ number_format($venta->moto->precio_moto, 2) }}</p>
                    <p class="text-lg text-gray-700"><strong>Color:</strong>
                        @if ($venta->moto->color_moto == 0)
                            Blanco
                        @elseif ($venta->moto->color_moto == 1)
                            Negro
                        @elseif ($venta->moto->color_moto == 2)
                            Azul
                        @elseif ($venta->moto->color_moto == 3)
                            Rojo
                        @elseif ($venta->moto->color_moto == 4)
                            Verde
                        @else
                            Desconocido
                        @endif
                    </p>

                    <!-- Imagen de la moto -->
                    @if ($venta->moto->imagen_moto)
                        <img src="{{ asset('images/' . $venta->moto->imagen_moto) }}" alt="Imagen de la moto" class="rounded-lg w-32 h-auto mt-4">
                    @else
                        <p>No habilitado</p>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="pagination mt-4">
            {{ $ventas->links() }}
        </div>
    </div>
</x-layout>
