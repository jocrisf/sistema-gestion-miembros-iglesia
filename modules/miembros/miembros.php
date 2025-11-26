<?php
// Solo necesitas 3 niveles hacia arriba, no 4
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/models/member.php';
require_once ROOT_PATH . '/includes/auth-check.php';

// Configuración de la base de datos
$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

// Mostrar mensajes de éxito/error
$message = isset($_GET['message']) ? $_GET['message'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

$stmt = $member->read();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Miembros - Sistema Iglesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <?php include 'includes/header.php'; ?>

  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Gestión de Miembros</h2>
      <a href="/modules/seguridad/miembros/create.php" class="btn btn-primary">Nuevo Miembro</a>
    </div>

    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Lista de Miembros</h5>
      </div>

      <!-- MENSAJES DE ALERTA -->
      <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
          <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
          <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>


      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>DUI</th>
                <th>País</th>
                <th>Edad</th>
                <th>Género</th>
                <th>Bautizado</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($row['apellido']); ?></td>
                  <td><?php echo htmlspecialchars($row['dui']); ?></td>
                  <td><?php echo htmlspecialchars($row['pais']); ?></td>
                  <td><?php echo htmlspecialchars($row['edad']); ?></td>
                  <td><?php echo htmlspecialchars($row['genero']); ?></td>
                  <td>
                    <?php if ($row['bautizado']): ?>
                      <span class="badge bg-success">Sí</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">No</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="badge bg-info"><?php echo htmlspecialchars($row['estado_miembro']); ?></span>
                  </td>
                  <td>

                    <a href="edit.php?id=<?php echo $row['id_miembro']; ?>"
                      class="btn btn-sm btn-warning">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="delete.php?id=<?php echo $row['id_miembro']; ?>"
                      class="btn btn-sm btn-danger"
                      onclick="return confirm('¿Estás seguro de eliminar este miembro?')">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
// ...