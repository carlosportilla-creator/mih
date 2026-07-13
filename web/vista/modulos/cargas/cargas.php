<?php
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
                <i data-feather="briefcase"></i>
              </div>
              Panel Cargas FTP
            </h1>
            <div class="page-header-subtitle">
              <div class="small">
                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
              </div>
            </div>
          </div>
          <div class="col-xl-4 mt-4 text-end">
            <div class="row gx-2 justify-content-end mb-2">
              <div class="col-auto">
                <input type="date" class="form-control form-control-sm" id="fechaInicio" placeholder="Fecha Inicio">
              </div>
              <div class="col-auto text-white mt-1">al</div>
              <div class="col-auto">
                <input type="date" class="form-control form-control-sm" id="fechaFin" placeholder="Fecha Fin">
              </div>
              <div class="col-auto">
                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="carga()">
                  <i data-feather="refresh-cw"></i>
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </header>
  <div class="container-xxl px-4 mt-n10">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between">
        <div>Panel Cargos</div>
        <div>
          <button type="button" class="btn btn-sm btn-blue" onclick="btncargamanualddc()" id="btnproceso"><i data-feather="plus" class="me-1"></i>Carga DDC</button>
          <button type="button" class="btn btn-sm btn-blue" onclick="btncargamanualfrusan()" id="btnfrusan"><i data-feather="plus" class="me-1"></i>Carga Frusan</button>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalle">
            <thead>
              <tr>
                <th scope="col" style="width: 20px;">Id</th>
                <th scope="col">CLIENTE</th>
                <th scope="col" style="width: 100px;">NAVE</th>
                <th scope="col" style="width: 100px;">PUERTO</th>
                <th scope="col" style="width: 50px;">DUS</th>
                <th scope="col" style="width: 50px;">GUIA</th>
                <th scope="col" style="width: 50px;">Status</th>
                <th scope="col" class="text-truncate" style="width: 50px;">Created At</th>
                <th scope="col" class="no-sort" style="width: 20px;">Actions</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
</main>

<input type="hidden" id="rol" value="<?php echo $_SESSION["rol"]; ?>">

<script>
  window.addEventListener("load", function() {
    carga();
  });
</script>
<?php require "includes/footer.php"; ?>