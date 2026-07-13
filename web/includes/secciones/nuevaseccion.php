<main>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title">
                             <div class="page-header-icon"> <i data-feather="users"></i></div>
                             Account Settings - Secciones  - <div id="idDsp"></div>
                         </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                            <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="secciones">Secciones</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nueva Seccion</li>
                            </ol>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </header>
 </main>

 <div class="container-xxl px-4 mt-4">

     <hr class="mt-0 mb-4"></br></br></br></br>
     <div class="container-xxl px-2 mt-n10">

         <div class="row"  >
             <div class="col-lg-12" id="nav1">
                 <div class="card mb-4">
                     <div class="card-header">
                         Nueva Seccion
                     </div>
                     <div class="card-body">
                             <div class="row">
						         <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Codigo Seccion</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoSeccion" placeholder="Ingresar Codigo" required>
                                     </div>
                                 </div>
                                 <div class = "col-8">
                                     <div class="form-group">
                                         <label class="small mb-1">Nombre Seccion</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNombreSeccion" placeholder="Ingresar Nombre " required>
                                     </div>
                                 </div>
                                 <div class = "col-7"></div>
                                 <div class = "col-12"><br></div>


                                 <div class = "col-12"><br></div>
                                 <button class="btn btn-primary" type="button" onclick="grabarNuevaSeccion()">Grabar</button>
                             </div>
                     </div>
                     </br></hr></br>
                 </div>
             </div>
         </div>
     </div>
</div>
