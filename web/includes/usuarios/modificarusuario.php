      <input type="hidden" id="auxmodrol">
      <input type="hidden" id="auxmodid">
      <input type="hidden" id="auxmodtipo">

      <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
          <div class="container-xxl px-4">
            <div class="page-header-content">
              <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                  <h1 class="page-header-title">
                    <span class="page-header-icon">
                      <i data-feather="user"></i>
                    </span>
                    Edit User:&nbsp;<div id="idDsp"></div>
                  </h1>
                </div>
                <div class="col-12 col-xl-auto mb-3">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent small m-0">
                      <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                      <li class="breadcrumb-item"><a href="usuarios">Panel Users</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Edit User</li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </header>

        <!-- cambiar contraseña-->
        <div class="container-xxl px-4 mt-4">

          <nav class="nav nav-borders">
            <a class="nav-link ms-0 active" id="p1" onclick="btnNav1()">User Profile</a>
            <a class="nav-link" id="p2" onclick="btnNav2()">Details</a>
            <a class="nav-link" id="p3" onclick="btnNav3()">Role</a>
            <a class="nav-link" id="p4" onclick="btnNav4()">Security</a>
          </nav>
          <hr class="mt-0 mb-4">

          <div class="row">

            <!-- User Profile -->
            <div class="col-12" id="nav1">

              <div class="row">
                <div class="col-lg-4 mb-3">
                  <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h3 class="h5">Edit Region: <span id="idDsp"></span> </h3>

                        <p class="mt-1 text-muted">
                          Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi voluptatem, sequi velit labore rem asperiores? Consequatur atque beatae molestiae enim esse, porro et a aliquid culpa similique labore alias quas.

                        </p>
                        <ul>
                          <li>Created At: <?php echo $value['fecha']; ?></li>
                        </ul>

                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                          </svg> Delete
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="deleteModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="deleteModalLabel">Delete Alert</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                Está Eliminado (Nombre y ID), <strong>esta acción no tiene retorno</strong>, está seguro?
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger">Yes! I Understand</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-8 mb-3"> 
                  <div class="card mb-4">

                    <div class="card-body">
                      <div class="row">
                        <div class="col-xl-6 col-sm-6 form-group mb-3">
                          <label class="small mb-1" for="nuevoNombre">Nombre</label>
                          <input class="form-control" id="modNombre" type="text" placeholder="Ingrese Usuario">
                        </div>
                        <div class="col-xl-6 col-sm-6 form-group mb-3">
                          <label class="small mb-1" for="nuevoNombre">Email</label>
                          <input class="form-control" id="modCorreo" type="email" placeholder="Ingrese Email">
                        </div>

                        <div class="col-xl-6 col-sm-6 form-group mb-3">
                          <div class="form-group">
                            <label class="small mb-1">Role</label>
                            <select class="form-select" name="modRol" id="modRol">
                              <?php
                              require "includes/rolesselect.php";
                              ?>
                            </select>
                          </div>
                        </div>

                        <div class="col-xl-6 col-sm-6 form-group mb-3">
                          <div class="form-group">
                            <label class="small mb-1">Tipo Usuario</label>
                            <select class="form-select" name="modTipo" id="modTipo">
                              <option value="1">Empleados</option>
                              <option value="2">Agentes</option>
                              <option value="3">Clientes</option>
                              <option value="4">Consignatarios</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                      <a class="btn btn-outline-dark" href="">Return Back</a>
                      <button class="btn btn-success" type="button" onclick="grabarModUsuario()" id="btnGrabUsr">Update</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12" id="nav2" style="display: none">

              <div class="row" id="seccionAgente" style="display: none">
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Codigo Agente</label>
                  <input class="form-control" id="modDetCod" type="text" placeholder="Ingrese codigo agente">
                </div>

                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">RUT</label>
                  <input class="form-control" id="modDetRut" type="text" placeholder="Ingrese Rut">
                </div>

                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Razon Social</label>
                  <input class="form-control" id="modDetRazon" type="text" placeholder="Ingrese Razon Social">
                </div>

                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Dirección</label>
                  <input class="form-control" id="modDetDireccion" type="text" placeholder="Ingrese Direcion">
                </div>

                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Representante Legal</label>
                  <input class="form-control" id="modDetRepresentante" type="text" placeholder="Ingrese Representante Legal">
                </div>

                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Region</label>
                  <select class="form-select" id="modDetRegion" onchange="actprovagente()">
                    <option value="0">Seleccione</option>
                    <?php
                    require "includes/regiones/regionesselect.php";
                    ?>
                  </select>
                </div>

                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Provincia</label>

                  <select class="form-select" id="modDetProvincia" onchange="actcomunaagente()">
                    <option value="0">Seleccione</option>

                  </select>
                </div>

                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Comuna</label>
                  <select class="form-select" id="modDetComuna">
                    <option value="0">Seleccione</option>
                  </select>
                </div>

                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Telefono 1</label>
                  <input class="form-control" id="modDetFono1" type="text" placeholder="Ingrese Telefono 1">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Telefono 2</label>
                  <input class="form-control" id="modDetFono2" type="text" placeholder="Ingrese Telefono 2">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Fax</label>
                  <input class="form-control" id="modDetFax" type="text" placeholder="Ingrese Fax">
                </div>

                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Correo</label>
                  <input class="form-control" id="modDetCorreo" type="text" placeholder="Ingrese Telefono 1">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Carnet Aduana</label>
                  <input class="form-control" id="modDetCarnet" type="text" placeholder="Ingrese Telefono 2">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1" for="nuevoNombre">Nro Despacho Automatico</label>
                  <input class="form-control" id="modDetDespacho" type="text" placeholder="Ingrese Fax">
                </div>
              </div>

              <!-- <button class="btn btn-success" type="button" onclick="grabaTipoUsuario()" id="btnTBr1">Grabar Detalle Usuario</button> -->

              <!-- Seccion Employees -->
              <section class="row" id="seccionEmpleados" style="display: none">
                <div class="card mb-4">
                  <div class="card-body">

                    <div class="row">
                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Apellido Paterno</label>
                        <input class="form-control" id="modDetApePatEmp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Apellido Materno</label>
                        <input class="form-control" id="modDetApeMatEmp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Nombres</label>
                        <input class="form-control" id="modDetNombresEmp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Rut</label>
                        <input class="form-control" id="modDetRutEmp" type="text">
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Fecha Ingreso</label>
                        <input class="form-control" id="modDetFechaIngEmp" type="date">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Fecha Nacimiento</label>
                        <input class="form-control" id="modDetFechaNacEmp" type="date">
                      </div>

                      <div class="col-xl-6 col-sm-6 form-group mb-3">
                        <label class="small mb-1">Direccion</label>
                        <input class="form-control" id="modDetDireccionEmp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Region</label>

                        <select class="form-select" id="modDetRegionEmp" onchange="actprovusu()">
                          <option value="0">Seleccione</option>
                          <?php
                          require "includes/regiones/regionesselect.php";
                          ?>
                        </select>
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Provincia</label>
                        <select class="form-select" id="modDetProvinciaEmp" onchange="actcomunausu()"></select>
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Comuna</label>
                        <select class="form-select" id="modDetComunaEmp"> </select>
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Telefono 1</label>
                        <input class="form-control" id="modDetFono1Emp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Telefono 2</label>
                        <input class="form-control" id="modDetFono2Emp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Area</label>

                        <select class="form-select" id="modDetAreaEmp">
                          <option value="0">Seleccione</option>
                          <?php
                          require "includes/areas/areasselect.php";
                          ?>
                        </select>
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Cargo</label>
                        <select class="form-select" id="modDetCargoEmp">
                          <option value="0">Seleccione</option>
                          <?php
                          require "includes/cargosselect.php";
                          ?>
                        </select>
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Correo</label>
                        <input class="form-control" id="modDetCorreoEmp" type="text">
                      </div>

                      <div class="col-xl-3 col-sm-3 form-group mb-3">
                        <label class="small mb-1">Seccion</label>
                        <select class="form-select" id="modDetSeccionEmp">
                          <option value="0">Seleccione</option>
                          <?php
                          require "includes/secciones/seccionesselect.php";
                          ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-outline-dark" href="">Return Back</a>
                    <button class="btn btn-success" type="button" onclick="grabaTipoUsuario()" id="btnTBr2">Update</button>
                  </div>
                </div>
              </section>


              <div class="row" id="seccionClientes" style="display: none">
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1">Rut</label>
                  <input class="form-control" id="modDetRutCli" type="text">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1">Rut Internacional</label>
                  <input class="form-control" id="modDetRutInterCli" type="text">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3"></div>
                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1">Comercial MIH</label>
                  <input class="form-control" id="modDetComercialCli" type="text">
                </div>
                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1">Razon Social</label>
                  <input class="form-control" id="modDetRazonCli" type="text">
                </div>
                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1">Nombres</label>
                  <input class="form-control" id="modDetNombresCli" type="text">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1">ID</label>
                  <input class="form-control" id="modDetIdCli" type="text">
                </div>
                <div class="col-xl-3 col-sm-3 form-group mb-3">
                  <label class="small mb-1">Broker</label>
                  <input class="form-control" id="modDetBrokerCli" type="text">
                </div>
                <br>
                <hr><br>
                <button class="btn btn-primary" type="button" onclick="grabaTipoUsuario()" id="btnTBr3">Grabar Detalle Usuario</button>
              </div>

              <div class="row" id="seccionConsignatarios" style="display: none">
                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1">nombre recibidor</label>
                  <input class="form-control" id="modDetNombreConsig" type="text">
                </div>
                <div class="col-xl-6 col-sm-6 form-group mb-3">
                  <label class="small mb-1">Pais Destino</label>
                  <select class="form-select" id="modDetPaisConsig">
                    <option value="0">Seleccione</option>
                    <option value="1">Chile</option>
                    <option value="2">Peru</option>
                    <option value="3">Ecuador</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="small mb-1">Direccion</label>
                  <input class="form-control" id="modDetDireccionConsig" type="text">
                </div>

                <button class="btn btn-primary" type="button" onclick="grabaTipoUsuario()" id="btnTBr4">Grabar Detalle Usuario</button>
              </div>


            </div>

            <!-- Roles -->
            <div class="col-12" id="nav3" style="display: none">
              <div class="card mb-4">
                <div class="card-body">
                  <div class="col-xl-3 col-sm-3 form-group mb-3">
                    <label class="small mb-1" for="verNombreRol">Role</label>

                    <input type="text" class="form-control input-lg" id="verNombreRol" name="verNombreRol" placeholder="" disabled>
                  </div>
                  <div class="row" id="detUsrRolMod"></div>
                </div>
              </div>
            </div>

            <!-- Security -->
            <div class="col-12" id="nav4" style="display: none">
              <div class="row">
                <div class="col-xl-8">
                  <div class="card mb-4">
                    <div class="card-header">Change Password</div>
                    <form>
                      <div class="card-body">
                        <!-- Form Group (current password)-->

                        <div class="row">

                          <div class="col-xl-6 col-sm-6 form-group mb-3">
                            <label class="small mb-1" for="nuevoNombre">Contraseña</label>
                            <input class="form-control" id="modPass1" type="password" placeholder="Ingrese Contraseña">
                          </div>
                          <div class="col-xl-6 col-sm-6 form-group mb-3">
                            <label class="small mb-1" for="nuevoNombre">Confirmar Contraseña</label>
                            <input class="form-control" id="modPass2" type="password" placeholder="Repita Contraseña">
                          </div>

                        </div>

                      </div>
                      <div class="card-footer d-flex justify-content-end">
                        <button class="btn btn-success" type="button" onclick="grabarNuevoPassUsuario()">Change Password</button>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="col-xl-4">
                  <div class="card mb-4">
                    <div class="card-header">Status User</div>
                    <div class="card-body">
                      <div class="form-group mb-3">
                        <label class="small mb-1">Status</label>
                        <div class="d-flex flex-row">
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" checked>
                            <label class="form-check-label" for="inlineRadio1">Active</label>
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                            <label class="form-check-label" for="inlineRadio2">Inactive
                            </label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">

            <button class="btn btn-success" type="button">Update</button>
          </div>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
      </main>
