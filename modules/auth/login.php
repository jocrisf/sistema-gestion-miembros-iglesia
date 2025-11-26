<?php
session_start();
include_once 'config/database.php';
include_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$error = "";

if ($_POST) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  if ($user->login($email, $password)) {
    $_SESSION['user_id'] = $user->id_usuario;
    $_SESSION['user_name'] = $user->nombre_completo;
    $_SESSION['user_email'] = $user->email;
    $_SESSION['user_roles'] = $user->roles;

    header("Location: dashboard.php");
    exit();
  } else {
    $error = "Email o contraseña incorrectos";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistema Iglesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }

    .login-container {
      max-width: 400px;
      margin: 100px auto;
      padding: 20px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="login-container bg-white shadow rounded">
      <h3 class="text-center mb-4">Sistema Iglesia</h3>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
      </form>
    </div>
  </div>
</body>

</html>