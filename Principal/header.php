<?php
// En el header.php, actualizar la sección del menú de usuario
?>
<!-- Reemplazar la sección del usuario en el navbar -->
<?php if(isset($_SESSION['usuario'])): ?>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['usuario_nombre']; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="perfil.php"><i class="bi bi-person-vcard"></i> Mi perfil</a></li>
            <li><a class="dropdown-item" href="mis_citas.php"><i class="bi bi-calendar-check"></i> Mis citas</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
        </ul>
    </li>
<?php else: ?>
    
<?php endif; ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="LOGO_SPCC.JPG" alt="Logo Alcaldía" height="50">
            <span class="ms-2 text-primary fw-bold">Secretaría de Paz y Cultura Ciudadana - Alcaldía de Cali</span>
            <span class="d-block small text-secondary">Subsecretaría de Derechos Humanos y Construcción de Paz</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="agenda.php">Agenda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="estadisticas.php">Estadísticas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../vista/contacto.php">Contacto</a>
                </li>
                <?php if(isset($_SESSION['usuario'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-success">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['usuario']; ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Cerrar sesión</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>