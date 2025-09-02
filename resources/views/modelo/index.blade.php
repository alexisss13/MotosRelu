<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<x-layout>
    @include('layouts.navigation2')

    <div class="container mx-auto px-6 py-6">
        <a href="{{ route('modelo.create') }}" class="create-modelo-button bg-green-700 text-white p-2 rounded-lg mb-4 inline-block hover:bg-green-800">+ Agregar Modelo</a>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($modelo as $mo)
                <div class="bg-white border shadow-md rounded-lg p-4 hover:shadow-lg">
                    <h3 class="text-xl font-semibold text-gray-900">{{ $mo->nombre_modelo }}</h3>
                    <p class="text-sm text-gray-600">ID: {{ $mo->id_modelo }}</p>
                    <p class="text-sm text-gray-600">Marca: {{ $mo->marca->nombre_marca }}</p>
                    <div class="mt-4 flex justify-between">
                        <a href="{{ route('modelo.edit', $mo) }}" class="text-blue-600 hover:text-blue-800"><i class="fa fa-edit"></i> Editar</a>
                        <form action="{{ route('modelo.destroy', $mo) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Estás seguro que deseas eliminar esta modelo?')" class="bg-red-500 text-white-600 hover:bg-red-800"><i class="fa fa-trash"></i> Eliminar</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination mt-4">
            {{ $modelo->links() }}
        </div>
    </div>
</x-layout>
