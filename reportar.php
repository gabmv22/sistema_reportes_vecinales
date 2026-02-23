<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli("sql113.infinityfree.com", "if0_41222477", "123456sistema", "if0_41222477_reportes");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $categoria = $_POST["categoria"];
    $descripcion = $_POST["descripcion"];
    $direccion = $_POST["direccion"];

    if (!empty($nombre) && !empty($categoria) && !empty($descripcion) && !empty($direccion)) {

        $stmt = $conexion->prepare("INSERT INTO reportes (nombre, categoria, descripcion, direccion) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $categoria, $descripcion, $direccion);
        $stmt->execute();

        $mensaje = "Reporte enviado correctamente.";
        $tipo_mensaje = "success";

    } else {
        $mensaje = "Todos los campos son obligatorios.";
        $tipo_mensaje = "danger";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrar Problema</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">
    <span class="navbar-brand fw-bold">
      Sistema de Reportes Vecinales
    </span>

    <div class="ms-auto">
      <a href="reportar.php" class="btn btn-outline-light btn-sm me-2">
        Registrar
      </a>
      <a href="ver_reportes.php" class="btn btn-warning btn-sm">
        Ver Reportes
      </a>
    </div>
  </div>
</nav>

<!-- CONTENIDO -->
<div class="container mt-5">

  <div class="text-center mb-4">
    <h1 class="fw-bold">Registrar Problema</h1>
    <p class="text-muted">
      Ayúdanos a mejorar tu comunidad reportando cualquier situación.
    </p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg border-0 rounded-4 p-4">

        <!-- MENSAJE -->
        <?php if ($mensaje != "") { ?>
          <div class="alert alert-<?php echo $tipo_mensaje; ?> text-center">
            <?php echo $mensaje; ?>
          </div>
        <?php } ?>

        <form method="POST">

          <div class="mb-3">
            <label class="form-label fw-semibold">Tu nombre</label>
            <input type="text" name="nombre" class="form-control rounded-3" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Categoría</label>
            <select name="categoria" class="form-select rounded-3" required>
              <option value="">Seleccione...</option>
              <option>Alumbrado público</option>
              <option>Basura</option>
              <option>Fuga de agua</option>
              <option>Seguridad</option>
              <option>Calles dañadas</option>
              <option>Otros</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Descripción</label>
            <textarea name="descripcion" class="form-control rounded-3" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Dirección o referencia</label>
            <input type="text" name="direccion" class="form-control rounded-3" required>
          </div>

          <button type="submit" class="btn btn-primary w-100 rounded-3">
            Enviar Reporte
          </button>

        </form>

      </div>
    </div>
  </div>

</div>

</body>
</html>