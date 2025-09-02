<nav class="navbar">
    <div class="logo">
        <a href="{{ url('/') }}"><img style="width: 140px" src="{{ asset('images/logoFoter.png') }}" alt="logo" /></a>
      </div>
    <ul class="nav-links">
        <li><a href="{{ url('/') }}#productos">Nosotros</a></li>
        <a href="{{ url('/') }}#productos">Productos</a>
        <a href="{{ url('/') }}#servicios">Servicios</a>
        <a href="{{ url('/') }}#credito">Crédito</a>
        <a href="{{ url('/') }}#contacto">Contacto</a>
    </ul>
</nav>


<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap");
    /* productos.html --styles.css*/
    body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    background: url(../assets/fondoBlanco.jpg); /* Fondo claro para destacar los elementos */
    }

    /* Contenedor de la imagen */
    .hero {
    position: relative;
    width: 100%;
    height: 100vh;  /* Ajusta la altura al tamaño de la pantalla */
    background: url("{{ asset('images/fondoProductos.jpg') }}") no-repeat center center;
    background-size: cover;  /* La imagen cubre todo el contenedor */
    display: flex;
    align-items: center; /* Centra verticalmente el contenido */
    justify-content: center; /* Centra horizontalmente el contenido */
    }

    /* Agregar opacidad a toda la imagen con un pseudo-elemento */
    .hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);  /* Opacidad sobre toda la imagen */
    z-index: 1; /* Asegura que la capa de opacidad esté detrás del contenido */
    }

    /* Contenedor del texto sobre la imagen */
    .hero-content {
    margin-bottom: 180px; /* Hace que el contenido quede encima del pseudo-elemento */
    text-align: center;
    color: white;
    padding: 20px;
    border-radius: 10px; /* Bordes redondeados */
    z-index: 2; /* Hace que el texto esté encima de la capa de opacidad */
    }

    /* Estilos para el título */
    .hero h1 {
    font-size: 3em;
    margin-bottom: 10px;
    }

    /* Estilos para la descripción */
    .hero p {
    font-size: 1.5em;
    max-width: 800px; /* Limita el ancho del texto */
    margin: 0 auto; /* Centra el texto */
    }


    /* Navbar con imagen de fondo */
    .navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1px 10px;
    background-color: #ffffff; /* Cambia por la ruta de tu imagen */
    background-size: cover;
    background-position: bottom;
    background-repeat: no-repeat;
    color: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: relative;
    top: 0;
    z-index: 1000;
    width: 100%;
    }

    .logo img {
    margin-top: 10px;
    margin-left: 38px;
    }

    .nav-links {
    display: flex;
    list-style: none;
    gap: 20px; /* Espaciado entre enlaces */
    justify-content: left; /* Asegura que los enlaces estén centrados */
    flex-grow: 1; /* Permite que el menú ocupe el espacio disponible */
    margin-left: 320px; /* Elimina cualquier margen extra a la izquierda */
    margin-right: auto; /* Asegura que los enlaces se alineen más a la izquierda */
    }

    .nav-links a {
    text-decoration: none;
    color: rgb(0, 0, 0);
    font-size: 16px;
    font-weight: 500;
    
    transition: color 0.3s ease;
    }

    .nav-links a:hover {
    color: #0400ff; /* Efecto violeta al pasar el ratón */
    }
    .productos {
    padding: 40px; /* Ajusta el padding para evitar solapamientos */
    text-align: left;
    margin-top: -160px;
    position: relative; /* Necesario para usar z-index */
    z-index: 9999; /* Un valor alto para asegurarse de que esté por delante de otros elementos */
    }


    .grid-productos {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* Fija 4 columnas */
    gap: 20px;
    }

    .producto {
    display: flex;
    flex-direction: column; /* Asegura que los elementos estén en columna */
    justify-content: space-between; /* Separa el contenido superior del botón */
    background-color: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
    }

    .producto:hover {
    transform: scale(1.05);
    }

    .producto img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    }
    .producto p {
    margin: 5px 0; /* Reduce el margen entre los párrafos */
    line-height: 1.4; /* Ajusta la altura de línea para que el texto esté más compacto */
    }
</style>