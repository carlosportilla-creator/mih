<?php
session_start();
require 'includes/detacceso.php';
require 'includes/header.php';

// echo "sess ".  $_SESSION["rapi"] . "<br>";
// echo "sess ".  $_SESSION["token"] . "<br>";

?>
<div id="inicioRegiones">
  <main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
      <div class="container-xxl px-4">
        <div class="page-header-content pt-4">
          <div class="row align-items-center justify-content-between">
            <div class="col-xl-8 mt-4">
              <h1 class="page-header-title">
                <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Carga
              </h1>
              <div class="page-header-subtitle">
                <div class="small">
                  <span class="fw-500 text-white"> <?php echo date("l", time()); ?></span> <?php echo date("j F Y", time()); ?>
                </div>
              </div>
            </div>
            <div class="col-xl-4 mt-4 text-end">

            </div>
          </div>
        </div>
      </div>
    </header>
    <div class="container-xxl px-4 mt-n10">
      <div class="card mb-4">
        <div class="card-body">
          <div class="row">
            <br>
            <div class="col-md-12">
              <div class="input-group-prepend">
                <span class="input-group-text"><strong>FRU</strong></span>
              </div>
            </div>
            <br>
            <hr>
            <div class="col-md-110">
            <input type="file" id="myFile"><hr>
              <!--form enctype="multipart/form-data" action="upload.php" method="POST">
                <input type="hidden" name="MAX_FILE_SIZE" value="512000" />
                <p> Subir archivo: <input name="subir_archivo" type="file" /> <input type="submit" value="Enviar Archivo" /></p>
                <p> </p>

                 <input type="hidden" id="idtoken" name="idtoken" value="<?php echo $_SESSION["token"]; ?>">
                 <input type="hidden" id="idtoken" name="rapi" value="<?php echo $_SESSION["rapi"]; ?>">

              </form-->

            </div>
          </div>
          <div class="row">
            <br>
            <div class="col-md-12">
              <div class="input-group-prepend">
                <span class="input-group-text"><strong>FRU</strong></span>
              </div>
            </div>
            <br>
            <hr>
            <div class="col-md-110">

              <!--form enctype="multipart/form-data" action="upload.php" method="POST">
                <input type="hidden" name="MAX_FILE_SIZE" value="512000" />
                <p> Subir archivo: <input name="subir_archivo" type="file" /> <input type="submit" value="Enviar Archivo" /></p>
                <p> </p>
              </form-->

            </div>
          </div>
        </div>
      </div>


  </main>
</div>
<input type="hidden" id="modId">
