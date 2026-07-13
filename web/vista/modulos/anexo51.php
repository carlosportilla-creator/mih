<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<main>
  <header class="page-header page-header-dark bg-gradient-primary-to-secondary mb-4">
    <div class="container-xl px-4">
      <div class="page-header-content pt-4">
        <div class="row align-items-center justify-content-between">
          <div class="col-xl-8 mt-4">
            <h1 class="page-header-title">
              <div class="page-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file">
                  <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                  <polyline points="13 2 13 9 20 9"></polyline>
                </svg>
              </div>Anexo 51
            </h1>
            <div class="page-header-subtitle">Organizacion Menu</div>
          </div>
          <div class="col-xl-4 mt-4 text-end">
            <a class="btn btn-sm btn-light text-primary" href="https://www.aduana.cl/compendio-de-normas-anexo-51/aduana/2009-11-19/163937.html" target="__blank">
              Aduanas de Chile: Anexo 51
            </a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main page content-->
  <div class="container-xl px-4">

    <div class="row">
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            1) Manage Customs:<br /> <code>Administración y Organización de Aduanas</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="/aduanas">01 Aduanas</a></li>
              <li><a href="/agents">03 Agentes de Aduana</a></li>
              <li><a href="#">27 Oficinas de las Empresas de Correos</a></li>
              <li><a href="/communes">39 Comunas de Chile y Aduanas de Jurisdicción</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            2) Manage Operations<br />
            <code>Operaciones y Procesos Aduaneros</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="#">02 Tipos de Operación</a></li>
              <li><a href="#">19 Códigos de regímenes de importación</a></li>
              <li><a href="#">38 Código de vistos buenos y reglas de procedimiento de aforo</a></li>
              <li><a href="#">40 Autorización retiro de mercancías</a> </li>
              <li><a href="#">42 Registro de datos de la Declaración de Ingreso</a></li>
              <li><a href="#">43 Códigos de campos a aclarar en Declaraciones de Ingreso</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            3) Manage Agents: <br />
            <code>Agentes y Participantes en el Comercio Exterior.</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="#">04 Agentes de Cabotaje y Exportación</a></li>
              <li><a href="#">05 Consignantes y consignatarios con licencia para despachar</a></li>
              <li><a href="#">06 Consignantes y consignatarios especiales</a></li>
              <li><a href="#">07 Operator Operadores</a></li>
              <li><a href="/operadorescontenedores">36 Operadores de Contenedores</a></li>
              <li><a href="/companiastransportadoras">29 Compañías transportadoras y emisores de documentos de transporte</a></li>
            </ul>
          </div>
        </div>
      </div>


      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            4) Manage Financial <br />
            <code>Aspectos Económicos y Financieros</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="/fpgravamenes">16 Formas de pago de gravámenes</a></li>
              <li><a href="/monedas">20 Monedas</a></li>
              <li><a href="/formapago">22 Formas de Pago</a></li>
              <li><a href="/modalidadventa">26 Modalidad de Venta</a></li>
              <li><a href="#">32 Códigos de cuenta a indicar en giros comprobantes de pago</a></li>
              <li><a href="#">30 Operaciones que generan giro comprobante de pago</a></li>
              <li><a href="#">31 Situaciones que generan giro comprobante de pago adicional</a></li>
              <li><a href="/tipodocumentopago">41 Tipo de documento de pago</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            5) Manage Geographic <br />
            <code>Información Geográfica y de Transporte</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="/countries">09 Países</a></li>
              <li><a href="/ports">11 Puertos</a></li>
              <li><a href="/viatransporte">13 Vías de Transporte</a></li>
              <li><a href="#">46 Sitios de Atraque</a></li>
              <li><a href="#">49 Códigos de Pasos Fronterizos y Puntos Habilitados utilizados en documentos de destinación vía carretera</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            6) Manage Codes <br />
            <code>Códigos y Clasificaciones Específicas</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="#">10 Códigos y Siglas a ser usados en operaciones de zona Franca</a></li>
              <li><a href="/tipocarga">12 Tipo Carga</a></li>
              <li><a href="/fleteyseguro">14 Códigos de Flete y Seguro</a></li>
              <li><a href="#">15 Almacenistas</a></li>
              <li><a href="/tipobulto">23 Tipo de Bulto</a></li>
              <li><a href="/unidadmedida">24 Unidades de Medida</a></li>
              <li><a href="/regions">44 Códigos de Regiones de Origen</a></li>
              <li><a href="#">45 Tipo de Documento</a></li>
              <li><a href="#">47 Emisor de Sellos</a></li>
              <li><a href="#">48 Unidades de Cobro</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4">
        <div class="card">
          <div class="card-header">
            7) Manage Legals <br />
            <code>Aspectos Legales y Acuerdos</code>
          </div>
          <div class="card-body">
            <ul style="list-style: none; padding-left: 0; margin-bottom: 0">
              <li><a href="/clausulasventa">21 Cláusulas de Compraventa</a></li>
              <li><a href="/acuerdoscomerciales">34 Acuerdos Comerciales</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require "includes/footer.php"; ?>