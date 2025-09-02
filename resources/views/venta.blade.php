
<x-layout>
    <script src="https://www.paypal.com/sdk/js?client-id=AeybNa5q-sYnAeP3S1EPLCbqqhFd1zONZiJQo4HFfWer41Cv9eGMYvdH21Kwg64Ff3ceEMvoXzn7Ny92&currency=USD"></script>

    @include('layouts.navigationcliente2')
    
    <div class="carrito-container">
        <div class="carrito-informacion">
            <div class="imagen-moto">
                @if (!empty($moto->imagen_moto))
                    <img src="{{ asset('images/' . $moto->imagen_moto) }}" alt="Imagen de la moto" class="rounded-lg">
                @else
                    <i>No habilitado</i>
                @endif
            </div>

            <p class="marca">{{ $moto->modelo->marca->nombre_marca }} {{ $moto->modelo->nombre_modelo }}</p>
                
            <p class="precio">${{ number_format($moto->precio_moto, 2) }}</p>

        </div>

        <div class="carrito-formulario">
            <h2>Ingresa tus datos:</h2>
            <form action="{{ route('venta.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <input type="text" name="nombre_cliente" value="{{ old('nombre_cliente') }}" placeholder="Nombres *" required>  
                    <input type="text" name="apellido_cliente" value="{{ old('apellido_cliente') }}" placeholder="Apellidos *" required>  
                </div>
                <div class="form-row">
                    <input type="email" name="email_cliente" placeholder="Correo Electrónico *" required>
                    <input type="tel" name="telefono_cliente" placeholder="Teléfono *" required>
                </div>
                <div class="form-row">
                    <input type="number" name="dni_cliente" placeholder="DNI *" required>
                </div>
                <div class="form-row">
                    <input type="text" name="departamento" placeholder="Departamento *" required>
                    <input type="text" name="provincia" placeholder="Provincia *" required>
                </div>
                <div class="form-row">
                    <input type="text" name="distrito" placeholder="Distrito *" required>
                </div>
                <input type="hidden" name="id_moto" value="{{ $moto->id_moto }}">
                
                <br>

                <div id="paypal-button-container"></div>
                <script>
                    paypal.Buttons({
                        style: {
                            color: 'blue',
                            shape: 'pill',
                            label: 'pay'
                        },
                        createOrder: function(data, actions) {
                            return actions.order.create({
                                purchase_units: [{
                                    amount: {
                                        value: '{{ $moto->precio_moto }}'  // Usar el valor directo de precio_moto
                                    }
                                }]
                            });
                        },
                
                        onApprove: function(data, actions) {
                            return actions.order.capture().then(function(detalles) {
                                // Recopilar los datos del formulario
                                var formData = new FormData();
                                formData.append('nombre_cliente', document.querySelector('input[name="nombre_cliente"]').value);
                                formData.append('apellido_cliente', document.querySelector('input[name="apellido_cliente"]').value);
                                formData.append('email_cliente', document.querySelector('input[name="email_cliente"]').value);
                                formData.append('telefono_cliente', document.querySelector('input[name="telefono_cliente"]').value);
                                formData.append('dni_cliente', document.querySelector('input[name="dni_cliente"]').value);
                                formData.append('departamento', document.querySelector('input[name="departamento"]').value);
                                formData.append('provincia', document.querySelector('input[name="provincia"]').value);
                                formData.append('distrito', document.querySelector('input[name="distrito"]').value);
                                formData.append('id_moto', document.querySelector('input[name="id_moto"]').value);
                
                                // Hacer la solicitud AJAX para guardar la venta
                                fetch('{{ route('venta.store') }}', {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'  // Agregar el token CSRF para seguridad
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Mostrar una notificación de éxito
                                        alert('Pago procesado y venta registrada correctamente');
                
                                        // Limpiar los campos del formulario si es necesario
                                        document.querySelector('form').reset();
                                    } else {
                                        alert('Hubo un error al procesar el pago');
                                    }
                                })
                                .catch(error => {
                                    console.error('Error al registrar la venta:', error);
                                    alert('Hubo un error al procesar el pago');
                                });
                            });
                        },
                
                        onCancel: function(data) {
                            alert("Se ha cancelado el pago");
                            console.log(data);
                        }
                    }).render('#paypal-button-container');
                </script>
                
                
            </form>
            
        </div>
    </div>
</x-layout>
<style>
    .carrito-container {
    display: flex;
    flex-wrap: wrap; /* Permite adaptarse a pantallas pequeñas */
    justify-content: space-between;
    gap: 20px;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .carrito-informacion {
        flex: 1;
        max-width: 45%; /* Ajusta el ancho */
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .carrito-formulario {
        flex: 1;
        max-width: 45%; /* Ajusta el ancho */
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .imagen-moto img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .marca {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .precio {
        font-size: 1.8rem;
        font-weight: bold;
        color: #27ae60;
        margin-bottom: 20px;
    }

    .btn-comprar {
        display: inline-block;
        background-color: #27ae60;
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 5px;
        transition: all 0.3s ease;
        text-align: center;
    }

    .btn-comprar:hover {
        background-color: #1e8449;
    }

    .carrito-formulario h2 {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: #333;
    }

    .carrito-formulario form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .form-row {
        display: flex;
        gap: 10px;
    }

    input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
    }

    input:focus {
        outline: none;
        border-color: #27ae60;
        box-shadow: 0 0 5px rgba(39, 174, 96, 0.5);
    }

    .btn-enviar {
        background-color: #27ae60;
        color: white;
        font-size: 1.2rem;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-enviar:hover {
        background-color: #1e8449;
    }

</style>