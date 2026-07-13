<?php
require 'includes/detacceso.php';
require 'includes/header.php';
$url= $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos+1, $aux);
$uno =  $rest; 
$curl = curl_init();
curl_setopt_array($curl, array(
CURLOPT_URL => $_SESSION["rapi"] . "/despachador/".$uno,
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => '',
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 0,
CURLOPT_FOLLOWLOCATION => true,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => 'GET',
CURLOPT_HTTPHEADER => array(
'Authorization: Bearer ' .$_SESSION["token"]
),
));
$response = curl_exec($curl);
curl_close($curl); 
$el_arreglo = json_decode($response, true);





?> 
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title"><div class="page-header-icon"><i data-feather="globe"></i></div>Read despachador<span id="idDsp"></span> </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="despachador">Panel despachador</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Read despachador</li>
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
                                <h3 class="h5">Edit despachador: <span id="idDsp"></span> </h3>
                                <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing eltit.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">codigo</label>
                                        <input type="text" class="form-control" id="codigo" value ="<?php echo  $el_arreglo[detalle][0][codigo]; ?>">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">nombre</label>
                                        <input type="text" class="form-control" id="nombre" value ="<?php echo  $el_arreglo[detalle][0][nombre]; ?>">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">clave</label>
                                        <input type="text" class="form-control" id="clave" value ="<?php echo  $el_arreglo[detalle][0][clave]; ?>">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="despachador">Return Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
