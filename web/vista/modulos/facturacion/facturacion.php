<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="briefcase"></i>
                            </div>
                            Panel Facturación
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">

                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Tabla Facturaciones</div>
            <div class="card-body">
                <div class="table-fluid">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">Id</th>
                                <th scope="col" style="width: 50px;">Tipo Operacion</th>
                                <th scope="col" style="width: 30px;">OT</th>
                                <th scope="col" style="width: 50px;">Puerto</th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 50px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Tipo Docuemnto">
                                        Tipo Doc.
                                    </span>
                                </th>
                                <th scope="col" style="width: 50px;">Monto</th>
                                <th scope="col" style="width: 50px;">Serie</th>
                                <th scope="col" style="width: 50px;">Estado</th>
                                <th scope="col" style="width: 100px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Fecha Emicion">
                                        Emitido
                                    </span>
                                </th>
                                <th scope="col" style="width: 100px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Fecha Vencimento">
                                        Vence
                                    </span>
                                </th>
                                <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Exportacion</td>
                                <td>001</td>
                                <td>Callao</td>
                                <td>Cliente 1</td>
                                <td>Pre Factura</td>
                                <td>1000.00</td>
                                <td>001-001</td>
                                <td>Enviada</td>
                                <td>2021-09-01</td>
                                <td>2021-09-30</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <a href="facturacion-edit.php" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-danger ms-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Eliminar">
                                            <i data-feather="trash-2"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Importacion</td>
                                <td>002</td>
                                <td>Callao</td>
                                <td>Cliente 2</td>
                                <td>Nota Cobro</td>
                                <td>500.00</td>
                                <td>002-001</td>
                                <td>Pagada</td>
                                <td>2021-09-01</td>
                                <td>2021-09-30</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <a href="facturacion-edit.php" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-danger ms-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Eliminar">
                                            <i data-feather="trash-2"></i>
                                        </a>
                                    </div>
                                </td>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require "includes/footer.php"; ?>