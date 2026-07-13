<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"> <i data-feather="briefcase"></i></div>
              Edit Orden de Trabajo <div id="idDsp"></div>
              <input type="hidden" id="idauxot">
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="ordentrabajo">Panel Orden de Trabajo</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Orden de Trabajo</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </header>


  <div class="container-xxl px-4 mt-4">

    <div class="row">
      <div class="col-lg-12" id="nav1">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-4">
                <button class="btn btn-primary" type="button" onclick="nuevoInstructivoEmbarque()">Instructivo de Embarque </button>
              </div>

              <div class="col-12">
                <br>
                <div class="table-fluid">
                  <table class="table table-bordered small tableCustom" style="width: 100%" id="table_id2">
                    <thead>
                      <tr>
                        <th scope="col" id="id">Id</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Fecha</th>
                        <th scope="col" style="width: 100px;">Updated At</th>
                        <th scope="col">Usuario</th>
                        <th scope="col" class="no-sort" id="action">Opciones</th>
                      </tr>
                    </thead>


                    <tbody>
                      <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <!--button class="btn btn-primary" type="button" onclick="grabarActFormaPago()" >Grabar</button-->
            </div>
          </div>
          </br></hr></br>
        </div>
      </div>
    </div>

  </div>

</main>