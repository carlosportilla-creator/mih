<?php
require "includes/detacceso.php";
require "includes/header.php";
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;
?>

<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="briefcase"></i>
                            </div>
                            Panel Control Guias
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">

                        <?php
                        $auxDspCrear = "1";
                        if ($auxDspCrear == "1") : ?>
                            <a class="btn btn-sm btn-light text-primary" onclick="btnEncabezadoControlembarque()">
                                <i data-feather="plus" class="me-1"></i> <strong>Crear Encabezado</strong>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <nav class="mt-3 rounded" aria-label="breadcrumb">
                    <ol class="breadcrumb px-3 py-2 rounded mb-0">
                        <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo-update-<?php echo $indice; ?>">OT: <?php echo $indice; ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Panel Control Guias</li>
                    </ol>
                </nav>
            </div>
        </div>
    </header>


    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">
        <!-- Example DataTable for Dashboard Demo-->

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>Panel Control Guias</div>
                <div class="form-group mb-0">
                    <div class="input-group">
                        <select class="form-select" id="tipoDocumento">
                            <option value="">Seleccione DUS</option>
                        </select>
                        <button class="btn btn-sm btn-blue" type="button" onclick="descargarDUSAT()">
                            <i data-feather="download" class="me-1"></i> Descargar DUS AT
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-light text-truncate mb-0" style="width: 100%">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 100px;">OT</th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 30px;">Manifiesto</th>
                                <th scope="col">Tipo Carga</th>
                                <th scope="col">Cantidad Declarada vs Recepcionada</th>
                                <th scope="col" style="width: 30px;">Total Kilos Brutos</th>
                                <th scope="col" style="width: 30px;">Total Kilos Netos</th>
                                <th scope="col" style="width: 10px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" id="ot-declarado" class="form-control-plaintext p-0" disabled readonly>
                                </td>
                                <td>
                                    <input type="text" id="cliente-declarado" class="form-control-plaintext p-0" disabled readonly>
                                </td>
                                <td>
                                    <input type="text" id="manifiesto-declarado" class="form-control-plaintext p-0" disabled readonly>
                                </td>
                                <td>
                                    <select class="form-control-plaintext p-1" id="tipo-declarado" disabled>
                                        <option value="0">No Ingresado</option>
                                        <option value="2">Contenedor</option>
                                        <option value="1">Camara</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="cantidad-declarado" class="form-control-plaintext p-0" disabled readonly>
                                </td>
                                <td>
                                    <input type="text" id="totalkb-declarado" class="form-control-plaintext p-0" disabled readonly>
                                </td>
                                <td>
                                    <input type="text" id="totalkn-declarado" class="form-control-plaintext p-0" disabled readonly>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-blue" type="button" id="btnCuadrar" onclick="btnactcuadrar()">
                                        <i data-feather="check" class="me-1"></i>CUADRAR
                                    </button>
                                    <!-- Role 13 carlos Orellana  - Opercaiones CAOR-->
                                    <?php if ($_SESSION["rol"] == "1" || $_SESSION["rol"] == "2" || $_SESSION["rol"] == "13" || $_SESSION["rol"] == "8" || $_SESSION["rol"] == "17" || $_SESSION["rol"] == "19" || $_SESSION["rol"] == "20") { ?>
                                        <button class="btn btn-sm btn-red" type="button" id="btnDesCuadrar" onclick="btndesactcuadrar()"><i data-feather="check" class="me-1"></i>Descuadrar</button>
                                    <?php } ?>


                                </td>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Tabla Control Guias</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-truncate" style="width: 100%" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">Id</th>
                                <th scope="col" style="width: 30px;">Guia</th>
                                <th scope="col" style="width: 30px;">Contenedor</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col">Variedad</th>
                                <th scope="col" style="width: 30px;">Tipo Carga</th>
                                <th scope="col" style="width: 20px;">Cajas</th>
                                <th scope="col" style="width: 20px;">Pallets</th>
                                <th scope="col" style="width: 20px;">K. Netos</th>
                                <th scope="col" style="width: 20px;">K. Brutos</th>
                                <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>

        <div class="card card-icon lift lift-sm mb-4">
            <div class="row g-0">
                <div class="col-auto card-icon-aside bg-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-compass text-white-50">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                    </svg>
                </div>
                <div class="col">
                    <div class="card-body py-5 overflow-x-auto">
                        <h5 class="card-title text-primary mb-2">Información de Contenedores (Frecuencia):</h5>
                        <p class="card-text mb-1 small" id="resumen-contenedores-badge">
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Opcion B: Tabla de Archivos AT -->

    </div>
</main>

<div class="modal fade" id="modalCuadrar" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">MODULO CUADRAR CARGA</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                        <div class="form-group mb-3">

                            <div class="input-group">
                                <p>
                                    Esta Ud. a punto de cuadrar, ¿esta seguro?
                                </p>
                            </div>
                        </div>
                    </div>



                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">CERRAR</button>
                <button class="btn btn-blue" type="button" onclick="actCuadratura()">CUADRAR</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDesCuadrar" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">MODULO CUADRAR CARGA</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                        <div class="form-group mb-3">

                            <div class="input-group">
                                <p>
                                    Esta Ud. a punto de volver atras la cuadratura, ¿esta seguro?
                                </p>
                            </div>
                        </div>
                    </div>



                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">CERRAR</button>
                <button class="btn btn-blue" type="button" onclick="actCuadraturades()">VOLVER ATRAS CUADRATURA</button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="indice" value="<?php echo $indice; ?>">

<input type="hidden" id="cantidadposible">

<input type="hidden" id="cantidadusada">


<script>
    window.addEventListener("load", function() {
        cargaGuiasControlembarque();
    });
</script>



<?php require "includes/footer.php"; ?>