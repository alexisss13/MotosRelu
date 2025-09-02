<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ReluMotors</title>
  <link rel="icon" href="/../images/logo.png" type="image/x-icon">  
  {{-- <link rel="stylesheet" href="{{asset('style.css')}}"> --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  @vite('resources/css/app.css')
</head>
<body>

  <div>

        {{ $slot }}

    @if(session('success')) 
        <div class="success-message" id="success-message">
            {{ session('success') }}
        </div>
    @endif
    
    <script>
        // Si hay un mensaje de éxito, se oculta después de 5 segundos
        window.onload = function() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                setTimeout(function() {
                    successMessage.style.display = 'none';
                }, 2500); // 5000 milisegundos = 5 segundos
            }
        }
    </script>
    
  </div>



</body>
</html>