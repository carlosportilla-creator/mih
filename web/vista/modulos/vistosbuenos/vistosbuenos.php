<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
<div id="inicioRegiones">
    <main>
        <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
            <div class="container-xxl px-4">
                <div class="page-header-content pt-4">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-8 mt-4">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="globe"></i></div>Panel vistosbuenos
                            </h1>
                            <div class="page-header-subtitle">
                                <div class="small">
                                    <span class="fw-500 text-white"> <?php echo date("l", time()); ?></span> <?php echo date("j F Y", time()); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 mt-4 text-end">
                            <?php
                            // $auxDspCrear=1;
                            if ($auxDspCrear == "1") {
                                echo "<a class='btn btn-sm btn-light text-primary' href='vistosbuenos-create'><i data-feather='plus' class='me-1'></i>Create '.vistosbuenos.'</a>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="container-xxl px-4 mt-n10">
            <div class="card mb-4">
                <div class="card-header">Table Vistos Buenos</div>
                <div class="card-body">
                    <div class="table-fluid">
                        <table class="table table-bordered small tableCustom" style="width: 100%" id="">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">resolucion</th>
                                    <th scope="col">glosa</th>
                                    <th scope="col">envio</th>
                                    <th scope="col" class="no-sort" id="action">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $curl = curl_init();

                                curl_setopt_array($curl, array(
                                    CURLOPT_URL => $_SESSION["rapi"] . "/vistosbuenos",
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
                                $array = json_decode($response, true);
                                //   $auxDspBorrar="1";
                                //  $auxDspActualizar="1";
                                foreach ($array as $value) {
                                    if ($auxDspBorrar == "1") {
                                        $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliVistosbuenos(' . $value["id"] . ')"><i data-feather="trash-2"></i></button>';
                                    } else {
                                        $detDepBorrar = "";
                                    }
                                    if ($auxDspLeer == "1") {
                                        $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerVistosbuenos(' . $value["id"] . ')"><i data-feather="clipboard"></i></button>';
                                    } else {
                                        $detDepLeer = "";
                                    }
                                    if ($auxDspActualizar == "1") {
                                        $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActVistosbuenos(' . $value["id"] . ')"><i data-feather="edit"></i></button>';
                                        $detDepLeer = "";
                                    } else {
                                        $detDepActualizar = "";
                                    }
                                    if ($value["tipo"] == "1") {
                                        $mnstipo = "Primer Envio";
                                    }
                                    if ($value["tipo"] == "2") {
                                        $mnstipo = "Legalizacion";
                                    }
                                    echo '<tr class="text-truncate">';
                                    echo '<td>' . $value["id"] . '</td>';
                                    echo '<td>' . $value["codigo"] . '</td>';
                                    echo '<td>' . $value["resolucion"] . '</td>';
                                    echo '<td>' . $value["glosa"] . '</td>';
                                    echo '<td>' . $mnstipo . '</td>';
                                    echo '<td>' . $detDepLeer . $detDepActualizar . $detDepBorrar  . '</td>';
                                    echo '</tr>';
                                }
                                ?>
                                <input id="eliid" type="hidden">
                                <input id="elicarga" type="hidden">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<input type="hidden" id="modId">
<?php require 'includes/footer.php'; ?>