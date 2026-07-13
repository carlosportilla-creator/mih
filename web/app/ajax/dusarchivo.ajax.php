<?php
session_start();

class AjaxDusArchivo {

    /**
     * Lista los archivos DUS llamando a la API.
     */
    public function listarArchivosDUS()
    {
        $fecha_inicio = isset($_POST["fecha_inicio"]) ? $_POST["fecha_inicio"] : "";
        $fecha_fin = isset($_POST["fecha_fin"]) ? $_POST["fecha_fin"] : "";
        $estado = isset($_POST["estado"]) ? $_POST["estado"] : "";

        $url = $_SESSION["rapi"] . '/dusarchivo?fecha_inicio=' . $fecha_inicio . '&fecha_fin=' . $fecha_fin . '&estado=' . $estado;
        
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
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

    /**
     * Procesa la subida de un archivo físico a través de la API.
     */
    public function crearArchivo()
    {
        if(!isset($_FILES["archivo"]) || $_FILES["archivo"]["error"] !== UPLOAD_ERR_OK){
            $error_code = isset($_FILES["archivo"]) ? $_FILES["archivo"]["error"] : 'missing_in_ajax';
            echo json_encode([
                "status" => 400,
                "detalle" => "El servidor AJAX no recibió el archivo correctamente (Error: $error_code)"
            ]);
            return;
        }

        $id_dus = $_POST["id_dus"];
        $tipo_archivo = $_POST["tipo_archivo"];
        
        $curl = curl_init();

        $postFields = [
            'id_dus' => $id_dus,
            'tipo_archivo' => $tipo_archivo,
            'archivo' => new CURLFile($_FILES["archivo"]["tmp_name"], $_FILES["archivo"]["type"], $_FILES["archivo"]["name"])
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => $_SESSION["rapi"] . '/dusarchivo',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $_SESSION["token"]
            ),
        ));

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
            echo json_encode([
                "status" => 500,
                "detalle" => "Error de cURL hacia la API: $error_msg"
            ]);
            curl_close($curl);
            return;
        }
        curl_close($curl);
        echo $response;
    }
} 

if (isset($_POST["listarArchivosDUS"])) {
    $ajax = new AjaxDusArchivo();
    $ajax->listarArchivosDUS();
}

if (isset($_POST["crearArchivo"])) {
    $ajax = new AjaxDusArchivo();
    $ajax->crearArchivo();
}

if (isset($_POST["atPorDeclaracion"])) {
    $id_declaracion = $_POST["id_declaracion"];
    $url = $_SESSION["rapi"] . '/dusarchivo/at-por-declaracion/' . $id_declaracion;
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
        ),
    ));

    $response = curl_exec($curl);
    if (curl_errno($curl)) {
        $error_msg = curl_error($curl);
        echo json_encode([
            "status" => 500,
            "detalle" => "Error de cURL hacia la API: $error_msg"
        ]);
        curl_close($curl);
        return;
    }
    curl_close($curl);
    echo $response;
}
