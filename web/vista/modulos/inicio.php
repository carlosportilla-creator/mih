<?php
if (isset($_SESSION["rol"]) && $_SESSION["rol"] == 28) {
    echo '<script>window.location = "dashboardcliente";</script>';
    exit;
}
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";
?>

<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="activity"></i>
                            </div>
                            Dashboard
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <a class="btn btn-sm btn-light" href="https://outlook.office.com/mail/" target="_blank">
                            <i data-feather="at-sign" class="me-1"></i>Outlook
                        </a>
                        <a class="btn btn-sm btn-light" href="ordentrabajo">
                            <i data-feather="plus" class="me-1"></i>Crear Orden
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">
        <!-- Bienvenido a MIHSystem -->
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 mb-4">
                <div class="card h-100">
                    <div class="card-body h-100 p-5">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-8 col-lg-8">
                                <div class="text-center text-md-start text-xxl-start mb-4 mb-xl-0 mb-xxl-4">
                                    <h1 class="text-primary">Bienvenido a MIHSystem</h1>
                                    <p class="text-gray-700 mb-0">MIHSystem es una solución integral diseñada específicamente para atender las necesidades del comercio exterior en Chile. Con un enfoque centrado en la eficiencia y la facilidad de uso, esta plataforma web ofrece una amplia gama de herramientas y funcionalidades para facilitar y optimizar los procesos relacionados con la importación y exportación.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-4 text-center"><img class="img-fluid" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/images/logosystem.svg"; ?>" style="max-width: 26rem">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Example Colored Cards for Dashboard Demo-->
        <div class="row">
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-primary border-0">
                    <div class="card-body">
                        <h5 class="text-white-50">Semana ISO 8601</h5>
                        <?php
                        $semanaActual = date('W', time());
                        $ano = date('Y', time());

                        // Función para calcular el número real de semanas del año según ISO 8601
                        function getTotalSemanasAno($ano)
                        {
                            // Obtener la semana del 31 de diciembre
                            $ultimoDia = date('W', strtotime($ano . '-12-31'));

                            // Si el 31 de diciembre está en la semana 1 del año siguiente,
                            // significa que el año tiene 52 semanas
                            if ($ultimoDia == 1) {
                                return 52;
                            }

                            // Si el 31 de diciembre está en la semana 53,
                            // significa que el año tiene 53 semanas
                            if ($ultimoDia == 53) {
                                return 53;
                            }

                            // En la mayoría de casos, el año tiene 52 semanas
                            return 52;
                        }

                        $totalSemanas = getTotalSemanasAno($ano);
                        $porcentaje = round(($semanaActual / $totalSemanas) * 100, 1);
                        ?>
                        <div class="mb-4">
                            <span class="display-4 text-white"><?php echo $semanaActual; ?></span>
                            <span class="text-white-50">de <?php echo $totalSemanas; ?> (<?php echo $ano; ?>)</span>
                        </div>
                        <div class="progress bg-white-25 rounded-pill" style="height: 0.5rem">
                            <div class="progress-bar bg-white rounded-pill"
                                role="progressbar"
                                style="width: <?php echo $porcentaje; ?>%"
                                aria-valuenow="<?php echo $porcentaje; ?>"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $dashboardOps = ["borradores" => 0, "legalizados_mes" => 0, "rechazados" => 0];
            if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], [21, 22, 23, 24])) {
                try {
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $_SESSION['rapi'] . '/dashboardoperaciones',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $_SESSION['token']),
                        CURLOPT_TIMEOUT => 2,
                    ));
                    $respOps = curl_exec($curl);
                    if (!curl_errno($curl)) {
                        $jsonOps = json_decode($respOps, true);
                        if (isset($jsonOps['status']) && $jsonOps['status'] == 200) {
                            $dashboardOps = $jsonOps['detalle'];
                        }
                    }
                    curl_close($curl);
                } catch (Exception $e) {}
            ?>
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-warning text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">DUS Pendientes / Borrador</div>
                                <div class="text-lg fw-bold"><?php echo $dashboardOps['borradores']; ?></div>
                            </div>
                            <i data-feather="file-text" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="operacion">Ver Operaciones</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-success text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">DUS Legalizados (Mes)</div>
                                <div class="text-lg fw-bold"><?php echo $dashboardOps['legalizados_mes']; ?></div>
                            </div>
                            <i data-feather="check-circle" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="operacion">Ver Legalizados</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">DUS Rechazados / Alertas</div>
                                <div class="text-lg fw-bold"><?php echo $dashboardOps['rechazados']; ?></div>
                            </div>
                            <i data-feather="alert-triangle" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="operacion">Ver Alertas</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <!-- Roles que no pueden ver esta seccion: 21 = FACTURACION, 22 = COBRANZA, 23 = COMPRA, 24 = CONTABILIDAD -->
        <?php if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], [21, 22, 23, 24])) { ?>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6 mb-4">
                    <div class="card card-header-actions h-100">
                        <div class="card-header">
                            Actividad Reciente
                            <div class="dropdown no-caret">
                                <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="dropdownMenuButton" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i data-feather="more-vertical" class="text-gray-500"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="dropdownMenuButton">
                                    <h6 class="dropdown-header">Filter Activity:</h6>
                                    <a class="dropdown-item" href="#!"><span class="badge bg-green-soft text-green my-1">Commerce</span></a>
                                    <a class="dropdown-item" href="#!"><span class="badge bg-blue-soft text-blue my-1">Reporting</span></a>
                                    <a class="dropdown-item" href="#!"><span class="badge bg-yellow-soft text-yellow my-1">Server</span></a>
                                    <a class="dropdown-item" href="#!"><span class="badge bg-purple-soft text-purple my-1">Users</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="timeline timeline-xs">
                                <?php
                                // Fetch Logs
                                $logs = [];
                                // Ensure session variables exist to avoid warnings
                                if (isset($_SESSION['rapi']) && isset($_SESSION['token'])) {
                                    try {
                                        $curl = curl_init();
                                        curl_setopt_array($curl, array(
                                            CURLOPT_URL => $_SESSION['rapi'] . '/log/audit',
                                            CURLOPT_RETURNTRANSFER => true,
                                            CURLOPT_ENCODING => '',
                                            CURLOPT_MAXREDIRS => 10,
                                            CURLOPT_TIMEOUT => 2, // Low timeout to prevent page hang
                                            CURLOPT_FOLLOWLOCATION => true,
                                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                            CURLOPT_CUSTOMREQUEST => 'GET',
                                            CURLOPT_HTTPHEADER => array(
                                                'Authorization: Bearer ' . $_SESSION['token']
                                            ),
                                        ));
                                        $response = curl_exec($curl);

                                        if (curl_errno($curl)) {
                                            // Fail silently or log error
                                            $logs = [];
                                        } else {
                                            $json_logs = json_decode($response, true);
                                            if (is_array($json_logs) && isset($json_logs['status']) && $json_logs['status'] == 200 && isset($json_logs['detalle']) && is_array($json_logs['detalle'])) {
                                                $logs = $json_logs['detalle'];
                                            }
                                        }
                                        curl_close($curl);
                                    } catch (Exception $e) {
                                        $logs = [];
                                    }
                                }

                                // No definition of function here, utilizing includes/fecha_espanol.php

                                if (!empty($logs) && is_array($logs)) {
                                    foreach ($logs as $log) {
                                        // Validation of log content to avoid errors
                                        if (!isset($log['fecha']) || !isset($log['hora'])) continue;

                                        $color = 'purple';
                                        $tipo = isset($log['tipo']) ? strtolower($log['tipo']) : 'info';

                                        if (strpos($tipo, 'creac') !== false || strpos($tipo, 'insert') !== false) $color = 'green';
                                        elseif (strpos($tipo, 'act') !== false || strpos($tipo, 'update') !== false) $color = 'blue';
                                        elseif (strpos($tipo, 'elim') !== false || strpos($tipo, 'delet') !== false) $color = 'red';
                                        elseif (strpos($tipo, 'err') !== false) $color = 'yellow';
                                ?>
                                        <!-- Timeline Item -->
                                        <div class="timeline-item">
                                            <div class="timeline-item-marker">
                                                <div class="timeline-item-marker-indicator bg-<?php echo $color; ?>"></div>
                                            </div>
                                            <div class="timeline-item-content text-truncate">
                                                <?php echo isset($log['tipo']) ? $log['tipo'] : 'Acción'; ?>
                                                <a class="fw-bold text-dark" href="#!"><?php echo isset($log['funcion']) ? $log['funcion'] : ''; ?></a>
                                                por <strong><?php echo isset($log['nombre']) ? $log['nombre'] : 'Usuario'; ?></strong> el <?php echo isset($log['fecha']) ? $log['fecha'] : ''; ?>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                } else {
                                    ?>
                                    <div class="text-center text-gray-500 py-4">Sin actividad reciente</div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="card-footer position-relative">
                            <div class="d-flex align-items-center justify-content-between small text-body">
                                <a class="stretched-link text-body" href="#!">Ver Actividad</a>
                                <i class="fas fa-angle-right"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-6 mb-4">
                    <div class="card card-header-actions h-100">
                        <div class="card-header">
                            Progress Tracker
                            <div class="dropdown no-caret">
                                <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="dropdownMenuButton" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i data-feather="more-vertical" class="text-gray-500"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="#!">
                                        <div class="dropdown-item-icon">
                                            <i data-feather="list" class="text-gray-500"></i>
                                        </div>
                                        Manage Tasks
                                    </a>
                                    <a class="dropdown-item" href="#!">
                                        <div class="dropdown-item-icon">
                                            <i data-feather="plus-circle " class="text-gray-500"></i>
                                        </div>
                                        Add New Task
                                    </a>
                                    <a class="dropdown-item" href="#!">
                                        <div class="dropdown-item-icon">
                                            <i data-feather="minus-circle" class="text-gray-500"></i>
                                        </div>
                                        Delete Tasks
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <h4 class="small">
                                Server Migration
                                <span class="float-end fw-bold">20%</span>
                            </h4>
                            <div class="progress mb-4">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <h4 class="small">
                                Sales Tracking
                                <span class="float-end fw-bold">40%</span>
                            </h4>
                            <div class="progress mb-4">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <h4 class="small">
                                Customer Database
                                <span class="float-end fw-bold">60%</span>
                            </h4>
                            <div class="progress mb-4">
                                <div class="progress-bar" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <h4 class="small">
                                Payout Details
                                <span class="float-end fw-bold">80%</span>
                            </h4>
                            <div class="progress mb-4">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <h4 class="small">
                                Account Setup
                                <span class="float-end fw-bold">Complete!</span>
                            </h4>
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="card-footer position-relative">
                            <div class="d-flex align-items-center justify-content-between small text-body">
                                <a class="stretched-link text-body" href="#!">Visit Task Center</a>
                                <i class="fas fa-angle-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</main>
<script>
    window.addEventListener('load', function() {
        registrolocal('<?php echo $_SESSION["token"]; ?>', '<?php echo $_SESSION["rapi"]; ?>');
    });
</script>

<?php require "includes/footer.php"; ?>