<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"> <i data-feather="users"></i></div>
              Account Settings - Instructivo de Embarque - <div id="idDsp"></div>
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="instructivoembarque">Instructivo Embarque</a></li>
                <li class="breadcrumb-item active" aria-current="page">Nuevo</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </header>


  <div class="container-xxl px-4 mt-4">
    <nav class="nav nav-borders">
      <a class="nav-link ms-0 active" id="p1" onclick="btnIdentificacion()">Identificacion</a>
      <a class="nav-link" id="p2" onclick="btnCondiciones()">Condiciones</a>
      <a class="nav-link" id="p3" onclick="btnMercaderia()">Mercaderia</a>
    </nav>
    <hr class="mt-0 mb-4">

    <div class="container-xxl px-2 mt-n10">

      <div class="row">


        <div class="col-lg-12" id="nav1">
          <div class="card mb-4">
            <div class="card-header">
              Identificacion
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Referencia</label>
                    <input type="text" class="form-control input-lg" id="nuevoReferencia" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Cierre</label>
                    <input type="text" class="form-control input-lg" id="nuevoCierre" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Exportador</label>
                    <input type="text" class="form-control input-lg" id="nuevoExportador" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Porcentaje</label>
                    <input type="text" class="form-control input-lg" id="nuevoPorcentaje" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Fecha</label>
                    <input type="date" class="form-control input-lg" id="nuevoFecha" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Hora</label>
                    <input type="time" class="form-control input-lg" id="nuevoFecha" required>
                  </div>
                </div>
                <!--  -->
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Nro. Viaje</label>
                    <input type="text" class="form-control input-lg" id="nuevoNroViaje" required>
                  </div>
                </div>
                <div class="col-8">
                  <div class="form-group">
                    <label class="small mb-1">Nro. Viaje Det.</label>
                    <input type="text" class="form-control input-lg" id="nuevoNroViajeDet" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Fecha</label>
                    <input type="text" class="form-control input-lg" id="nuevoFecha" required>
                  </div>
                </div>
                <!--  -->
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Compañia</label>
                    <input type="text" class="form-control input-lg" id="nuevoCompania" required>
                  </div>
                </div>
                <div class="col-8">
                  <div class="form-group">
                    <label class="small mb-1">Emisor</label>
                    <input type="text" class="form-control input-lg" id="nuevoEmisor" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Booking</label>
                    <input type="text" class="form-control input-lg" id="nuevoBooking" required>
                  </div>
                </div>
                <!--  -->
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Puerto Embarque</label>
                    <input type="text" class="form-control input-lg" id="nuevoPuertoEmbarque" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Puerto Destino Final</label>
                    <input type="text" class="form-control input-lg" id="nuevoPuertoDestino" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Pais Destino</label>
                    <input type="text" class="form-control input-lg" id="nuevoPaisDestino" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Aduana Presentacion</label>
                    <input type="text" class="form-control input-lg" id="nuevoAduanaPresentacion" required>
                  </div>
                </div>
                <!--  -->

                <div class="col-10">
                  <div class="form-group">
                    <label class="small mb-1">Consignatario</label>
                    <input type="text" class="form-control input-lg" id="nuevoConsignatario" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Codigo Frusan</label>
                    <input type="text" class="form-control input-lg" id="nuevoCodigoFrusan" required>
                  </div>
                </div>
                <!--  -->
                <div class="col-12">
                  <div class="form-group">
                    <label class="small mb-1">Obsservacion de Embarque (Instrucciones Operativas)</label>
                    <input type="text" class="form-control input-lg" id="nuevoObs" required>
                  </div>
                </div>
                <!--  -->

                <div class="col-7"></div>
                <div class="col-12"><br></div>


                <div class="col-12"><br></div>
                <button class="btn btn-primary" type="button" onclick="grabarNuevaRegion()">Grabar</button>
              </div>
            </div>
            </br></hr></br>
          </div>
        </div>

        <div class="col-lg-12" id="nav2" style="display: none">
          <div class="card mb-4">
            <div class="card-header">
              Condiciones
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Tipo de Embarque</label>

                    <select class="form-select" id="nuevoTipoEmbarque">
                      <!-- ?php -->
                      <!-- require "includes/tipoembarqueselect.php"; -->
                      <!-- ?> -->
                    </select>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Tipo de Bulto</label>
                    <select class="form-select" id="nuevoTipoBulto">
                      <?php
                      require "includes/tipobultoselect.php";
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">N° Contenedores</label>
                    <input type="text" class="form-control input-lg" id="nuevoNumeroContenedores" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Grados Celsius</label>
                    <input type="text" class="form-control input-lg" id="nuevoGradosCelsius" required>
                  </div>
                </div>
                <div class="col-2">
                  <div class="form-group">
                    <label class="small mb-1">Ventilación</label>
                    <input type="text" class="form-control input-lg" id="nuevoVentilacion" required>
                  </div>
                </div>
                <!-- -->

                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Tipo de Carga</label>

                    <select class="form-select" id="nuevoTipoCarga">
                      <?php
                      require "includes/tipocargaselect.php";
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Forma de Pago</label>

                    <select class="form-select" id="nuevoFormaPago">
                      <?php
                      require "includes/formapagoselect.php";
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Modalida de Venta</label>
                    <input type="text" class="form-control input-lg" id="nuevoModalidadVenta" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Marca</label>
                    <input type="text" class="form-control input-lg" id="nuevoMarca" required>
                  </div>
                </div>
                <!-- -->
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Via de Transporte</label>
                    <input type="text" class="form-control input-lg" id="nuevoViaTransporte" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Clausula de Venta</label>
                    <input type="text" class="form-control input-lg" id="nuevoClausulaVenta" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Moneda</label>
                    <input type="text" class="form-control input-lg" id="nuevoMoneda" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Fecha de Pago (dias)</label>
                    <input type="text" class="form-control input-lg" id="nuevoFechaPago" required>
                  </div>
                </div>
                <!-- -->
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Pallet</label>
                    <input type="text" class="form-control input-lg" id="nuevoPallet" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Region Origen</label>
                    <input type="text" class="form-control input-lg" id="nuevoRegion" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">N°Cont Real (N° Aduana)</label>
                    <input type="text" class="form-control input-lg" id="nuevoNAduana" required>
                  </div>
                </div>
                <!-- -->
                <div class="col-12">
                  <div class="form-group">
                    <label class="small mb-1">Otros N°1 </label>
                    <input type="text" class="form-control input-lg" id="nuevoOtros1" required>
                  </div>
                </div>
                <!-- -->
                <div class="col-12">
                  <div class="form-group">
                    <label class="small mb-1">Otros N°2 </label>
                    <input type="text" class="form-control input-lg" id="nuevoOtros2" required>
                  </div>
                </div>
                <!-- -->
                <div class="col-12">
                  <div class="form-group">
                    <label class="small mb-1">Observacion Aduanera </label>
                    <input type="text" class="form-control input-lg" id="nuevoObsAduana" required>
                  </div>
                </div>
                <div class="col-7"></div>
                <div class="col-12"><br></div>


                <div class="col-12"><br></div>
                <button class="btn btn-primary" type="button" onclick="grabarNuevaRegion()">Grabar</button>
              </div>
            </div>
            </br></hr></br>
          </div>
        </div>

        <div class="col-lg-12" id="nav3" style="display: none">
          <div class="card mb-4">
            <div class="card-header">
              Mercaderia
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-6">
                  <div class="form-group">
                    <label class="small mb-1">Especie</label>
                    <select class="form-select" id="nuevoEspecie">
                      <?php
                      require "includes/especiesselect.php";
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Marca</label>
                    <input type="text" class="form-control input-lg" id="nuevoMarca" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Unidad de Medida</label>
                    <select class="form-select" id="nuevoUM">
                      <?php
                      require "includes/selectum.php";
                      ?>
                    </select>
                  </div>
                </div>
                <!-- -->
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Kilos Netos</label>
                    <input type="text" class="form-control input-lg" id="nuevoKilosNetos" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Kilos Brutos</label>
                    <input type="text" class="form-control input-lg" id="nuevoKilosBrutos" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Cantidad Cajas</label>
                    <input type="text" class="form-control input-lg" id="nuevoCantidadCajas" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Valor FOB Caja</label>
                    <input type="text" class="form-control input-lg" id="nuevoValorFobCaja" required>
                  </div>
                </div>
                <div class="col-3">
                  <div class="form-group">
                    <label class="small mb-1">Embalaje</label>
                    <input type="text" class="form-control input-lg" id="nuevoEmbalaje" required>
                  </div>
                </div>


                <div class="col-7"></div>
                <div class="col-12"><br></div>


                <div class="col-12"><br></div>
                <button class="btn btn-primary" type="button" onclick="grabarNuevaRegion()">Grabar</button>
              </div>
            </div>
            </br></hr></br>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>
