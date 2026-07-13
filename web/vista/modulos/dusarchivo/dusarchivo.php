<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";

$url_fuente = $_GET["ruta"] ?? $_SERVER["REQUEST_URI"];
$partes = explode("-", $url_fuente);
$ultimo_segmento = end($partes);

// Extraer ID base (antes de cualquier 'a')
$partesA = explode("a", $ultimo_segmento);
$id_candidato = $partesA[0];

// Solo asignar si es numérico, de lo contrario estamos en la raíz del módulo
$id_dus = is_numeric($id_candidato) ? $id_candidato : "";
$uno = $id_dus;

if (!empty($id_dus)) {
    require "includes/datosInsUpdate.php";
}

$aduanadespacho = $arrayencabezado["aduanadespacho"] ?? 'Global / Todos';
$numerointerno = $arrayencabezado["numerointernodedespacho"] ?? 'N/A';
$codigodespachador = $arrayencabezado["codigodespachador"] ?? 'N/A';
$aduanafecha = $arrayencabezado["aduanafecha"] ?? null; // Fecha de legalización

$bloqueado = (!empty($aduanafecha) && $aduanafecha != '0000-00-00') ? true : false;
?>

<section>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-6 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="file-text"></i></div>
                            Gestor de Archivos DUS
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 mt-4 text-end">
                        <div class="row gx-2 justify-content-end">
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" id="fechaInicio">
                            </div>
                            <div class="col-auto text-white mt-1 small">al</div>
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" id="fechaFin">
                            </div>
                            <div class="col-auto">
                                <select class="form-select form-select-sm" id="filtroEstado">
                                    <option value="">Estado: Todos</option>
                                    <option value="1">Pendientes</option>
                                    <option value="2">Subidos</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargarArchivosDUS()">
                                    <i data-feather="refresh-cw"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- Main page content-->
        <div class="container-xxl px-4 mt-n10">
            <?php if ($bloqueado): ?>
                <div class="alert alert-warning mb-4" role="alert">
                    <i data-feather="alert-triangle" class="me-2"></i>
                    <strong>DUS Legalizado:</strong> Este despacho ya cuenta con fecha de legalización (<?php echo $aduanafecha; ?>). La carga o reemplazo de archivos ha sido deshabilitada.
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card mb-4">
                        <div class="card-header">Tablas de Archivos</div>
                        <div class="card-body">

                            <input type="hidden" id="id_dus_hidden" value="<?php echo $id_dus; ?>">
                            <input type="hidden" id="agente_hidden" value="<?php echo $codigodespachador; ?>">
                            <input type="hidden" id="interno_hidden" value="<?php echo $numerointerno; ?>">
                            <input type="hidden" id="dus_hidden" value="<?php echo $aduanadespacho; ?>">
                            <input type="hidden" id="bloqueado_hidden" value="<?php echo $bloqueado ? '1' : '0'; ?>">

                            <div class="table-responsive">
                                <table id="tablaArchivosDUS" class="table table-bordered table-striped small text-truncate">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 20px;">ID</th> <!-- id instructivo, tabla dus -->
                                            <th>Cliente</th>
                                            <th style="width: 20px;">Referencia</th>
                                            <th style="width: 20px;">Despacho</th>
                                            <th style="width: 20px;">DUS</th>
                                            <th style="width: 20px;">Zarpe</th>
                                            <th style="width: 10px;">Status</th>
                                            <th class="no-sort text-center" style="width: 20px;">AT</th>
                                            <th class="no-sort text-center" style="width: 20px;">LEG</th>
                                            <th class="no-sort text-center" style="width: 20px;">FULL-SET</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bodyArchivosDUS">
                                        <!-- Se carga dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <!-- Banner indicando que en esta tabla aparecen los DUS que ya zarparon -->
                    <div class="card card-icon lift lift-sm mb-4">
                        <div class="row g-0">
                            <div class="col-auto card-icon-aside bg-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-compass text-white-50">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                                </svg>
                            </div>
                            <div class="col">
                                <div class="card-body py-5">
                                    <h5 class="card-title text-primary mb-2">Información:</h5>
                                    <p class="card-text mb-1">En esta tabla aparecen los DUS que ya zarparon (fecha de zarpe <= hoy).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>

    <!-- Modal de Carga -->
    <div class="modal fade" id="modalSubirArchivo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Subir Archivo <span id="spanTipoArchivo"></span></h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formSubirArchivo">
                        <input type="hidden" id="tipo_archivo_upload">
                        <input type="hidden" id="id_dus_upload">
                        <input type="hidden" id="ya_subido_hidden">
                        <div class="mb-3">
                            <label class="small mb-1">Seleccione el archivo PDF:</label>
                            <input class="form-control" id="inputArchivoDUS" type="file" accept="application/pdf">
                            <div class="form-text text-muted">Si el archivo ya existe, será reemplazado.</div>
                        </div>
                        <div id="alertSubida" class="alert d-none"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="button" id="btnConfirmarSubida" onclick="procesarSubida()">Subir Archivo</button>
                </div>
            </div>
        </div>
    </div>
</section>


<?php require "includes/footer.php"; ?>