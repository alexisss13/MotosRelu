<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<x-layout>
    @include('layouts.navigation2')
    
    <div class="mid-container">
        <h2 class="mb-5">Actualizar Marca</h2>
        <form action="{{route('marca.update', $marca)}}" method="post" enctype="multipart/form-data">

          @method('PUT')
          @csrf
            <div class="form-group">
                <label for="nombre_marca"> Nombre</label>
                <input type="text" id="nombre_marca" name="nombre_marca" value="{{$marca->nombre_marca}}" placeholder="Ingresa marca">
            </div>
            
            <button type="submit" class="form-btn">Confirmar cambios</button>
        </form>
        <a href="{{route('marca.index')}}" class="action-link view-link">Cancelar</a>
    </div>
</x-layout>
