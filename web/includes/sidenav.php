<?php
// Definir $page si aún no está definida
if (!isset($page)) {
    $page = basename($_SERVER['REQUEST_URI']); // Esto tomará la URL actual
}
?>

<nav class="sidenav shadow-right sidenav-dark">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionManegeAdmin">
            <!-- Sidenav Menu Heading (Account)-->
            <div class="sidenav-menu-heading d-sm-none">Account</div>
            <!-- Sidenav Link (Alerts)-->
            <a class="nav-link d-sm-none" href="#!">
                <div class="nav-link-icon">
                    <i data-feather="bell"></i>
                </div>
                Alerts
                <span class="badge bg-warning-soft text-warning ms-auto">4 New!</span>
            </a>

            <!-- Sidenav Link (Messages)-->
            <a class="nav-link d-sm-none" href="#!">
                <div class="nav-link-icon">
                    <i data-feather="mail"></i>
                </div>
                Messages
                <span class="badge bg-success-soft text-success ms-auto">2 New!</span>
            </a>
            <div class="sidenav-menu-heading">Core</div>
            <?php if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != 28): ?>
                <!-- Sidenav Menu Heading (Core)-->
                <a class="nav-link <?php echo (isset($page) && $page == "/" ? "active" : "") ?>" href="https://<?php echo $_SERVER["HTTP_HOST"]; ?>/inicio">
                    <div class="nav-link-icon">
                        <i data-feather="activity"></i>
                    </div> Dashboards
                    <span class="badge bg-primary-soft text-primary ms-auto">Updated</span>
                </a>
            <?php endif; ?>

            <!-- Sidenav Heading (Settings)-->
            <?php include "includes/detallemenu.php"; ?>
            <style>
                ::-webkit-scrollbar {
                    display: none;
                }
            </style>

        </div>
    </div>
    <!-- Sidenav Footer-->
    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Conectado como:</div>
            <div class="sidenav-footer-title"> <?php echo $_SESSION["nombre"]; ?></div>
        </div>
    </div>
</nav>