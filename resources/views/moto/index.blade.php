<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<x-layout>
    @include('layouts.navigation2')
    <div class="container mx-auto px-6 py-6">
        <a href="{{ route('moto.create') }}" class="create-motos-button bg-green-700 text-white p-2 rounded-lg mb-4 inline-block hover:bg-green-800">+ Agregar Moto</a>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($motos as $moto)
                <div class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg transition-shadow">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">ID: {{ $moto->id_moto }}</h3>
                    </div>
        
                    <!-- Nombre de la Marca -->
                    <p class="text-lg text-gray-700"><strong>Marca:</strong> 
                        {{ $moto->modelo->marca->nombre_marca ?? 'Desconocida' }}
                    </p>
        
                    <!-- Nombre del Modelo -->
                    <p class="text-lg text-gray-700"><strong>Modelo:</strong> {{ $moto->modelo->nombre_modelo }}</p>
        
                    <!-- Precio -->
                    <p class="text-lg text-gray-700"><strong>Precio:</strong> ${{ number_format($moto->precio_moto, 2) }}</p>
        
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
            
                        <!-- Imagen -->
                        <div class="flex mt-4">
                            @if (!empty($moto->imagen_moto))
                                <img style="height: 120px; width: auto" src="{{ asset('images/' . $moto->imagen_moto) }}" alt="Imagen de la moto" class="rounded-lg">
                            @else
                                <i>No habilitado</i>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between">

                    <!-- Modal con Alpine.js -->
                    <div x-data="{ open: false }" class="mt-4">
                        <!-- Botón para abrir el modal -->
                        <a href="#" 
                            @click.prevent="open = true" 
                            class="flex items-center space-x-2 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-600 rounded-md px-4 py-2 transition duration-300 ease-in-out text-sm">
                            <i class="fa fa-eye"></i>
                            <span>Ver detalles</span>
                        </a>
                     
                        
                        <!-- Modal -->
                        <div x-show="open" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex justify-center items-center z-50" @click.away="open = false">
                            <div class="bg-white rounded-lg p-6 w-96">
                                <h3 class="text-2xl font-bold mb-4">Detalles de la moto</h3>
                                <p><strong>ID: </strong> {{ $moto->id_moto }}</p>
                                <p><strong>Marca:</strong> {{ $moto->modelo->marca->nombre_marca ?? 'Desconocida' }}</p>
                                <p><strong>Modelo:</strong> {{ $moto->modelo->nombre_modelo }}</p>
                                <p><strong>Precio:</strong> ${{ number_format($moto->precio_moto, 2) }}</p>
                                <p><strong>Descripción:</strong> {{ $moto->descripcion_moto }}</p>
                                <p><strong>Color:</strong>
                                    @if (isset($colorClasses[$moto->color_moto]))
                                        <span class="w-6 h-6 inline-block rounded-full {{ $colorClasses[$moto->color_moto] }}"></span>
                                    @else
                                        <span>Desconocido</span>
                                    @endif
                                </p>
                                <p><strong>Imagen:</strong></p>
                                @if (!empty($moto->imagen_moto))
                                    <img style="height: 120px; width: auto" src="{{ asset('images/' . $moto->imagen_moto) }}" alt="Imagen de la moto" class="rounded-lg">
                                @else
                                    <i>No habilitado</i>
                                @endif
                                <button @click="open = false" class="mt-4 bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Cerrar</button>
                            </div>
                        </div>
                    </div>
        
                    <!-- Acciones -->
                    <div class="p-4">
                        <a href="{{ route('moto.edit', $moto) }}" 
                           class="flex items-center space-x-2 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-600 rounded-md px-3 py-2.5 leading-none transition duration-300 ease-in-out">
                           <i class="fa fa-edit"></i>
                           <span>Editar</span>
                        </a>
                     </div>
                     
                     
                                   
                        <form action="{{ route('moto.destroy', $moto) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Estás seguro que deseas eliminar esta moto de tu inventario?')" 
                                    class="flex mt-3.5 items-center space-x-2 text-white-600 bg-red-500 hover:text-white hover:bg-red-800 border border-red-600 rounded-md px-4 py-1.5 transition duration-300 ease-in-out">
                                <i class="fa fa-trash"></i>
                                <span>Eliminar</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Paginación -->
        <div class="pagination mt-4">
            {{ $motos->links() }}
        </div>
    </div>   
    


</x-layout>
