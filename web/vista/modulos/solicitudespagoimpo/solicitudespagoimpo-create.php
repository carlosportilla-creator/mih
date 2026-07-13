<?php

require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

$btnDisabled = 'disabled'; // Por defecto en creación
$btnAnularDisabled = 'disabled';
?>
<style>
    /* Estilos para el Floating Action Button del Menú de Administración */
    #action-toggle {
        position: fixed;
        bottom: 80px;
        right: 30px;
        z-index: 1050;
    }

    .toggle-btn {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background-color: #0061f2;
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 97, 242, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }

    .toggle-btn:hover {
        transform: scale(1.1) rotate(15deg);
        background-color: #004ebc;
        box-shadow: 0 6px 16px rgba(0, 97, 242, 0.5);
    }

    .toggle-btn i {
        width: 24px;
        height: 24px;
    }

    /* Ajustes para el Offcanvas de Administración */
    .offcanvas-end-custom {
        width: 380px !important;
        border-left: 4px solid #f4a100;
    }

    .icon-xl {
        width: 32px;
        height: 32px;
        stroke-width: 1.5;
    }

    .btn-tool-custom {
        border: 2px dashed #dee2e6;
        transition: all 0.2s ease;
    }

    .btn-tool-custom:hover {
        border-style: solid;
        border-color: #69707a;
        background-color: #f8f9fa;
    }
</style>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Solicitud de Pago
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='solicitudespagoimpo'>Panel Solicitudes de Pago Importación</a></li>
                                <li class="breadcrumb-item"><a href='solicitudespagoimpoimpo-detalle-<?php echo $indice; ?>'>Panel SPs Impo OT <?php echo $indice; ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear SP</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <input type="hidden" id="indice" value="<?php echo $indice; ?>">
    <div class="container-xxl px-4 mt-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span>Formulario de Solicitud de Pago | OT <?php echo $indice; ?></span>
                <div>
                    <button type="button" class="btn btn-dark btn-sm align-items-end" disabled><i class="fas fa-plus me-2"></i>Adjuntar Documento</button>
                </div>
            </div>

            <div class="card-body">
                <div class="row gx-3">
                    <!-- Instructivo -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Instructivo</label>
                            <select class="form-select" id="instructivo" onchange="actconbooking()"></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Booking -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Booking</label>
                            <select class="form-select" id="booking" disabled></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Nro OT -->
                    <div class="col-12 col-sm-12 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Nro OT</label>
                            <input type="text" class="form-control" id="ot" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Estado -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Estado</label>
                            <select class="form-select" id="estado" disabled>
                                <option value="1">Borrador</option>
                                <option value="2">Enviado</option>
                                <option value="3">Anulada</option>
                                <option value="4">Pagada</option>
                            </select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Nave -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Nave</label>
                            <input type="text" class="form-control" id="motonave" aria-label="Motonave" aria-describedby="addon-wrapping" disabled>
                        </div>
                    </div>
                    <!-- Cliente | RUT Cliente | Broker -->
                    <div class="col-12 col-sm-12 col-md-8 col-xl-5">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Cliente y RUT Cliente</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control w-75" id="cliente" aria-label="Cliente" aria-describedby="addon-wrapping" disabled>
                                <input type="text" class="form-control w-25" id="rut_cliente" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Broker (Despachador Aduanero) -->
                    <div class="col-12 col-sm-12 col-md-4 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Broker</label>
                            <input type="text" class="form-control" id="nombrebroker" disabled>
                        </div>
                    </div>
                    <!-- Preveedor -->
                    <div class="col-12 col-sm-12 col-md-8 col-xl-5">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Preveedor y RUT Preveedor</label>
                            <div class="input-group mb-3">
                                <select class="form-select w-75" id="proveedor" onchange="actbanco()"></select>
                                <input type="text" class="form-control w-25" id="rut" disabled>
                            </div>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>


                    <div class="col-12 col-sm-6 col-md-2 col-xl-2 " style="display: none;">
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
                    <div class="col-6 col-sm-6 col-md-2 col-xl-2" style="display: none;">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Tipo Embarque</label>
                            <input type="text" class="form-control" id="tipoembarque" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-12 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Banco Preveedor</label>
                            <select class="form-select" id="banco" onchange="acttipocuenta()"></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Tipo Cuenta Preveedor</label>
                            <select class="form-select" id="tipocuenta" onchange="actcuenta()"></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Nro. Cuenta Preveedor</label>
                            <select class="form-select" id="cuenta"></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Correo -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-5">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Correo Destinatarios</label>
                            <input type="text" class="form-control" id="correo">
                            <small class="invalid-feedback">Error en este Campo</small>
                            <div id="correoHelp" class="form-text">Si necesita agregar mas correos, separa por coma</div>
                        </div>
                    </div>

                    <hr class="mt-0 mb-4">

                    <!-- Servicio -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Servicio</label>
                            <select class="form-select" id="servicio"></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <!-- Tipo Servicio -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Tipo Servicio</label>
                            <select class="form-select" id="tiposervicio"></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Cantidad -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Cantidad</label>
                            <input type="number" class="form-control" id="cantidad">
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Monto -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Monto</label>
                            <input type="number" class="form-control" id="monto">
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group mb-3">
                            <label class="small mb-1 ">Notas</label>
                            <textarea rows="3" class="form-control" style="width: 100%; box-sizing: border-box;" id="notas"></textarea>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light border-top-0 d-flex justify-content-between align-items-center py-3">
                <!-- Regresar (Secundario) -->
                <a class="btn btn-outline-dark btn-sm shadow-none" href="solicitudespagoimpoimpo-detalle-<?php echo $indice; ?>">
                    <i data-feather="arrow-left" class="me-1"></i> Regresar
                </a>

                <!-- Acción Principal (Destacada) -->
                <button class="btn btn-success btn-lg px-4 shadow" type="button" onclick="grabarSolicitudDetalle();">
                    <i data-feather="plus-circle" class="me-1"></i> Crear Solicitud
                </button>
            </div>
        </div>
    </div>
