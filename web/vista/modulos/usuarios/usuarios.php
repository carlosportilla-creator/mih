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
                            Panel Usuarios
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">



                        <a class="btn btn-sm btn-light" onclick="btnNuevoUsuarios()">
                            <i data-feather="plus" class="me-1"></i>Crear Usuario
                        </a>


                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Tabla Panel Usuarios</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" style="width: 100px;">Email (Usuario)</th>
                                <th scope="col" style="width: 100px;">Tipo</th>
                                <th scope="col" style="width: 100px;">Rol</th>
                                <th scope="col" style="width: 10px;">Status</th>
                                <th scope="col" style="width: 30px;">Updated At</th>
                                <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para asignar clientes a usuario -->
    <div class="modal fade" id="modalAsignarClientes" tabindex="-1" aria-labelledby="modalAsignarClientesLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAsignarClientesLabel">Asignar Clientes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="usuarioIdAsignar">
                    <div class="mb-3">
                        <label for="selectClientesAsignar" class="form-label">Seleccione Clientes permitidos</label>
                        <select id="selectClientesAsignar" class="form-control" multiple="multiple" style="width: 100%;">
                        </select>
                        <div class="form-text">Si no selecciona ninguno, el usuario podrá ver todos los clientes por defecto (si no tiene otra restricción de rol).</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarAsignacionClientes()">Guardar Asignaciones</button>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    window.addEventListener("load", function() {
        cargaUsuarios();
    });
</script>
<?php require "includes/footer.php"; ?>