<?php
include_once 'includes/auth-check.php';
include_once 'config/database.php';
include_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Sistema Iglesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="#">Sistema Iglesia</a>
      <div class="navbar-nav ms-auto">
        <span class="navbar-text me-3">
          Hola, <?php echo $_SESSION['user_name']; ?>
        </span>
        <a class="nav-link" href="logout.php">Cerrar Sesión</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h2>Dashboard Principal</h2>

    <div class="row mt-4">
      <!-- Tarjetas de módulos -->
      <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
          <div class="card-body">
            <h5 class="card-title">Miembros</h5>
            <p class="card-text">Gestión de miembros y nómina</p>
            <a href="members.php" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
          <div class="card-body">
            <h5 class="card-title">Finanzas</h5>
            <p class="card-text">Control de ingresos y egresos</p>
            <a href="#" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
          <div class="card-body">
            <h5 class="card-title">Inventario</h5>
            <p class="card-text">Gestión de artículos y movimientos</p>
            <a href="#" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card text-white bg-secondary">
          <div class="card-body">
            <h5 class="card-title">Actividades</h5>
            <p class="card-text">Calendario y eventos</p>
            <a href="#" class="btn btn-light">Acceder</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Información del usuario -->
    <div class="card mt-4">
      <div class="card-header">
        Información de Usuario
      </div>
      <div class="card-body">
        <p><strong>Nombre:</strong> <?php echo $_SESSION['user_name']; ?></p>
        <p><strong>Email:</strong> <?php echo $_SESSION['user_email']; ?></p>
        <p><strong>Roles:</strong> <?php echo implode(', ', $_SESSION['user_roles']); ?></p>
      </div>
    </div>
  </div>
</body>

</html>