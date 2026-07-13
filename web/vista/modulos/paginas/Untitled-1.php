<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<div id="inicioPaginas">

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
                Panel Permissions
              </h1>
              <div class="page-header-subtitle">
                <div class="small">
                  <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                </div>
              </div>
            </div>
            <div class="col-xl-4 mt-4 text-end">
              <a class="btn btn-sm btn-info" href="#" target="_blank">
                <i data-feather="link" class="me-1"></i>Anexo 51
              </a>
              <?php
              if ($auxDspCrear == "1") {
                echo ' <a class="btn btn-sm btn-light text-primary" onclick="btnNuevaPagina()">
                        <i data-feather="plus" class="me-1"></i>Nueva Pagina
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
        <div class="card-header">Paginas</div>
        <div class="card-body">
          <div class="table-fluid">
            <table class="table table-bordered small tableCustom" style="width: 100%" id="">
              <thead>
                <tr>
                  <th scope="col" id="id">Id</th>
                  <th scope="col">Nombre</th>
                  <th scope="col" style="width: 100px;">Menu</th>
                  <!--    <th scope="col" style="width: 100px;">Created At</th> -->
                  <th scope="col" style="width: 100px;">Updated At</th>
                  <th scope="col" class="no-sort" id="action" style="width: 70px;">Actions</th>
                </tr>
              </thead>

              <tbody>
                <?php
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => $_SESSION["rapi"] . '/paginas',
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
                  if ($value["id"] > 1) {
                    if ($auxDspBorrar == "1") {
                      $detDepBorrar = ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliPagina(' . $value["id"] . ')">
                          <i data-feather="trash-2"></i>
                        </button>';
                    } else {
                      $detDepBorrar = '';
                    }

                    if ($auxDspLeer == "1") {
                      $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerPagina(' . $value["id"] . ')">
                              <i data-feather="eye"></i>
                              </button>';
                    } else {
                      $detDepLeer = '';
                    }

                    if ($auxDspActualizar == "1") {
                      $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActPagina(' . $value["id"] . ')">
                            <i data-feather="edit"></i>
                            </button>';
                    } else {
                      $detDepActualizar = '-';
                    }

                    echo '<tr class="text-truncate">';
                    echo '<td>' . $value["id"] . '</td>';
                    echo '<td>' . $value["nombre"] . '</td>';
                    echo '<td>' . $value["nombremenu"] . '</td>';
                    // echo '<td>' . $value["fecha"] . '</td>';
                    echo '<td>' . $value["fechamodificacion"] . '</td>';
                    echo '<td>' . $detDepLeer . $detDepActualizar . $detDepBorrar . '</td>';
                    echo '</tr>';
                  }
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

<input type="hidden" id="modId">

<div id="nuevaPaginaBloque" style="display: none">
  <?php include "includes/nuevapagina.php"; ?>
</div>

<div id="modificarPaginaBloque" style="display: none">
  <?php include "includes/modificarpagina.php"; ?>
</div>

<div id="verPaginaBloque" style="display: none">
  <?php include "includes/verpagina.php"; ?>
</div>

<?php require "includes/footer.php"; ?>