<?php session_start();
$usuario_logeado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mikorin</title>
  <link rel="stylesheet" href="css/reset.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/fonts.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="css/body.css" />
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




  
 
  <!-- body -->
 <section class="banner-principal">
   <img src="img/banner1.jpg" alt="Dale estilo a tu paso" />
   <div class="boton-banner">
     <a href="novedades.php">Descubre la colección</a>
   </div>
 </section>

<!-- Sección de Novedades -->
<section class="novedades">
  <h2 class="titulo-novedades">NOVEDADES</h2>

  <div class="productos-novedades">
    <!-- Producto 1 -->
    <div class="producto">
      <img src="img/img-duo.jpg" alt="El dúo">
      <h3>El dúo</h3>
      <p class="precio">$25</p>
        <button class="btn-verde agregar-carrito"
          data-nombre="El dúo"
          data-precio="25"
          data-imagen="img/img-duo.jpg">Añadir al carrito</button>
    </div>

    <!-- Producto 2 -->
    <div class="producto">
      <img src="img/imagen-duo2.jpg" alt="Pasitos con Cuento">
      <h3>Pasitos con Cuento</h3>
      <p class="precio">$25</p>
        <button class="btn-verde agregar-carrito"
          data-nombre="Pasitos con Cuento"
          data-precio="25"
          data-imagen="img/imagen-duo2.jpg">Añadir al carrito</button>
    </div>

    <!-- Producto 3 -->
    <div class="producto">
      <img src="img/img-duo3.jpg" alt="Pasitos con Cuento2">
      <h3>Pasitos con Cuento</h3>
      <p class="precio">$25</p>
        <button class="btn-verde agregar-carrito"
          data-nombre="Pasitos con Cuento"
          data-precio="25"
          data-imagen="img/img-duo3.jpg">Añadir al carrito</button>
    </div>
  </div>

<!-- Botón Mostrar Más -->
<div class="mostrar-mas-contenedor">
  <a href="novedades.php" class="btn-gris">Mostrar más</a>
</div>

</section>










<section class="seccion-ofertas">
  <div class="contenedor-ofertas">
    <!-- Carrusel de imágenes -->
    <div class="carrusel">
      <div class="carrusel-track">
        <img src="img/img-ruleta1.png" alt="Oferta 1">
        <img src="img/img2-ruleta1.png" alt="Oferta 2">
        <img src="img/img3-ruleta3.png" alt="Oferta 3">
        <img src="img/img-ruleta1.png" alt="Oferta 1">
        <img src="img/img2-ruleta1.png" alt="Oferta 2">
        <img src="img/img3-ruleta3.png" alt="Oferta 3">
        <img src="img/img3-ruleta3.png" alt="Oferta 3">
        <img src="img/img-ruleta1.png" alt="Oferta 1">
        <img src="img/img2-ruleta1.png" alt="Oferta 2">
        <img src="img/img3-ruleta3.png" alt="Oferta 3">
        
        <!-- Puedes seguir agregando imágenes -->
      </div>
    </div>

    <!-- Bloque derecho de texto -->
    <div class="bloque-texto">
      <h4>EDICIÓN LIMITADA</h4>
      <h2>OFERTAS</h2>
      <h2>MIKORIN</h2>
      <a href="ofertas.php" class="boton-ver">Ver ofertas</a>
    </div>
  </div>
</section>





<section class="porque-mikorin">
  <h2>¿Por qué Mikorin?</h2>
  
  <div class="caracteristicas">
    <div class="caracteristica">
      <img src="img/icono-calidad.png" alt="Materiales" />
      <p>Materiales de calidad</p>
    </div>
    
    <div class="caracteristica">
      <img src="img/icono-hilo.png" alt="Precisión" />
      <p>Hechos con precisión</p>
    </div>
    
    <div class="caracteristica">
      <img src="img/icono-detello.png" alt="Estilo" />
      <p>Diseño que resalta tu estilo</p>
    </div>
  </div>
  
  <a href="sobre-nosotros.php" class="boton-conocenos">Conócenos</a>
</section>








<section class="seccion-amor">
  <div class="contenedor-amor">
    
    <!-- Carrusel con 2 imágenes -->
    <div class="carrusel-amor">
      <div class="carrusel-track-amor">
        <img src="img/img-ruleta2.png" alt="Bambú 1">
        <img src="img/img2-ruleta2.png" alt="Bambú 2">
        <img src="img/img-ruleta2.png" alt="Bambú 3">
        <img src="img/img2-ruleta2.png" alt="Bambú 4">
        <img src="img/img-ruleta2.png" alt="Bambú 5">
        <img src="img/img2-ruleta2.png" alt="Bambú 6">
        
      </div>
    </div>

    <!-- Texto a la derecha -->
    <div class="texto-amor">
      <h4>HECHAS CON AMOR</h4>
      <h2>HECHAS CON</h2>
      <h2>BAMBÚ</h2>
    </div>

  </div>
</section>







<section class="descuento-primera-compra">
  <p class="linea-superior">10% de descuento</p>
  <p class="linea-inferior">en tu primera compra</p>
</section>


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
