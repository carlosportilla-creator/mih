<?php

require 'includes/detacceso.php';
require 'includes/header.php';

$ruta = isset($_GET["ruta"]) ? rtrim($_GET["ruta"], '/') : "";
$rutas = explode("-", $ruta);
$indice = end($rutas); // Obtiene el último elemento (ej. el '2' de 'solicitudespagoimpo-update-2')
if (!is_numeric($indice)) {
    $indice = ""; // Seguridad
}

$btnDisabled = (isset($arrayencabezado["status"]) && $arrayencabezado["status"] == 4) ? 'disabled' : '';
$btnAnularDisabled = (empty($arrayencabezado["aduanadespacho"]) || $btnDisabled == 'disabled') ? 'disabled' : '';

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
        /* Color distintivo de administración */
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
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Solicitud de Pago: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='solicitudespagoimpo'>Panel Solicitudes de Pago Importación</a></li>
                                <li class="breadcrumb-item"><a href='solicitudespagoimpo-detalle-<?php echo $indice; ?>'>Panel SPs Impo Proforma <?php echo $indice; ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar SP: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </header>
    <input type="hidden" id="indice" value="<?php echo $indice; ?>">
    <input type="hidden" id="idrol" value="<?php echo $_SESSION["rol"]; ?>">
    <input type="hidden" id="estadosolicitud">

    <div class="container-xxl px-4 mt-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span>Formulario de Solicitud de Pago | Proforma <?php echo $indice; ?></span>
                <div>
                    <!-- Boton habilitado solo cuando esto sea pagado -->
                    <button id="btnAdjuntar" type="button" class="btn btn-dark btn-sm align-items-end" onclick="agregarAdjunto()"><i class="fas fa-plus me-2"></i>Adjuntar Documento</button>
                </div>
            </div>

            <div class="card-body">
                <div class="row gx-3">
                    <!-- Instructivo -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Carpeta / Referencia Impo</label>
                            <!--select class="form-select" id="expediente" onchange="actconbooking()" disabled></select -->
                            <select class="form-select" id="expediente" disabled></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Booking -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Documento de Transporte</label>
                            <select class="form-select" id="booking" disabled></select>
                            <!--input type="text" class="form-control" id="booking" disabled-->
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Proforma -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Proforma</label>
                            <input type="text" class="form-control" id="proforma" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Estado -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Estado</label>
                            <select class="form-select" id="estado" disabled>
                                <option value="0">Selecione</option>
                                <option value="1">Borrador</option>
                                <option value="2">Enviado</option>
                                <option value="3">Anulada</option>
                                <option value="4">Pagada</option>
                            </select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Prioridad -->
                    <div class="col-12 col-sm-6 col-md-2 col-xl-2" style="display: none;">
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
                    <!-- Tipo Embarque -->
                    <div class="col-6 col-sm-6 col-md-2 col-xl-2" style="display: none;">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Tipo Embarque</label>
                            <input type="text" class="form-control" id="" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Nave -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Transporte / Viaje</label>
                            <input type="text" class="form-control" id="motonave" aria-label="Motonave" aria-describedby="addon-wrapping" disabled>
                        </div>
                    </div>
                    <!-- Cliente -->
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
                    <div class="col-12 col-sm-12 col-md-8 col-xl-5">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Preveedor y RUT Preveedor</label>
                            <div class="input-group mb-3">
                                <select class="form-select w-75" id="proveedor" onchange="actbanco()" disabled></select>
                                <input type="text" class="form-control w-25" id="rut" disabled>
                            </div>


                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Banco -->
                    <div class="col-12 col-sm-12 col-md-12 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Banco Preveedor</label>
                            <!--select class="form-select" id="banco" onchange="acttipocuenta()"></select 46280343-->
                            <input type="text" class="form-control" id="banco" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Tipo Cuenta -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Tipo Cuenta Preveedor</label>
                            <input type="text" class="form-control" id="tipocuenta" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Nro. Cuenta -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Nro. Cuenta Preveedor</label>
                            <input type="text" class="form-control" id="cuenta" disabled>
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
                            <select class="form-select" id="servicio" disabled></select>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Tipo Servicio -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Tipo Servicio</label>
                            <select class="form-select" id="tiposervicio" disabled></select>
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
                    <!-- Notas -->
                    <div class="col-12">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Notas</label>
                            <textarea rows="3" class="form-control" style="width: 100%; box-sizing: border-box;" id="notas"></textarea>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                </div>

                <div class="card shadow-none">
                    <div class="card-header">
                        Adjuntos
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalleAdjuntos">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 30px;">ID</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="card-footer bg-light border-top-0 d-flex justify-content-between align-items-center py-3">
                <!-- Regresar (Secundario) -->
                <a class="btn btn-outline-dark btn-sm shadow-none" href='solicitudespagoimpo-detalle-<?php echo $indice; ?>'>
                    <i data-feather="arrow-left" class="me-1"></i> Regresar
                </a>

                <div class="d-flex align-items-center gap-2">
                    <!-- Grupo de Gestión (Workflow) -->
                    <div class="btn-group shadow-sm" role="group">
                        <button class="btn btn-blue px-3" type="button" id="btn1" onclick="proceso(1);" title="Enviar por correo">
                            <i data-feather="mail" class="me-1"></i> Correo
                        </button>
                        <?php if (($_SESSION["rol"] == 1) || ($_SESSION["rol"] == 2) || ($_SESSION["rol"] == 15)) { ?>
                            <button class="btn btn-dark px-3" type="button" id="btn2" onclick="agregarAdjunto(true);" title="Marcar como pagado">
                                <i data-feather="check-circle" class="me-1"></i> Pagado
                            </button>
                        <?php } ?>
                        <?php if (($_SESSION["rol"] == 1)) { ?>
                            <button class="btn btn-primary px-3" type="button" id="btnReversar" onclick="abrirModalReversa();" <?php echo $btnDisabled; ?> title="Reversar operación">
                                <i data-feather="rotate-ccw" class="me-1"></i> REVERSAR
                            </button>
                        <?php } ?>
                    </div>

                    <!-- Acción Crítica (Separada) -->
                    <button class="btn btn-danger px-3 shadow-sm" type="button" id="btn3" onclick="proceso(3);" title="Anular solicitud">
                        <i data-feather="trash-2" class="me-1"></i> Anular
                    </button>

                    <!-- Acción Principal (Destacada) -->
                    <button class="btn btn-success px-4 shadow ms-2" type="button" id="btn4" onclick="actSolicitudDetalle();">
                        <i data-feather="save" class="me-1"></i> Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>


