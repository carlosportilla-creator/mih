<main>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title">
                             <div class="page-header-icon"> <i data-feather="users"></i></div>
                             Account Settings - Especies y Variedades  - <div id="idDsp"></div>
                         </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                            <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="especiesvariedades">Especies y Variedades</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nueva</li>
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
                         Nueva Especies y Variedades
                     </div>
                     <div class="card-body">
                             <div class="row">
						         <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo especies</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoEV" placeholder="Ingresar Codigo " required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo SI ZeaL</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoSIZEV" placeholder="Ingresar Codigo " required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo SAAM</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoSAAM" placeholder="Ingresar Codigo " required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Tipo</label>
                                         <select id="nuevoTipo" class="form-control input-lg" onchange="nuevotipo()">
                                            <option value="1">Miselaneos</option>
                                            <option value="2">Frutas</option>
                                          </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Indice</label>
                                         <input type="text" class="form-control input-lg" id="nuevoIndice" placeholder="Ingresar indice " required>
                                     </div>
                                 </div>
                                 <div class = "col-2"> </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Descripcion</label>
                                         <input type="text" class="form-control input-lg" id="nuevoDescripcion" placeholder="Ingresar Descripcion " required>
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Descripcion Ingles</label>
                                         <input type="text" class="form-control input-lg" id="nuevoDescripcion2" placeholder="Ingresar Descripcion " required>
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Nombre Cientifico</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNombreCientifico" placeholder="Ingresar Descripcion " required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo arancel</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoArancel" placeholder="Ingresar Codigo " required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Unidad Medida</label>
                                         <select id="nuevoUnidadMedida" class="form-control input-lg">
                                         <?php
                                             require "includes/selectum.php";
                                            ?>

                                          </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Carozo</label>
                                         <select id="nuevoCarozo" class="form-control input-lg">
                                             <option value="1">SI</option>
                                             <option value="2">NO</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Tratmiento Vinos</label>
                                         <select id="nuevoVino" class="form-control input-lg">
                                             <option value="1">SI</option>
                                             <option value="2">NO</option>
                                         </select>
                                     </div>
                                 </div>

                                 <div class = "col-12"><br></div>


                                 <div class = "col-12"><br></div>
                                 <button class="btn btn-primary" type="button" onclick="grabarNuevaEspecie()">Grabar</button>
                             </div>
                     </div>
                     </br></hr></br>
                 </div>
             </div>
         </div>
     </div>
</div>
