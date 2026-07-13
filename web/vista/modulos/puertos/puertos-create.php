 <?php
    require 'includes/detacceso.php';
    require 'includes/header.php';
    ?>
 <main>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title">
                             <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Puerto
                         </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                             <ol class="breadcrumb bg-transparent small m-0">
                                 <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                 <li class="breadcrumb-item"><a href='puertos'>Panel Puertos</a></li>
                                 <li class="breadcrumb-item active" aria-current="page">Crear Puerto</li>
                             </ol>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </header>
     <div class="container-xxl px-4 mt-4">
         <div class="row">
             <div class="col-lg-3">
                 <div class="px-4 px-sm-0">
                     <div class="d-flex justify-content-between">
                         <div>
                             <h3 class="h5">Crear Puerto</h3>
                             <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="col-lg-9">
                 <div class="card mb-4">
                     <div class="card-body">
                         <div class="row">
                             <div class="col-12 col-sm-12 col-md-9 col-xl-9">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1 is-required">Nombre</label>
                                     <input type="text" class="form-control" id='nombre' maxlength="20" required>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1 is-required">Codigo</label>
                                     <input type="number" class="form-control" id='codigo' required>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-12 col-sm-12 col-md-3 col-xl-3">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1 is-required">Via Transporte</label>
                                     <select class="form-select" id=""></select>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-12 col-sm-12 col-md-3 col-xl-3">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1 is-required">Pais</label>
                                     <select class="form-select" id="pais"></select>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                 </div>
                             </div>

                             <div class="col-12 col-sm-4 col-md-3 col-xl-3">
                                 <div class="form-group mb-3">
                                     <label class="small mb-1">Is Active</label>

                                     <div class="d-flex flex-row small">
                                         <div class="form-check form-check-inline">
                                             <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                             <label class="form-check-label" for="inlineRadio1">Active</label>
                                         </div>
                                         <div class="form-check form-check-inline">
                                             <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                             <label class="form-check-label" for="inlineRadio2">Inactive
                                             </label>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <footer class="card-footer d-flex justify-content-between">
                         <div class="d-flex gap-2">
                             <a class="btn btn-outline-dark" href='puertos'>Return Back</a>
                         </div>
                         <div class="d-flex gap-2">
                             <?php if (isset($auxDspCrear) && $auxDspCrear == "1"): ?>
                                 <button class="btn btn-blue" type="button" onclick="grabarNuevoPuertos()">
                                     <i data-feather="save" class="me-1"></i>Crear
                                 </button>
                             <?php else: ?>
                                 <button class="btn btn-blue" type="button" disabled title="No tienes permisos para crear">
                                     <i data-feather="save" class="me-1"></i>Crear
                                 </button>
                             <?php endif; ?>
                         </div>
                     </footer>
                 </div>
             </div>
         </div>
     </div>
 </main>
 <script>
     window.addEventListener("load", function() {
         cargaDetPuertos();
     });
 </script>
 <?php require "includes/footer.php"; ?>