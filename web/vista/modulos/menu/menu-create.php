<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>

<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"> <i data-feather="users"></i></div>
                            Crear Menu
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="menu">Panel Menus</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear Menu</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>


    <div class="container-xxl px-4 mt-4">
        <div class="row">
            <div class="col-lg-4 mb-3">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="h5">Crear Menu</h3>

                            <p class="mt-1 text-muted">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi voluptatem, sequi velit labore rem asperiores? Consequatur atque beatae molestiae enim esse, porro et a aliquid culpa similique labore alias quas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 mb-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6 col-sm-6 form-group mb-3">
                                <div class="form-group">
                                    <label class="small mb-1">Nonbre Menu</label>
                                    <input type="text" class="form-control" id="nuevoNombre" placeholder="Ingresar " required>
                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-6 form-group mb-3">
                                <div class="form-group">
                                    <label class="small mb-1">Nombre Padre</label>
                                    <select class="form-select" name="nuevoPadre" id="nuevoPadre" onchange="validarPadre()">
                                        <?php require "includes/menu/menuselect.php"; ?>
                                    </select>

                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-6 form-group mb-3">
                                <div class="form-group">
                                    <label class="small mb-1">Icono</label>
                                    <input type="text" class="form-control" id="nuevoIcono">
                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-6 form-group mb-3" id="dspTitulo" style="display: none;">
                                <div class="form-group">
                                    <label class="small mb-1">Titulo</label>
                                    <input type="text" class="form-control" id="nuevoTitulo">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-light" href="">Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="storeMenu()">Crear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require "includes/footer.php"; ?>