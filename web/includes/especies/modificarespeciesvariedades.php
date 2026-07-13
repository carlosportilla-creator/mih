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
                            <li class="breadcrumb-item"><a href="especiesvariedades">Especie y Variedades</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Modificar</li>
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
                     <div class="card-header">Modificar Especies y Variedades</div>
                         <div class="card-body">

                         <div class="row">
						         <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">indice especies</label>
                                         <input type="text" class="form-control input-lg" id="modCodigoEV" >
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo SI ZeaL</label>
                                         <input type="text" class="form-control input-lg" id="modCodigoSIZEV"  >
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo SAAM</label>
                                         <input type="text" class="form-control input-lg" id="modCodigoSAAM"  >
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Tipo</label>
                                         <select id="modTipo" class="form-control input-lg"  onchange="actTipo()" >
                                            <option value="1">Miselaneos</option>
                                            <option value="2">Frutas</option>
                                          </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Indice</label>
                                         <input type="text" class="form-control input-lg" id="modIndice"  >
                                     </div>
                                 </div>
                                 <div class = "col-2"> </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Descripcion</label>
                                         <input type="text" class="form-control input-lg" id="modDescripcion" >
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Descripcion Ingles</label>
                                         <input type="text" class="form-control input-lg" id="modDescripcion2" placeholder="Ingresar Descripcion " >
                                     </div>
                                 </div>
                                 <div class = "col-4">
                                     <div class="form-group">
                                         <label class="small mb-1">Nombre Cientifico</label>
                                         <input type="text" class="form-control input-lg" id="modNombreCientifico" placeholder="Ingresar Descripcion " >
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">codigo arancel</label>
                                         <input type="text" class="form-control input-lg" id="modCodigoArancel" placeholder="Ingresar Codigo " >
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Unidad Medida</label>
                                         <select id="modUnidadMedida" class="form-control input-lg" >
                                         <?php
                                             require "includes/selectum.php";
                                            ?>

                                          </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Carozo</label>
                                         <select id="modCarozo" class="form-control input-lg" >
                                             <option value="1">SI</option>
                                             <option value="2">NO</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="small mb-1">Tratmiento Vinos</label>
                                         <select id="modVino" class="form-control input-lg" >
                                             <option value="1">SI</option>
                                             <option value="2">NO</option>
                                         </select>
                                     </div>
                                 </div>

                                 <div class = "col-12"><br></div>


                                 <div class = "col-12"><br></div>
                                 <button class="btn btn-primary" type="button" onclick="grabarActEspecie()" >Grabar</button>
                             </div>

                     </div>
                     </br></hr></br>
                 </div>
             </div>
         </div>
     </div>
 </div>
