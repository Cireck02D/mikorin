<?php session_start();
$usuario_logeado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ofertas - Mikorin</title>
  <link rel="stylesheet" href="css/reset.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/fonts.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="css/modal-menu.css" />
  <link rel="stylesheet" href="css/novedades.css" />
  <link rel="stylesheet" href="css/modal-usuario.css">
  <link rel="stylesheet" href="css/flotante.css">
  <link rel="stylesheet" href="css/modal-contacto.css">
  <link rel="stylesheet" href="css/modal-carrito.css">
</head>
<body>

 <!-- HEADER -->
  <header class="header">

    <!-- Vista Escritorio -->
    <div class="header-top">
       <a href="index.php">
         <img src="img/logo.png" alt="Logo Mikorin" class="logo" />
       </a>

      <div class="acciones">
        <!-- Barra de búsqueda -->
        <div class="busqueda">
          <input type="text" placeholder="Buscar producto" />
          <button>
            <img src="img/icono-buscar.png" alt="Buscar" />
          </button>
        </div>

        <!-- Botón cuenta -->
        <button class="icono-btn btnUsuario">
          <img src="img/icono-cuenta.png" alt="Cuenta" />
        </button>


        <!-- Botón carrito -->
       <!-- Botón carrito con contador adaptado -->
      <div class="contenedor-carrito">
       <button class="icono-btn">
         <img src="img/icono-carrito.png" alt="Carrito" />
          <span id="contadorCarrito" style="position: absolute; top: 0; right: 0; background: red; color: white; font-size: 12px; padding: 2px 6px; border-radius: 50%;">0</span>
       </button>
      </div>

      </div>
    </div>

    <!-- Menú principal -->
    <nav class="menu-principal">
      <ul>
        <li><a href="productos.php">Productos</a></li>
        <li><a href="novedades.php">Novedades</a></li>
        <li><a href="sobre-nosotros.php">Sobre nosotros</a></li>
        <li><a href="regalos.php">Regalos</a></li>
      </ul>
    </nav>

    <!-- Vista móvil -->
    <div class="header-top-movil">
      <button class="menu-btn">
        <img src="img/menu-icon.png" alt="Menú" />
      </button>

      <img src="img/logo.png" alt="Logo Mikorin" class="logo-movil" />

      <div class="iconos-derecha-movil">
        <button class="icono-btn btnUsuario" >
          <img src="img/icono-cuenta.png" alt="Cuenta" />
        </button>
      <!-- Botón carrito -->
       <!-- Botón carrito con contador adaptado -->
      <div class="contenedor-carrito">
       <button class="icono-btn">
         <img src="img/icono-carrito.png" alt="Carrito" />
          <span id="contadorCarrito" style="position: absolute; top: 0; right: 0; background: red; color: white; font-size: 12px; padding: 2px 6px; border-radius: 50%;">0</span>
       </button>
      </div>
      </div>
    </div>

    <!-- Búsqueda móvil -->
    <div class="busqueda-movil">
      <div class="busqueda">
        <input type="text" placeholder="Buscar producto" />
        <button>
          <img src="img/icono-buscar.png" alt="Buscar" />
        </button>
      </div>
    </div>

  </header>




  <!-- SECCIÓN DE NOVEDADES -->
<div class="novedades-container" style="width: 100vw; margin-left: calc(-50vw + 50%);">
    <!-- Título -->
  <h2 class="novedades-title">OFERTAS</h2>
  <!-- Banner principal -->
  <section class="novedades-banner" aria-label="Banner principal novedades">
    <img src="img/ofertas.jpg" alt="Banner principal de novedades" />
  </section>
  
  <!-- Grid de productos -->
