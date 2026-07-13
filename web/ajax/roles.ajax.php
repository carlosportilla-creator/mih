<?php   
session_start();  
  
class AjaxRoles{   
    /*=============================================  
    /*======== ELI  roles===============  
    =============================================*/  
    public function ajaxEliminarRoles(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/roles/".$uno,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'DELETE',
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
      }   
    /*=============================================  
    /*======== ACT  roles===============  
    =============================================*/  
    public function ajaxActRoles(){  
  
        $nombre =  $_POST["nombre"];  
        $id =  $_POST["id"];  
        $estado =  $_POST["estado"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/roles/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&id='. $id.'&estado='. $estado.'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== CLONAR  roles===============  
    =============================================*/  
    public function ajaxClonarRoles(){  
  
        $id =  $_POST["id"];  
        $nombre =  $_POST["nombre"];  
        $usuario =  $_SESSION["idusuario"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/rolesclonar/".$id,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'roles='. $id.'&nombre='. urlencode($nombre).'&usuario='. $usuario,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
    /*=============================================  
    /*======== OBT  roles===============  
    =============================================*/  
    public function ajaxObtRoles(){  
  
     $uno =  $_POST["id"]; 

    $curl = curl_init();  
  
    curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . "/roles/".$uno,
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
      }  
    /*=============================================  
    /*======== NUEVA  roles===============  
    =============================================*/  
    public function ajaxNewRoles(){  
  
        $nombre =  $_POST["nombre"];  
  
        $curl = curl_init();  
  
        curl_setopt_array($curl, array( 
          CURLOPT_URL => $_SESSION["rapi"] . '/roles', 
          CURLOPT_RETURNTRANSFER => true, 
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'nombre='. $nombre.'&usuario='.$_SESSION["idusuario"],
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $_SESSION["token"] 
      ), 
      )); 
      $response = curl_exec($curl); 
      curl_close($curl); 
      echo $response; 
  
 }  
 
  /*=============================================
   OBTENER PAGINAS
 	 =============================================*/
      public function ajaxObtPaginas()
      {
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
          CURLOPT_URL => $_SESSION["rapi"] . '/paginas',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
          ),
        ));
    
        $response = curl_exec($curl);
    
        curl_close($curl);
        echo $response;
      } 

 
     /*=============================================
   REGISTRAR OPCIONES PERMISOS PAGINAS ROL
 	 =============================================*/
  public function ajaxObtenerPaginasRol()
  {
    $uno    = $_POST["id"];
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL =>  $_SESSION["rapi"] . '/paginas-roles/' . $uno,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_POSTFIELDS => 'id=' . $uno,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }
  
   /*=============================================
  OBTENER TIPO NAVE 
	=============================================*/
    public function  ajaxObtenerRol()
    {
      $uno    = $_POST["id"];
      $curl = curl_init();
  
      curl_setopt_array($curl, array(
        CURLOPT_URL =>  $_SESSION["rapi"] . '/roles/' . $uno,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
          'Authorization: Bearer ' . $_SESSION["token"]
        ),
      ));
  
      $response = curl_exec($curl);
  
      curl_close($curl);
      echo $response;
    }
 
     /*=============================================
  MODIFICAR OPCIONES PERMISOS PAGINAS ROL
 	 =============================================*/
  public function ajaxModDetPaginasRol()
  {
    $uno    = $_POST["rol"];
    $dos    = $_POST["pagina"];
    $tres   = $_POST["auxcreate"];
    $cuatro = $_POST["auxread"];
    $cinco  = $_POST["auxupdate"];
    $seis   = $_POST["auxdelete"];

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $_SESSION["rapi"] . '/paginas-roles/1',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => 'rol=' . $uno . '&pagina=' . $dos . '&auxcreate=' . $tres . '&auxread=' . $cuatro . '&auxwrite=' . $cinco . '&auxdelete=' . $seis,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
      ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
  }


} 
/*=============================================*/
/*======== NEW  roles=============== */ 
/*=============================================*/
if(isset($_POST["newRoles"])){  
    $roles = new AjaxRoles();  
    $roles -> ajaxNewRoles();  
}  
/*=============================================*/
/*======== OBT  roles=============== */ 
/*=============================================*/
if(isset($_POST["obtRoles"])){  
    $roles = new AjaxRoles();  
    $roles -> ajaxObtRoles();  
}  
/*=============================================*/
/*======== ACT  roles=============== */ 
/*=============================================*/
if(isset($_POST["actRoles"])){  
    $roles = new AjaxRoles();  
    $roles -> ajaxActRoles();  
}  
/*=============================================*/
/*======== ELI  roles=============== */ 
/*=============================================*/
if(isset($_POST["eliminarRoles"])){  
    $roles = new AjaxRoles();  
    $roles -> ajaxEliminarRoles();  
}  
/*=============================================*/
/*======== CLONAR roles=============== */ 
/*=============================================*/
if(isset($_POST["clonarRoles"])){  
    $roles = new AjaxRoles();  
    $roles -> ajaxClonarRoles();  
} 

/*=============================================
OBTENER PAGINAS
=============================================*/

if (isset($_POST["obtPaginas"])) {

    $paginas = new AjaxRoles();
    $paginas->ajaxObtPaginas();
  }

  /*=============================================
OBTENER PAGINAS PAGINAS ROL
=============================================*/

if (isset($_POST["obtenerPaginasRol"])) {

    $rol = new AjaxRoles();
    $rol->ajaxObtenerPaginasRol();
  }
 
/*=============================================
OBTENER ROL
=============================================*/

if (isset($_POST["obtenerRol"])) {

    $rol = new AjaxRoles();
    $rol->ajaxObtenerRol();
  }

/*=============================================
ACTUALIZACION DETALLE PAGINA ROL
=============================================*/

if (isset($_POST["modDetPaginasRol"])) {

    $rol = new AjaxRoles();
    $rol->ajaxModDetPaginasRol();
  }  
    