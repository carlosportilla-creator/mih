<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice = $rest;

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="box"></i></div>Registro: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='controlcontenedores'>Control Contenedores</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Registro: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-4">
        <div class="row">
            <div class="col-lg-4">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="h5">Registro: <?php echo $indice; ?></h3>
                            <p class="mt-1 text-muted">Información detallada del Control de Contenedores</p>
                            <ul>
                                <li id="infoInstructivo">Instructivo: </li>
                                <li id="infoEstado">Estado: </li>
                                <li id="infoContenedor">Contenedor: </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <input type="hidden" id="indice" value="<?php echo $indice; ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">ID Instructivo</label>
                                    <input type="text" class="form-control" id='instructivo' placeholder="Instructivo" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Orden de Trabajo (OT)</label>
                                    <input type="text" class="form-control" id='ot' placeholder="OT" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Estado</label>
                                    <input type="text" class="form-control" id='estadoInput' placeholder="Estado" disabled>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cliente</label>
                                    <input type="text" class="form-control" id='nombreCliente' placeholder="Cliente" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Referencia</label>
                                    <input type="text" class="form-control" id='referencia' placeholder="Referencia" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Booking</label>
                                    <input type="text" class="form-control" id='booking' placeholder="Booking" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Número Despacho</label>
                                    <input type="text" class="form-control" id='despacho' placeholder="Número Despacho" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Código Agente</label>
                                    <input type="text" class="form-control" id='agente' placeholder="Código Agente" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">DUS</label>
                                    <input type="text" class="form-control" id='dus' placeholder="DUS" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Contenedor</label>
                                    <input type="text" class="form-control" id='contenedor' placeholder="Contenedor" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href='controlcontenedores'>Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="modulos/controlcontenedores/controlcontenedores.js?v=<?php echo time(); ?>"></script>
<script>
    window.addEventListener("load", function() {
        cargarControlContenedoresDetalle();
    });
</script>

<?php
require 'includes/footer.php';
?>

