<?php

use App\Resolvers\ApiResolver;
use App\Resolvers\ButtonResolver;

require "includes/detacceso.php";
require "includes/header.php";
?>

<div id="inicioAduanas">
  <main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
      <div class="container-xxl px-4">
        <div class="page-header-content pt-4">
          <div class="row align-items-center justify-content-between">
            <div class="col-xl-8 mt-4">
              <h1 class="page-header-title">
                <div class="page-header-icon">
                  <i data-feather="shield"></i>
                </div>
                Panel Aduanas
              </h1>
              <div class="page-header-subtitle">
                <div class="small">
                  <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                </div>
              </div>
            </div>
            <div class="col-xl-4 mt-4 text-end">
              <a class="btn btn-sm btn-info" href="https://www.aduana.cl/compendio-de-normas-anexo-51/aduana/2009-11-19/163937.html#vtxt_cuerpo_T0" target="_blank">
                <i data-feather="link" class="me-1"></i>Anexo 51
              </a>
              <?php
              $auxDspCrear = "1";
              if ($auxDspCrear == "1") :
              ?>
                <a class="btn btn-sm btn-light text-primary" onclick="btnNuevoAduana()">
                  <i data-feather="plus" class="me-1"></i>Create Aduana
                </a>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>
    </header>

    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">
      <!-- Example DataTable for Dashboard Demo-->
      <div class="card mb-4">
        <div class="card-header">Table Aduanas</div>
        <div class="card-body">
          <div class="table-fluid">
            <table class="table table-bordered small tableCustom" style="width: 100%" id="">
              <thead>
                <tr>
                  <th scope="col" id="id">ID</th>
                  <th scope="col">Name</th>
                  <th scope="col" style="width: 50px;">
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Aduana">
                      Code
                    </span>
                  </th>
                  <th scope="col" style="width: 100px;">Is Active</th>
                  <th scope="col" style="width: 100px;">Updated At</th>
                  <th scope="col" class="no-sort" id="action">Actions</th>
                </tr>
              </thead>

              <tbody>
                <?php
                // Asegúrate de hacer referencia al archivo ButtonResolver.php
                require_once 'app/Resolvers/ButtonResolver.php';
                // Asegúrate de hacer referencia a la clase ApiResolver
                require_once 'app/Resolvers/ApiResolver.php';

                $resolver = new ApiResolver();
                $array = $resolver->curlRequest('/aduanas');

                $entity = 'Aduana';
                ?>

                <?php foreach ($array as $value) : ?>
                  <tr class="text-truncate">
                    <td><?= $value["id"] ?></td>
                    <td><?= $value["nombre"] ?></td>
                    <td><?= $value["codigo"] ?></td>
                    <td><?= $value["estado"] ?></td>
                    <td><?= $value["fechamodificacion"] ?></td>
                    <td><?= ButtonResolver::getButtons($value, $auxDspBorrar, $auxDspLeer, $auxDspActualizar, $entity) ?></td>
                  </tr>
                <?php endforeach; ?>


              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<input type="hidden" id="modId">

<div id="nuevoAduanaBloque" style="display: none">
  <?php include "includes/aduanas/nuevoaduana.php"; ?>
</div>

<div id="modificarAduanaBloque" style="display: none">
  <?php include "includes/aduanas/modificaraduana.php"; ?>
</div>

<div id="verAduanaBloque" style="display: none">
  <?php include "includes/aduanas/veraduana.php"; ?>
</div>

<?php require "includes/footer.php"; ?>