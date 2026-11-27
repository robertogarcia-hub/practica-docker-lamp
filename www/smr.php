<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi servidor LAMP</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
    .caja { background: #fff; padding: 24px; border-radius: 8px; max-width: 600px; }
  </style>
</head>
<body>
  <div class="caja">
    <h1>Mi servidor LAMP</h1>
    <h2>Servicios en Red 2° SMR</h2>
    <p>Administrador: RGB</p>
    <h3>Información del servidor</h3>
    <?php
    echo "<p>Fecha: " . date("d/m/Y") . "</p>";
    echo "<p>PHP: " . PHP_VERSION . "</p>";
    echo "<p>Servidor: " . $_SERVER["SERVER_SOFTWARE"] . "</p>";
    echo "<p>Contenedor: " . gethostname() . "</p>";
    ?>
    <a href="servicios.php">Directorio de servicios</a>
  </div>
</body>
</html>