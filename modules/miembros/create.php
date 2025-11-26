<?php
include_once 'includes/auth-check.php';
include_once 'config/database.php';
include_once 'models/Member.php';

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

// Obtener datos para los dropdowns
$paises_query = "SELECT * FROM paises ORDER BY nombre";
$estados_civiles_query = "SELECT * FROM estados_civiles ORDER BY nombre";
$generos_query = "SELECT * FROM generos ORDER BY nombre";
$tipos_persona_query = "SELECT * FROM tipos_persona ORDER BY nombre";
$estados_miembro_query = "SELECT * FROM estados_miembro ORDER BY nombre";

$paises = $db->query($paises_query)->fetchAll(PDO::FETCH_ASSOC);
$estados_civiles = $db->query($estados_civiles_query)->fetchAll(PDO::FETCH_ASSOC);
$generos = $db->query($generos_query)->fetchAll(PDO::FETCH_ASSOC);
$tipos_persona = $db->query($tipos_persona_query)->fetchAll(PDO::FETCH_ASSOC);
$estados_miembro = $db->query($estados_miembro_query)->fetchAll(PDO::FETCH_ASSOC);

$message = '';
$error = '';

// Procesar formulario
if ($_POST) {
  // Asignar valores
  $member->nombre = $_POST['nombre'];
  $member->apellido = $_POST['apellido'];
  $member->id_pais = $_POST['id_pais'];
  $member->dui = $_POST['dui'];
  $member->edad = $_POST['edad'];
  $member->id_estado_civil = $_POST['id_estado_civil'];
  $member->id_genero = $_POST['id_genero'];
  $member->id_tipo_persona = $_POST['id_tipo_persona'];
  $member->bautizado = isset($_POST['bautizado']) ? 1 : 0;
  $member->id_estado_miembro = $_POST['id_estado_miembro'];
  $member->creado_por = $_SESSION['user_id'];

  // Validar que el DUI no exista
  if ($member->duiExists()) {
    $error = "El DUI ya existe en la base de datos.";
  } else {
    // Crear el miembro
    if ($member->create()) {
      $message = "Miembro creado exitosamente.";
      // Limpiar formulario
      $_POST = array();
    } else {
      $error = "Error al crear el miembro.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nuevo Miembro - Sistema Iglesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <?php include 'includes/header.php'; ?>

  <div class="container mt-4">
    <div class="row">
      <div class="col-md-8 mx-auto">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title mb-0">
              <i class="fas fa-user-plus"></i> Nuevo Miembro
            </h4>
          </div>
          <div class="card-body">
            <?php if ($message): ?>
              <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre"
                      value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>"
                      required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="apellido" class="form-label">Apellido *</label>
                    <input type="text" class="form-control" id="apellido" name="apellido"
                      value="<?php echo isset($_POST['apellido']) ? $_POST['apellido'] : ''; ?>"
                      required>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="dui" class="form-label">DUI *</label>
                    <input type="text" class="form-control" id="dui" name="dui"
                      value="<?php echo isset($_POST['dui']) ? $_POST['dui'] : ''; ?>"
                      pattern="[0-9]{8}-[0-9]{1}"
                      placeholder="00000000-0" required>
                    <div class="form-text">Formato: 00000000-0</div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="id_pais" class="form-label">Nacionalidad *</label>
                    <select class="form-select" id="id_pais" name="id_pais" required>
                      <option value="">Seleccionar país</option>
                      <?php foreach ($paises as $pais): ?>
                        <option value="<?php echo $pais['id_pais']; ?>"
                          <?php echo (isset($_POST['id_pais']) && $_POST['id_pais'] == $pais['id_pais']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($pais['nombre']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad"
                      value="<?php echo isset($_POST['edad']) ? $_POST['edad'] : ''; ?>"
                      min="1" max="120">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="mb-3">
                    <label for="id_estado_civil" class="form-label">Estado Civil</label>
                    <select class="form-select" id="id_estado_civil" name="id_estado_civil">
                      <option value="">Seleccionar</option>
                      <?php foreach ($estados_civiles as $ec): ?>
                        <option value="<?php echo $ec['id_estado_civil']; ?>"
                          <?php echo (isset($_POST['id_estado_civil']) && $_POST['id_estado_civil'] == $ec['id_estado_civil']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($ec['nombre']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="mb-3">
                    <label for="id_genero" class="form-label">Género *</label>
                    <select class="form-select" id="id_genero" name="id_genero" required>
                      <option value="">Seleccionar</option>
                      <?php foreach ($generos as $genero): ?>
                        <option value="<?php echo $genero['id_genero']; ?>"
                          <?php echo (isset($_POST['id_genero']) && $_POST['id_genero'] == $genero['id_genero']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($genero['nombre']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="id_tipo_persona" class="form-label">Tipo de Persona *</label>
                    <select class="form-select" id="id_tipo_persona" name="id_tipo_persona" required>
                      <option value="">Seleccionar</option>
                      <?php foreach ($tipos_persona as $tp): ?>
                        <option value="<?php echo $tp['id_tipo_persona']; ?>"
                          <?php echo (isset($_POST['id_tipo_persona']) && $_POST['id_tipo_persona'] == $tp['id_tipo_persona']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($tp['nombre']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="id_estado_miembro" class="form-label">Estado de Miembro *</label>
                    <select class="form-select" id="id_estado_miembro" name="id_estado_miembro" required>
                      <option value="">Seleccionar</option>
                      <?php foreach ($estados_miembro as $em): ?>
                        <option value="<?php echo $em['id_estado_miembro']; ?>"
                          <?php echo (isset($_POST['id_estado_miembro']) && $_POST['id_estado_miembro'] == $em['id_estado_miembro']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($em['nombre']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="bautizado" name="bautizado"
                    value="1" <?php echo (isset($_POST['bautizado']) && $_POST['bautizado']) ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="bautizado">
                    ¿Está bautizado?
                  </label>
                </div>
              </div>

              <div class="d-flex justify-content-between">
                <a href="list.php" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver a la lista
                </a>
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Guardar Miembro
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Formato automático para DUI
    document.getElementById('dui').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      if (value.length > 8) {
        value = value.substring(0, 8) + '-' + value.substring(8, 9);
      }
      e.target.value = value;
    });
  </script>
</body>

</html>