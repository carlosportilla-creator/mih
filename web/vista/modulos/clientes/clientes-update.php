<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

// Inicializar variables de estado para los radio buttons
$estadoUno = "";
$estadoDos = "";

// Inicializar variable de datos del cliente
$el_arreglo = array();

?>
<div>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class=" page-header-icon"> <i data-feather="users"></i>
                            </div>
                            Editar Cliente: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="clientes">Panel Clientes</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Cliente: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
    </header>

    <main>
        <input type="hidden" id="indice" value="<?php echo $indice; ?>">

        <div class="container-xxl px-4">
            <nav class="nav nav-borders">
                <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelCliente2('1')">Detalles</a>
                <a class="nav-link" id="p2" onclick="toggleNavPanelCliente2('2')">Avisos</a>
                <!--a class="nav-link" id="p3" onclick="toggleNavPanelCliente2('3')">Comercial Asociado</a-->
                <a class="nav-link" id="p4" onclick="toggleNavPanelCliente2('4')">Agentes y Puertos</a>
                <!--a class="nav-link" id="p5" onclick="toggleNavPanelCliente2('5')">Facturacion</a-->
                <a class="nav-link" id="p6" onclick="toggleNavPanelCliente2('6')">Cierre de Negocio</a>
                <a class="nav-link" id="p7" onclick="toggleNavPanelCliente2('7')">Consignatarios</a>
                <a class="nav-link" id="p8" onclick="toggleNavPanelCliente2('8')">Especies / Variedades</a>
            </nav>

            <hr class="mt-0 mb-4">
            <!--  -->
            <div id="nav1" style="display: block;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="modRazon">Razon Social:</label>
                                    <input type="text" class="form-control" id="razon">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="modRut">RUT:</label>
                                    <input type="text" class="form-control" id="rut">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="">Nombre Fantasia:</label>
                                    <input type="text" class="form-control" id="nombre">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="">Giro Comercial:</label>
                                    <input type="text" class="form-control" id="giro">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="">Email:</label>
                                    <input type="email" class="form-control" id="correo">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="">Telefono:</label>
                                    <input type="tel" class="form-control" id="fono">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3" id="locations">

                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="">Pais:</label>
                                    <select class="form-select " id="pais" disabled>
                                        <option value="0">Chile</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="region">Region:</label>
                                    <select class="form-select" id="region" onchange="actComunaRegion();"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="comuna">Comuna:</label>
                                    <select class="form-select" id="comuna"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Direccion:</label>
                                    <input type="text" class="form-control" id="direccion">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Created At</label>
                                    <input type="text" id="fecha" class="form-control" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Updated At</label>
                                    <input type="text" id="fechamod" class="form-control" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                            <label class="form-check-label" for="inlineRadio2">Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="clientes">Return Back</a>
                        <button class="btn btn-success" type="button" onclick="grabarActClientes()">Update</button>
                    </div>
                </div>
            </div>

            <!-- Avisos -->
            <div id="nav2" style="display: none;">
                <!-- Formulario de Ingreso usuarios -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-2 col-lg-3">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="nombreAvisos">Nombre</label>
                                    <input type="text" class="form-control" id="nombreAvisos" name="nombreAvisos">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-3">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="correoAvisos">Email</label>
                                    <input class="form-control" type="email" name="correoAvisos" id="correoAvisos">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>


                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="tipoaviso">Tipo de Aviso</label>
                                    <select class="form-select" id="tipoaviso">
                                        <?php require "includes/avisos/avisosselect.php"; ?>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-2">
                                <div class="form-group">
                                    <button class="btn btn-success btn-sm w-100" type="button" onclick="agregarUsuarioAvisos()">
                                        <i data-feather="plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-text small">Ingrese datos del usuario para notificaciones.</div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Tabla de Usuario para emitir Avisos -->
                <div class="card mb-4">
                    <div class="card-header bg-white font-weight-bold text-uppercase">Tabla de Avisos</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped small w-100 m-0" id="table_avisos">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nombre Usuario</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Tipo de Aviso</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comercial Asociado -->
            <div id="nav3" style="display: none;">
                <!-- Formulario de Ingreso usuarios -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row gx-3 d-flex align-items-end">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Nombre del Comercial:</label>
                                    <select class="form-select" name="" id="">
                                        <option value="">Seleccione</option>
                                        <option value="">Comercial 1</option>
                                        <option value="">Comercial 2</option>
                                        <option value="">Comercial 3</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <button class="btn btn-success" type="button">Agregar Comercial</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Tabla de Comerciales Asociados -->
                <div class="card mb-4">
                    <div class="card-header bg-white font-weight-bold text-uppercase">Tabla de Comerciales Asociados</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered small text-uppercase" style="width: 100%" id="">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nombre Usuario</th>
                                        <th scope="col">Email</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-truncate">
                                        <td>Felipe Lopez</td>
                                        <td><a href="mailto:email@misitio.com">email@misitio.com</a></td>
                                        <td>Delete</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agentes y Puertos -->
            <div id="nav4" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">

                            <div class="col-12 col-md-6 col-lg-5">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="agente">Agentes</label>
                                    <select class="form-select" id="agente">
                                        <?php
                                        require "includes/agents/agentsselect.php";
                                        ?>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-5">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="puertoEmbarque">Puertos de Embarque</label>
                                    <select class="form-select" id="puertoEmbarque">
                                        <?php
                                        require "includes/puertos/puertoschileselect.php";
                                        ?>

                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>


                            <div class="col-12 col-md-12 col-lg-2">
                                <div class="form-group">
                                    <button class="btn btn-success btn-sm w-100" type="button" onclick="agregarAgentePuerto()">
                                        <i data-feather="plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-text small">Seleccione Agente y Puerto para añadir a la lista.</div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card mb-4">
                    <div class="card-header bg-white font-weight-bold text-uppercase">Tabla Agentes y Puertos</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped small w-100 m-0" id="detAgentePuerto">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Agente</th>
                                        <th scope="col">Puerto</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Facturacion -->
            <div id="nav5" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Razon Social:</label>
                                    <input type="text" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">RUT:</label>
                                    <input type="text" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Nombre Fantasia:</label>
                                    <input type="text" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Giro Comercial:</label>
                                    <input type="text" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Email:</label>
                                    <input type="email" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Telefono:</label>
                                    <input type="tel" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="locationsAsociados">

                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Pais:</label>
                                    <select class="form-select " id="pais" disabled>
                                        <option value="0">Chile</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="region">Region:</label>
                                    <select class="form-select" id="region">
                                        <?php
                                        $opcSelect = isset($el_arreglo[0]['region']) ? $el_arreglo[0]['region'] : "";
                                        require "includes/regiones/regionesselect2.php";
                                        $opcSelect = "";
                                        ?>
                                    </select>

                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="comuna">Comuna:</label>
                                    <select class="form-select" id="comuna">
                                        <?php
                                        $opcComuna = isset($el_arreglo[0]['comuna']) ? $el_arreglo[0]['comuna'] : "";
                                        require "includes/comunas/comunasselect.php";
                                        $opcComuna = "";
                                        ?>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Direccion:</label>
                                    <input type="text" class="form-control" id="" value="">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Created At</label>
                                    <input type="text" id="" class="form-control" value="" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Updated At</label>
                                    <input type="text" id="" class="form-control" value="" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <?php
                                    $estadoUno = "";
                                    $estadoDos = "";

                                    if (isset($el_arreglo[0]["estado"]) && $el_arreglo[0]["estado"] == "1") {
                                        $estadoUno = "checked";
                                    }
                                    if (isset($el_arreglo[0]["estado"]) && $el_arreglo[0]["estado"] == "2") {
                                        $estadoDos = "checked";
                                    }

                                    ?>
                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                            <label class="form-check-label" for="inlineRadio2">Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">

                        <button class="btn btn-success" type="button">Agragar Cuenta</button>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">Table Cuentas Asociadas</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered small text-uppercase" style="width: 100%" id="table_id_3">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">RUT</th>
                                        <th scope="col">Is Active</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>


                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CIERRE DE NEGOCIOS -->
            <div id="nav6" style="display: none;">

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="row g-4 align-items-start">
                            
                            <!-- Broker Principal Selection -->
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold text-dark mb-1 is-required" for="broker">Broker Principal (Default)</label>
                                <p class="text-muted small mb-3">Broker utilizado por defecto para operaciones.</p>
                                <select class="form-select" id="broker"></select>
                            </div>

                            <!-- Broker Opcional Selection -->
                            <div class="col-12 col-md-8">
                                <label class="form-label fw-bold text-dark mb-1">Brokers Opcionales</label>
                                <p class="text-muted small mb-3">Seleccione los brokers externos autorizados adicionales.</p>
                                <div class="p-3 border rounded bg-light d-flex flex-wrap gap-3" id="contenedorCheckboxes" style="min-height: 50px;">
                                    <div class="text-muted small w-100 text-center">Cargando opciones...</div>
                                </div>
                            </div>
                            
                        </div>

                        <!-- CREDITO SELECTION -->
                        <div class="row g-4 align-items-start mt-2 border-top pt-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold text-dark mb-1" for="credito">Crédito Disponible</label>
                                <p class="text-muted small mb-3">Monto máximo de crédito para solicitudes de pago.</p>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" class="form-control" id="credito" placeholder="Ej. 1000.00" value="0.00">
                                </div>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-primary px-4" onclick="grabarBrokersCierre()">
                                    <i class="fa fa-save me-2"></i> Guardar Brokers
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped small w-100 m-0" id="table_itemscliente">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" style="width: 30px;">Id</th>
                                        <th scope="col">CATEGORIA</th>
                                        <th scope="col">SUBCATEGORIA</th>
                                        <th scope="col">ITEM</th>
                                        <th scope="col" style="width: 30px;">PRECIO LISTA</th>
                                        <th scope="col" style="width: 30px;">PRECIO CLIENTE</th>
                                        <th scope="col" style="width: 30px;">ESTADO</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="tb">

                                    <!--input id="eliid" type="hidden">
                                  <input id="elicarga" type="hidden" -->
                                </tbody>

                            </table>
                        </div>
                        <!--button type="button" class="btn btn-primary btn-block" onclick="agregarCierre();">AGREGAR </ -->
                    </div>

                </div>
            </div>

            <!-- Consignatario -->
            <div id="nav7" style="display: none;">
                <!-- Formulario de Ingreso usuarios -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">

                            <div class="col-12 col-md-6 col-auto">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="consignatario">Consignatario</label>
                                    <div class="input-group">
                                        <select class="form-select" id="consignatario">
                                            <?php
                                            $opcConsig = "0";
                                            require "includes/consignatarios/consignatariosselect.php";
                                            ?>
                                        </select>
                                    </div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-auto">
                                <div class="form-group">
                                    <label class="small mb-1" for="homologacion_consignatario">Homologación (Opcional)</label>
                                    <input type="text" class="form-control" id="homologacion_consignatario" placeholder="Cód. FTP">
                                </div>
                            </div>
                            <div class="col-12 col-md-2 col-auto">
                                <div class="form-group">
                                    <label class="small mb-1">&nbsp;</label>
                                    <button class="btn btn-success btn-sm text-white w-100" type="button" onclick="agregarConsignatarioCliente()">
                                        <i data-feather="plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Tabla de Usuario para emitir Avisos -->
                <div class="card mb-4">
                    <div class="card-header bg-white font-weight-bold text-uppercase">Tabla Consignatarios</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped small w-100 m-0" id="table_consig">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" style="width: 30px;">Id</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col" style="width: 70px;">Homologación</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla Especies y Variedades cliente -->
            <div id="nav8" style="display: none;">
                <!-- Formulario de Ingreso -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-3">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="codigoespecie">Especie</label>
                                    <select class="form-select" id="codigoespecie" onchange="actCodEspecie()"></select>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="form-group">
                                    <label class="small mb-1 is-required" for="codigovariedad">Variedad y Arancel</label>
                                    <div class="input-group">
                                        <select class="form-select" style="flex: 2;" id="codigovariedad" onchange="actCodVariedad()"></select>
                                        <input type="text" class="form-control bg-light" style="flex: 1;" id="codigoarancel" disabled placeholder="Arancel">
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="row gx-2">
                                    <div class="form-group col-6">
                                        <label class="small mb-1 is-required" for="homologacion_especie">Homol. Especie</label>
                                        <input type="text" class="form-control" id="homologacion_especie" placeholder="Opcional">
                                    </div>
                                    <div class="form-group col-6">
                                        <label class="small mb-1 is-required" for="codigoHomologacion">Homol. Variedad:</label>
                                        <input type="text" class="form-control" id="homologacion">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-2">
                                <div class="form-group">
                                    <button id="btnPrimerEnvio" class="btn btn-success btn-sm w-100" type="button" onclick="agregarEspecieVariedad()">
                                        <i data-feather="plus"></i> Agregar Variedad
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-text small">Seleccione Especie y Variedad para añadir a la lista.</div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tabla Detalle -->
                <div class="card mb-4">
                    <div class="card-header bg-white font-weight-bold text-uppercase">Tabla Especies y Variedades</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped small w-100 m-0" id="detVariedad">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" style="width: 30px;">Id</th>
                                        <th scope="col">Especie</th>
                                        <th scope="col" style="width: 100px;">Variedad</th>
                                        <th scope="col">Homol. Esp.</th>
                                        <th scope="col">Homol. Var.</th>
                                        <th scope="col" style="width: 30px;">Arancel</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>


<div class="modal fade" id="modalCierreNegoocio" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloID">Cierre Negocios</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsID">

                <div class="row g-3">
                    <input type="hidden" id="idcierre">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="small mb-1 fw-bold" for="nombreitem">Item</label>
                            <input type="text" class="form-control bg-light" id="nombreitem" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="small mb-1 fw-bold is-required" for="preciocierre">Precio</label>
                            <input type="text" class="form-control" id="preciocierre">
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="small mb-1 fw-bold" for="preciolista">Precio Lista</label>
                            <input type="text" class="form-control bg-light" id="preciolista" name="preciolista" disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <!--div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Is Active</label>
                            <div class="d-flex flex-row">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                    <label class="form-check-label" for="inlineRadio1">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                    <label class="form-check-label" for="inlineRadio2">Inactive
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div-->
                </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                <button class="btn btn-dark" type="button" id="btngrabcierre" onclick="grabarActCierre2()">Actualizar</button>

            </div>
        </div>
    </div>
</div>


<script>
    window.addEventListener('load', function() {
        cargaClientesUpd();
    });
</script>
<?php
require 'includes/footer.php'; ?>