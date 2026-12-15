<?php
/**
 * ============================================================
 * BARRA DE NAVEGACIÓN UNIFICADA DE ADMINISTRACIÓN
 * Proyecto: Patch_BolsaTrabajo (Kombitec)
 * Archivo: public_html/backend/modulo/Patch_BolsaTrabajo/partials/admin_navbar.php
 * ============================================================
 *
 * Variables esperadas (opcionales):
 * $paginaActiva : 'vacantes' | 'postulaciones' | 'reportes' | 'plantillas'
 */

$paginaActiva = $paginaActiva ?? '';
$nombreAdminActual = function_exists('adminNombre') ? adminNombre() : 'Administrador';
$correoAdminActual = function_exists('adminCorreo') ? adminCorreo() : '';

function inicialesNavbar(string $nombre): string {
    $nombre = trim($nombre);
    if ($nombre === '') return 'A';
    $partes = preg_split('/\s+/', $nombre);
    $res = mb_substr($partes[0], 0, 1);
    if (count($partes) > 1) {
        $res .= mb_substr($partes[count($partes) - 1], 0, 1);
    }
    return mb_strtoupper($res);
}
?>
<nav class="patch-navbar" id="patchAdminNavbar">
    <div class="patch-navbar-container">

        <!-- LOGO E IDENTIDAD CORPORATIVA -->
        <a href="Admin_BolsaTrabajo.php" class="patch-navbar-brand" title="Ir al panel principal de Bolsa de Trabajo">
            <span class="patch-navbar-logo-icon">
                <i class="fa fa-briefcase"></i>
            </span>
            <span class="patch-navbar-brand-text">
                <span class="patch-navbar-brand-name">KOMBITEC</span>
                <span class="patch-navbar-brand-subtitle">Bolsa de Trabajo</span>
            </span>
        </a>

        <!-- PESTAÑAS PRINCIPALES DE NAVEGACIÓN -->
        <ul class="patch-navbar-nav" id="patchNavbarNav">
            <li class="patch-nav-item">
                <a href="Admin_BolsaTrabajo.php" class="patch-nav-link <?php echo $paginaActiva === 'vacantes' ? 'active' : ''; ?>">
                    <i class="fa fa-briefcase"></i>
                    <span>Vacantes</span>
                </a>
            </li>
            <li class="patch-nav-item">
                <a href="Admin_Postulaciones.php" class="patch-nav-link <?php echo $paginaActiva === 'postulaciones' ? 'active' : ''; ?>">
                    <i class="fa fa-users"></i>
                    <span>Postulaciones</span>
                </a>
            </li>
            <li class="patch-nav-item">
                <a href="Admin_Reportes.php" class="patch-nav-link <?php echo $paginaActiva === 'reportes' ? 'active' : ''; ?>">
                    <i class="fa fa-chart-pie"></i>
                    <span>Reportes y Estadísticas</span>
                </a>
            </li>
            <li class="patch-nav-item">
                <a href="Admin_Plantillas_Correo.php" class="patch-nav-link <?php echo $paginaActiva === 'plantillas' ? 'active' : ''; ?>">
                    <i class="fa fa-envelope-open-text"></i>
                    <span>Plantillas de Correo</span>
                </a>
            </li>
        </ul>

        <!-- HERRAMIENTAS Y PERFIL DEL ADMINISTRADOR -->
        <div class="patch-navbar-tools">

            <!-- ACCIÓN RÁPIDA: EXPORTAR A EXCEL -->
            <button
                type="button"
                class="patch-navbar-btn-export"
                onclick="typeof abrirModalExportar === 'function' ? abrirModalExportar() : window.location.href='Admin_Postulaciones.php'"
                title="Descargar datos en Excel"
            >
                <i class="fa fa-file-excel"></i>
                <span>Exportar Excel</span>
            </button>

            <!-- ENLACE AL PORTAL PÚBLICO -->
            <a href="../../../BolsaDeTrabajo.php" target="_blank" class="patch-navbar-btn-portal" title="Abrir portal de empleo de cara al postulante">
                <i class="fa fa-arrow-up-right-from-square"></i>
                <span class="hide-mobile">Ver portal</span>
            </a>

            <!-- MENÚ DE USUARIO AUTENTICADO -->
            <details class="patch-navbar-user" id="patchNavbarUserMenu">
                <summary aria-label="Abrir menú de usuario">
                    <span class="patch-navbar-user-avatar">
                        <?php echo htmlspecialchars(inicialesNavbar($nombreAdminActual), ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <span class="patch-navbar-user-name">
                        <?php echo htmlspecialchars($nombreAdminActual, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <i class="fa fa-chevron-down patch-navbar-user-arrow" aria-hidden="true"></i>
                </summary>

                <div class="patch-navbar-dropdown">
                    <div class="patch-navbar-dropdown-info">
                        <strong><?php echo htmlspecialchars($nombreAdminActual, ENT_QUOTES, 'UTF-8'); ?></strong>
                        <span><?php echo htmlspecialchars($correoAdminActual !== '' ? $correoAdminActual : 'Sesión activa', ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <ul class="patch-navbar-dropdown-menu">
                        <li>
                            <a href="../../../BolsaDeTrabajo.php" target="_blank">
                                <i class="fa fa-globe"></i>
                                <span>Ver Bolsa de Trabajo</span>
                            </a>
                        </li>
                        <li>
                            <a href="../../../cerrar_sesion.php" class="logout">
                                <i class="fa fa-sign-out-alt"></i>
                                <span>Cerrar sesión</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </details>

            <!-- BOTÓN HAMBURGUESA PARA PANTALLAS PEQUEÑAS -->
            <button type="button" class="patch-navbar-toggle" id="patchNavbarToggle" aria-label="Abrir menú de navegación">
                <i class="fa fa-bars"></i>
            </button>

        </div>

    </div>
</nav>

<script>
(function() {
    // Cerrar menú de usuario al hacer clic fuera
    var navUserMenu = document.getElementById('patchNavbarUserMenu');
    if (navUserMenu) {
        document.addEventListener('click', function(e) {
            if (!navUserMenu.contains(e.target)) {
                navUserMenu.removeAttribute('open');
            }
        });
    }

    // Toggle de navegación móvil
    var toggleBtn = document.getElementById('patchNavbarToggle');
    var navMenu = document.getElementById('patchNavbarNav');
    if (toggleBtn && navMenu) {
        toggleBtn.addEventListener('click', function() {
            navMenu.classList.toggle('open');
            var isOpen = navMenu.classList.contains('open');
            var icon = toggleBtn.querySelector('i');
            if (icon) {
                icon.className = isOpen ? 'fa fa-xmark' : 'fa fa-bars';
            }
        });
    }
})();
</script>
