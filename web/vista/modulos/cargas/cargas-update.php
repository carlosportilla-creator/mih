 <?php
    require 'includes/detacceso.php';
    require 'includes/header.php';
    $url = $_SERVER["REQUEST_URI"];
    $largo = strlen($url);
    $pos = strripos($url, "-");
    $aux = $largo - $pos;
    $rest = substr($url, $pos + 1, $aux);
    $uno =  $rest;

    ?>
 <div>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title">
                             <div class="page-header-icon"><i data-feather="globe"></i></div>Carga FTP <span id="idDsp"></span>
                         </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                             <ol class="breadcrumb bg-transparent small m-0">
                                 <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                 <li class="breadcrumb-item"><a href="cargos">Panel Carga FTP</a></li>
                                 <li class="breadcrumb-item active" aria-current="page">Detalle Cargas FTP</li>
                             </ol>
                         </nav>
                     </div>
                     <input type="hidden" id="indice" value="<?php echo  $uno; ?>">
                     <input type="hidden" id="clienteftp">
                     <input type="hidden" id="archivocarga">
                 </div>
             </div>
         </div>
     </header>

     <main>
         <div class="container-xxl px-4 mt-4">
             <nav class="nav nav-borders">
                 <a class="nav-link ms-0" id="p1" onclick=" toggleNavPanel('1')">Encabezado Guía</a>
                 <a class="nav-link" id="p2" onclick=" toggleNavPanel('2')">Detalle de Guía</a>
                 <a class="nav-link" id="p3" onclick=" toggleNavPanel('3')">Planilla SAG y Totales</a>
             </nav>

             <hr class="mt-0 mb-4">
             <!-- -->
             <div id="nav1" style="display: block;">
                 <div class="card mb-4">
                     <div class="card-body">
                         <div class="row">
                             <div class="col-xl-2 col-sm-3">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Tipo de Envío</label>
                                     <input type="text" class="form-control" id="tipo_envio" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-3">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Tipo de Carga</label>
                                     <input type="text" class="form-control" id="tipo_carga" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">DUS</label>
                                     <input type="text" class="form-control" id="dus">
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Número Guía</label>
                                     <input type="text" class="form-control" id="numero_guia" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Fecha Emisión Guía</label>
                                     <input type="date" class="form-control" id="fecha_emision_guia">
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Referencia Exportador</label>
                                     <input type="text" class="form-control" id="referencia_exportador" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Nave</label>
                                     <input type="text" class="form-control" id="moto_nave" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Puerto Embarque</label>
                                     <input type="text" class="form-control" id="codigo_puerto_embarque" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Puerto de Embarque</label>
                                     <input type="text" class="form-control" id="puerto_embarque" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Puerto Destino</label>
                                     <input type="text" class="form-control" id="codigo_puerto_destino" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Puerto Destino</label>
                                     <input type="text" class="form-control" id="puerto_destino" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Patente</label>
                                     <input type="text" class="form-control" id="patente" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Inspección</label>
                                     <input type="text" class="form-control" id="codigo_inspeccion" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Desc. Inspección</label>
                                     <input type="text" class="form-control" id="descripcion_inspeccion" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Folio SAG</label>
                                     <input type="text" class="form-control" id="folio_sag" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Nombre de Planta</label>
                                     <input type="text" class="form-control" id="nombre_planta" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Consignatario</label>
                                     <input type="text" class="form-control" id="codigo_consignatario" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Nombre Consignatario</label>
                                     <input type="text" class="form-control" id="nombre_consignatario" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">RUT Chofer</label>
                                     <input type="text" class="form-control" id="rut_chofer" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Nombre Chofer</label>
                                     <input type="text" class="form-control" id="nombre_chofer" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Celular Chofer</label>
                                     <input type="text" class="form-control" id="celular_chofer" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">VGM</label>
                                     <input type="text" class="form-control" id="vgm" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Patente de Carro</label>
                                     <input type="text" class="form-control" id="patente_carro" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Estado</label>
                                     <input type="number" class="form-control" id="estado" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>

             <div id="nav2" style="display: block;">
                 <div class="card mb-4">
                     <div class="card-header">
                         Packing List
                     </div>
                     <div class="card-body">
                         <div class="row">
                             <div class="col-12">
                                 <div class="table-responsive">
                                     <div id="div_tabla_resultados"></div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>

             <div id="nav3" style="display: block;">
                 <div class="card mb-4">
                     <div class="card-header">
                         Información de la Planilla SAG
                     </div>
                     <div class="card-body">
                         <div class="row">
                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Folio Origen</label>
                                     <input type="text" class="form-control" id="folio_origen" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. FDA Planta</label>
                                     <input type="text" class="form-control" id="codigo_fda_planta" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Patente Camión</label>
                                     <input type="text" class="form-control" id="patente_camion" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Reg/Prov/Com</label>
                                     <input type="text" class="form-control" id="codigo_reg_prov_comuna" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Nombre Comuna</label>
                                     <input type="text" class="form-control" id="nombre_comuna" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Guía</label>
                                     <input type="text" class="form-control" id="guia" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Especie</label>
                                     <input type="text" class="form-control" id="codigo_especie" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Nombre Especie</label>
                                     <input type="text" class="form-control" id="nombre_especie" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cantidad</label>
                                     <input type="number" class="form-control" id="cantidad" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Total Kilos Netos</label>
                                     <input type="text" class="form-control" id="total_kilos_netos" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Tratamiento</label>
                                     <input type="text" class="form-control" id="tratamiento" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Cód. Planta</label>
                                     <input type="text" class="form-control" id="codigo_planta" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="card mb-4">
                     <div class="card-header">
                         Información de Totales
                     </div>
                     <div class="card-body">
                         <div class="row">
                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Total Guias</label>
                                     <input type="text" class="form-control" id="guias" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Total Pallets</label>
                                     <input type="text" class="form-control" id="pallets" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-xl-2 col-sm-6">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Total Cajas</label>
                                     <input type="text" class="form-control" id="cajas" disabled>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>

             <div class="d-flex justify-content-between">
                 <div class="d-flex gap-2">
                     <a class="btn btn-outline-dark" href="cargas">Return Back</a>
                     <?php
                        if ($_SESSION["rol"] == "1" || $_SESSION["rol"] == "2") {
                            echo "<a href='#' id='btnHomologar' class='btn btn-outline-info ms-2 d-none' title='Ir a Clientes para Homologar' target='_blank'>Homologar</a>";
                            echo "<button id='btnrecargar' type='button' class='btn btn-danger ms-2' onclick='recargar();'>Recargar Archivo TXT (ADMIN)</button>";
                        }
                        ?>
                 </div>
                 <div class="d-flex gap-2">
                     <button id="btnreprocesar" type="button" class="btn btn-blue" onclick="reprocesar();">Re-Procesar</button>
                     <button id="btnprocesar" type="button" class="btn btn-dark" onclick="procesar();">Procesar</button>
                 </div>

             </div>
         </div>
     </main>
 </div>

 <script>
     window.addEventListener("load", function() {
         cargaupdate();
     });
 </script>

 <?php require "includes/footer.php"; ?>