<!DOCTYPE html>
<html lang="en">
  <head>  
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="images/logo.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <title>ReluMotors</title>
    <style>
            @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap");

      :root {
        --primary-color: #c41274;
        --primary-color-dark: #ff0178;
        --text-dark: #0c0a09;
        --text-light: #78716c;
        --white: #ffffff;
        --max-width: 1200px;
      }

      .modal {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1000;
        padding-top: 60px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0,0,0);
        background-color: rgba(0,0,0,0.9);
      }

      /* Modal Content (image) */
      .modal-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
      }

      /* Caption of Modal Image */
      #caption {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        text-align: center;
        color: #ccc;
        padding: 10px 0;
      }

      /* Add Animation */
      .modal-content, #caption {
        animation-name: zoom;
        animation-duration: 0.6s;
      }

      @keyframes zoom {
        from {transform: scale(0)} 
        to {transform: scale(1)}
      }

      /* Close Button */
      .close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        transition: 0.3s;
      }

      .close:hover,
      .close:focus {
        color: #bbb;
        text-decoration: none;
        cursor: pointer;
      }
      /* Estilos del botón flotante */
      .whatsapp-button {
          position: fixed;
          bottom: 20px;
          right: 20px;
          background-color: black;
          color: #25D366;

          border-radius: 50%;
          width: 60px;
          z-index: 9999; /* Asegúrate de que esté por encima de otros elementos */
          height: 60px;
          display: flex;
          justify-content: center;
          align-items: center;
          box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
          cursor: pointer;
          transition: transform 0.3s ease;
      }

      .whatsapp-button:hover {
          transform: scale(1.1);
          background-color: #25D366;
          color: white;

      }

      .whatsapp-button i {
          font-size: 28px;
      }

      * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
      }

      .section__container {
        max-width: var(--max-width);
        margin: auto;
        padding: 2.5rem 1rem;
      }

      .section__subheader {
        margin-bottom: 1rem;
        position: relative;
        font-weight: 500;
        letter-spacing: 2px;
        color: var(--text-dark);
      }

      .section__subheader::after {
        position: absolute;
        content: "";
        top: 50%;
        transform: translate(1rem, -50%);
        height: 2px;
        width: 4rem;
        background-color: var(--primary-color);
      }

      .section__header {
        max-width: 600px;
        margin-bottom: 1rem;
        font-size: 2.5rem;
        font-weight: 600;
        line-height: 3rem;
        color: var(--text-dark);
      }

      .section__description {
        max-width: 600px;
        margin-bottom: 14.3rem;
        color: var(--text-light);
        line-height: 1.8; /* Aumenta la separación entre líneas */
      }

      .btn {
        padding: 0.75rem 1.5rem;
        outline: none;
        border: none;
        font-size: 16.5px;
        font-weight: 500;
        color: var(--white);
        background-color: var(--primary-color);
        border-radius: 20px;
        cursor: pointer;
        transition: 0.3s;
      }

      .btn__nosotros {
        padding: 0.75rem 1.5rem;
        outline: none;
        border: none;
        font-size: 16.5px;
        font-weight: 500;
        color: var(--white);
        background-color: var(--primary-color);
        border-radius: 20px;
        cursor: pointer;
        transition: 0.3s;
        
      }

      .btn:hover {
        background-color: var(--primary-color-dark);
      }

      img {
        width: 100%;
        display: flex;
        margin-left: 25px;
      }

      a {
        text-decoration: none;
      }

      .logo {
        max-width: 260px;
        margin-left: -110px;
        margin-right: -37px;
      }

      .logo__footer {
        margin-left: -78px;
        width: 200px; /* Cambia el ancho del logo */
        height: auto; /* Mantiene la proporción del alto automáticamente */
      }

      .btn__cata__footer {
        padding: 0.75rem 1.5rem;
        outline: none;
        border: none;
        font-size: 16.5px;
        font-weight: 500;
        color: var(--white);
        background-color: var(--primary-color);
        border-radius: 20px;
        cursor: pointer;
        transition: 0.3s;
        margin-left: -12px;
        margin-top: 40px;
      }

      html,
      body {
        scroll-behavior: smooth;
      }

      body {
        font-family: "Poppins", sans-serif;
      }

      .header {
      background-image: url("{{ asset('images/background.jpg') }}");
      background-position: center center;
      background-size: cover;
      background-repeat: no-repeat;
      width: 100%;
      height: 115vh; /* 100% del alto de la ventana */
      display: flex;
      justify-content: center;
      align-items: end;
      padding-top: 1rem; /* Ajusta este padding según el tamaño de la barra de navegación */
      }

      /* Barra de navegación fija */
      nav {
        position: fixed;
        isolation: isolate;
        top: 0;
        width: 100%;
        max-width: var(--max-width);
        margin: auto;
        z-index: 9;
      }

      /* Contenedor de la barra de navegación */
      .nav__bar {
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        background-color: var(--primary-color);
      }

      /* Botón para el menú */
      .nav__menu__btn {
        font-size: 1.5rem;
        color: var(--white);
        cursor: pointer;
      }

      nav.cliente {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10;
      }


      /* Lista de enlaces del menú */
      .nav__links {
        list-style: none;
        position: absolute;
        width: 100%;
        padding: 2rem;
        display: flex;
        align-items: center;
        flex-direction: column;
        gap: 2rem;
        background-color: rgba(188, 28, 92, 0.9);
        transform: translateY(-100%);
        transition: 0.5s;
        z-index: -1;
      }

      /* Estado abierto de los enlaces */
      .nav__links.open {
        transform: translateY(0);
      }

      /* Estilos de los enlaces */
      .nav__links a {
        position: relative;
        isolation: isolate;
        padding-bottom: 8px;
        color: var(--white);
        transition: 0.3s;
      }

      /* Oculta el botón en el header */
      .nav__btn {
        display: none;
      }

      /* Ajuste del contenedor para no sobreponerse */
      .header__container {
        padding-block: 10rem 5rem; /* Ajuste según el alto de la barra */
      }

      .header__container p {
        margin-bottom: 1rem;
        font-size: 1.2rem;
        color: var(--white);
        text-align: center;
        opacity: 0.6;
      }

      .header__container h1 {
        font-size: 4rem;
        font-weight: 500;
        line-height: 4.5rem;
        color: var(--white);
        text-align: center;
      }

      .header__container h1 span {
        color: var(--primary-color);
      }

      .booking__container {
        padding-block: 0;
      }

      .booking__form {
        padding: 2rem;
        display: flex;
        gap: 1rem;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        background-color: var(--white);
        border-radius: 10px;
        transform: translateY(-50%);
        box-shadow: 5px 5px 20px rgba(0, 0, 0, 0.1);
      }

      .input__group {
        flex: 1 1 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
      }

      .input__group span {
        font-size: 1.75rem;
        color: var(--primary-color);
      }

      .input__group label {
        font-weight: 500;
        color: var(--text-dark);
      }

      .input__group input {
        display: block;
        width: 100%;
        max-width: 150px;
        padding-block: 5px;
        color: var(--text-dark);
        font-size: 0.9rem;
        outline: none;
        border: none;
      }

      .input__group input::placeholder {
        color: var(--text-light);
      }

      .about__container {
        overflow: hidden;
        display: grid;
        gap: 2rem;
      }

      .about__image img {
        width: 70%; /* Reduce el ancho al 50% del tamaño original */
        height: 576px; /* Mantiene la proporción del alto */
        margin: auto;
        border-radius: 5px;
      }

      .room__grid {
        margin-top: 4rem;
        display: grid;
        gap: 1rem;
      }

      .room__card h4 {
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        font-weight: 500;
        color: var(--text-dark);
      }

      .room__card p {
        margin-bottom: 0.5rem;
        color: var(--text-light);
      }

      .room__card h5 {
        margin-bottom: 1rem;
        font-size: 1rem;
        font-weight: 500;
        color: var(--text-light);
      }

      .room__card h5 span {
        font-size: 1.1rem;
        color: var(--text-dark);
      }

      .service {
        background-image: url("{{ asset('images/motosmecanicos.jpg') }}");
        background-position: center center;
        background-size: cover;
        background-repeat: no-repeat;
      }

      .service__container {
        padding-block: 0;
        display: grid;

        grid-template-columns: repeat(2, 1fr);
      }

      .service__content {
        grid-column: 1/3;
        padding: 2rem 4rem;
        background-color: var(--white);
      }

      .service__list {
        list-style: none;
        margin-top: 2rem;
        display: grid;
        gap: 2rem;
      }

      .service__list li {
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 1.2rem;
        font-weight: 500;
        color: var(--text-dark);
      }

      .service__list span {
        padding: 5px 12px;
        font-size: 1.75rem;
        color: var(--text-dark);
        background-color: var(--text-light);
        border-radius: 100%;
      }

      .service__list li:nth-child(1) span {
        color: #60a5fa;
        background-color: #dbeafe;
      }

      .service__list li:nth-child(2) span {
        color: #f472b6;
        background-color: #fce7f3;
      }

      .service__list li:nth-child(3) span {
        color: #c084fc;
        background-color: #f3e8ff;
      }

      .service__list li:nth-child(4) span {
        color: #fb7185;
        background-color: #ffe4e6;
      }

      .banner__content {
        padding: 2rem;
        display: flex;
        gap: 2rem;
        align-items: center;
        justify-content: space-evenly;
        flex-wrap: wrap;
        border-radius: 10px;
        box-shadow: 5px 5px 20px rgba(0, 0, 0, 0.1);
      }

      .banner__card {
        text-align: center;
        flex: 1 1 180px;
      }

      .banner__card h4 {
        font-size: 2rem;
        font-weight: 600;
        color: var(--text-dark);
      }

      .banner__card p {
        color: var(--text-light);
      }

      .explore :is(.section__subheader, .section__header) {
        text-align: center;
        margin-inline: auto;
      }

      .explore__bg {
        margin-top: 4rem;
        padding-block: 3rem;
        display: grid;
        grid-template-columns:
          minmax(1rem, 1fr)
          minmax(0, var(--max-width))
          minmax(1rem, 1fr);
        background-image: url("{{ asset('images/explore.jpg') }}");
        background-position: center center;
        background-size: cover;
        background-repeat: no-repeat;
      }

      .explore__content {
        grid-column: 2/3;
        max-width: 400px;
        padding: 2rem;
        background-color: var(--white);
        border-radius: 5px;
        box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
      }

      .explore__content p {
        margin-bottom: 0.5rem;
      }

      .explore__content h4 {
        margin-bottom: 1rem;
        font-size: 1.2rem;
        font-weight: 600;
        line-height: 1.5rem;
        color: var(--text-dark);
      }

      .explore__content .btn {
        color: var(--primary-color);
        background-color: var(--white);
        border: 1px solid var(--primary-color);
      }

      .explore__content .btn:hover {
        color: var(--white);
        background-color: var(--primary-color);
      }

      .footer {
        background-color: var(--white);
      }

      .footer__container {
        display: grid;
        gap: 4rem 2rem;
      }

      .footer__col .section__description {
        margin-block: 2rem;
      }

      .footer__col h4 {
        margin-bottom: 2rem;
        font-size: 1.2rem;
        font-weight: 500;
        color: var(--text);
      }

      .footer__links {
        list-style: none;
        display: grid;
        gap: 1rem;
      }

      .footer__links a {
        color: black;
        transition: 0.3s;
      }

      .footer__links a:hover {
        color: rgb(151, 151, 151);
      }

      .footer__socials {
        display: flex;
        justify-content: space-around;
        padding: 20px 20px 20px 0;
      }

      .fb:hover{
        color: #0011ff; /* Color al pasar el ratón */
      }
      .ig:hover{
        color: #ff04c4; /* Color al pasar el ratón */
      }
      .yt:hover{
        color: #ff060a; /* Color al pasar el ratón */
      }
      .tw:hover{
        color: #008cff; /* Color al pasar el ratón */
      }

      .social-icon {
        text-decoration: none;
        color: #000; /* Color por defecto */
        font-size: 36px; /* Tamaño del icono */
      }


      .footer__bar {
        padding: 1rem;
        font-size: 0.9rem;
        color: var(--text-light);
        text-align: center;
      }

      @media (width > 576px) {
        .room__grid {
          grid-template-columns: repeat(2, 1fr);
        }

        .footer__container {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (width > 768px) {
        nav {
          padding: 2rem 1rem;
          position: static;
          display: flex;
          align-items: center;
          justify-content: space-between;
        }

        .nav__bar {
          padding: 0;
          background-color: transparent;
        }

        .nav__menu__btn {
          display: none;
        }

        .nav__links {
          padding: 0;
          width: unset;
          position: static;
          transform: none;
          flex-direction: row;
          background-color: transparent;
        }

        .nav__btn {
          display: block;
        }

        .nav__links a::after {
          position: absolute;
          content: "";
          left: 0;
          bottom: 0;
          height: 2px;
          width: 0;
          background-color: var(--primary-color);
          transition: 0.3s;
          transform-origin: left;
        }

        .nav__links a:hover::after {
          width: 100%;
        }

        .about__container {
          grid-template-columns: repeat(2, 1fr);
          align-items: center;
        }

        .room__grid {
          grid-template-columns: repeat(3, 1fr);
        }

        .service__content {
          grid-column: 2/3;
        }

        .footer__container {
          grid-template-columns: repeat(4, 1fr);
        }
      }

      @media (width > 1024px) {
        .room__grid {
          gap: 2rem;
        }
      }


      /* productos.html --styles.css*/


      .nuestros_productos{
        text-align: center;
        margin-bottom: -50px;
        font-size: 28px;
      }

      .productos {
        padding: 100px;
        text-align: left;
      }


      .grid-productos {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* Dos columnas */
        gap: 20px;
      }

      .producto {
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

      h3 {
        font-size: 1.2em;
        margin: 10px 0;
      }

      .precio {
        padding-top: 10px;
        font-size: 1.5em;
        color: #383838;
      }

      .btn-comprar {
        background-color: #29a702;
        margin-bottom: 1px;
        margin-left: 415px;
        color: white;
        border: none;
        padding: 8px 16px; /* Botón más pequeño */
        font-size: 1em; /* Reducir el tamaño de la fuente */
        border-radius: 30px;
        cursor: pointer;
        transition: background-color 0.3s;
      }

      .btn-comprar:hover {
        background-color: #2bff00;
      }



    </style>
    
  </head>
  <body>
    <audio id="background-audio" autoplay>
      <source src="{{ asset('/motor.mp3') }}" type="audio/mpeg">
      Tu navegador no soporta el elemento de audio.
    </audio>
    
    <header class="header">
      @include('layouts.navigationcliente')
    </header>

    @include('layouts.nosotros')
    @include('layouts.productos')
    @include('layouts.servicios')
    @include('layouts.container')
    @include('layouts.credito')
    @include('layouts.footer')






    
    <a href="https://wa.me/907516446?text=¡Hola!%20Quiero%20saber%20más%20información." 
    target="_blank" 
    class="whatsapp-button">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <script src="https://unpkg.com/scrollreveal"></script>
    <script>
      window.addEventListener('load', function() {
        const audio = document.getElementById('background-audio');
        audio.muted = false;
      });

      const menuBtn = document.getElementById("menu-btn");
      const navLinks = document.getElementById("nav-links");
      const menuBtnIcon = menuBtn.querySelector("i");

      menuBtn.addEventListener("click", () => {
        navLinks.classList.toggle("open");

        const isOpen = navLinks.classList.contains("open");
        menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line");
      });

      navLinks.addEventListener("click", () => {
        navLinks.classList.remove("open");
        menuBtnIcon.setAttribute("class", "ri-menu-line");
      });

      const scrollRevealOption = {
        distance: "50px",
        origin: "bottom",
        duration: 1000,
      };

      // header container
      ScrollReveal().reveal(".header__container p", {
        ...scrollRevealOption,
      });

      ScrollReveal().reveal(".header__container h1", {
        ...scrollRevealOption,
        delay: 200,
      });

      // about container
      ScrollReveal().reveal(".about__image img", {
        ...scrollRevealOption,
        origin: "left",
      });

      ScrollReveal().reveal(".about__content .section__subheader", {
        ...scrollRevealOption,
        delay: 100,
      });

      ScrollReveal().reveal(".about__content .section__header", {
        ...scrollRevealOption,
        delay: 1000,
      });

      ScrollReveal().reveal(".about__content .section__description", {
        ...scrollRevealOption,
        delay: 1500,
      });

      ScrollReveal().reveal(".about__btn", {
        ...scrollRevealOption,
        delay: 2000,
      });

      // room container
      ScrollReveal().reveal(".room__card", {
        ...scrollRevealOption,
        interval: 500,
      });

      // service container
      ScrollReveal().reveal(".service__list li", {
        ...scrollRevealOption,
        interval: 500,
        origin: "right",
      });


    </script>
  </body>
</html>
