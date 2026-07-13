<main>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title">
                             <div class="page-header-icon"> <i data-feather="users"></i></div>
                             Account Settings - Instructivo de Embarque .  - <div id="idDsp"></div>
                         </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                            <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="ordentrabajo">OT</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nuevo</li>
                            </ol>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </header>
 </main> 

 <div class="container-xxl px-4 mt-4">
          <nav class="nav nav-borders">
            <a class="nav-link ms-0 active" id="p1" onclick="btnIdentificacion()">Identificacion</a>
            <a class="nav-link" id="p2" onclick="btnCondiciones()">Condiciones</a>
            <a class="nav-link" id="p3" onclick="btnMercaderia()">Mercaderia</a>

          </nav>
          </hr class="mt-0 mb-4">
     </hr class="mt-0 mb-4"></br></br></br></br>
     <div class="container-xxl px-2 mt-n10">

         <div class="row"  >


             <div class="col-lg-12" id="nav11">
                 <div class="card mb-4">
                     <div class="card-header">
                        Identificacion
                     </div>
                     <div class="card-body">
                             <div class="row">
						         <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Referencia</label>
                                         <input type="text" class="form-control input-lg" id="nuevoReferencia" required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Cierre</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCierre"  required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Exportador</label>
                                         <input type="text" class="form-control input-lg" id="nuevoExportador"  required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Porcentaje</label>
                                         <input type="text" class="form-control input-lg" id="nuevoPorcentaje"  required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Fecha</label>
                                         <input type="date" class="form-control input-lg" id="nuevoFecha"  required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Hora</label>
                                         <input type="time" class="form-control input-lg" id="nuevoHora"  required>
                                     </div>
                                 </div>
                                 <!--  -->
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Nro. Viaje</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNroViaje" required>
                                     </div>
                                 </div>
                                 <div class = "col-8">
                                     <div class="form-group">
                                         <label class="form-label">Nro. Viaje Det.</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNroViajeDet" required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Fecha Viaje</label>
                                         <input type="text" class="form-control input-lg" id="nuevoFechaV" required>
                                     </div>
                                 </div>
                                  <!--  -->
                                  <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Compañia</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCompania" required>
                                     </div>
                                 </div>
                                 <div class = "col-8">
                                     <div class="form-group">
                                         <label class="form-label">Emisor</label>
                                         <input type="text" class="form-control input-lg" id="nuevoEmisor" required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Booking</label>
                                         <input type="text" class="form-control input-lg" id="nuevoBooking" required>
                                     </div>
                                 </div>
                                  <!--  -->
                                  <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Puerto Embarque</label>
                                        <select class="form-select" id="nuevoPuertoEmbarque" >
                                            <?php
                                                require "includes/puertos/puertosselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Puerto Destino Final</label>
                                        <select class="form-select" id="nuevoPuertoDestino" >
                                            <?php
                                                require "includes/puertos/puertosselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Pais Destino</label>

                                        <select class="form-select" id="nuevoPaisDestino" >
                                            <?php
                                                require "includes/paises/paisesselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Aduana Presentacion</label>

                                        <select class="form-select" id="nuevoAduanaPresentacion" >
                                            <?php
                                                require "includes/aduanas/aduanaselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <!--  -->

                                 <div class = "col-10">
                                     <div class="form-group">
                                         <label class="form-label">Consignatario</label>
                                        <select class="form-select" id="nuevoConsignatario" >
                                            <?php
                                                require "includes/consignatarios/consignatariosselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Codigo Frusan</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCodigoFrusan" required>
                                     </div>
                                 </div>
                                 <!--  -->
                                 <div class = "col-12">
                                     <div class="form-group">
                                         <label class="form-label">Observacion de Embarque (Instrucciones Operativas)</label>
                                         <input type="text" class="form-control input-lg" id="nuevoObs" required>
                                     </div>
                                 </div>
                                 <!--  -->

                                 <div class = "col-7"></div>
                                 <div class = "col-12"><br></div>


                                 <div class = "col-12"><br></div>
                                 <button class="btn btn-primary" type="button" onclick="grabarNuevoInst()">Grabar</button>
                             </div>
                     </div>
                     </br></hr></br>
                 </div>
             </div>

             <div class="col-lg-12" id="nav22" style="display: none">
                 <div class="card mb-4">
                     <div class="card-header">
                        Condiciones
                     </div>
                     <div class="card-body">
                             <div class="row">
						         <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Tipo de Embarque</label>

                                        <select class="form-select" id="nuevoTipoEmbarque" >
                                            <?php
                                                require "includes/tipoembarque/tipoembarqueselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Tipo de Bulto</label>
                                        <select class="form-select" id="nuevoTipoBulto" >
                                            <?php
                                                require "includes/tipobulto/tipobultoselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">N° Contenedores</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNumeroContenedores" required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Grados Celsius</label>
                                         <input type="text" class="form-control input-lg" id="nuevoGradosCelsius" required>
                                     </div>
                                 </div>
                                 <div class = "col-2">
                                     <div class="form-group">
                                         <label class="form-label">Ventilación</label>
                                         <input type="text" class="form-control input-lg" id="nuevoVentilacion" required>
                                     </div>
                                 </div>
                                 <!-- -->

                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Tipo de Carga</label>

                                        <select class="form-select" id="nuevoTipoCarga" >
                                            <?php
                                                require "includes/tipocarga/tipocargaselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Forma de Pago</label>

                                        <select class="form-select" id="nuevoFormaPago" >
                                            <?php
                                                require "includes/formapagoselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Modalida de Venta</label>

                                        <select class="form-select" id="nuevoModalidadVenta" >
                                            <?php
                                                require "includes/modalidadventa/modalidadventaselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Marca</label>
                                         <input type="text" class="form-control input-lg" id="nuevoMarca" required>
                                     </div>
                                 </div>
                                 <!-- -->
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Via de Transporte</label>
                                        <select class="form-select" id="nuevoViaTransporte" >
                                            <?php
                                                require "includes/viatransporte/viatransporteselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Clausula de Venta</label>

                                        <select class="form-select" id="nuevoClausulaVenta" >
                                            <?php
                                                require "includes/clausulasventa/clausulasventaselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Moneda</label>

                                        <select class="form-select" id="nuevoMoneda" >
                                            <?php
                                                require "includes/monedas/monedasselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Fecha de Pago (dias)</label>
                                         <input type="text" class="form-control input-lg" id="nuevoFechaPago" required>
                                     </div>
                                 </div>
                                  <!-- -->
                                  <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Pallet</label>
                                         <input type="text" class="form-control input-lg" id="nuevoPallet" required>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Region Origen</label>
                                        <select class="form-select" id="nuevoRegion" >
                                            <?php
                                                require "includes/regiones/regionesselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">N°Cont Real (N° Aduana)</label>
                                         <input type="text" class="form-control input-lg" id="nuevoNAduana" required>
                                     </div>
                                 </div>
                                 <!-- -->
                                 <div class = "col-12">
                                     <div class="form-group">
                                         <label class="form-label">Otros N°1 </label>
                                         <input type="text" class="form-control input-lg" id="nuevoOtros1" required>
                                     </div>
                                 </div>
                                 <!-- -->
                                   <div class = "col-12">
                                     <div class="form-group">
                                         <label class="form-label">Otros N°2 </label>
                                         <input type="text" class="form-control input-lg" id="nuevoOtros2" required>
                                     </div>
                                 </div>
                                 <!-- -->
                                 <div class = "col-12">
                                     <div class="form-group">
                                         <label class="form-label">Observacion Aduanera </label>
                                         <input type="text" class="form-control input-lg" id="nuevoObsAduana" required>
                                     </div>
                                 </div>
                                 <div class = "col-7"></div>
                                 <div class = "col-12"><br></div>


                                 <div class = "col-12"><br></div>
                                 <button class="btn btn-primary" type="button" onclick="grabarNuevoInst()">Grabar</button>
                             </div>
                     </div>
                     </br></hr></br>
                 </div>
             </div>

             <div class="col-lg-12" id="nav33" style="display: none">
                 <div class="card mb-4">
                     <div class="card-header">
                        Mercaderia
                     </div>
                     <div class="card-body">
                             <div class="row">
						         <div class = "col-6">
                                     <div class="form-group">
                                         <label class="form-label">Especie</label>
                                        <select class="form-select" id="nuevoEspecie" >
                                            <?php
                                                require "includes/especiesselect.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Marca</label>
                                         <input type="text" class="form-control input-lg" id="nuevoMarcaM" required>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Unidad de Medida</label>
                                        <select class="form-select" id="nuevoUM" >
                                            <?php
                                                require "includes/selectum.php";
                                            ?>
                                         </select>
                                     </div>
                                 </div>
                                 <!-- -->
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Kilos Netos</label>
                                         <input type="text" class="form-control input-lg" id="nuevoKilosNetos" required>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Kilos Brutos</label>
                                         <input type="text" class="form-control input-lg" id="nuevoKilosBrutos" required>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Cantidad Cajas</label>
                                         <input type="text" class="form-control input-lg" id="nuevoCantidadCajas" required>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Valor FOB Caja</label>
                                         <input type="text" class="form-control input-lg" id="nuevoValorFobCaja" required>
                                     </div>
                                 </div>
                                 <div class = "col-3">
                                     <div class="form-group">
                                         <label class="form-label">Embalaje</label>
                                         <input type="text" class="form-control input-lg" id="nuevoEmbalaje" required>
                                     </div>
                                 </div>


                                <div class = "col-12"><br> <hr>
                                     <div class="row">
                                         <div class="col-12">
                                             <div  class="detProductos">
                                             </div>  
                                         </div>
                                     </div>
                                </div>


                                <button class="btn btn-success" type="button" onclick="grabarNuevoInstMerca()"><strong>AGREGAR</strong></button>
                             </div>
                     </div>
                     </br></hr></br>
                 </div>
             </div>

         </div>
     </div>
</div>
