<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
<main role="main">
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Flete y Seguro
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="fleteyseguro">Panel Fletes y Seguros</a></li>
                <li class="breadcrumb-item active" aria-current="page">Crear Flete y Seguro</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container-xxl px-4 mt-4">
    <div class="row">
      <div class="col-lg-4">
        <div class="px-4 px-sm-0">
          <div class="d-flex justify-content-between">
            <div>
              <h3 class="h5">Nuevo Flete y Seguro</h3>
              <p class="mt-1 text-muted">Asegúrese de que el código coincida con el Anexo 51 de Aduana.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-12 col-md-9 col-lg-9">
                <div class="form-group mb-3">
                  <label class="small mb-1">Nombre:</label>
                  <input type="text" class="form-control" id="tipo">
                  <small class="invalid-feedback">Error en este Campo</small>
                </div>
              </div>
              <div class="col-12 col-md-3 col-lg-3">
                <div class="form-group mb-3">
                  <label class="small mb-1">Codigo Aduana:</label>
                  <input type="text" class="form-control" id="codigo">
                  <small class="invalid-feedback">Error en este Campo</small>
                </div>
              </div>
              <div class="col-12 col-md-4 col-lg-4">
                <div class="form-group mb-3">
                  <div class="form-check form-switch mt-4">
                    <input class="form-check-input" type="checkbox" id="estado" checked>
                    <label class="form-check-label" for="estado">Registro Activo</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a class="btn btn-outline-dark" href="fleteyseguro">Regresar</a>
            <button class="btn btn-success" type="button" onclick="grabarNuevoFleteyseguro()">Crear</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php require "includes/footer.php"; ?>
