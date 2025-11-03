<!DOCTYPE html>
<html lang="es-AR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cantina Chichilo de Buenos Aires – Desde 1956</title>
  <link rel="stylesheet" href="estilos.css" />
  <link rel="icon" href="chichilo-red.png" />
</head>
<body>

  <header class="header">
    <div class="container bar">
      <a class="logo-text" href="#">
        CHICHILO
      </a>
      <nav class="nav">
        <a href="#menu">Menú</a>
        <a href="#reservas" class="btn btn--ghost">Reservar</a>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <img class="hero__logo" src="chichilo-red.png" alt="Logo Cantina Italiana Chichilo" />
      <h1 class="hero__title">La cantina italiana de La Paternal, desde 1956</h1>
      <p class="hero__subtitle">
        Pastas, mar y clásicos como <strong>caracoles a la bordalesa</strong>, 
        <strong>rabas a la Calabria</strong> y <strong>tiramisú</strong>.
      </p>
      <div class="hero__cta">
        <a class="btn" href="https://wa.me/541150200152" target="_blank" rel="noopener">Reservar por WhatsApp</a>
        <a class="btn btn--line" href="tel:+541145841263">Llamar 011 4584-1263</a>
      </div>
    </div>
  </section>

  <section id="menu" class="section carta">
  <h2>Especialidades de la Casa</h2>
  <p class="lead">Los clásicos que representan a Cantina Chichilo desde 1956.</p>

  <div class="carta-grid">

    <article class="plato">
      <img src="caracoles.jpeg" alt="Caracoles a la Bordalesa" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Caracoles a la Bordalesa</h3>
        <p class="plato__desc">
          Preparados al estilo tradicional con vino tinto, ajo y hierbas. 
          Una receta histórica de la familia Chichilo.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="rabas.jpeg" alt="Rabas a la Calabria" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Rabas a la Calabria</h3>
        <p class="plato__desc">
          Calamares tiernos y dorados, con un toque del sur de Italia.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="tiramisu.jpg" alt="Tiramisú Calabrés" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Tiramisú Calabrés</h3>
        <p class="plato__desc">
          Postre emblemático, con mascarpone, café y cacao, en su versión familiar.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="calamaris.jpeg" alt="Calamarettis a la Escarpeta" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Calamarettis a la Escarpeta</h3>
        <p class="plato__desc">
          Calamarcitos en salsa suave, especialidad marinera de la casa.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="mondongo.jpeg" alt="Mondongo a la Italiana" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Mondongo a la Italiana</h3>
        <p class="plato__desc">
          Tradicional guiso italiano con tomate, garbanzos y condimentos caseros.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="riñones.JPG" alt="Riñones al Vino Blanco" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Riñones al Vino Blanco</h3>
        <p class="plato__desc">
          Una receta clásica del menú original, con vino blanco y perejil fresco.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="fideos verdeo.jpg" alt="Tallarines al Verdeo con Longaniza" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Tallarines al Verdeo con Longaniza</h3>
        <p class="plato__desc">
          Pastas caseras con salsa de verdeo y longaniza artesanal.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="fusiles.jpeg" alt="Fusiles al Ferretto" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Fusiles al Ferretto</h3>
        <p class="plato__desc">
          Pasta típica calabresa, amasada a mano, servida con salsas tradicionales.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="gambas.jpeg" alt="Gambas al Ajillo" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Gambas al Ajillo</h3>
        <p class="plato__desc">
          Camarones salteados con aceite de oliva, ajo y guindilla, al estilo mediterráneo.
        </p>
      </div>
    </article>

    <article class="plato">
      <img src="quinoto.jpeg" alt="Quinotos al Ron con Helado" class="plato__img">
      <div class="plato__info">
        <h3 class="plato__nombre">Quinotos al Ron con Helado</h3>
        <p class="plato__desc">
          Quinotos caseros al ron, servidos con helado de americana.
        </p>
      </div>
    </article>

  </div>
</section>


    <section class="section">
      <h2>Galería</h2>
      <div class="gallery">
        <img loading="lazy" src="salon.jpg" alt="Salón principal de la cantina" />
        <img loading="lazy" src="picada.jpeg" alt="Picada italiana en mostrador" />
        <img loading="lazy" src="fideos.jpg" alt="Tallarines caseros con salsa" />
        <img loading="lazy" src="paella.jpg" alt="Paella de mariscos servida" />
      </div>
    </section>
  </main>

