<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli($conexion = new mysqli("sql113.infinityfree.com", "if0_41222477", "123456sistema", "if0_41222477_reportes"));

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/* CAMBIAR ESTADO */
if (isset($_GET["resolver"])) {
    $id = $_GET["resolver"];
    $conexion->query("UPDATE reportes SET estado='Resuelto' WHERE id=$id");
}

/* ELIMINAR */
if (isset($_GET["eliminar"])) {
    $id = $_GET["eliminar"];
    $conexion->query("DELETE FROM reportes WHERE id=$id");
}

/* CONTADOR PENDIENTES */
$consulta_pendientes = $conexion->query("SELECT COUNT(*) as total FROM reportes WHERE estado='Pendiente'");
$fila_pendientes = $consulta_pendientes->fetch_assoc();
$total_pendientes = $fila_pendientes["total"];

/* FILTRO */
if (isset($_GET["categoria"]) && $_GET["categoria"] != "") {
    $categoria = $_GET["categoria"];
    $resultado = $conexion->query("SELECT * FROM reportes WHERE categoria='$categoria' ORDER BY fecha DESC");
} else {
    $resultado = $conexion->query("SELECT * FROM reportes ORDER BY fecha DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Reportes</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR IGUAL AL DE REPORTAR -->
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

<div class="container mt-5">

  <div class="text-center mb-4">
    <h1 class="fw-bold">Reportes Registrados</h1>
    <p class="text-muted">
      Gestión y seguimiento de problemas reportados.
    </p>
  </div>

  <!-- CONTADOR -->
  <div class="alert alert-warning text-center shadow-sm">
      Problemas Pendientes: <strong><?php echo $total_pendientes; ?></strong>
  </div>

  <!-- FILTRO BONITO -->
  <div class="card shadow-sm p-3 mb-4">
    <form method="GET" class="row g-2">
      <div class="col-md-10">
        <select name="categoria" class="form-select">
          <option value="">Todas las categorías</option>
          <option>Alumbrado público</option>
          <option>Basura</option>
          <option>Fuga de agua</option>
          <option>Seguridad</option>
          <option>Calles dañadas</option>
          <option>Otros</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">
          Filtrar
        </button>
      </div>
    </form>
  </div>

  <!-- TABLA -->
  <div class="card shadow-lg border-0 rounded-4 p-3">
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Descripción</th>
            <th>Dirección</th>
            <th>Estado</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>

        <?php while($fila = $resultado->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["categoria"]; ?></td>
            <td><?php echo $fila["descripcion"]; ?></td>
            <td><?php echo $fila["direccion"]; ?></td>
            <td>
              <?php if ($fila["estado"] == "Pendiente") { ?>
                <span class="badge bg-warning text-dark">Pendiente</span>
                <a href="?resolver=<?php echo $fila["id"]; ?>" 
                   class="btn btn-success btn-sm ms-2">
                   Resolver
                </a>
              <?php } else { ?>
                <span class="badge bg-success">Resuelto</span>
              <?php } ?>

              <a href="?eliminar=<?php echo $fila["id"]; ?>" 
                 class="btn btn-danger btn-sm ms-2">
                 Eliminar
              </a>
            </td>
            <td><?php echo $fila["fecha"]; ?></td>
          </tr>
        <?php } ?>

        </tbody>
      </table>
    </div>
  </div>

</div>

</body>
</html>