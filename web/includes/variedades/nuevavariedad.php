<main>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title">
                             <div class="page-header-icon"> <i data-feather="users"></i></div>
                             Account Settings - Variedades  - <div id="idDsp"></div>
                         </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                            <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="variedades">Variedades</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nueva Variedad</li>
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
                         Nueva Region
                     </div>
                     <div class="card-body">
                             <div class="row">
                             <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Especie</label>
                                         <select id="nuevaEspecie" class="form-control input-lg" >
                                         <?php
                                             require "includes/especiesselect.php";
                                            ?>

                                          </select>
                                     </div>
                                 </div>
						         <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Descripcion</label>
                                         <input type="text" class="form-control input-lg" id="nuevaDescripcion" placeholder="Ingresar Codigo de Region" required>
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Numero PLU</label>
                                         <input type="text" class="form-control input-lg" id="nuevoPLU" placeholder="Ingresar PLU" required>
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Nombre Cientifico</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNombreCientifico" placeholder="Ingresar Nombre " required>
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Codigo Arancel</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoArancel" placeholder="Ingresar Codigo Arancel" required>
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Partida Unica</label>
                                         <select id="nuevoPartida" class="form-control input-lg" >
                                            <option value="1">Si</option>
                                            <option value="2">No</option>
                                          </select>      </div>
                                 </div>

                                 <div class = "col-7"></div>
                                 <div class = "col-12"><br></div>


                                 <div class = "col-12"><br></div>
                                 <button class="btn btn-primary" type="button" onclick="grabarNuevaVariedad()">Grabar</button>
                             </div>
                     </div>
                     </br></hr></br>
                 </div>
             </div>
         </div>
     </div>
</div>
