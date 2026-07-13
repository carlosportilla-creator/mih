<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>

<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
  <div class="container-xxl px-4">
    <div class="page-header-content">
      <div class="row align-items-center justify-content-between pt-3">
        <div class="col-auto mb-3">
          <h1 class="page-header-title">
            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Rol <span id="idDsp"></span>
          </h1>
        </div>
        <div class="col-12 col-xl-auto mb-3">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent small m-0">
              <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="roles">Panel Roles</a></li>
              <li class="breadcrumb-item active" aria-current="page">Crear Rol</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
</header>

<main>

  <div class="container-xxl px-4 mt-4">
    <div class="row">
      <div class="col-lg-4">
        <div class="px-4 px-sm-0">
          <div class="d-flex justify-content-between">
            <div>
              <h3 class="h5">Crear Rol: <span id="idDsp"></span></h3>
              <p class="mt-1 text-muted">Definir nombre y estado inicial del rol.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-12 col-md-12 col-lg-6">
                <div class="form-group mb-3">
                  <label class="small mb-1 fw-bold text-uppercase is-required" for="nombre">Nombre</label>
                  <input type="text" class="form-control" id="nombre" placeholder="Ingresar " required>
                  <small class="invalid-feedback">Error en este Campo</small>
                </div>
              </div>

              <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group mb-3">
                  <label class="small mb-1 fw-bold text-uppercase">Estado</label>
                  <div class="d-flex flex-row">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" checked>
                      <label class="form-check-label" for="inlineRadio1">Activo</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                      <label class="form-check-label" for="inlineRadio2">Inactivo</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a class="btn btn-outline-dark" href="roles">Volver</a>
            <button class="btn btn-dark" type="button" onclick="grabarNewRoles()">Crear Rol</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require "includes/footer.php"; ?>