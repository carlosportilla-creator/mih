<?php
require 'includes/detacceso.php';
require 'includes/header.php';

// Obtener el ID del menú de la URL
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$indice = substr($url, $pos + 1);
?>

<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="menu"></i>
                            </div>
                            Menu: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="menu">Panel Menus</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Menu: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>


    <!-- Elemento oculto para almacenar el ID del menú -->
    <input type="hidden" id="indice" value="<?php echo $indice; ?>">

    <div class="container-xxl px-4">

        <div class="row">
            <div class="col-lg-4 mb-3">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="h5">Menu: <?php echo $indice; ?></h3>

                            <p class="mt-1 text-muted">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi voluptatem, sequi velit labore rem asperiores? Consequatur atque beatae molestiae enim esse, porro et a aliquid culpa similique labore alias quas.
                            </p>

                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                </svg> Delete
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="deleteModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel">Delete Alert</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Está Eliminado (Nombre y ID), <strong>esta acción no tiene retorno</strong>, está seguro?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                                            <button type="button" class="btn btn-danger">Yes! I Understand</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 mb-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="modNombre">Nombre Menu:</label>
                                    <input type="text" class="form-control" id="modNombre" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="modPadre">Menú Padre:</label>
                                    <select class="form-select" id="modPadre" disabled>
                                        <?php
                                        // Selección de menús disponibles para la relación padre-hijo
                                        require "includes/menu/menuselect.php";
                                        ?>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="modIcono">Ícono:</label>
                                    <input type="text" class="form-control" id="modIcono" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="modTitulo">Título:</label>
                                    <input type="text" class="form-control" id="modTitulo" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="modOrden">Orden:</label>
                                    <input type="text" class="form-control" id="modOrden" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="menu">Return Back</a>
                        <butaton class="btn btn-blue" href="menu-update-<?php echo $indice; ?>">Editar</butaton>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener('load', function() {
        // Llamar a la función de carga al cargar la página
        editMenu();
    });
</script>

<?php
require 'includes/footer.php';
?>