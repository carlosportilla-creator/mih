<?php
session_start();

class AjaxConsignatarios
{
    /*=============================================
    /*======== LISTAR  consignatarios===============
    =============================================*/
    public function ajaxObtConsignatarios()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/consignatarios",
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
    /*======== OBT  consignatario===============
    =============================================*/
    public function ajaxObtConsignatario()
    {
        $uno =  $_POST["id"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/consignatarios/" . $uno,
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
    /*======== NUEVA  consignatario===============
    =============================================*/
    public function ajaxNewConsignatario()
    {
        $nombre =  $_POST["nombre"];
        $direccion =  strtoupper($_POST["direccion"]);
        $cliente =  $_POST["cliente"];
        $pais =  $_POST["pais"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/consignatarios',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'nombre=' . $nombre . '&direccion=' . $direccion . '&cliente=' . $cliente . '&pais=' . $pais . '&usuario=' . $_SESSION["idusuario"],
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    /*=============================================
    /*======== ACT  consignatario===============
    =============================================*/
    public function ajaxActConsignatario()
    {
        $direccion =  strtoupper($_POST["direccion"]);
        $nombre =  $_POST["nombre"];
        $cliente =  $_POST["cliente"];
        $pais =  $_POST["pais"];
        $id =  $_POST["id"];
        $estado =  $_POST["estado"];
        $usuario =  $_SESSION["idusuario"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/consignatarios/" . $id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => 'direccion=' . $direccion . '&nombre=' . $nombre . '&cliente=' . $cliente . '&pais=' . $pais . '&id=' . $id . '&estado=' . $estado . '&usuario=' . $usuario,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    /*=============================================
    /*======== ELI  consignatario===============
    =============================================*/
    public function ajaxEliminarConsignatario()
    {
        $uno =  $_POST["id"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/consignatarios/" . $uno,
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
}

/*=============================================*/
/*======== LISTAR  consignatarios=============== */
/*=============================================*/
if (isset($_POST["obtconsignatarios"])) {
    $consignatarios = new AjaxConsignatarios();
    $consignatarios->ajaxObtConsignatarios();
}
/*=============================================*/
/*======== OBT  consignatario=============== */
/*=============================================*/
if (isset($_POST["obtconsignatario"])) {
    $consignatarios = new AjaxConsignatarios();
    $consignatarios->ajaxObtConsignatario();
}
/*=============================================*/
/*======== NEW  consignatario=============== */
/*=============================================*/
if (isset($_POST["nuevoconsignatario"])) {
    $consignatarios = new AjaxConsignatarios();
    $consignatarios->ajaxNewConsignatario();
}
/*=============================================*/
/*======== ACT  consignatario=============== */
/*=============================================*/
if (isset($_POST["actconsignatario"])) {
    $consignatarios = new AjaxConsignatarios();
    $consignatarios->ajaxActConsignatario();
}
/*=============================================*/
/*======== ELI  consignatario=============== */
/*=============================================*/
if (isset($_POST["eliminarconsignatario"])) {
    $consignatarios = new AjaxConsignatarios();
    $consignatarios->ajaxEliminarConsignatario();
}
