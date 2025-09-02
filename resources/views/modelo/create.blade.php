<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<x-layout>
    @include('layouts.navigation2')

    <div class="mid-container">
        <h2 class="mb-5 jus" style="text-align: center">Agregar Modelo</h2>
        <form action="{{ route('modelo.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
        
            <div class="form-group">
                <label for="nombre_modelo">Nombre del modelo</label>
                <input type="text" id="nombre_modelo" name="nombre_modelo" value="{{ old('nombre_modelo') }}" placeholder="Ingresa modelo" required>
        
                @error('nombre_modelo')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="form-group">
                <label for="id_marca">Marca</label>
                <select id="id_marca" name="id_marca" required>
                    <option value="">Selecciona una marca</option>
                    @foreach ($marcas as $marca)
                        <option value="{{ $marca->id_marca }}" {{ old('id_marca') == $marca->id_marca ? 'selected' : '' }}>
                            {{ $marca->nombre_marca }}
                        </option>
                    @endforeach
                </select>
        
                @error('id_marca')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>
        
            <div class="flex justify-center space-x-4 mt-4">
                <button type="submit" class="form-btn">Agregar</button>
                <a href="{{ route('modelo.index') }}" class="action-link view-link">Cancelar</a>
            </div>
        </form>        
    </div>
</x-layout>