<div class="modal fade" id="modalAdjunto" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalAdjuntoLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- Cabecera del modal -->
            <div class="modal-header">
                <h5 class="modal-title" id="modalAdjuntoLabel">
                    Ingreso Documento Adjunto
                </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Cuerpo del modal -->
            <div class="modal-body">
                <form id="formSubirArchivo" enctype="multipart/form-data">


                    <!-- Nombre del adjunto -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="nombreadjunto"><i data-feather="file-text" class="feather-sm me-1"></i>Nombre del Documento </label>
                        <select class="form-select" id="nombreadjunto">
                            <option value="">Seleccione...</option>
                            <option value="Factura">FACTURA</option>
                            <option value="Comprobante">COMPROBANTE</option>
                        </select>
                    </div>

                    <!-- Input de archivo -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i data-feather="paperclip" class="feather-sm me-1"></i>Seleccionar Archivo(s)</label>
                        <input type="file" class="form-control" name="archivo[]" id="archivo" accept=".pdf,.jpg,.jpeg,.png" multiple required>
                        <small class="form-text text-muted">Formatos permitidos: PDF, Imágenes. Puedes seleccionar varios archivos.</small>
                    </div>

                </form>

                <!-- Área de respuesta -->
                <div id="response" class="mt-3"></div>
            </div>

            <!-- Footer del modal -->
            <div class="modal-footer flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-dark" id="btnSubir" onclick="subirAdj()"><i data-feather="upload" class="feather-sm me-1"></i> Subir Archivo</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Reversa -->
<div class="modal fade" id="modalReversa" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalReversaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalReversaLabel"><i class="fas fa-undo me-2"></i>Generar Reversa de Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formReversa">
                    <input type="hidden" id="reversa_id_proveedor">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Monto a Reversar</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="reversa_monto" required>
                        </div>
                        <small class="text-muted">Puedes ingresar un monto parcial o el total.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Método de Aplicación</label>
                        <select class="form-select" id="reversa_metodo" required>
                            <option value="1">Devolución Directa (Cashback)</option>
                            <option value="2">Saldo a Favor (Crédito Proveedor)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Motivo de la Reversa</label>
                        <textarea class="form-control" id="reversa_motivo" rows="3" placeholder="Ej: Error en facturación, servicio no prestado..." required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ejecutarReversa()">Confirmar Reversa</button>
            </div>
        </div>
    </div>
</div>

