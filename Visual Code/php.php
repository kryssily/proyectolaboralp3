<?php

$titulo    = "Coordinación Académica y Administración de Insumos";
$seccion   = isset($_GET["seccion"]) ? $_GET["seccion"] : "inicio";
$fecha     = date("d/m/Y");
$hora      = date("H:i");


$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $insumo   = trim($_POST["insumo"]);
    $cantidad = $_POST["cantidad"];
    $tipo     = $_POST["tipo"];

    if ($insumo == "" || $cantidad <= 0) {
        $mensaje = "Faltan datos o la cantidad no es válida.";
    } else {
        $mensaje = "Se registró: $insumo, cantidad $cantidad, tipo $tipo.";
    }
    $seccion = "insumos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
</head>
<body>
    <p>Conectando con la página principal...</p>
    <p>Fecha: <?php echo $fecha; ?> · Hora: <?php echo $hora; ?></p>

    <!-- Aquí el PHP manda al HTML -->
    <script>
        window.location.href = "principal.html?seccion=<?php echo $seccion; ?>&mensaje=<?php echo urlencode($mensaje); ?>";
    </script>

    <noscript>
        <a href="principal.html">Entrar a la página</a>
    </noscript>
</body>
</html>