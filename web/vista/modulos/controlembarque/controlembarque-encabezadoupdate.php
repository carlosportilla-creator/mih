<?php
require "includes/detacceso.php";
require "includes/header.php";
$url = $_SERVER["REQUEST_URI"];
$arrurl = explode("-", $url);
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

$indice2 = $arrurl[3] ?? '';
$indice = $arrurl[2] ?? '';

// Initialize state variables for radio buttons (avoid undefined variable error)
$estadoUno = "";
$estadoDos = "";
?>

<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Control Guias<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='<?php echo "controlembarque-guias-" . $indice2; ?>'>Panel Control Embarques</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Control Embarque Guias</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-2">
        <nav class="nav nav-borders">
            <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelControlGuias('1')">Datos Generales</a>
            <a class="nav-link" id="p2" onclick="toggleNavPanelControlGuias('2')">Pallet a Pallet</a>
        </nav>
        <hr class="mt-0 mb-4">

        <div id="nav1">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row gx-3">
                        <div class="col-12 col-sm-12 col-md-8 col-xl-8">
                            <div class="row gx-3">
                                <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-header">Datos Generales</div>
                                        <div class="card-body">
                                            <div class="row gx-3">
                                                <!-- DUS -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">DUS</label>
                                                        <input type="text" class="form-control" id='dus' placeholder="Ingresar" disabled>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <!-- Nave -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Nave:</label>
                                                        <input type="text" class="form-control" id='motonave' placeholder="Ingresar" disabled>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <!-- Puerto Embarque -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Puerto Embarque</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control w-75" id='puertodeembarque' placeholder="Ingresar" disabled>
                                                            <input type="text" class="input-group-text w-25" id='codigopuertoembarque' disabled>
                                                        </div>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Puerto Destino -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Puerto Destino</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control w-75" id='puertodestino' placeholder="Ingresar" disabled>
                                                            <input type="text" class="input-group-text w-25" id='codigopuertodestino' placeholder="Ingresar" disabled>
                                                        </div>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Condicion  -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Condicion</label>
                                                        <select class="form-select" id='condicion' required>
                                                            <option value="0">Seleccionar</option>
                                                            <option value="1">FCL</option>
                                                            <option value="2">LCL</option>
                                                        </select>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Tipo de carga -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Tipo Carga</label>
                                                        <select class="form-select" id='tipocarga' disabled>
                                                            <option value="0">Seleccionar</option>
                                                            <option value="1">Pallet</option>
                                                            <option value="2">Contenedor</option>
                                                        </select>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Contenedor -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Contenedor</label>
                                                        <input type="text" class="form-control" id='contenedor' placeholder="Ingresar">
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Sello CIA -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Sello CIA</label>
                                                        <input type="text" class="form-control" id='sellocia' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Sello USDA/SAG -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Sello USDA/SAG</label>
                                                        <input type="text" class="form-control" id='selloasdasag' placeholder="Ingresar">
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Numero AOCs -->
                                                <!-- NOTA SOLO PARA PESCADO -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Nº AOCs</label>
                                                        <input type="text" class="form-control" id='nroaocs' placeholder="Ingresar">
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Folio SAG -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Folio SAG</label>
                                                        <input type="text" class="form-control" id='foliosag' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- VGM -->
                                                <!-- NOTA: Es el peso verificado de la sumatoria de la tara de contendor, mas el peso bruto -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">VGM</label>
                                                        <input type="text" class="form-control" id='vgm' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Exportador -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-4">
                                                    <label class="small mb-1">Exportador</label>
                                                    <input type="text" class="form-control" id='exportador' disabled>
                                                    <small class="invalid-feedback">Error en este Campo</small>
                                                </div>


                                                <!-- Referencia  -->
                                                <div class="col-6 col-sm-6 col-md-3 col-xl-2">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Referencia</label>
                                                        <input type="text" class="form-control" id='referencia' placeholder="Ingresar" disabled>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <!-- Consignatario -->
                                                <div class="col-12 col-sm-12 col-md-12 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Consignatario</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control l w-75" id='nombreconsignatario' placeholder="Ingresar" disabled>
                                                            <input type="text" class="input-group-text w-25" id='codigoconsignatario' disabled>
                                                        </div>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <hr class="mt-0 mb-4">
                                                <!-- Planta de carga -->
                                                <!-- NOTA: Solo sirve si es transmision -->
                                                <div class="col-12">
                                                    <div class="row d-flex align-items-end">
                                                        <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                                            <div class="form-group mb-3">
                                                                <label class="small mb-1">Planta</label>
                                                                <input type="text" class="form-control" id='nombredeplanta' placeholder="Select">
                                                                <small class="invalid-feedback">Error en este Campo</small>
                                                            </div>
                                                        </div>
                                                        <!-- Especie -->
                                                        <div class="col-12 col-sm-12 col-md-12 col-xl-5">
                                                            <div class="form-group mb-3">
                                                                <label class="small mb-1 is-required">Especie</label>
                                                                <div class="input-group w-100">
                                                                    <select class="form-select w-75" id="especies" onchange="dspVariedadesupd()"></select>
                                                                </div>
                                                                <small class="invalid-feedback">Error en este Campo</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-12 col-md-4 col-xl-3">
                                                            <div class="form-group mb-3">

                                                                <div class="input-group">
                                                                    <button class="btn btn-dark btn-sm w-100" type="button" onclick="agregarVariadad()">Agregar Variedad</button>
                                                                </div>
                                                                <small class="invalid-feedback">Error en este Campo</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="mt-0 mb-4">

                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalleVariedades">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col" style="width: 50px;">Especie</th>
                                                                    <th scope="col">Variedad</th>
                                                                    <th scope="col" style="width: 20px;">Codigo</th>
                                                                    <th scope="col" style="width: 20px;">Cajas</th>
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
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-body">
                                            <div class="row gx-3">

                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Pallet</label>
                                                        <input type="text" class="form-control" id='pallet1'>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Termografo</label>
                                                        <input type="text" class="form-control" id='termografo1'>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Pallet</label>
                                                        <input type="text" class="form-control" id='pallet2'>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Termografo</label>
                                                        <input type="text" class="form-control" id='termografo2'>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Pallet</label>
                                                        <input type="text" class="form-control" id='pallet3'>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Termografo</label>
                                                        <input type="text" class="form-control" id='termografo3'>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                            <div class="row gx-3">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-header">Recepcion Guia / Stacking</div>
                                        <div class="card-body">
                                            <div class="row gx-3">
                                                <!-- Guia Despacho -->
                                                <div class="col-12 col-sm-6 col-md-12 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Guia Despacho</label>
                                                        <input type="text" class="form-control" id='guia' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Fecha Guia</label>
                                                        <input type="date" class="form-control" id='fechaguia' required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Hora Guia</label>
                                                        <input type="time" class="form-control" id='horaguia' required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <!-- Pallets -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Cantidad Pallets</label>
                                                        <input type="number" class="form-control" id='pallets' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Cajas -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Cajas</label>
                                                        <input type="number" class="form-control" id='cajas' placeholder="Ingresar" disabled>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Total KN -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Total KN</label>
                                                        <input type="number" class="form-control" id='totalkn' placeholder="Ingresar" disabled>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Total KB -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Total KB</label>
                                                        <input type="number" class="form-control" id='totalkb' placeholder="Ingresar" disabled>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-header">Datos Camion</div>
                                        <div class="card-body">
                                            <div class="row gx-3">
                                                <!-- Nombre Chofer -->
                                                <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Nombre Chofer</label>
                                                        <input type="text" class="form-control" id='nombrechofer' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">RUT Chofer</label>
                                                        <input type="text" class="form-control" id='rutchofer' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Telefono Chofer -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Telefono Chofer</label>
                                                        <input type="tel" class="form-control" id='celularchofer' required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                                <!-- Patennte -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1 is-required">Patente</label>
                                                        <input type="text" class="form-control" id='patente' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>

                                                <!-- Patente Carro -->
                                                <div class="col-6 col-sm-6 col-md-6 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Patente Carro</label>
                                                        <input type="text" class="form-control" id='patentedecarro' placeholder="Ingresar" required>
                                                        <small class="invalid-feedback">Error en este Campo</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                    <div class="card mb-4 shadow-none">
                        <div class="card-header">Temperaturas y Atmosfera</div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-body">
                                            <div class="row gx-2">
                                                <!-- Atmosfera (tipoatmosfera) -->
                                                <div class="col-6 col-sm-6 col-md-2 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Atmosfera</label>
                                                        <div class="input-group"><select id="atmosfera" class="form-select w-75"></select></div>
                                                    </div>
                                                </div>

                                                <!-- CO2 -->
                                                <div class="col-6 col-sm-6 col-md-2 col-xl-3">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">CO<sub>2</sub></label>
                                                        <input type="number" id="co2" class="form-control">
                                                    </div>
                                                </div>

                                                <!-- Oxígeno O2 -->
                                                <div class="col-6 col-sm-6 col-md-2 col-xl-3">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Oxígeno (O<sub>2</sub>)</label>
                                                        <input type="number" id="o2" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-xl-3">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-body">
                                            <div class="row gx-2">
                                                <!-- Humedad -->
                                                <div class="col-6 col-sm-6 col-md-4 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Humedad</label>
                                                        <input type="number" id="humedad" class="form-control" step="0.01">
                                                    </div>
                                                </div>

                                                <!-- Frio (radio buttons) -->
                                                <div class="col-6 col-sm-6 col-md-8 col-xl-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Tratamiento Frio</label>
                                                        <div class="d-flex flex-row">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                                                <label class="form-check-label" for="inlineRadio1">Si</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                                                <label class="form-check-label" for="inlineRadio2">No</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-6 col-xl-5">
                                    <div class="card mb-4 shadow-none">
                                        <div class="card-body">
                                            <div class="row gx-2">
                                                <!-- Grados Celsius -->
                                                <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Grados Celsius</label>
                                                        <input type="number" id="gcelsius" class="form-control" step="0.01">
                                                    </div>
                                                </div>

                                                <!-- Ventilación -->
                                                <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Ventilación</label>
                                                        <input type="number" id="ventilacion" class="form-control">
                                                    </div>
                                                </div>

                                                <!-- Opc. Ventilación -->
                                                <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                                    <div class="form-group mb-3">
                                                        <label class="small mb-1">Opc. Ventilación</label>
                                                        <div class="input-group">
                                                            <select class="form-select" id="opcventilacion">
                                                                <option value="0">Seleccione</option>
                                                                <option value="1">% Ventilación</option>
                                                                <option value="2">CBM/H</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href='<?php echo "controlembarque-guias-" . $indice2; ?>'>Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="actEncabezado()">Guardar</button>
                    </div>

                </div>
            </div>
        </div>

        <div id="nav2" style="display: none;">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        Table Paller a Pallet
                        <button id="btnPrimerEnvio" class="btn btn-dark" type="button" onclick="agregarPaleaPale()">Agregar Pallet</button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="table-fluid">
                            <div id="tablaDetalleDet"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="modalPaleaPale" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Pallet a Pallet</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row gx-3">
                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">N° Guia</label>
                            <input type="text" class="form-control" id='numerodeguia' disabled>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">N° Pallet</label>
                            <input type="text" class="form-control" id='numerodepallet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">N° Termografo</label>
                            <input type="text" style="text-transform: uppercase;" class="form-control" id='termografo' placeholder="Ingresar" onchange="validarTermografo()" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Secuencia Pallet</label>
                            <input type="text" class="form-control" id='secuenciapallet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Codigode Especie</label>
                            <input type="text" class="form-control" id='codigodeespecie' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Nombre Especie</label>
                            <input type="text" class="form-control" id='nombreespecie' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Codigo Variedad</label>
                            <input type="text" class="form-control" id='codigovariedad' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Nombre Variedad</label>
                            <input type="text" class="form-control" id='nombrevariedad' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Codigo Base Pallet</label>
                            <input type="text" class="form-control" id='codigobasepallet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Descripcion Base Pallet</label>
                            <input type="text" class="form-control" id='descripcionbasepallet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Productor</label>
                            <input type="text" class="form-control" id='productor' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Etiquetas</label>
                            <input type="text" class="form-control" id='etiquetas' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Unidades</label>
                            <input type="number" class="form-control" id='unidades' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Calibre</label>
                            <input type="text" class="form-control" id='calibre' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Categoria</label>
                            <input type="text" class="form-control" id='categoria' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Kilos Netos Caja</label>
                            <input type="number" class="form-control" id='kilosnetoscaja' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Kilos Brutos Caja</label>
                            <input type="number" class="form-control" id='kilosbrutoscaja' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Fecha Embalaje</label>
                            <input type="date" class="form-control" id='fechaembalaje' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">N° Contenedor</label>
                            <input type="text" class="form-control" id='contenedor' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>

                    <div class="col-xl-4 col-sm-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Sello CIA</label>
                            <input type="text" class="form-control" id='sellocia' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" id="mdlnuevo" style="display: none;">
                <div class="d-flex justify-content-end">
                    <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group me-4" role="group" aria-label="Cerrar">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="btn-group " role="group" aria-label="Agregar Item">
                            <button class="btn btn-dark" type="button" onclick="grabarDetalle('<?php echo $indice; ?>')">Crear</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" id="mdlactualizar" style="display: none;">
                <div class="d-flex justify-content-end">
                    <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group me-4" role="group" aria-label="Cerrar">
                            <input type="hidden" id="indicepale">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="btn-group " role="group" aria-label="Agregar Item">
                            <button class="btn btn-success" type="button" onclick="actualizarDetallePaleaPale('<?php echo $indice; ?>')">Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNuevoDetalle" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Agregar Variedad </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row">


                    <div class="col-12 col-sm-12 col-md-4 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Variedad</label>
                            <div class="input-group w-100">
                                <select class="form-select w-75" id="variedades"></select>
                            </div>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Cajas</label>
                            <input type="number" class="form-control" id='cajasdet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Total KN -->
                    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Total KN</label>
                            <input type="number" class="form-control" id='totalkndet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Total KB -->
                    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Total KB</label>
                            <input type="number" class="form-control" id='totalkbdet' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>


                </div>
            </div>

            <div class="modal-footer">
                <div class="d-flex justify-content-end">
                    <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group btn-group-sm me-4" role="group" aria-label="Cerrar">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Agregar Item">
                            <button class="btn btn-success" type="button" onclick="agregarVariedad()">Agregar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalActDetalle" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Modificar Variedad </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row">

                    <input type="hidden" id="iddetallemod">

                    <div class="col-12 col-sm-12 col-md-4 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Variedad</label>
                            <div class="input-group w-100">
                                <select class="form-select w-75" id="variedadesmod"></select>
                            </div>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Cajas</label>
                            <input type="number" class="form-control" id='cajasdetmod' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Total KN -->
                    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Total KN</label>
                            <input type="number" class="form-control" id='totalkndetmod' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>
                    <!-- Total KB -->
                    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Total KB</label>
                            <input type="number" class="form-control" id='totalkbdetmod' placeholder="Ingresar" required>
                            <small class="invalid-feedback">Error en este Campo</small>
                        </div>
                    </div>


                </div>
            </div>

            <div class="modal-footer">
                <div class="d-flex justify-content-end">
                    <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group btn-group-sm me-4" role="group" aria-label="Cerrar">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Agregar Item">
                            <button class="btn btn-success" type="button" onclick="actualizarVariedad()">Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="indice" value="<?php echo $indice; ?>">
<input type="hidden" id="idinstructivo">
<input type="hidden" id="aleatorio">
<script>
    window.addEventListener("load", function() {
        cargaControlembarqueEncabezadoUpd();
    });
</script>



<?php require "includes/footer.php"; ?>