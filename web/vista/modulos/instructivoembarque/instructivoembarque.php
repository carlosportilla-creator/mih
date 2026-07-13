<?php

require "includes/detacceso.php";
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$uno =  $rest;

// Separamos la cadena por la letra "a"
$partes = explode("a", $uno);

// La primera parte estará en $partes[0]
$uno = isset($partes[0]) ? $partes[0] : '';

// La segunda parte estará en $partes[1]
$dos = isset($partes[1]) ? $partes[1] : '';

$dos2 = isset($partes[2]) ? $partes[2] : '';

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/ordentrabajo/" . $uno,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));
$response = curl_exec($curl);
curl_close($curl);
$el_arreglo = json_decode($response, true);

$curl2 = curl_init();
curl_setopt_array($curl2, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/puertosembarque/" . $uno,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));
$response = curl_exec($curl2);
curl_close($curl2);
$el_arreglo2 = json_decode($response, true);

$curl2 = curl_init();
curl_setopt_array($curl2, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/puertosdestino/" . $uno,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));
$response = curl_exec($curl2);
curl_close($curl2);
$el_arreglo3 = json_decode($response, true);

?>

<main>

    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="clipboard"></i>
                            </div>
                            Panel Instructivos
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">

                        <?php $auxDspCrear = "1";
                        if ($auxDspCrear == "1") : ?>
                            <a class="btn btn-sm btn-light text-primary" onclick="nuevoInstructivoEmbarqueCab(<?php echo $uno; ?>)">
                                <i data-feather="plus" class="me-1"></i>Crear Nuevo Instructivo
                            </a>
                        <?php endif; ?>


                    </div>
                    <input type="hidden" id="auxot" value="<?php echo $uno; ?>">
                    <input type="hidden" id="auxmanifiesto" value="<?php echo $dos; ?>">
                </div>
                <nav class="mt-3 rounded" aria-label="breadcrumb">
                    <ol class="breadcrumb px-3 py-2 rounded mb-0">
                        <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo-update-<?php echo $uno; ?>">OT: <?php echo $uno; ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Panel Instructivos</li>
                    </ol>
                </nav>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10" id="inicioInstructivoEmbarque">

        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <span>Tables Instructives</span>
                    <div class="text-dark small text-uppercase">
                        <span>OT: <?php echo $uno; ?></span> | <span>Manifiesto: <?php echo $dos; ?></span> | <span id="puertosalida">Puerto Salida: </span> | <span id="nombrenave">Nave: </span>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-bordered small" style="width: 100%" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 20px">Id</th>
                                <th scope="col" style="width: 100px">N° Despacho</th>
                                <th scope="col" style="width: 100px">DUS</th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 30px">Estado</th>
                                <th scope="col" style="width: 30px">Updated At</th>
                                <th scope="col" class="no-sort" style="width: 30px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</main>

<input type="hidden" id="auxot" value="<?php echo $uno; ?>">
<input type="hidden" id="auxmanifiesto" value="<?php echo $dos; ?>">
<input type="hidden" id="modId">

<script>
    window.addEventListener("load", function() {
        cargaInstructivos();
    });
</script>


<?php require "includes/footer.php"; ?>