<div class="novedades-grid" aria-label="Lista de novedades">

  <article class="novedades-producto" role="group" aria-labelledby="nov1-title">
    <div class="product-image-wrapper" aria-hidden="true">
      <img src="img/tormenta.jpg" alt="Tormenta" loading="lazy" />
      <div class="discount-badge" aria-label="15 por ciento de descuento"><span>15%</span></div>
    </div>
    <h3 id="nov1-title">Tormenta</h3>
    <div class="xprecio2">
      <span class="xprecio-original">$ 25</span>
      <span class="xprecio-descuento">$ 21.5</span>
    </div>
    <button class="btn-verde agregar-carrito" data-nombre="Tormenta" data-precio="21.5" data-imagen="img/tormenta.jpg">Añadir al carrito</button>
  </article>

  <article class="novedades-producto" role="group" aria-labelledby="nov2-title">
    <div class="product-image-wrapper" aria-hidden="true">
      <img src="img/tormenta2.jpg" alt="Tormenta" loading="lazy" />
      <div class="discount-badge" aria-label="30 por ciento de descuento"><span>30%</span></div>
    </div>
    <h3 id="nov2-title">Tormenta</h3>
    <div class="xprecio2">
      <span class="xprecio-original">$ 25</span>
      <span class="xprecio-descuento">$ 17.5</span>
    </div>
    <button class="btn-verde agregar-carrito" data-nombre="Tormenta" data-precio="17.5" data-imagen="img/tormenta2.jpg">Añadir al carrito</button>
  </article>

  <article class="novedades-producto" role="group" aria-labelledby="nov3-title">
    <div class="product-image-wrapper" aria-hidden="true">
      <img src="img/degradados.jpg" alt="Degradados hope" loading="lazy" />
      <div class="discount-badge" aria-label="10 por ciento de descuento"><span>10%</span></div>
    </div>
    <h3 id="nov3-title">Degradados hope</h3>
    <div class="xprecio2">
      <span class="xprecio-original">$ 20</span>
      <span class="xprecio-descuento">$ 18</span>
    </div>
    <button class="btn-verde agregar-carrito" data-nombre="Degradados hope" data-precio="18" data-imagen="img/degradados.jpg">Añadir al carrito</button>
  </article>

  <article class="novedades-producto" role="group" aria-labelledby="nov4-title">
    <div class="product-image-wrapper" aria-hidden="true">
      <img src="img/capibara.jpg" alt="Capibara x2" loading="lazy" />
      <div class="discount-badge" aria-label="15 por ciento de descuento"><span>15%</span></div>
    </div>
    <h3 id="nov4-title">Capibara x2</h3>
    <div class="xprecio2">
      <span class="xprecio-original">$ 20</span>
      <span class="xprecio-descuento">$ 17</span>
    </div>
    <button class="btn-verde agregar-carrito" data-nombre="Capibara x2" data-precio="17" data-imagen="img/capibara.jpg">Añadir al carrito</button>
  </article>

  <article class="novedades-producto" role="group" aria-labelledby="nov5-title">
    <div class="product-image-wrapper" aria-hidden="true">
      <img src="img/flores.jpg" alt="Flores y puntitos" loading="lazy" />
      <div class="discount-badge" aria-label="20 por ciento de descuento"><span>20%</span></div>
    </div>
    <h3 id="nov5-title">Flores y puntitos</h3>
    <div class="xprecio2">
      <span class="xprecio-original">$ 25</span>
      <span class="xprecio-descuento">$ 16</span>
    </div>
    <button class="btn-verde agregar-carrito" data-nombre="Flores y puntitos" data-precio="16" data-imagen="img/flores.jpg">Añadir al carrito</button>
  </article>

  <article class="novedades-producto" role="group" aria-labelledby="nov6-title">
    <div class="product-image-wrapper" aria-hidden="true">
      <img src="img/hipernacion.jpg" alt="Hibernación" loading="lazy" />
      <div class="discount-badge" aria-label="10 por ciento de descuento"><span>10%</span></div>
    </div>
    <h3 id="nov6-title">Hibernación</h3>
    <div class="xprecio2">
      <span class="xprecio-original">$ 25</span>
      <span class="xprecio-descuento">$ 22.5</span>
    </div>
    <button class="btn-verde agregar-carrito" data-nombre="Hibernación" data-precio="22.5" data-imagen="img/hipernacion.jpg">Añadir al carrito</button>
  </article>

</div>

