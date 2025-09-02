<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<x-layout>
    @include('layouts.navigation2')
    
    <div class="mid-container">
        <h2>Actualizar Moto</h2>
        <form action="{{ route('moto.update', $moto) }}" method="post" enctype="multipart/form-data">
            @method('PUT')
            @csrf

            <!-- Marca -->
            <div class="form-group">
                <label for="marca">Marca</label>
                <select id="marca" name="marca" class="form-control">
                    <option value="">Seleccionar Marca</option>
                    @foreach ($marcas as $marca)
                        <option value="{{ $marca->id_marca }}" 
                            {{ $marca->id_marca == $moto->modelo->id_marca ? 'selected' : '' }}>
                            {{ $marca->nombre_marca }}
                        </option>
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
                    @foreach ($modelos as $modelo)
                        <option value="{{ $modelo->id_modelo }}" 
                            {{ $modelo->id_modelo == $moto->id_modelo ? 'selected' : '' }}>
                            {{ $modelo->nombre_modelo }}
                        </option>
                    @endforeach
                </select>
                @error('modelo')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Precio -->
            <div class="form-group">
                <label for="precio">Precio</label>
                <input type="number" id="precio" name="precio_moto" value="{{ $moto->precio_moto }}" step="0.01" min="0" placeholder="Ingresa el precio">
                @error('precio_moto')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion_moto" placeholder="Describe la condición de la moto">{{ $moto->descripcion_moto }}</textarea>
                @error('descripcion_moto')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Imagen -->
            <div class="form-group">
                <label for="imagen_moto">Foto</label>
                <input type="file" id="imagen_moto" name="imagen_moto">
                @if (!empty($moto->imagen_moto))
                    <img style="height: 30px" src="{{ asset('images/' . $moto->imagen_moto) }}" alt="">
                @else
                    <i>No habilitado</i>
                @endif
                @error('imagen_moto')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Color -->
            <div class="form-group">
                <label for="color_moto">Color</label>
                <select name="color_moto" id="color_moto" class="form-control">
                    <option value="0" {{ $moto->color_moto == '0' ? 'selected' : '' }}>Blanco</option>
                    <option value="1" {{ $moto->color_moto == '1' ? 'selected' : '' }}>Negro</option>
                    <option value="2" {{ $moto->color_moto == '2' ? 'selected' : '' }}>Azul</option>
                    <option value="3" {{ $moto->color_moto == '3' ? 'selected' : '' }}>Rojo</option>
                    <option value="4" {{ $moto->color_moto == '4' ? 'selected' : '' }}>Verde</option>
                </select>
                @error('color_moto')
                    <div class="app-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="form-btn">Confirmar cambios</button>
        </form>
        <br>
        <a href="{{ route('moto.index') }}" class="action-link view-link">Cancelar</a>
    </div>

    <script>
        $('#marca').change(function() {
            var marcaId = $(this).val();
            if (marcaId) {
                $.ajax({
                    url: '/get-modelos/' + marcaId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        var modelosSelect = $('#modelo');
                        modelosSelect.empty();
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

