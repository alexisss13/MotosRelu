<section class="section__container room__container" id="productos">
    <p class="section__subheader">NUESTROS PRODUCTOS</p>
    <h2 class="section__header">Aquí es donde la velocidad y la adrenalina se encuentran.</h2>
    <div class="room__grid">
      <div class="room__card">
        <div class="room__card__image">
          <img src="{{ asset('images/hondacbrr.png') }}" alt="Honda Cbr 500" />
        </div>
        <div class="room__card__details">
          <h4>Honda Cbr 500</h4>
          <p>
            La mejor opción para los amantes de las deportivas, 
            con un motor bicilíndrico que te cautivará desde el 
            arranque.
          </p>
          <h5>Precio <span>$8,341</span></h5>
        </div>
      </div>
      <div class="room__card">
        <div class="room__card__image">
          <img src="{{ asset('images/yamahar15.png') }}" alt="Yamaha YZF-R15 VER 4.0" />
        </div>
        <div class="room__card__details">
          <h4>Yamaha YZF-R15 VER 4.0</h4>
          <p>
            La R15 evoluciona con un motor de 155 cc, 19.3 
            caballos de fuerza y un panel digital renovado.
          </p>
          <h5>Precio <span>$5,171</span></h5>
         
        </div>
      </div>
      <div class="room__card">
        <div class="room__card__image">
          <img src="{{ asset('images/Kawasaki600.png') }}" alt="Kawasaki Ninja 650 ABS KRT" />
        </div>
        <div class="room__card__details">
          <h4>Kawasaki Ninja 650 ABS KRT</h4>
          <p>
            La Kawasaki Ninja 650 KRT se actualiza con nueva 
            tecnología, manteniendo su motor y mejorando comodidad 
            y control.
          </p>
          <h5>Precio <span>$8,341</span></h5>

        </div>
      </div>
    </div>
    <div style="display: flex; justify-content: center; align-items: center;">
      <a href="{{ route('catalogo') }}">
        <button class="btn">Ver el catálogo de motos</button><br>
      </a>
    </div>

  <div id="imageModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImg">
    <div id="caption"></div>
  </div>

  <script>
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");
    const captionText = document.getElementById("caption");
    const closeBtn = document.querySelector(".close");
    
    // Get all images and add click event
    const images = document.querySelectorAll(".room__card__image img");
    images.forEach((img) => {
      img.onclick = function () {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
      };
    });
    
    // Close the modal
    closeBtn.onclick = function () {
      modal.style.display = "none";
    };
    modal.onclick = function () {
      modal.style.display = "none";
    };
    </script>

</section>