<!-- Botón mostrar más -->
<button class="novedades-btn-mostrar" type="button" aria-label="Mostrar más novedades">Mostrar más</button>


  
  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-superior">
      <!-- Redes sociales -->
      <div class="footer-col redes-sociales">
        <a href="#"><img src="img/icono-ig.png" alt="Instagram" /></a>
        <a href="#"><img src="img/icono-face.png" alt="Facebook" /></a>
        <a href="#"><img src="img/icono-correo.png" alt="Correo" /></a>
        <a href="#"><img src="img/icono-whats.png" alt="WhatsApp" /></a>
      </div>

      <!-- Enlaces de nosotros -->
      <div class="footer-col">
        <h4>NOSOTROS</h4>
        <ul>
          <li><a href="sobre-nosotros.php">Sobre Mikorin</a></li>
          <li><a href="sobre-nosotros.php">Nuestra historia</a></li>
          <li><a href="sobre-nosotros.php">Sustentabilidad</a></li>
          <li><a href="sobre-nosotros.php">Términos y condiciones</a></li>
        </ul>
      </div>

      <!-- Enlaces de ayuda -->
      <div class="footer-col">
        <h4>AYUDA</h4>
        <ul>
          <li><a href="centrodeayuda.php">Envíos y devoluciones</a></li>
          <li><a href="preguntas.php">Preguntas frecuentes</a></li>
          <li><a href="centrodeayuda.php">Mis pedidos</a></li>
          <li><a href="centrodeayuda.php">Devoluciones</a></li>
        </ul>
      </div>

      <!-- Atención al cliente -->
      <div class="footer-col atencion">
        <h4>ATENCIÓN A CLIENTE</h4>
        <button class="btn-contacto">Contáctanos</button>

        <p><strong>Horario de atención:</strong><br>Lunes a Viernes de 9:00 a 18:00 h.</p>
      </div>
    </div>

    <div class="footer-inferior">
      <!-- Métodos de pago -->
      <div class="pago">
        <p>Métodos de pago</p>
        <div class="metodos">
          <img src="img/icono-visa.png" alt="Visa" />
          <img src="img/icono-master.png" alt="Mastercard" />
          <img src="img/icono-oxxo.png" alt="OXXO" />
        </div>
        <p>© Mikorin 2025</p>
      </div>

      <!-- Logo -->
      <div class="logo-footer">
        <img src="img/logo.png" alt="Mikorin" />
      </div>
    </div>
  </footer>













  <!-- Modal del menú móvil -->
<div id="menuModal" class="modal-menu">
  <div class="modal-contenido">
    <div class="modal-header"></div>
    <div class="modal-body">
      <ul>
        <li><a href="productos.php" class="cerrar-menu">Productos</a></li>
        <li><a href="novedades.php" class="cerrar-menu">Novedades</a></li>
        <li><a href="sobre-nosotros.php" class="cerrar-menu">Sobre nosotros</a></li>
        <li><a href="regalos.php" class="cerrar-menu">Regalos</a></li>
      </ul>
    </div>
  </div>
</div>







<!-- Modal de usuario -->
<div id="usuarioModal" class="modal-usuario">
  <div class="modal-contenido-usuario">
    <div class="modal-header"></div>
    <div class="modal-body" id="usuarioOpciones">
      <!-- Aquí se cargará dinámicamente el contenido vía AJAX -->
    </div>
  </div>
</div>

<!-- Asegúrate que esto esté dentro del <body>, pero fuera de <main> si quieres que se mantenga fuera del contenido -->
<div class="contenedor-flotante">
  <div class="boton-flotante">
    <img src="img/isotipo.png" alt="Usuario">
  </div>
</div>


<!-- Modal de contacto -->
<div id="contactoModal" class="modal-contacto">
  <div class="modal-contenido">
    <div class="modal-header">
      <h2>Contáctanos</h2>
    </div>
    <form id="formContacto"> <!-- ← Agregado el formulario -->
      <div class="modal-body">
        <label>Su nombre:</label>
        <input type="text" name="nombre" required>

        <label>Solicitante:</label>
        <input type="text" name="solicitante" required>

        <label>Teléfono:</label>
        <input type="tel" name="telefono" required>

        <label>Descripción:</label>
        <textarea name="descripcion" rows="4" required></textarea>
      </div>
      <div class="modal-footer">
        <button type="submit">Enviar</button>
      </div>
    </form>
  </div>
</div>


<!-- Modal del carrito -->
<div id="carritoModal" class="modal-carrito">
  <div class="modal-contenido-carrito">
    <div class="modal-header">
       <h5 class="modal-title">Carrito de compras</h5>
    </div>
    <div class="modal-body" id="carritoContenido">
      <!-- Aquí se cargará el contenido dinámicamente -->
    </div>
  </div>
</div>

</body>
<script src="js/modal-menu.js"></script>
<script src="js/modal-usuario.js"></script>
<script src="js/modal-contacto.js"></script>
<script src="js/modal-carrito.js" ></script>



</html>
