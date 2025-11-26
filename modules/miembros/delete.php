<?php
include_once '../../../includes/auth-check.php';
include_once '../../../config/database.php';
include_once '../../../models/Member.php';

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

// Obtener ID del miembro
$member->id_miembro = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no especificado.');

// Verificar que el miembro existe
if (!$member->readOne()) {
  die('ERROR: Miembro no encontrado.');
}

// Procesar eliminación
if ($_POST && isset($_POST['confirm'])) {
  // Eliminar (marcar como inactivo)
  if ($member->delete()) {
    header("Location: ../miembros/list.php?message=Miembro eliminado exitosamente");
    exit();
  } else {
    header("Location: ../miembros/list.php?error=Error al eliminar el miembro");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eliminar Miembro - Sistema Iglesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <?php include 'includes/header.php'; ?>

  <div class="container mt-4">
    <div class="row">
      <div class="col-md-6 mx-auto">
        <div class="card">
          <div class="card-header bg-danger text-white">
            <h4 class="card-title mb-0">
              <i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
            </h4>
          </div>
          <div class="card-body">
            <div class="alert alert-warning">
              <h5>¿Estás seguro de que deseas eliminar este miembro?</h5>
              <p class="mb-0"><strong>Miembro:</strong> <?php echo htmlspecialchars($member->nombre . " " . $member->apellido); ?></p>
              <p class="mb-0"><strong>DUI:</strong> <?php echo htmlspecialchars($member->dui); ?></p>
            </div>

            <p class="text-muted">
              <small>
                <i class="fas fa-info-circle"></i>
                El miembro será marcado como inactivo en el sistema.
              </small>
            </p>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id=" . $member->id_miembro); ?>">
              <div class="d-flex justify-content-between">

                <a href="../miembros/list.php" class="btn btn-secondary">
                  <i class="fas fa-times"></i> Cancelar
                </a>
                <button type="submit" name="confirm" value="1" class="btn btn-danger">
                  <i class="fas fa-trash"></i> Sí, Eliminar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>