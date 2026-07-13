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
              Panel Control UPDATE Embarque Detalle
            </h1>
            <div class="page-header-subtitle">
              <div class="small">
                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
              </div>
            </div>
          </div>
          <div class="col-xl-4 mt-4 text-end">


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

      <div class="row">
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">numerodeguia</label>
                                        <input type="text" class="form-control" id='numerodeguia' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">numerodepallet</label>
                                        <input type="text" class="form-control" id='numerodepallet' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">secuenciapallet</label>
                                        <input type="text" class="form-control" id='secuenciapallet' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">codigodeespecie</label>
                                        <input type="text" class="form-control" id='codigodeespecie' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">nombreespecie</label>
                                        <input type="text" class="form-control" id='nombreespecie' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">codigovariedad</label>
                                        <input type="text" class="form-control" id='codigovariedad' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">nombrevariedad</label>
                                        <input type="text" class="form-control" id='nombrevariedad' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">codigobasepallet</label>
                                        <input type="text" class="form-control" id='codigobasepallet' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">descripcionbasepallet</label>
                                        <input type="text" class="form-control" id='descripcionbasepallet' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">productor</label>
                                        <input type="text" class="form-control" id='productor' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">etiquetas</label>
                                        <input type="text" class="form-control" id='etiquetas' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">unidades</label>
                                        <input type="text" class="form-control" id='unidades' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">calibre</label>
                                        <input type="text" class="form-control" id='calibre' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">categoria</label>
                                        <input type="text" class="form-control" id='categoria' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">kilosnetoscaja</label>
                                        <input type="text" class="form-control" id='kilosnetoscaja' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">kilosbrutoscaja</label>
                                        <input type="text" class="form-control" id='kilosbrutoscaja' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">fechaembalaje</label>
                                        <input type="text" class="form-control" id='fechaembalaje' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">contenedor</label>
                                        <input type="text" class="form-control" id='contenedor' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">sellocia</label>
                                        <input type="text" class="form-control" id='sellocia' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">termografo</label>
                                        <input type="text" class="form-control" id='termografo' placeholder="Ingresar" required>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                            </div>

      </div>
      <div class="card-footer d-flex justify-content-between">
                            <!--a id="btnact" class="btn btn-outline-dark" href='<?php  echo "controlembarque-detalle-".$indice; ?>'>Return Back</a-->
                            <div id="btnact"></div>
                            <button class="btn btn-dark" type="button" onclick="grabarActControlembarqueDetalle()">Actualizar</button>
                        </div>
      <div class="card-body">
        <div class="table-fluid">

        </div>
      </div>
    </div>
</main>



<input type="hidden" id="indice" value="<?php echo $indice; ?>" >


<script>
  window.addEventListener("load", function() {
    cargaControlembarqueDetalleUPD();
  });
</script>



<?php require "includes/footer.php"; ?>