<section id="contacto" class="section contacto">
  <h2 class="texto-reserva">Hacé tu reserva</h2>
  <p class="lead">Completá el formulario y te confirmamos tu mesa a la brevedad.</p>

  <form action="script.php" method="POST" class="contact-form">
    <div class="form-grid">
      <div>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>
      </div>
      <div>
        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" required>
      </div>
      <div>
        <label for="email">Correo</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div>
        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" required>
      </div>
      <div>
        <label for="hora">Hora</label>
        <input type="time" id="hora" name="hora" required>
      </div>
      <div>
        <label for="personas">Personas</label>
        <input type="number" id="personas" name="personas" min="1" max="20" required>
      </div>
    </div>

    <label for="mensaje">Mensaje</label>
    <textarea id="mensaje" name="mensaje" rows="3" placeholder="Opcional..."></textarea>

    <div class="actions">
      <button type="submit" class="btn">Enviar reserva</button>
      <a href="https://wa.me/541150200152" class="btn btn--line" target="_blank">WhatsApp</a>
    </div>
  </form>
</section>  

<?php
$conexion = new mysqli("localhost", "root", "", "chichilo");
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
  echo "<p style='color:red'>Error de conexión: ".htmlspecialchars($conexion->connect_error)."</p>";
} else {
  $sql = "SELECT id, nombre, telefono, email, fecha, hora, mensaje, fecha_registro
          FROM reservas
          ORDER BY fecha_registro DESC, fecha DESC, hora DESC";

  $res = $conexion->query($sql);

  echo '<section class="section reservas-lista">';
  echo '  <h2>Reservas actuales</h2>';

  if ($res && $res->num_rows > 0) {

    echo '<div class="tabla-reservas"><table>';
    echo '  <thead>
              <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Mensaje</th>
                <th>Registrado</th>
              </tr>
            </thead><tbody>';

    while ($row = $res->fetch_assoc()) {
      $fechaBonita = $row['fecha'] ? date('d/m/Y', strtotime($row['fecha'])) : '-';
      $horaBonita  = $row['hora']  ? date('H:i',    strtotime($row['hora']))  : '-';
      $regBonita   = $row['fecha_registro'] ? date('d/m/Y H:i', strtotime($row['fecha_registro'])) : '-';

      echo '<tr>';
      echo '  <td>'.htmlspecialchars($row['id']).'</td>';
      echo '  <td>'.htmlspecialchars($row['nombre']).'</td>';
      echo '  <td>'.htmlspecialchars($row['telefono']).'</td>';
      echo '  <td>'.htmlspecialchars($row['email']).'</td>';
      echo '  <td>'.htmlspecialchars($fechaBonita).'</td>';
      echo '  <td>'.htmlspecialchars($horaBonita).'</td>';
      echo '  <td>'.nl2br(htmlspecialchars($row['mensaje'])).'</td>';
      echo '  <td>'.htmlspecialchars($regBonita).'</td>';
      echo '</tr>';
    }

    echo '  </tbody></table></div>';

  } else {
    echo "<p>No hay reservas registradas todavía.</p>";
  }

  echo '</section>';
  $conexion->close();
}
?>



  <footer class="footer">
    <div class="container footer__grid">
      <section>
        <h3>Redes</h3>
        <ul class="list">
          <li><a href="https://www.instagram.com/cantinachichilook" target="_blank" rel="noopener">Instagram @cantinachichilook</a></li>
          <li><a href="https://wa.me/541150200152" target="_blank" rel="noopener">WhatsApp 11 5020-0152</a></li>
          <li><a href="mailto:cantinachichilo@cantinachichilo.com.ar">cantinachichilo@cantinachichilo.com.ar</a></li>
          <li><a href="tel:+541145841263">Tel: 011 4584-1263</a></li>
        </ul>
      </section>

      <section>
        <h3>Ubicación</h3>
        <p>
          Camarones 1901, esquina Terrero 2006<br />
          La Paternal, CABA (1416), Argentina
        </p>
        <p class="mt-1">
          <a class="btn btn--mini" target="_blank" rel="noopener"
             href="https://www.google.com/maps/search/?api=1&query=Camarones+1901,+CABA">
            Ver en Google Maps
          </a>
        </p>
      </section>

      <section>
        <h3>Horarios</h3>
        <ul class="list">
          <li><strong>Jueves a Sábado:</strong> 20:30–00:00</li>
          <li><strong>Sábado y Domingo:</strong> 12:30–14:30</li>
        </ul>
      </section>
    </div>

      <center>
      <li><strong>Hecho por GAITAN, CONTRERAS.</strong></li>
      </center>

  </footer>

</body>
</html>

