<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<x-layout>
    <nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
        @include('layouts.navigation2')
    </nav>

    <div class="mid-container">
        <h2 class="mb-5 jus" style="text-align: center">Agregar nuevo producto</h2>
        <form action="{{ route('moto.store') }}" method="post" enctype="multipart/form-data">
            @csrf  

            <!-- Marca -->
            <div class="form-group">
                <label for="marca">Marca</label>
                <select id="marca" name="marca" class="form-control">
                    <option value="">Seleccionar Marca</option>
                    @foreach ($marcas as $marca)
                        <option value="{{ $marca->id_marca }}">{{ $marca->nombre_marca }}</option>
                    @endforeach
                </select>

                @error('marca')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Modelo -->
            <div class="form-group">
                <label for="modelo">Modelo</label>
                <select id="modelo" name="modelo" class="form-control">
                    <option value="">Seleccionar Modelo</option>
                </select>

                @error('modelo')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Precio -->
            <div class="form-group">
                <label for="precio">Precio</label>
                <input type="number" id="precio" name="precio" value="{{ old('precio') }}" step="0.01" min="0" placeholder="Ingresa el precio">
                @error('precio')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="form-group">
                <label for="descripcion">Especificaciones</label>
                <textarea id="descripcion" name="descripcion" placeholder="Describe la condición en la que se encuentra la moto:"></textarea>
                @error('descripcion')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Foto -->
            <div class="form-group">
                <label for="banner_image">Foto</label>
                <input type="file" id="banner_image" name="banner_image">
            </div>

            <!-- Color -->
            <div class="form-group">
                <label for="status">Color</label>
                <select name="status" id="status" class="form-control">
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Blanco</option>
                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Negro</option>
                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Azul</option>
                    <option value="3" {{ old('status') == '3' ? 'selected' : '' }}>Rojo</option>
                    <option value="4" {{ old('status') == '4' ? 'selected' : '' }}>Verde</option>
                </select>

                @error('status')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="form-btn">Agregar Producto</button>
        </form>
        <br>
        <a href="{{ route('moto.index') }}" class="action-link view-link">Cancelar</a>
    </div>

    <script>
        // Cuando se selecciona una marca
        $('#marca').change(function() {
            var marcaId = $(this).val();
            if (marcaId) {
                $.ajax({
                    url: '/get-modelos/' + marcaId, // Llama a la ruta para obtener modelos
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        var modelosSelect = $('#modelo');
                        modelosSelect.empty(); // Vacía el select de modelos
                        modelosSelect.append('<option value="">Seleccionar Modelo</option>');
                        $.each(data, function(index, modelo) {
                            modelosSelect.append('<option value="' + modelo.id_modelo + '">' + modelo.nombre_modelo + '</option>');
                        });
                    }
                });
            } else {
                $('#modelo').empty();
                $('#modelo').append('<option value="">Seleccionar Modelo</option>');
            }
        });
    </script>
</x-layout>
