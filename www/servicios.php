<?php
$conexion = new mysqli(
    "database",
    getenv("MYSQL_USER"),
    getenv("MYSQL_PASSWORD"),
    getenv("MYSQL_DATABASE")
);

if ($conexion->connect_error) {
    die("<p>Error de conexión a MySQL: " . htmlspecialchars($conexion->connect_error) . "</p>");
}

$conexion->set_charset("utf8mb4");
$resultado = $conexion->query("SELECT nombre, puerto FROM servicios");

echo "<h1>Directorio de servicios</h1>";
echo "<table border='1' cellpadding='6' cellspacing='0'>";
echo "<tr><th>Servicio</th><th>Puerto</th></tr>";

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($fila["nombre"]) . "</td>";
        echo "<td>" . htmlspecialchars((string)$fila["puerto"]) . "</td>";
        echo "</tr>";
    }
}

echo "</table>";
$conexion->close();
?>