<?php if ($_SESSION["rol"] == "1") { ?>
    <!-- Modal Reasignación (Admin) -->
    <div class="modal fade" id="modalReasignar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalReasignarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalReasignarLabel"><i class="fas fa-exchange-alt me-2"></i>Reasignación de Solicitud (Administrador)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formReasignar">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nuevo Instructivo</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="reasignar_instructivo" placeholder="Ej: 1224" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="buscarInfoInstructivoReasignacion()"><i class="fas fa-search"></i> Buscar</button>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-2">
                            <label class="small text-muted mb-1">Cliente Destino</label>
                            <input type="text" class="form-control bg-light" id="reasignar_cliente" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted mb-1">RUT Cliente</label>
                            <input type="text" class="form-control bg-light" id="reasignar_rut" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted mb-1">Booking Correspondiente</label>
                            <input type="text" class="form-control bg-light" id="reasignar_booking" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" id="btnConfirmarReasignacion" onclick="confirmarReasignacion()" disabled><i class="fas fa-check me-2"></i>Confirmar Reasignación</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor del toggle y sidebar -->
    <div id="action-toggle">
        <!-- Botón toggle flotante -->
        <button class="toggle-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#rightSidebar"
            aria-controls="rightSidebar">
            <i data-feather="paperclip"></i>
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
                <!-- SECCIÓN: HERRAMIENTAS DE PRUEBA (DEBUG) -->
                <div class="bg-gray-100 p-3 border-bottom" id="botontest" style="display:none;">
                    <div class="small fw-bold text-uppercase text-muted mb-3">
                        <i data-feather="terminal" class="me-1"></i> Testing & Debugging
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-white btn-tool-custom w-100 py-3 text-center" type="button" id="btnTest" onclick="proceso('9_test'); ">
                                <i data-feather="mail" class="mb-2 text-primary"></i>
                                <div class="small fw-500">Test Envío</div>
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-white btn-tool-custom w-100 py-3 text-center" type="button" id="btnTestAnular" onclick="proceso('9_test_anulacion'); " title="Probar formato de correo de anulación">
                                <i data-feather="x-square" class="mb-2 text-danger"></i>
                                <div class="small fw-500">Test Anular</div>
                            </button>
                        </div>
                        <div class="col-12 mt-2">
                            <button class="btn btn-outline-warning w-100 btn-sm border-2 fw-bold" type="button" onclick="pruebacorreoTest()" <?php echo $btnDisabled; ?>>
                                <i data-feather="send" class="me-1"></i> Probar Email Anulación (Admin)
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN: GESTIÓN DE NEGOCIO (PROD) -->
                <div class="p-3 mt-2">
                    <div class="small fw-bold text-uppercase text-muted mb-3">
                        <i data-feather="briefcase" class="me-1"></i> Operaciones Críticas
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-info btn-lg w-100 py-3 text-start shadow-sm" type="button" onclick="modalRoleoUnico()" <?php echo $btnDisabled; ?>>
                            <div class="d-flex align-items-center">
                                <div class="icon-stack bg-info-soft text-white me-3">
                                    <i data-feather="repeat"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Roleo Único</div>
                                    <div class="small text-white-50">Gestionar cambio de nave/fecha</div>
                                </div>
                            </div>
                        </button>

                        <button id="btnAnular" class="btn btn-danger btn-lg w-100 py-3 text-start shadow-sm" type="button" onclick="btnAnularDus($('#instructivo').val())" <?php echo $btnAnularDisabled; ?>>
                            <div class="d-flex align-items-center">
                                <div class="icon-stack bg-danger-soft text-white me-3">
                                    <i data-feather="x-circle"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Anular Instructivo</div>
                                    <div class="small text-white-50">Cancelación formal en sistema</div>
                                </div>
                            </div>
                        </button>

                        <button class="btn btn-warning btn-lg w-100 py-3 text-start shadow-sm mt-2" type="button" onclick="abrirModalReasignacion()">
                            <div class="d-flex align-items-center">
                                <div class="icon-stack bg-warning-soft text-dark me-3">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Reasignar Solicitud</div>
                                    <div class="small text-dark-50">Cambiar Cliente / Booking</div>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Footer del Sidebar -->
                <div class="mt-auto p-3 bg-light border-top text-center">
                    <div class="small text-muted mb-0 italic">
                        <i data-feather="info" class="me-1" style="width: 12px;"></i> Solo visible para Webmaster
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script>
    window.addEventListener("load", function() {
        cargaSolicitudespagoimpoupdate();
    });
</script>

<?php require "includes/footer.php"; ?>