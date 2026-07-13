<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Usuario: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="users">Panel Usuarios</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Usuario: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-0">
        <input type="hidden" id="indice" value="<?php echo $indice; ?>">
        <nav class="nav nav-borders">
            <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelUser('1')">Perfil de Usuario</a>
            <a class="nav-link" id="p2" onclick="toggleNavPanelUser('2')">Detalles</a>
            <a class="nav-link" id="p4" onclick="toggleNavPanelUser('4')">Seguridad</a>
            <a class="nav-link" id="p5" onclick="toggleNavPanelUser('5')">Clientes Asignados</a>
        </nav>

        <hr class="mt-0 mb-4">
        <input type="hidden" id="modId" value="<?php echo $indice; ?>">

        <div id="nav1" style="display: block;">
            <div class="row">
                <div class="col-lg-3">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Editar Usuario: <?php echo $indice; ?> </h3>
                                <p class="mt-1 text-muted">Gestión completa de usuarios del sistema. Administra información personal, credenciales de acceso, roles y permisos de cada usuario registrado en la plataforma.</p>
                                <ul class="small">
                                    <li id="fec1">Created At: Loading...</li>
                                    <li id="fec2">Updated At: Loading...</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Nombre</label>
                                        <input type="text" class="form-control" id="nombre">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Email (Usuario)</label>
                                        <input type="email" class="form-control" id="usuario">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Role</label>
                                        <select class="form-select" id="rol"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Tipo</label>
                                        <select class="form-select" id="tipo">
                                            <option value="1">Empleados</option>
                                            <option value="2">Agentes</option>
                                            <option value="3">Clientes</option>
                                            <option value="4">Consignatarios</option>
                                            <option value="5">Backoffice</option>
                                        </select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">Is Active</label>
                                        <div class="d-flex flex-row">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <label class="form-check-label" for="inlineRadio1">Active</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <label class="form-check-label" for="inlineRadio2">Inactive </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="usuarios">Return Back</a>
                            <button class="btn btn-success" type="button" onclick="grabarActUsuarios()">Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div id="nav2" style="display: none">
            <div class="row">
                <div class="col-lg-3 col-sm-6"></div>
                <div class="col-lg-9 col-sm-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group mb-3">
                                        <label for="" class="small mb-1 is-required">Fecha Nacimineto</label>
                                        <input type="date" class="form-control" id="fechaNacimiento" value="">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group mb-3">
                                        <label for="" class="small mb-1 is-required">Fecha Ingreso</label>
                                        <input type="date" class="form-control" id="fechaIngreso" value="">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group mb-3">
                                        <label for="" class="small mb-1 is-required">Fecha Termino</label>
                                        <input type="date" class="form-control" id="fechaTermino" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Pais</label>
                                        <select class="form-select" name="pais" id="pais">

                                        </select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Region</label>
                                        <select class="form-select" name="region" id="region">

                                        </select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Comuna</label>
                                        <select class="form-select" name="comuna" id="comuna">

                                        </select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Direccion</label>
                                        <input type="text" class="form-control" id="direccion" value="">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="users">Return Back</a>
                            <button class="btn btn-success" type="button" onclick="grabarActUsers()">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="nav3" style="display: none">
            <div class="row">
                <div class="col-lg-3"></div>
                <div class="col-lg-9">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-3 col-sm-3 form-group mb-3">
                                    <label class="small mb-1" for="verNombreRol">Role</label>

                                    <input type="text" class="form-control input-lg" id="verNombreRol" name="verNombreRol" placeholder="" disabled>
                                </div>
                                <div class="row" id="detUsrRolMod"></div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="users">Return Back</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="nav4" style="display: none">
            <div class="row">
                <div class="col-lg-3 col-sm-6"></div>
                <div class="col-lg-9 col-sm-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">password</label>
                                        <input type="password" class="form-control" id="pass1">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">repita pasword</label>
                                        <input type="password" class="form-control" id="pass2">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="usuarios">Return Back</a>
                            <button class="btn btn-success" type="button" onclick="grabarActPass()">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="nav5" style="display: none">
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Asignar Clientes</h3>
                                <p class="mt-1 text-muted">Seleccione los clientes a los que este usuario tendrá acceso en los reportes.</p>
                                <p class="mt-1 small text-muted">Si no selecciona ninguno, el usuario podrá ver todos por defecto (salvo otras restricciones).</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-sm-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <div class="w-50">
                                    Clientes Asignados para Reportes
                                </div>
                                <div class="input-group w-50">
                                    <select id="selectClientesAsignar" class="form-select form-select-sm">
                                        <option value="">Seleccione un cliente...</option>
                                    </select>
                                    <button class="btn btn-outline-primary btn-sm" type="button" onclick="agregarClienteAsignar()"><i data-feather="plus"></i> Agregar</button>
                                </div>

                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaClientesAsignados">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 10%;">ID</th>
                                            <th>Razón Social / Nombre</th>
                                            <th style="width: 15%; text-align: center;">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Las filas se agregarán aquí dinámicamente -->
                                    </tbody>
                                </table>
                                <div id="noClientesMensaje" class="text-muted small text-center py-2" style="display: none;">
                                    No hay clientes asignados. El usuario podrá ver todos por defecto.
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="usuarios">Return Back</a>
                            <button class="btn btn-primary" type="button" onclick="guardarAsignacionClientes()">Guardar Asignaciones</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaUpdUsuarios();
    });
</script>