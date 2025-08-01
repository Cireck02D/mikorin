<?php session_start();
$usuario_logeado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Productos - Mikorin</title>
  <link rel="stylesheet" href="css/reset.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/fonts.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="css/productos.css" />
  <link rel="stylesheet" href="css/modal-menu.css">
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
        <div class="busqueda">
          <input type="text" placeholder="Buscar producto" />
          <button>
            <img src="img/icono-buscar.png" alt="Buscar" />
          </button>
        </div>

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


<!-- INICIO SECCIÓN DE PRODUCTOS AISLADA -->
<div class="xcontenedor2" style="width: 100vw; margin-left: calc(-50vw + 50%);">
  <section class="xbanner-principal">
    <img src="img/prueba2.png" alt="Dale estilo a tu paso" style="width: 100%" />
  </section>
</div>

<div class="xmain-grid">
  <div class="xcontainer" aria-label="Lista de productos">

    <article class="xproducto" role="group" aria-labelledby="xprod1-title">
      <img src="img/capy.jpg" alt="CapyCute" loading="lazy" />
      <h3 id="xprod1-title">CapyCute</h3>
      <div class="xprecio">$ 25</div>
      <button class="btn-verde agregar-carrito" data-nombre="CapyCute" data-precio="25" data-imagen="img/capy.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/pasitos.jpg" alt="Pasitos con Cuento" loading="lazy" />
      <h3>Pasitos con Cuento</h3>
      <div class="xprecio">$ 25</div>
      <button class="btn-verde agregar-carrito" data-nombre="Pasitos con Cuento" data-precio="25" data-imagen="img/pasitos.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/piesitos.jpg" alt="Piesitos Locos" loading="lazy" />
      <h3>Piesitos Locos</h3>
      <div class="xprecio">$ 25</div>
      <button class="btn-verde agregar-carrito" data-nombre="Piesitos Locos" data-precio="25" data-imagen="img/piesitos.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/duo.jpg" alt="El dúo" loading="lazy" />
      <h3>El dúo</h3>
      <div class="xprecio">$ 25</div>
      <button class="btn-verde agregar-carrito" data-nombre="El dúo" data-precio="25" data-imagen="img/duo.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/tormenta.jpg" alt="Tormenta" loading="lazy" />
      <h3>Tormenta</h3>
      <div class="xprecio">$ 22.5</div>
      <button class="btn-verde agregar-carrito" data-nombre="Tormenta" data-precio="22.5" data-imagen="img/tormenta.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/misifuz.jpg" alt="Misifuz" loading="lazy" />
      <h3>Misifuz</h3>
      <div class="xprecio">$ 30</div>
      <button class="btn-verde agregar-carrito" data-nombre="Misifuz" data-precio="30" data-imagen="img/misifuz.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/tormenta.jpg" alt="Tormenta" loading="lazy" />
      <h3>Tormenta</h3>
      <div class="xprecio">$ 25</div>
      <button class="btn-verde agregar-carrito" data-nombre="Tormenta" data-precio="25" data-imagen="img/tormenta.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/tormenta2.jpg" alt="Tormenta" loading="lazy" />
      <h3>Tormenta</h3>
      <div class="xprecio">$ 22.5</div>
      <button class="btn-verde agregar-carrito" data-nombre="Tormenta" data-precio="22.5" data-imagen="img/tormenta2.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto">
      <img src="img/degradados.jpg" alt="Degradados hope" loading="lazy" />
      <h3>Degradados hope</h3>
      <div class="xprecio">$ 30</div>
      <button class="btn-verde agregar-carrito" data-nombre="Degradados hope" data-precio="30" data-imagen="img/degradados.jpg">Añadir al carrito</button>
    </article>
  </div>

  <aside class="xdestacado-container">

    <article class="xproducto xdestacado xrebajado">
      <img src="img/capibara.jpg" alt="Capibara x2" loading="lazy" />
      <h3>Capibara x2</h3>
      <div class="xprecio">
        <span class="xprecio-original">$ 20</span>
        <span class="xprecio-descuento">$ 17</span>
      </div>
      <button class="btn-verde agregar-carrito" data-nombre="Capibara x2" data-precio="17" data-imagen="img/capibara.jpg">Añadir al carrito</button>
    </article>

    <article class="xproducto xdestacado">
      <img src="img/hipernacion.jpg" alt="Oso & Panda" loading="lazy" />
      <h3>Oso & Panda</h3>
      <div class="xprecio2">
        <span class="xprecio-original">$ 25</span>
        <span class="xprecio-descuento">$ 22.5</span>
      </div>
      <button class="btn-verde agregar-carrito" data-nombre="Oso & Panda" data-precio="22.5" data-imagen="img/hipernacion.jpg">Añadir al carrito</button>
    </article>

  </aside>

  <button class="xbtn-mostrar-contenedor" type="button">Mostrar más</button>
</div>
<!-- FIN SECCIÓN DE PRODUCTOS AISLADA -->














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
