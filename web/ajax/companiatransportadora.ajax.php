<?php
session_start();

//require_once "../Controllers/guzzlecontroladorajax.php";

class AjaxCompaniatransportadora
{
    /*=============================================
    /*======== ELI  companiatransportadora===============
    =============================================*/
    public function ajaxEliminarCompaniatransportadora()
    {

        $uno =  $_POST["id"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/companiatransportadora/" . $uno,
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

      /*======== ACT  companiatransportadora===============
    =============================================*/
    public function ajaxActCompaniatransportadora()
    {

        $nombre =  $_POST["nombre"];
        $abreviatura =  $_POST["abreviatura"];
        $rut =  $_POST["rut"];
        $tipo =  $_POST["tipo"];
        $pais =  $_POST["pais"];
        $id =  $_POST["id"];
        $estado =  $_POST["estado"];
        $usuario =  $_SESSION["idusuario"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/companiatransportadora/" . $id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => 'nombre=' . $nombre . '&abreviatura=' . $abreviatura . '&rut=' . $rut . '&tipo=' . $tipo . '&pais=' . $pais . '&id=' . $id . '&estado=' . $estado . '&usuario=' . $usuario,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }
    /*=============================================
    /*======== OBT  companiatransportadora===============
    =============================================*/
    public function ajaxObtCompaniatransportadora()
    {

        $uno =  $_POST["id"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/companiatransportadora/" . $uno,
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
    /*======== NUEVA  companiatransportadora===============
    =============================================*/
    public function ajaxNewCompaniatransportadora()
    {

        $nombre =  $_POST["nombre"];
        $abreviatura =  $_POST["abreviatura"];
        $rut =  $_POST["rut"];
        $tipo =  $_POST["tipo"];
        $pais =  $_POST["pais"];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/companiatransportadora',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'nombre=' . $nombre . '&abreviatura=' . $abreviatura . '&rut=' . $rut . '&tipo=' . $tipo . '&pais=' . $pais . '&usuario=' . $_SESSION["idusuario"],
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    /*=============================================
    /*======== OBT  companiastransportadoras===============
    =============================================*/
    public function ajaxObtCompaniastransportadoras()
    {

        $uno =  $_POST["id"];


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . "/companiatransportadora/" . $uno,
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



    public function ajaxObtCompanias()
    {
        $comp = new guzzleControlador();

        $respuesta = $comp->index("companiatransportadorahtml");

        echo $respuesta;
    }
}



/*=============================================*/
/*======== NEW  companiatransportadora=============== */
/*=============================================*/
if (isset($_POST["newCompaniatransportadora"])) {
    $companiatransportadora = new AjaxCompaniatransportadora();
    $companiatransportadora->ajaxNewCompaniatransportadora();
}
/*=============================================*/
/*======== OBT  companiatransportadora=============== */
/*=============================================*/
if (isset($_POST["obtCompaniatransportadora"])) {
    $companiatransportadora = new AjaxCompaniatransportadora();
    $companiatransportadora->ajaxObtCompaniatransportadora();
}
/*=============================================*/
/*======== ACT  companiatransportadora=============== */
/*=============================================*/
if (isset($_POST["actCompaniatransportadora"])) {
    $companiatransportadora = new AjaxCompaniatransportadora();
    $companiatransportadora->ajaxActCompaniatransportadora();
}
/*=============================================*/
/*======== ELI  companiatransportadora=============== */
/*=============================================*/
if (isset($_POST["eliminarCompaniatransportadora"])) {
    $companiatransportadora = new AjaxCompaniatransportadora();
    $companiatransportadora->ajaxEliminarCompaniatransportadora();
}

/*=============================================*/
/*======== OBT  companiastransportadoras=============== */
/*=============================================*/
if (isset($_POST["obtCompaniastransportadoras"])) {

    $companiastransportadoras = new AjaxCompaniatransportadora();
    $companiastransportadoras->ajaxObtCompaniastransportadoras();
}

/*=============================================*/
/*======== OBT  companias=============== */
/*=============================================*/
if (isset($_POST["obtCompanias"])) {

    $companiastransportadoras = new AjaxCompaniatransportadora();
    $companiastransportadoras->ajaxObtCompanias();
}
