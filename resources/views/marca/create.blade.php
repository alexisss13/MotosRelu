<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<x-layout>
    @include('layouts.navigation2')
    
    <div class="mid-container">

        <h2 class="mb-5 jus" style="text-align: center">Agregar Marca</h2>
        <form action="{{ route('marca.store') }}" method="post" enctype="multipart/form-data">
            @csrf  

            <div class="form-group">
                <label for="nombre_marca"> Nombre</label>
                <input type="text" id="nombre_marca" name="nombre_marca" value="{{ old('nombre_marca') }}" placeholder="Ingresa marca">  

                @error('nombre_marca')
                    <div class="app-error">{{$message}}</div>
                @enderror
            </div>

            <div class="flex justify-center space-x-4 mt-4">
                <button type="submit" class="form-btn">Agregar</button>
                <a href="{{ route('marca.index') }}" class="action-link view-link">Cancelar</a>
            </div>
        </form>
    </div>
</x-layout>
