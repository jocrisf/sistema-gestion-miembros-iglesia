<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/dashboard.php">
      <i class="fas fa-church"></i> Sistema Iglesia
    </a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <!-- Tu módulo -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">
            <i class="fas fa-users"></i> Seguridad & Miembros
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/proyecto_iglesia/modules/seguridad/dashboard.php">Dashboard</a></li>
            <li><a class="dropdown-item" href="/proyecto_iglesia/modules/seguridad/miembros/list.php">Miembros</a></li>
            <li><a class="dropdown-item" href="/proyecto_iglesia/modules/seguridad/usuarios/list.php">Usuarios</a></li>
            <li><a class="dropdown-item" href="/proyecto_iglesia/modules/seguridad/auditoria/bitacora.php">Auditoría</a></li>
          </ul>
        </li>

        <!-- Módulos futuros -->
        <li class="nav-item">
          <a class="nav-link" href="#">
            <i class="fas fa-money-bill-wave"></i> Finanzas (Próximo)
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">
            <i class="fas fa-calendar-alt"></i> Operaciones (Próximo)
          </a>
        </li>
      </ul>

      <!-- Usuario -->
      <div class="navbar-nav">
        <span class="navbar-text me-3">
          <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
        </span>
        <a class="nav-link" href="/logout.php">
          <i class="fas fa-sign-out-alt"></i> Salir
        </a>
      </div>
    </div>
  </div>
</nav>