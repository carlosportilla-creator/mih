<?php

require_once "ControladorBase.php";
require_once "modelo/items.modelo.php";
//require_once "modelo/paginasroles.modelo.php";
//require_once "modelo/usuariospaginas.modelo.php";
require_once "Log.php";

class Items extends ControladorBase
{
   public function indexselect(){

    //  $id["solicitudeshtml"]

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Items";
    $funcion = "Listar Todo HTML";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $items =  ModeloItems::indexhtml2("items");


     $respuesta='  <option value="0">Seleccione</option>';



      foreach ($bancos as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;
  }

  public function indexhtml()
  {

    //  $id["solicitudeshtml"]

    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Items";
    $funcion = "Listar Todo HTML";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $usuarios =  ModeloItems::indexhtml2("items");

    /*
            $respuesta=' <table class="table table-bordered small" style="width: 100%" id="table_id">
                          <thead>
                              <tr>
                              <th>#</th>
                              <th>Nombre</th>
                                 <th>Usuario</th>
                              <th>Opciones</th>
                              </tr>
                          </thead>
                          <tbody>';
                       */
    /*
                            foreach ($array as $value) {
                                              if ($auxDspBorrar == "1") {
                                                  $detDepBorrar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliBase('. $value["id"] .')"><i class="mdi mdi-delete"></i> </button>';
                                               } else { $detDepBorrar = ""; }
                                              if ($auxDspLeer == "1") {
                                                  $detDepLeer ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBase('. $value["id"] .')"><i class="mdi mdi-eye"></i></button>';
                                               } else { $detDepLeer = ""; }
                                              if ($auxDspActualizar == "1") {
                                                  $detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActBase('. $value["id"] .')"><i class="mdi mdi-grease-pencil"></i></button>';
                                                //  $detDepLeer = "";
                                               } else { $detDepActualizar = ""; }
                          */

    foreach ($usuarios as $key => $value) {
      $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliSolicitud(' . $value->id . ')"><i class="mdi mdi-delete"></i> </button>';
      $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerSolicitud(' . $value->id . ')"><i class="mdi mdi-eye"></i></button>';
      $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnUpdateSolicitud(' . $value->id . ')"><i class="mdi mdi-grease-pencil"></i></button>';

      $respuesta = $respuesta . '<tr>
                                          <td>' . $value->id . '</td>
                                          <td>' . $value->nombre . '</td>
                                          <td>' . $value->precio . '</td>
                                          <td>' . $value->nombrecategoria . '</td>
                                          <td>' . $value->nombresubcategoria . '</td>
                                          <td>' . $detDepLeer . $detDepActualizar . $detDepBorrar  . '</td>
                                          </tr>';
    }



    //   $respuesta = $respuesta . '</tbody></table>';

    echo  $respuesta;

    return;
  }

  public function indexhtmlcategorias()
  {



    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Items";
    $funcion = "Listar Todo HTML";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $usuarios =  ModeloItems::indexhtml("items_categoria");

    /*
                $respuesta=' <table class="table table-bordered small" style="width: 100%" id="table_id">
                              <thead>
                                  <tr>
                                  <th>#</th>
                                  <th>Nombre</th>
                                     <th>Usuario</th>
                                  <th>Opciones</th>
                                  </tr>
                              </thead>
                              <tbody>';
                           */
    /*
                                foreach ($array as $value) {
                                                  if ($auxDspBorrar == "1") {
                                                      $detDepBorrar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliBase('. $value["id"] .')"><i class="mdi mdi-delete"></i> </button>';
                                                   } else { $detDepBorrar = ""; }
                                                  if ($auxDspLeer == "1") {
                                                      $detDepLeer ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBase('. $value["id"] .')"><i class="mdi mdi-eye"></i></button>';
                                                   } else { $detDepLeer = ""; }
                                                  if ($auxDspActualizar == "1") {
                                                      $detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActBase('. $value["id"] .')"><i class="mdi mdi-grease-pencil"></i></button>';
                                                    //  $detDepLeer = "";
                                                   } else { $detDepActualizar = ""; }
                              */

    foreach ($usuarios as $key => $value) {
      $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliSolicitud(' . $value->id . ')"><i class="mdi mdi-delete"></i> </button>';
      $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerSolicitud(' . $value->id . ')"><i class="mdi mdi-eye"></i></button>';
      $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnUpdateSolicitud(' . $value->id . ')"><i class="mdi mdi-grease-pencil"></i></button>';

      $respuesta = $respuesta . '<tr>
                                              <td>' . $value->id . '</td>
                                              <td>' . $value->nombre . '</td>
                                              <td></td>
                                              <td></td>
                                              <td>' . $detDepLeer . $detDepActualizar . $detDepBorrar  . '</td>
                                              </tr>';
    }



    //   $respuesta = $respuesta . '</tbody></table>';

    echo  $respuesta;

    return;
  }
  public function indexhtmlsubcategorias()
  {



    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Items";
    $funcion = "Listar Todo HTML";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $usuarios =  ModeloItems::indexhtmlsub("items_subcategoria");

    /*
                $respuesta=' <table class="table table-bordered small" style="width: 100%" id="table_id">
                              <thead>
                                  <tr>
                                  <th>#</th>
                                  <th>Nombre</th>
                                     <th>Usuario</th>
                                  <th>Opciones</th>
                                  </tr>
                              </thead>
                              <tbody>';
                           */
    /*
                                foreach ($array as $value) {
                                                  if ($auxDspBorrar == "1") {
                                                      $detDepBorrar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliBase('. $value["id"] .')"><i class="mdi mdi-delete"></i> </button>';
                                                   } else { $detDepBorrar = ""; }
                                                  if ($auxDspLeer == "1") {
                                                      $detDepLeer ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBase('. $value["id"] .')"><i class="mdi mdi-eye"></i></button>';
                                                   } else { $detDepLeer = ""; }
                                                  if ($auxDspActualizar == "1") {
                                                      $detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActBase('. $value["id"] .')"><i class="mdi mdi-grease-pencil"></i></button>';
                                                    //  $detDepLeer = "";
                                                   } else { $detDepActualizar = ""; }
                              */

    foreach ($usuarios as $key => $value) {
      $detDepBorrar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliSolicitud(' . $value->id . ')"><i class="mdi mdi-delete"></i> </button>';
      $detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerSolicitud(' . $value->id . ')"><i class="mdi mdi-eye"></i></button>';
      $detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnUpdateSolicitud(' . $value->id . ')"><i class="mdi mdi-grease-pencil"></i></button>';

      $respuesta = $respuesta . '<tr>
                                              <td>' . $value->id . '</td>
                                              <td>' . $value->nombre . '</td>
                                              <td>' . $value->nombrecat . '</td>
                                              <td></td>
                                              <td>' . $detDepLeer . $detDepActualizar . $detDepBorrar  . '</td>
                                              </tr>';
    }



    //   $respuesta = $respuesta . '</tbody></table>';

    echo  $respuesta;

    return;
  }

  public function indexselectcategorias()
  {



    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Items -Categoria";
    $funcion = "Listar Todo HTML";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $usuarios =  ModeloItems::indexhtml("items_categoria");

    $respuesta = '<option value="0">Seleccione</option>';

    foreach ($usuarios as $key => $value) {

      $respuesta = $respuesta . '<option value="' . $value->id . '">' . $value->nombre . '</option>';
    }


    echo  $respuesta;

    return;
  }
  public function indexselectsubcategorias($id)
  {



    $token = $this->validar_token();
    $antes = "Listar Registros INDEX";
    $despues = "N/A";
    $tipo = "Items -Subcategoria";
    $funcion = "Listar Todo HTML";
    $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

    $usuarios =  ModeloItems::indexselectsub("items_subcategoria", $id["subcategoriasselect"]);

    $respuesta = '<option value="0">Seleccione</option>';

    foreach ($usuarios as $key => $value) {

      $respuesta = $respuesta . '<option value="' . $value->id . '">' . $value->nombre . '</option>';
    }


    echo  $respuesta;

    return;
  }
  public function createcategoria($datos)
  {



    $datos = array(
      "nombre" => $_POST["nombre"],
      "usuario" => $_POST["usuario"]
    );

    $create = ModeloItems::createcategoria("items_categoria", $datos);
    foreach ($create as $key => $value) {
      $id = $value->id;
    }



    $json = array(
      "status" => 200,
      "detalle" => $id

    );




    echo json_encode($create, true);

    return;




    if ($create == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido creado"

      );

      echo json_encode($create, true);

      return;
    } else {

      $json = array(
        "status" => 200,
        "detalle" => "error al registrar"

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function createsubcategoria($datos)
  {



    $datos = array(
      "nombre" => $_POST["nombre"],
      "categoria" => $_POST["categoria"],
      "usuario" => $_POST["usuario"]
    );

    $create = ModeloItems::createsubcategoria("items_subcategoria", $datos);
    foreach ($create as $key => $value) {
      $id = $value->id;
    }



    $json = array(
      "status" => 200,
      "detalle" => $id

    );




    echo json_encode($create, true);

    return;




    if ($create == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido creado"

      );

      echo json_encode($create, true);

      return;
    } else {

      $json = array(
        "status" => 200,
        "detalle" => "error al registrar"

      );

      echo json_encode($json, true);

      return;
    }
  }

  public function create($datos)
  {
    $datos = array(
      "nombre" => $_POST["nombre"],
      "precio" => $_POST["precio"],
      "categoria" => $_POST["categoria"],
      "subcategoria" => $_POST["subcategoria"],
      "usuario" => $_POST["usuario"]
    );

    $create = ModeloItems::create("items", $datos);
    foreach ($create as $key => $value) {
      $id = $value->id;
    }

    $json = array(
      "status" => 200,
      "detalle" => $id

    );

    echo json_encode($create, true);

    return;

    if ($create == "ok") {

      $json = array(
        "status" => 200,
        "detalle" => "Registro exitoso, ha sido creado"

      );

      echo json_encode($create, true);

      return;
    } else {

      $json = array(
        "status" => 200,
        "detalle" => "error al registrar"
      );

      echo json_encode($json, true);

      return;
    }
  }
}
