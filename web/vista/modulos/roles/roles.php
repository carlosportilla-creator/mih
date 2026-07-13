<?php
require 'includes/detacceso.php';
require 'includes/header.php';
require "includes/fecha_espanol.php";
?>
<div id="inicioRegiones">
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Roles
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <?php
                        if ($auxDspCrear == "1") {
                            echo "<a class='btn btn-sm btn-light' href='roles-create'><i data-feather='plus' class='me-1'></i>Crear Rol</a>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>

        <div class="container-xxl px-4 mt-n10">
            <div class="card mb-4">
                <div class="card-header bg-white font-weight-bold text-uppercase">Tabla de Roles</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped small w-100 m-0" id="tablaRoles">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 30px;">Id</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col" class="text-truncate" style="width: 50px;">Estado</th>
                                    <th scope="col" class="text-truncate" style="width: 100px;">Actualizado En</th>
                                    <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $curl = curl_init();

                                curl_setopt_array($curl, array(
                                    CURLOPT_URL => $_SESSION["rapi"] . "/roles",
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

                                foreach ($array as $value) {
                                    if ($auxDspBorrar == "1") {
                                        $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliRoles(' . $value["id"] . ')"><i data-feather="trash-2"></i></button>';
                                    } else {
                                        $detDepBorrar = "";
                                    }
                                    if ($auxDspLeer == "1") {
                                        $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="verRoles(' . $value["id"] . ')"><i data-feather="clipboard"></i></button>';
                                    } else {
                                        $detDepLeer = "";
                                    }
                                    if ($auxDspActualizar == "1") {
                                        $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActRoles(' . $value["id"] . ')"><i data-feather="edit"></i></button>';
                                        $detDepLeer = "";
                                    } else {
                                        $detDepActualizar = "";
                                    }

                                    if ($value["estado"] == "1") {
                                        $auxstatus = "<span class='badge bg-success'><strong>Activo</strong></span>";
                                    }
                                    if ($value["estado"] == "2") {
                                        $auxstatus = "<span class='badge bg-danger'><strong>Inactivo</strong></span>";
                                    }
                                    $auxFecha = "";
                                    $auxFecha = date("Y-m-d", strtotime($value["fechamodificacion"]));
                                    if ($auxFecha[0] == "-") {
                                        $auxFecha = date("Y-m-d", strtotime($value["fecha"]));
                                    }
                                    echo '<tr class="text-truncate">';
                                    echo '<td>' . $value["id"] . '</td>';
                                    echo '<td>' . $value["nombre"] . '</td>';
                                    echo '<td>' . $auxstatus . '</td>';
                                    echo '<td>' . $auxFecha . '</td>';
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

<script>
    // Inicializar Feather Icons después de que el contenido se carga
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>

<?php require "includes/footer.php"; ?>