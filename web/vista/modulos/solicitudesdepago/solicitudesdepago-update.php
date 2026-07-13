<?php

require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Solicitud de Pago: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href=''>Panel Solicitudes de Pago Detalle</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Solicitud de Pago: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </header>
    <input type="hidden" id="indice" value="<?php echo $indice; ?>">
    <div class="container-xxl px-4 mt-4">

        <nav class="nav nav-borders">
            <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelInstructivo('1')">Detalles....</a>
            <a class="nav-link" id="p2" onclick="toggleNavPanelInstructivo('2')">Archivos Adjuntos</a>
        </nav>

        <hr class="mt-0 mb-4">


        <div class="card mb-3">
            <div id="nav1">

                <div class="card-body">
                    <div class="row gx-3">
                        <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                            <div class="form-group mb-3">
                                <label class="small mb-1 is-required">Booking</label>
                                <input type="text" class="form-control" id="booking" disabled>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                            <div class="form-group mb-3">
                                <label class="small mb-1 is-required">Estado</label>
                                <select class="form-select" id="estado">
                                    <option value="0">Selecione</option>
                                    <option value="1">Borrador</option>
                                    <option value="2">Enviado</option>
                                    <option value="3">Anulada</option>
                                    <option value="4">Pagada</option>
                                </select>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                            <div class="form-group mb-3">
                                <label class="small mb-1 is-required">Prioridad</label>
                                <select class="form-select" id="prioridad">
                                    <option value="0">Selecione</option>
                                    <option value="1">Alta</option>
                                    <option value="2">Media</option>
                                    <option value="3">Baja</option>
                                </select>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                            <div class="form-group mb-3">
                                <label class="small mb-1 is-required">Tipo Embarque</label>
                                <input type="text" class="form-control" id="" disabled>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                            <div class="row gx-2">
                                <div class="col-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Nro OT</label>
                                        <input type="text" class="form-control" id="ot" disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Instructivo</label>
                                        <input type="text" class="form-control" id="instructivo" disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nave -->
                        <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="addon-motonave">Nave:</span>
                                <input type="text" class="form-control" id="motonave" aria-label="Motonave" aria-describedby="addon-wrapping" disabled>
                            </div>
                        </div>
                        <!-- Cliente -->
                        <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="addon-cliente">Cliente:</span>
                                <input type="text" class="form-control" id="cliente" aria-label="Cliente" aria-describedby="addon-wrapping" disabled>
                            </div>
                        </div>
                        <!-- Broker -->
                        <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="addon-broker">Broker:</span>
                                <input type="text" class="form-control" id="nombrebroker" aria-label="Broker" aria-describedby="addon-broker" disabled>
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="row gx-3">
                        <div class="col-xl-8">
                            <div class="row gx-3">
                                <!-- Servicio -->
                                <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Servicio</label>
                                        <select class="form-select" id="servicio"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <!-- Tipo Servicio -->
                                <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Tipo Servicio</label>
                                        <select class="form-select" id="tiposervicio"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-xl-9">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Preveedor</label>
                                        <select class="form-select" id="proveedor" onchange="actbanco()"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-xl-3">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">RUT</label>
                                        <input type="text" class="form-control" id="rut" disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-xl-12">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Correo</label>
                                        <input type="text" class="form-control" id="correo">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                        <div id="correoHelp" class="form-text">Si necesita agregar mas correos, separa por coma</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="row gx-3">
                                <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Banco</label>
                                        <!--select class="form-select" id="banco" onchange="acttipocuenta()"></select 46280343-->
                                        <input type="text" class="form-control" id="banco" disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Tipo Cuenta</label>
                                        <input type="text" class="form-control" id="tipocuenta" disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Nro. Cuenta</label>
                                        <input type="text" class="form-control" id="cuenta" disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <!-- Cantidad -->
                                <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Cantidad</label>
                                        <input type="text" class="form-control" id="cantidad">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <!-- Monto -->
                                <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Monto</label>
                                        <input type="text" class="form-control" id="monto">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label class="small mb-1 is-required">Notas</label>
                                <textarea rows="3" class="form-control" style="width: 100%; box-sizing: border-box;" id="notas"></textarea>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-outline-dark" href=''>Return Back</a>
                    <button class="btn btn-success" type="button" onclick="grabarSolicitudDetalle(); ">Actualizar</button>
                </div>
            </div>

            <div id="nav2">
                <div class="card-body">
                    <div class="row gx-3">
                        <div class="col-12 col-sm-6 col-md-2 col-xl-2">

                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header  ">
                                    <div class="row">
                                        <div class="col-12"><strong>Adjuntos</strong></div>

                                    </div>
                                </div>
                                <div class="card-body" id="blq4">

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalleAdjuntos">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Nombre</th>

                                                    <th>Actions</th>

                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>


                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <hr>
                                        </div>
                                        <div class="col-10"></div>
                                        <div class="col-2"> <button type="button" class="btn btn-primary align-items-end" onclick="agregarAdjunto()">Agregar Adjunto</button></div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</main>


<div class="modal fade" id="modalAdjunto">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- Cabecera del modal -->
            <div class="modal-header">
                <h4 class="modal-title">Ingreso Documento Adjuntos</h4>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Cuerpo del modal -->
            <div class="modal-body">
                <form id="formSubirArchivo" enctype="multipart/form-data">
                    <div class="row">

                        <div class="col-12">
                            <div class="form-group">
                                <label for="exampleInputUsername1">Nombre</label>
                                <input type="text" class="form-control" id="nombreadjunto" value="">
                            </div>
                        </div>

                    </div>

                    <hr>
                    <div class="form-group"> <input type="file" name="archivo" id="archivo"> </div>
                </form>
                <!--input type="file" id="fileInput" -->
                <hr>
                <!--button type="button" id="convertButton" class="btn btn-primary" onclick="regBase();">Subir Archivo</button-->
                <div class="text-end"><button type="button" class="btn btn-primary" id="btnSubir" onclick="subirAdj()">Subir Archivo</button></div>

                <div id="response"></div>


            </div>


        </div>
    </div>
</div>
<script>
    window.addEventListener("load", function() {
        cargaSolicitudespagoupdate();
    });
</script>