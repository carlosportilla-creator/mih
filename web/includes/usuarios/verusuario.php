<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon">
                <i data-feather="users"></i>
              </div>
              Account Settings - Profile - <div id="idDsp"></div>
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="usuarios">Usuarios</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ver Usuario</li>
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
      <a class="nav-link ms-0 active" id="p1" onclick="btnNav1()">User</a>
      <a class="nav-link" id="p2" onclick="btnNav2()">Detalle</a>
      <a class="nav-link" id="p3" onclick="btnNav3()">Rol</a>
      <a class="nav-link" id="p4" onclick="btnNav4()">Cambiar Contraseña</a>
    </nav>
    <hr class="mt-0 mb-4">

    <div class="row">

      <div class="col-lg-12" id="nav1">
        <div class="card mb-4">
          <div class="card-header">Edit User</div>
          <form>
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
                  <label class="small mb-1">Rol</label>
                  <select class="form-select" name="modRol" id="modRol">
                    <?php require "includes/rolesselect.php"; ?>
                  </select>
                </div>

                <div class="col-xl-6 col-sm-6 form-group mb-3">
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

            <div class="card-footer">
              <button class="btn btn-primary" type="button" onclick="grabarModUsuario()">Save User</button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-12" id="nav2" style="display: none">
        <div class="card mb-4">
          <div class="card-header">Modificar Usuario</div>
          <div class="card-body">

            <div class="row" id="seccionAgente" style="display: none">
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Codigo Agente</label>
                <input class="form-control" id="modDetCod" type="text" placeholder="Ingrese codigo agente">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Rut</label>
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

              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Region</label>
                <input class="form-control" id="modDetRegion" type="text" placeholder="Ingrese Region">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Provincia</label>
                <input class="form-control" id="modDetProvincia" type="text" placeholder="Ingrese Provincia">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Comuna</label>
                <input class="form-control" id="modDetComuna" type="text" placeholder="Ingrese Comuna">
              </div>

              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Telefono 1</label>
                <input class="form-control" id="modDetFono1" type="text" placeholder="Ingrese Telefono 1">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Telefono 2</label>
                <input class="form-control" id="modDetFono2" type="text" placeholder="Ingrese Telefono 2">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Fax</label>
                <input class="form-control" id="modDetFax" type="text" placeholder="Ingrese Fax">
              </div>

              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Correo</label>
                <input class="form-control" id="modDetCorreo" type="text" placeholder="Ingrese Telefono 1">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Carnet Aduana</label>
                <input class="form-control" id="modDetCarnet" type="text" placeholder="Ingrese Telefono 2">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1" for="nuevoNombre">Nro Despacho Automatico</label>
                <input class="form-control" id="modDetDespacho" type="text" placeholder="Ingrese Fax">
              </div>


            </div>

            <div class="row" id="seccionEmpleados" style="display: none">

              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Rut</label>
                <input class="form-control" id="modDetRutEmp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Fecha Ingreso</label>
                <input class="form-control" id="modDetFechaIngEmp" type="date">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Fecha Nacimiento</label>
                <input class="form-control" id="modDetFechaNacEmp" type="date">
              </div>

              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Apellido Paterno</label>
                <input class="form-control" id="modDetApePatEmp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Apellido Materno</label>
                <input class="form-control" id="modDetApeMatEmp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Nombres</label>
                <input class="form-control" id="modDetNombresEmp" type="text">
              </div>
              <div class="col-6">
                <label class="small mb-1">Direccion</label>
                <input class="form-control" id="modDetDireccionEmp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Region</label>

                <select class="form-select" id="modDetRegionEmp">
                  <option value="0">Seleccione</option>
                  <option value="1">Tarapacá</option>
                  <option value="2">Antofagasta</option>
                  <option value="3">Coquimbo</option>
                </select>
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Provincia</label>

                <select class="form-select" id="modDetProvinciaEmp">
                  <option value="0">Seleccione</option>
                  <option value="1">Arica</option>
                  <option value="2">Parinacota</option>

                </select>
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Comuna</label>

                <select class="form-select" id="modDetComunaEmp">
                  <option value="0">Seleccione</option>
                  <option value="1">Arica</option>


                </select>
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Telefono 1</label>
                <input class="form-control" id="modDetFono1Emp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Telefono 2</label>
                <input class="form-control" id="modDetFono2Emp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Area</label>

                <select class="form-select" id="modDetAreaEmp">
                  <option value="0">Seleccione</option>
                  <option value="1">Area 1</option>
                  <option value="2">Area 2</option>
                  <option value="3">Area 3</option>
                </select>
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Cargo</label>

                <select class="form-select" id="modDetCargoEmp">
                  <option value="0">Seleccione</option>
                  <option value="1">Cargo 1</option>
                  <option value="2">Cargo 2</option>
                  <option value="3">Cargo 3</option>
                </select>
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Correo</label>
                <input class="form-control" id="modDetCorreoEmp" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Seccion</label>

                <select class="form-select" id="modDetSeccionEmp">
                  <option value="0">Seleccione</option>
                  <option value="1">Seccion 1</option>
                  <option value="2">Seccion 2</option>
                  <option value="3">Seccion 3</option>
                </select>
              </div>
              <br>
              <hr><br>
              <button class="btn btn-primary" type="button" onclick="grabaTipoUsuario()">Grabar Detalle Usuario</button>
            </div>

            <div class="row" id="seccionClientes" style="display: none">
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Rut</label>
                <input class="form-control" id="modDetRutCli" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <label class="small mb-1">Rut Internacional</label>
                <input class="form-control" id="modDetRutInterCli" type="text">
              </div>
              <div class="col-xl-3 col-sm-4 form-group mb-3"></div>
              <div class="col-6">
                <label class="small mb-1">Comercial MIH</label>
                <input class="form-control" id="modDetComercialCli" type="text">
              </div>
              <div class="col-6">
                <label class="small mb-1">Razon Social</label>
                <input class="form-control" id="modDetRazonCli" type="text">
              </div>
              <div class="col-6">
                <label class="small mb-1">Nombres</label>
                <input class="form-control" id="modDetNombresCli" type="text">
              </div>
              <div class="col-3">
                <label class="small mb-1">ID</label>
                <input class="form-control" id="modDetIdCli" type="text">
              </div>
              <div class="col-3">
                <label class="small mb-1">Broker</label>
                <input class="form-control" id="modDetBrokerCli" type="text">
              </div>
              <br>
              <hr><br>
              <button class="btn btn-primary" type="button" onclick="grabaTipoUsuario()">Grabar Detalle Usuario</button>
            </div>

            <div class="row" id="seccionConsignatarios" style="display: none">
              <div class="col-6">
                <label class="small mb-1">nombre recibidor</label>
                <input class="form-control" id="modDetNombreConsig" type="text">
              </div>
              <div class="col-6">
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
              <br>
              <hr><br>
              <button class="btn btn-primary" type="button" onclick="grabaTipoUsuario()">Grabar Detalle Usuario</button>
            </div>

          </div>
          <div class="card-footer">
            <button class="btn btn-primary" type="button" onclick="grabaTipoUsuario()">Grabar Detalle Usuario</button>
          </div>
        </div>
      </div>

      <div class="col-lg-12" id="nav3" style="display: none">
        <div class="card mb-4">
          <div class="card-header">Detalle Rol</div>
          <div class="card-body">
          <div class="col-xl-3 col-sm-4 form-group mb-3">
              <label class="small mb-1" for="verNombreRol">Nombre</label>

              <input type="text" class="form-control input-lg" id="verNombreRol" name="verNombreRol" placeholder="" disabled>
            </div>
            <div class="row" id="detUsrRolMod"></div>
          </div>
        </div>
      </div>

      <div class="col-lg-12" id="nav4" style="display: none">
        <div class="card mb-4">
          <div class="card-header">Modificar pass</div>
          <div class="card-body">
            <form>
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
              <br>
              <hr><br>

            </form>
          </div>
        </div>
      </div>

    </div>

  </div>

</main>
