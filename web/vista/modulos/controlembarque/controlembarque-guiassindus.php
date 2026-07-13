<?php
require "includes/detacceso.php";
require "includes/header.php";
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;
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
              Panel Control Guias Sin DUS
            </h1>
            <div class="page-header-subtitle">
              <div class="small">
                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
              </div>
            </div>
          </div>
          <div class="col-xl-4 mt-4 text-end">

          <?php
            $auxDspCrear = "1";
            if ($auxDspCrear == "1") : ?>
              <a class="btn btn-sm btn-light text-primary" onclick="btnEncabezadoControlembarque()">
                <i data-feather="plus" class="me-1"></i> <strong> Encabezado</strong>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </header>


  <!-- Main page content-->
  <div class="container-xxl px-4 mt-n10">
    <!-- Example DataTable for Dashboard Demo-->
    <div class="card mb-4">
      <div class="card-header">Panel Control Embarque</div>
      <div class="card-body">
        <div class="table-fluid">
                <table class="table table-bordered small" style="width: 100%" id="tablaDetalle">
                    <thead>
                      <tr>
                        <th scope="col" id="id">Id</th>
                        <th scope="col">Guia  </th>
                        <th scope="col">DUS</th>
                        <th scope="col">Tipo Carga</th>
                        <th scope="col">---</th>
                        <th scope="col" class="text-truncate" style="width: 100px;">---</th>
                        <th scope="col" class="no-sort" id="action">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>

        </div>
      </div>
           <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="controlembarque">Return Back</a>
                            <button class="btn btn-dark" type="button" onclick="grabarActBancos()">Update</button>
           </div>
    </div>

</main>



<input type="hidden" id="indice" value="<?php echo $indice; ?>" >


<script>
  window.addEventListener("load", function() {
    cargaGuiasSDControlembarque();
  });
</script>



<?php require "includes/footer.php"; ?>
