<x-layout>
    @include('layouts.navigationcliente2')
    
    <h1 class="zona_de_pago">Zona de pago</h1>
    <p class="tu_sueño">Cada vez más cerca de tu sueño</p>
    <div class="compra-container">
            <div class="imagen-moto">
                @if (!empty($moto->imagen_moto))
                    <img src="{{ asset('images/' . $moto->imagen_moto) }}" alt="Imagen de la moto" class="rounded-lg">
                @else
                    <i>No habilitado</i>
                @endif
            </div>

            <div class="detalle-moto">
                <!-- Marca y Modelo -->
                <p class="marca">{{ $moto->modelo->marca->nombre_marca }} {{ $moto->modelo->nombre_modelo }}</p>
                
                <!-- Descripción -->
                <p class="descripcion">{{ $moto->descripcion_moto }}</p>

                <!-- Otros detalles, si los tienes -->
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

                <!-- Precio -->
                <p class="precio">${{ number_format($moto->precio_moto, 2) }}</p>
                
                <!-- Botón para comprar o más acciones -->
                <div class="mt-4 flex justify-between">
                    <div>
                        <a href="{{ route('venta', ['id_moto' => $moto->id_moto]) }}" 
                        class="flex items-center space-x-2 text-green-600 hover:text-white hover:bg-green-600 border border-green-600 rounded-md px-3 py-2.5 leading-none transition duration-300 ease-in-out">
                            <span>Comprar</span>
                        </a>
                    </div>
                </div>
            </div>

    </div>
</x-layout>

<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap");

    body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    background-color: #ffffff;
    }


    .btn-container {
    display: flex;
    align-items: center;
    }

    .btn-catalogo:hover {
    background-color: rgba(230, 0, 110, 0.9); /* Tonalidad más oscura al pasar el ratón */
    }

    /* Zona de pago */
    .zona_de_pago {
    text-align: center;
    font-size: 2rem;
    font-weight: bold;
    margin: 20px 0 10px;
    color: rgb(0, 0, 0);
    }

    .tu_sueño {
    text-align: center;
    margin-bottom: 15px;
    font-size: 1.2em;
    color: #000000;
    }

    /* Estructura de la interfaz de compra */
    .compra-container {
    display: flex;
    justify-content: space-between;
    padding: 20px;
    margin: 40px;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    background-color: white; /* Fondo blanco para resaltar */
    }

    .imagen-moto {
    flex: 1;
    margin-right: 20px;
    }

    .moto-img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    }

    .detalle-moto {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    }

    .marca {
    margin-bottom: -3px;
    font-size: 1.8em;
    font-weight: bold;
    color: #000000;
    }

    .descripcion {
    font-size: 1.2em;
    color: #808080;
    margin: 20px 0;
    }

    .precio {
    font-size: 1.5em;
    color: #000000;
    font-weight: bold;
    }

    /* Estilos generales para la sección del video */
    .video-section {
    display: flex;
    justify-content: space-between;
    margin: 20px; /* Reduce los márgenes */
    gap: 15px; /* Reduce el espacio entre las secciones */
    }

    /* Contenedor principal que tiene el video, descripción y texto */
    .video-container {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    width: 100%;
    background: url("{{ asset('images/fondo_sobreNoso.jpg') }}")
    }
</style>