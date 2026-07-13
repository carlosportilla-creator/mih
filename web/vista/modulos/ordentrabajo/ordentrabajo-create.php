<?php
require "includes/detacceso.php";
require "includes/header.php";
?>
<style>
    .otExportacion {
        display: none;
    }
</style>

<section id="inicioOrdenTrabajo">
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"> <i data-feather="briefcase"></i></div>
                            Crear Orden de Trabajo<div id="idDsp"></div>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear OT</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container-xxl px-4 mt-4">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row gx-3">
                        <div class="col-12">
                            <!-- Card -->
                            <div class="card shadow-none mb-3">
                                <div class="card-body">
                                    <div class="row gx-3">
                                        <!-- Tipo de Operacion -->
                                        <div class="col-12 col-sm-6 col-md-3 col-xl-2">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1 is-required">Tipo Operacion</label>
                                                <select class="form-select" id="nuevoTipooperacion" onchange="actTipoOperacion();" disabled>
                                                    <option value="0">Seleccione</option>
                                                    <option value="1">Importación</option>
                                                    <option value="2" selected>Exportación</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Operador de Nave -->
                                        <div class="col-12 col-sm-6 col-md-3 col-xl-2 otExportacion">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1">Operador Nave</label>
                                                <select class="form-select" id="operador">
                                                    <option value="0">Seleccione</option>
                                                    <option value="1">TPS</option>
                                                    <option value="2">TCVAL</option>
                                                    <option value="3" selected>Sin Informacion</option>
                                                </select>
                                                <small class="invalid-feedback">Error en este Campo</small>
                                            </div>
                                        </div>
                                        <!-- Via Transporte (Tipo de Viaje) -->
                                        <div class="col-12 col-sm-6 col-md-6 col-xl-3 otExportacion">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1 is-required">Via Transporte
                                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Tipo de Viaje">
                                                        <i data-feather="alert-circle" class="text-muted small"></i>
                                                    </span>
                                                </label>
                                                <select class="form-select" id="tipoviaje" onchange="actNave();">
                                                    <option value="0">Seleccione</option>
                                                    <?php require "includes/viatransporte/viatransporteselect.php"; ?>
                                                </select>
                                                <small class="invalid-feedback">Error en este Campo</small>
                                            </div>
                                        </div>
                                        <!-- Nave -->
                                        <div class="col-12 col-sm-12 col-md-12 col-xl-5 otExportacion">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1 is-required">Nave</label>
                                                <div class="input-group mb-3">
                                                    <select id="nave" class="form-select"> </select>
                                                    <label class="input-group-text" for="inputGroupSelect02">CODIGO AQUI</label>
                                                </div>
                                                <small class="invalid-feedback">Error en este Campo</small>
                                                <input type="hidden" class="input-group-text" id="codigoNave">
                                                <!--span class="btn btn-outline-secondary" onclick="obtCodigoNave()"><i class="fa-solid fa-check "></i></span-->
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Puerto Embarque -->
                        <div class="col-12 otExportacion">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm d-flex justify-content-between align-items-center">
                                    <div class="is-required">Puertos de Embarque</div>
                                    <button class="btn btn-blue btn-sm" onclick="agregarFilaPuertoEmbarque()"><i class="fa-solid fa-plus me-1"></i> Agregar Puerto de Embarque</button>
                                </div>
                                <div class="card-body">
                                    <select id="templatePuertoEmbarque" style="display:none;">
                                        <option value="0">Seleccione Puerto</option>
                                        <?php require "includes/puertos/puertoschileselect.php"; ?>
                                    </select>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate mb-0" style="width: 100%" id="tablaPuertoEmbarque">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th scope="col">Nombre de Puertos de Embarque</th>
                                                    <th scope="col" style="width: 250px;">Manifiesto</th>
                                                    <th scope="col" style="width: 150px;">Fecha ETD</th>
                                                    <th scope="col" style="width: 150px;">Hora ETD</th>
                                                    <th scope="col" style="width: 50px;" class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="puertosEmbarquesIngresados">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <!-- Puerto Destino -->
                        <div class="col-12 otExportacion">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm d-flex justify-content-between align-items-center">
                                    <div>Puertos de Destino <span class="is-required"></span></div>
                                    <button class="btn btn-blue btn-sm" onclick="agregarFilaPuertoDestino()"><i class="fa-solid fa-plus me-1"></i> Agregar Puerto de Destino</button>
                                </div>
                                <div class="card-body">
                                    <select id="templatePuertoDestino" style="display:none;">
                                        <option value="0">Seleccione Puerto Destino</option>
                                        <?php require "includes/puertos/puertosselect.php"; ?>
                                    </select>

                                    <!-- Salida en table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate mb-0" style="width: 100%" id="tablaPuertoDestino">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th scope="col">Nombre Puertos de Destino</th>
                                                    <th scope="col" style="width: 150px;">Fecha ETA</th>
                                                    <th scope="col" style="width: 150px;">Hora ETA</th>
                                                    <th scope="col" style="width: 50px;" class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="puertosDestinoIngresados"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Compañia Transportadora -->
                        <div class="col-12 otExportacion">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm d-flex justify-content-between align-items-center">
                                    <div>Compañia Transportadora <span class="is-required"></span></div>
                                    <button class="btn btn-blue btn-sm" onclick="OrdenTrabajoModule.agregarFilaCompania()"><i class="fa-solid fa-plus me-1"></i> Agregar Compañía</button>
                                </div>
                                <div class="card-body">
                                    <select id="templateCompania" style="display:none;">
                                        <option value="0">Seleccione Compañia Transportadora</option>
                                        <?php require "includes/companiatransportadora/companiatransportadorselect.php"; ?>
                                    </select>
                                    <!-- Salida en table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate mb-0" style="width: 100%">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th scope="col">Nombre Compañia Transportadora</th>
                                                    <th scope="col" style="width: 150px;">RUT</th>
                                                    <th scope="col" style="width: 50px;">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="companiasIngresados"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="col-12 otExportacion">
                            <div class="card shadow-none mb-3">
                                <div class="card-header">Observaciones</div>
                                <div class="card-body">
                                    <div class="form-group mb-3">

                                        <textarea class="form-control" id="obs" name="obs" rows="3" cols="60"></textarea>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-outline-dark" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Return Back</a>
                    <button class="btn btn-dark" type="button" onclick="grabarNuevaOrdenTrabajo()">Crear</button>
                </div>
            </div>
        </div>

    </main>

</section>

<input type="hidden" id="modId">

<script>
    // Forzamos la interacción de Exportación al cargar la página 
    // para que se muestren los campos adicionales correctamente
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof actTipoOperacion === "function") {
            actTipoOperacion();
        }
    });
</script>
<?php require "includes/footer.php"; ?>