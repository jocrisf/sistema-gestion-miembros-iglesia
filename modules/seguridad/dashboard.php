<?php
include_once __DIR__ . '/../../config/database.php';
include_once __DIR__ . '/../../models/User.php';
include_once __DIR__ . '/../../includes/auth-check.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Seguridad - Sistema Iglesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <?php include __DIR__ . '/../../includes/header.php'; ?>

  <div class="container mt-4">
    <h2>Dashboard - Seguridad & Miembros</h2>

    <div class="row mt-4">
      <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
          <div class="card-body">
            <h5 class="card-title">Miembros</h5>
            <p class="card-text">Gestión de miembros</p>
            <a href="miembros/list.php" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
          <div class="card-body">
            <h5 class="card-title">Usuarios Sistema</h5>
            <p class="card-text">Gestión de usuarios</p>
            <a href="usuarios/list.php" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
          <div class="card-body">
            <h5 class="card-title">Auditoría</h5>
            <p class="card-text">Registros del sistema</p>
            <a href="auditoria/bitacora.php" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card text-white bg-secondary">
          <div class="card-body">
            <h5 class="card-title">Cargos</h5>
            <p class="card-text">Gestión de cargos</p>
            <a href="cargos/gestion.php" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>