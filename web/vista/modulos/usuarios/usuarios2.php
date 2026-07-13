<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<div id="inicioUsuarios">
  <main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
      <div class="container-xxl px-4">
        <div class="page-header-content pt-4">
          <div class="row align-items-center justify-content-between">
            <div class="col-xl-8 mt-4">
              <h1 class="page-header-title">
                <div class="page-header-icon">
                  <i data-feather="users"></i>
                </div>
                Panel Users
              </h1>
              <div class="page-header-subtitle">
                <div class="small">
                  <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                </div>
              </div>
            </div>
            <div class="col-xl-4 mt-4 text-end">
              <a class="btn btn-sm btn-info" href="#" target="_blank">
                <i data-feather="link" class="me-1"></i>Anexo 51
              </a>
              <?php
              if ($auxDspCrear == "1") {
                echo ' <a class="btn btn-sm btn-light text-primary" onclick="btnNuevoUsuario()"><i data-feather="plus" class="me-1"></i>New User</a>';
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
      <div class="card mb-4">
        <div class="card-header">Table Users</div>
        <div class="card-body">
          <table class="table table-bordered small tableCustom" style="width: 100%" id="">
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Usuario</th>
                <th scope="col">Role</th>
                <th scope="col">Created At</th>
                <th scope="col" style="width: 100px;">Updated At</th>
                <th scope="col" class="no-sort" id="action">Actions</th>
              </tr>
            </thead>

            <tbody>
              <?php require "includes/tablausuarios.php"; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<div id="nuevoUsuarioBloque" style="display: none">
  <?php include "includes/usuarios/nuevousuario.php"; ?>
</div>

<div id="modUsuarioBloque" style="display: none">
  <?php include "includes/usuarios/modificarusuario.php"; ?>
</div>

<div id="verUsuarioBloque" style="display: none">
  <?php include "includes/usuarios/verusuario.php"; ?>
</div>

<?php require "includes/footer.php"; ?>