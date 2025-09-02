<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<x-layout>
    @include('layouts.navigationcliente2')
    <section class="hero">
        <div class="hero-content">
          <h1>Nuestras Motos</h1>
          <p>¡Tenemos los mejores modelos para ti, elije a tu engreida!</p>
        </div>
    </section>
    
    <section class="productos">

        <div class="grid-productos">
            @foreach ($motos as $moto)
            <div class="producto">

                    <!-- Imagen -->
                    <div class="flex mt-4">
                        @if (!empty($moto->imagen_moto))
                            <img src="{{ asset('images/' . $moto->imagen_moto) }}" alt="Imagen de la moto" class="rounded-lg">
                        @else
                            <i>No habilitado</i>
                        @endif
                    </div>
        
                    <strong class="text-2xl text-lg text-gray-700">
                        {{ $moto->modelo->marca->nombre_marca ?? 'Desconocida' }} {{ $moto->modelo->nombre_modelo }}
                    </strong>

                    <!-- Nombre de la Marca -->
                    <p class="text-lg text-gray-700"> 
                        {{ $moto->modelo->marca->nombre_marca ?? 'Desconocida' }}
                    </p>
        
                    <!-- Nombre del Modelo -->
                    <p class="text-lg text-gray-700">{{ $moto->modelo->nombre_modelo }}</p>
        
                    <!-- Precio -->
                    <p class="text-1xl font-bold text-gray-700">${{ number_format($moto->precio_moto, 2) }}</p>
        
                    <div class="display-column">
                        <!-- Color -->
                        <p class="flex text-sm text-gray-500 mt-2">  
                            @php
                                $colorClasses = [
                                    0 => 'bg-white',
                                    1 => 'bg-black',
                                    2 => 'bg-blue-500',
                                    3 => 'bg-red-500',
                                    4 => 'bg-green-500',
                                ];
                            @endphp
                        
                            @if (isset($colorClasses[$moto->color_moto]))
                                <span class="w-6 h-6 inline-block rounded-full {{ $colorClasses[$moto->color_moto] }}"></span>
                            @else
                                <span>Desconocido</span>
                            @endif
                        </p>
            

                    </div>

                    <div class="mt-4 flex justify-between">
                        <!-- Acciones -->
                        <div>
                            <a href="{{ route('preventa', ['id_moto' => $moto->id_moto]) }}" 
                            class="flex items-center space-x-2 text-green-600 hover:text-white hover:bg-green-600 border border-green-600 rounded-md px-3 py-2.5 leading-none transition duration-300 ease-in-out">
                                <span>Comprar</span>
                            </a>
                        </div>
                    </div>
                                       
            </div>
            @endforeach
        </div>
    </section>
        
        <!-- Paginación -->
        <div class="pagination mt-4">
            {{ $motos->links() }}
        </div>
    </div>   
    


</x-layout>