</main>
<?php if ($_SESSION["rol"] == "1") { ?>
    <!-- Contenedor del toggle y sidebar -->
    <div id="action-toggle">
        <!-- Botón toggle flotante -->
        <button class="toggle-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#rightSidebar"
            aria-controls="rightSidebar">
            <i data-feather="settings"></i>
        </button>

        <!-- Sidebar derecho -->
        <div class="offcanvas offcanvas-end offcanvas-end-custom m-1 rounded overflow-hidden" tabindex="-1" id="rightSidebar"
            aria-labelledby="rightSidebarLabel">

            <div class="offcanvas-header bg-light border-bottom">
                <div class="d-flex align-items-center">
                    <div class="icon-stack bg-primary-soft text-primary me-2">
                        <i data-feather="settings"></i>
                    </div>
                    <h5 class="offcanvas-title fw-bold m-0" id="rightSidebarLabel">ADMIN ACTIONS</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column h-100 p-0">
                <div class="bg-gray-100 p-3 border-bottom">
                    <div class="small fw-bold text-uppercase text-muted mb-3">
                        <i data-feather="terminal" class="me-1"></i> Testing & Debugging
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-white btn-tool-custom w-100 py-3 text-center" type="button" id="btnTest" onclick="proceso('7_test'); ">
                                <i data-feather="mail" class="mb-2 text-primary"></i>
                                <div class="small fw-500">Test Envío</div>
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-white btn-tool-custom w-100 py-3 text-center" type="button" id="btnTestAnular" onclick="proceso('7_test_anulacion'); " title="Probar formato de correo de anulación">
                                <i data-feather="x-square" class="mb-2 text-danger"></i>
                                <div class="small fw-500">Test Anular</div>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-3 mt-auto bg-light border-top text-center">
                    <div class="small text-muted italic">
                        <i data-feather="info" class="me-1" style="width: 12px;"></i> Solo visible para Webmaster
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script>
    window.addEventListener("load", function() {
        cargaSolicitudespagocreate();
    });
</script>