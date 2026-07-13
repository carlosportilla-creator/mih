<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<div id="inicioRoles">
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
                Manage Roles
              </h1>
              <div class="page-header-subtitle">
                <div class="small">
                  <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                </div>
              </div>
            </div>
            <div class="col-xl-4 mt-4 text-end">

              <?php
              if ($auxDspCrear == "1") {
                echo ' <a class="btn btn-sm btn-light text-primary" onclick="btnNuevoRol()">
                        <i data-feather="plus" class="me-1"></i>New Role
                      </a>';
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">

      <!-- Example DataTable for Dashboard Demo-->
      <div class="card mb-4">
        <div class="card-header">Roles Activos</div>
        <div class="card-body">
          <div class="table-fluid">
            <table class="table table-bordered small tableCustom" style="width: 100%" id="">
              <thead>
                <tr>
                  <th scope="col" id="id">Id</th>
                  <th scope="col">Name....</th>
                  <th scope="col" id="created_at">Created At</th>
                  <th scope="col" id="updated_at">Updated At</th>
                  <th scope="col" class="no-sort" id="action">Actions</th>
                </tr>
              </thead>

              <tbody>

                <?php
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => $_SESSION["rapi"] . '/roles',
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
                    $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliRol(' . $value["id"] . ')">
                                        <i data-feather="trash-2"></i>
                                        </button>';
                  } else {
                    $detDepBorrar = '';
                  }

                  if ($auxDspLeer == "1") {
                    $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerRol(' . $value["id"] . ')">
                            <i data-feather="clipboard"></i>
                            </button>';
                  } else {
                    $detDepLeer = '';
                  }


                  if ($auxDspActualizar == "1") {
                    $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActRol(' . $value["id"] . ')">
                        <i data-feather="edit"></i>
                        </button>';
                    $detDepLeer = "";
                  } else {
                    $detDepActualizar = '-';
                  }

                  echo '<tr class="text-truncate">';
                  echo '<td>' . $value["id"] . '</td>';
                  echo '<td>' . $value["nombre"] . '</td>';
                  echo '<td>' . $value["fecha"] . '</td>';
                  echo '<td>' . $value["fechamodificacion"] . '</td>';
                  echo '<td>' . $detDepLeer . $detDepActualizar . $detDepBorrar . '</td>';
                  echo '</tr>';
                }
                ?>

              </tbody>
            </table>


          </div>


        </div>
      </div>
    </div>
  </main>
</div>

<div id="nuevoRolBloque" style="display: none">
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
                Create Role
              </h1>
            </div>
            <div class="col-12 col-xl-auto mb-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent small m-0">
                  <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="roles">Manege Roles</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Create Role</li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </header>
  </main>

  <div class="container-xxl px-4 mt-4">

    <div class="row">
      <div class="col-lg-3">
        <div class="px-4 px-sm-0">
          <div class="d-flex justify-content-between">
            <div>
              <h3 class="h5">Create Role</h3>
              <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-9">
        <!-- Change password card-->
        <form>
          <div class="card mb-4">
            <div class="card-body">
              <!-- Form Group (current password)-->
              <div class="mb-3">
                <label class="small mb-1" for="nuevoNombreRol">Name</label>
                <input class="form-control" id="nuevoNombreRol" type="text" placeholder="Ingrese Role">
                <div class="invalid-feedback">Error en este Campo</div>
              </div>
              <input type="hidden" id="cantidadPaginas">
              <div class="row" id="detPaginas">

              </div>

            </div>
            <div class="card-footer d-flex justify-content-end">
              <button class="btn btn-dark" type="button" onclick="grabarNuevoRol()">Create Role</button>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<div id="modRolBloque" style="display: none">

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
                Edit Role: <?= $value["id"]; ?>
              </h1>
            </div>
            <div class="col-12 col-xl-auto mb-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent small m-0">
                  <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="roles">Manage Roles</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Role <?= $value["id"]; ?></li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </header>
  </main>

  <div class="container-xxl px-4 mt-4">

    <div class="row">
      <div class="col-lg-3">
        <div class="px-4 px-sm-0">
          <div class="d-flex justify-content-between">
            <div>
              <h3 class="h5">Edit Role: <?= $value["nombre"]; ?></h3>
              <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-9">
        <!-- Change password card-->
        <div class="card mb-4">
          <form>
            <input type="hidden" id="modRolId">
            <div class="card-body">
              <!-- Form Group (current password)-->
              <div class="mb-3">
                <label class="small mb-1" for="nuevoNombreRol">Name</label>

                <input type="text" class="form-control input-lg" id="modNombreRol" name="modNombreRol" placeholder="" required>
                <div class="invalid-feedback">Error en este Campo</div>
              </div>
              <input type="hidden" id="cantidadPaginas">
              <div class="row" id="detPaginasMod">
              </div>

            </div>
            <div class="card-footer d-flex justify-content-end">
              <button class="btn btn-success" type="button" onclick="grabarActRol()">Update Role</button>
            </div>
          </form>
        </div>
      </div>
    </div>


  </div>

</div>

<div id="verRolBloque" style="display: none">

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
                Account Settings - Profile
              </h1>
            </div>
            <div class="col-12 col-xl-auto mb-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent small m-0">
                  <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="roles">Roles</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Editar Role</li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </header>
  </main>

  <div class="container-xxl px-4 mt-4">
    <!-- Change password card-->
    <div class="card mb-4">
      <div class="card-header">Ver Rol</div>
      <div class="card-body">
        <input type="hidden" id="modRolId">
        <form>
          <!-- Form Group (current password)-->
          <div class="mb-3">
            <label class="small mb-1" for="verNombreRol">Nombre</label>

            <input type="text" class="form-control input-lg" id="verNombreRol" name="verNombreRol" placeholder="" disabled>
          </div>

          <div class="row" id="detPaginasVer">

          </div>
          <br>
          <hr><br>

        </form>
      </div>
    </div>
  </div>

</div>



<?php require "includes/footer.php"; ?>