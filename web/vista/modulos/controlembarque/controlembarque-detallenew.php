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

  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon">
                <i data-feather="globe"></i>
              </div>Crear Detalle Pallet
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Crear Detalle Pallet</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main page content-->
  <div class="container-xxl px-4 mt-4">
    <!-- Example DataTable for Dashboard Demo-->
    <div class="card mb-4">
      <div class="card-header">Detalle Pallet</div>
      <div class="card-body">

        <div class="row gx-3">
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Numero Guia</label>
              <input type="text" class="form-control" id='numerodeguia' disabled>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>

          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Numero Pallet</label>
              <input type="text" class="form-control" id='numerodepallet' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Secuencia Pallet</label>
              <input type="text" class="form-control" id='secuenciapallet' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Codigode Especie</label>
              <input type="text" class="form-control" id='codigodeespecie' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Especie</label>
              <input type="text" class="form-control" id='nombreespecie' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Codigo Variedad</label>
              <input type="text" class="form-control" id='codigovariedad' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Nombre Variedad</label>
              <input type="text" class="form-control" id='nombrevariedad' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Codigo Base Pallet</label>
              <input type="text" class="form-control" id='codigobasepallet' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">descripcionbasepallet</label>
              <input type="text" class="form-control" id='descripcionbasepallet' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Productor</label>
              <input type="text" class="form-control" id='productor' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Etiquetas</label>
              <input type="text" class="form-control" id='etiquetas' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Unidades</label>
              <input type="number" class="form-control" id='unidades' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Calibre</label>
              <input type="text" class="form-control" id='calibre' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Categoria</label>
              <input type="text" class="form-control" id='categoria' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Kilosnetos Caja</label>
              <input type="number" class="form-control" id='kilosnetoscaja' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Kilos Brutos Caja</label>
              <input type="number" class="form-control" id='kilosbrutoscaja' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Fecha Embalaje</label>
              <input type="date" class="form-control" id='fechaembalaje' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Contenedor</label>
              <input type="text" class="form-control" id='contenedor' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Sello CIA</label>
              <input type="text" class="form-control" id='sellocia' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-xl-3">
            <div class="form-group mb-3">
              <label class="small mb-1">Termografo</label>
              <input type="text" class="form-control" id='termografo' placeholder="Ingresar" required>
              <small class="invalid-feedback">Error en este Campo</small>
            </div>
          </div>

        </div>

      </div>
      <div class="card-footer d-flex justify-content-between">
        <div id="btnact"></div>
        <button class="btn btn-dark" type="button" onclick="grabarDetalle()">Crear Detalle</button>
      </div>
    </div>
</main>



<input type="hidden" id="indice" value="<?php echo $indice; ?>">


<script>
  window.addEventListener("load", function() {
    cargaControlembarqueDetalleNEW();
  });
</script>



<?php require "includes/footer.php"; ?>
