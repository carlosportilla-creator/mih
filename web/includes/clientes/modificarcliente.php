<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"> <i data-feather="globe"></i></div>
              Edit Region: <span id="idDsp"></span>
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="clientes">Panel Customers</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Customer</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container-xxl px-4 mt-4">

    <nav class="nav nav-borders">
      <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelCliente('1')">Detalles</a>
      <a class="nav-link" id="p2" onclick="toggleNavPanelCliente('2')"> Avisos</a>
      <a class="nav-link" id="p3" onclick="toggleNavPanelCliente('3')">Acuerdo Comercial</a>
      <a class="nav-link" id="p4" onclick="toggleNavPanelCliente('4')">Comercial Asociado</a>
      <a class="nav-link" id="p5" onclick="toggleNavPanelCliente('5')">Agentes * Puertos</a>
      <a class="nav-link" id="p6" onclick="toggleNavPanelCliente('6')">Nav 6</a>
    </nav>

    <hr class="mt-0 mb-4">

    <div id="nav1" style="display: block;">
      <div class="card mb-4">
        <div class="card-body">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-6">
              <div class="form-group mb-3">
                <label class="small mb-1" for="modRazon">Razon Social:</label>
                <input type="text" class="form-control" id="modRazon">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="modRut">RUT:</label>
                <input type="text" class="form-control" id="modRut">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Short Name:</label>
                <input type="text" class="form-control" id="" name="">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Giro:</label>
                <input type="text" class="form-control" id="" name="">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Email:</label>
                <input type="email" class="form-control" id="" name="">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Telefono:</label>
                <input type="tel" class="form-control" id="" name="">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>
          </div>

          <div class="row" id="locations">

            <div class="col-12 col-md-4 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Pais:</label>
                <select class="form-select " id="" disabled>
                  <option value="0">Chile</option>
                </select>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="region">Region:</label>
                <select class="form-select" id="region">
                  <?php
                  require "includes/regiones/regionesselect.php";
                  ?>
                </select>

                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="provincia">Provincia:</label>
                <select class="form-select" id="provincia">
                  <?php
                  require "includes/provincias/provinciasselect.php";
                  ?>
                </select>

                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="comuna">Comuna:</label>
                <input type="text" class="form-control" id="comuna" value="<?php echo  $el_arreglo['detalle'][0]['comuna']; ?>">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group mb-3">
                <label class="small mb-1">Direccion:</label>
                <input type="text" class="form-control" id="direccion" value="<?php echo  $el_arreglo['detalle'][0]['direccion']; ?>">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1">Created At</label>
                <input type="text" id="fecha" class="form-control" disabled>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1">Updated At</label>
                <input type="text" id="fechamod" class="form-control" disabled>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
              <div class="form-group mb-3">
                <label class="small mb-1">Is Active</label>
                <div class="d-flex flex-row">
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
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

          </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a class="btn btn-outline-dark" href="">Return Back</a>
          <button class="btn btn-success" type="button" onclick="grabarActCliente()">Clientes Update</button>
        </div>
      </div>
    </div>

    <div id="nav2" style="display: none;">
      <!-- Formulario de Ingreso usuarios -->
      <div class="card mb-4">
        <div class="card-body">
          <div class="row gx-3 d-flex align-items-end">
            <div class="col-12 col-md-4 col-lg-4">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Nombre Usuario:</label>
                <input type="text" class="form-control" id="" name="">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Email:</label>
                <input class="form-control" type="email" name="" id="">
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>


            <div class="col-12 col-md-4 col-lg-2">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Tipo de Aviso:</label>
                <select class="form-select" name="" id="">
                  <option value="">Seleccione</option>
                  <option value="">Aviso 1</option>
                  <option value="">Aviso 2</option>
                  <option value="">Aviso 3</option>
                </select>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
              <div class="form-group mb-3">
                <button class="btn btn-success" type="button">Agregar Usuario</button>
              </div>
            </div>

          </div>
        </div>

      </div>

      <!-- Tabla de Usuario para emitir Avisos -->
      <div class="card mb-4">
        <div class="card-header">Table Avisos</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered small tableCustom" style="width: 100%" id="table_id_2">
              <thead>
                <tr>
                  <th>Nombre Usuario</th>
                  <th>Email</th>
                  <th>Tipo de Aviso</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Felipe Lopez</td>
                  <td><a href="mailto:email@misitio.com">email@misitio.com</a></td>
                  <td>Aviso 1</td>
                  <td>Delete</td>
                </tr>
              </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>

    <div id="nav3" style="display: none;">
      <div class="card mb-4">
        <div class="card-body">
          <div class="row">
            Acuerdo Comercial
          </div>
        </div>

      </div>
    </div>

    <div id="nav4" style="display: none;">
      <!-- Formulario de Ingreso usuarios -->
      <div class="card mb-4">
        <div class="card-body">
          <div class="row gx-3 d-flex align-items-end">

            <div class="col-12 col-md-6 col-lg-6">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Nombre del Comercial:</label>
                <select class="form-select" name="" id="">
                  <option value="">Seleccione</option>
                  <option value="">Comercial 1</option>
                  <option value="">Comercial 2</option>
                  <option value="">Comercial 3</option>
                </select>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
              <div class="form-group mb-3">
                <button class="btn btn-success" type="button">Agregar Comercial</button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Tabla de Usuario para emitir Avisos -->
      <div class="card mb-4">
        <div class="card-header">Table Comerciales Asociados</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered small tableCustom" style="width: 100%" id="table_id_3">
              <thead>
                <tr>
                  <th>Nombre Usuario</th>
                  <th>Email</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Felipe Lopez</td>
                  <td><a href="mailto:email@misitio.com">email@misitio.com</a></td>
                  <td>Delete</td>
                </tr>
              </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>

    <div id="nav5" style="display: none;">
      <div class="card mb-4">
        <div class="card-body">
          <div class="row gx-3 d-flex align-items-end">

            <div class="col-12 col-md-6 col-lg-4">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Agentes:</label>
                <select class="form-select" name="" id="">
                  <option value="">Seleccione</option>
                  <option value="">Agente 1</option>
                  <option value="">Agente 2</option>
                  <option value="">Agente 3</option>
                </select>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <div class="form-group mb-3">
                <label class="small mb-1" for="">Puertos de Embarque:</label>
                <select class="form-select" name="" id="">
                  <option value="">Seleccione</option>
                  <option value="">Puerto 1</option>
                  <option value="">Puerto 2</option>
                  <option value="">Puerto 3</option>
                </select>
                <small class="invalid-feedback">Error en este Campo</small>
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <div class="form-group mb-3">
                <button class="btn btn-success" type="button">Agregar</button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="card mb-4">
        <div class="card-header">Table Comerciales Asociados</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered small tableCustom" style="width: 100%" id="table_id_3">
              <thead>
                <tr>
                  <th>Agente</th>
                  <th>Puerto</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Felipe Lopez</td>
                  <td>Valparaíso</td>
                  <td>Delete</td>
                </tr>
              </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>

    <div id="nav6" style="display: none;">
      <div class="card mb-4">
        <div class="card-body">
          <div class="row">
            Nav 6
          </div>
        </div>
      </div>
    </div>

  </div>

</main>