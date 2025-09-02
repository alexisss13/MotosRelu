
<nav class="cliente">
    <div class="nav__bar">
      <div class="logo">
        <a href="{{ url('/') }}"><img style="width: 270px" src="{{ asset('images/logo2.png') }}" alt="logo" /></a>
      </div>
      <div class="nav__menu__btn" id="menu-btn">
        <i class="ri-menu-line"></i>
      </div>
    </div>
    <ul class="nav__links" id="nav-links">
      <li><a href="#nosotros">Nosotros</a></li>
      <li><a href="#productos">Productos</a></li>
      <li><a href="#servicios">Servicios</a></li>
      <li><a href="#credito">Credito</a></li>
      <li><a href="#contacto">Contacto</a></li>
    </ul>
    <button class="btn nav__btn" onclick="window.location.href='{{ route('catalogo') }}'">Catálogo</button>
</nav>

<div class="section__container header__container" id="inicio">
  <p>Adrenalina - Velocidad - Estilo</p>
  <h1>Adrenalina, velocidad y estilo<br />en cada<span> kilometraje</span>.</h1>
</div>