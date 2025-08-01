<?php session_start();
$usuario_logeado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Novedades - Mikorin</title>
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
  <link rel="stylesheet" href="css/preguntas.css" />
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




 <section class="faq-section">
  <div class="faq-header">
    <h2 class="faq-title">PREGUNTAS FRECUENTES</h2>
  </div>
  <div class="faq-container">
    
    <div class="faq-item">
      <h3 class="faq-question">¿Cómo puedo personalizar mis calcetines?</h3>
      <div class="faq-content">
        <span class="faq-number">1</span>
        <p class="faq-text">Ofrecemos opciones de diseño, materiales y colores para que cada par sea único. Solo dinos que tienes en mente y nosotros lo hacemos realidad</p>
      </div>
    </div>

    <div class="faq-item">
      <h3 class="faq-question">¿Cuáles son los materiales disponibles?</h3>
      <div class="faq-content">
        <span class="faq-number">2</span>
        <p class="faq-text">Trabajamos con bambú y algodón, dependiendo de la preferencia del cliente. Ambos son cómodos, frescos y de alta calidad.</p>
      </div>
    </div>

    <div class="faq-item">
      <h3 class="faq-question">¿Dónde puedo recoger mi pedido o cómo funciona la entrega?</h3>
      <div class="faq-content">
        <span class="faq-number">3</span>
        <p class="faq-text">Contamos con puntos de encuentro en distintas zonas y opción de entrega a domicilio. Coordinamos contigo para que el proceso sea más fácil y cómodo.</p>
      </div>
    </div>

    <div class="faq-item">
      <h3 class="faq-question">¿Tienen tallas específicas o es talla única?</h3>
      <div class="faq-content">
        <span class="faq-number">4</span>
        <p class="faq-text">Ofrecemos diferentes tallas para que se ajusten perfectamente a cada cliente. ¡Queremos que tu experiencia sea lo más cómoda posible!</p>
      </div>
    </div>

  </div>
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
