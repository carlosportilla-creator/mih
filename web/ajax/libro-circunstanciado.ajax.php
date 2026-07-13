<?php  
session_start();  

class AjaxLibroCircunstanciado{   
    /*=============================================  
    /*======== OBTENER LIBRO CIRCUNSTANCIADO ================  
    =============================================*/  
    public function ajaxObtLibroCircunstanciado(){  
        
        $fechaInicio = $_POST["fecha_inicio"] ?? null;
        $fechaFin = $_POST["fecha_fin"] ?? null;

        $curl = curl_init();  
        
        $url = $_SESSION["rapi"] . "/libro-circunstanciado";
        if ($fechaInicio && $fechaFin) {
            $url .= "?fecha_inicio=" . urlencode($fechaInicio) . "&fecha_fin=" . urlencode($fechaFin);
        }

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

    /*=============================================  
    /*======== OBTENER RESUMEN LIBRO ================  
    =============================================*/  
    public function ajaxObtResumenLibro(){  
        
        $fechaInicio = $_POST["fecha_inicio"] ?? null;
        $fechaFin = $_POST["fecha_fin"] ?? null;

        $curl = curl_init();  
        
        $url = $_SESSION["rapi"] . "/libro-circunstanciado/resumen";
        if ($fechaInicio && $fechaFin) {
            $url .= "?fecha_inicio=" . urlencode($fechaInicio) . "&fecha_fin=" . urlencode($fechaFin);
        }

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

    /*=============================================  
    /*======== OBTENER POR CLIENTE ================  
    =============================================*/  
    public function ajaxObtLibroCircunstanciadoPorCliente(){  
        
        $nombreCliente = $_POST["nombre"] ?? null;
        $fechaInicio = $_POST["fecha_inicio"] ?? null;
        $fechaFin = $_POST["fecha_fin"] ?? null;

        if (!$nombreCliente) {
            echo json_encode(array(
                "status" => 400,
                "detalle" => "Nombre de cliente requerido"
            ));
            return;
        }

        $curl = curl_init();  
        
        $url = $_SESSION["rapi"] . "/libro-circunstanciado/cliente/" . urlencode($nombreCliente);
        $params = array();
        if ($fechaInicio) $params[] = "fecha_inicio=" . urlencode($fechaInicio);
        if ($fechaFin) $params[] = "fecha_fin=" . urlencode($fechaFin);
        
        if (!empty($params)) {
            $url .= "?" . implode("&", $params);
        }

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

    /*=============================================  
    /*======== EXPORTAR LIBRO CIRCUNSTANCIADO ================  
    =============================================*/  
    public function ajaxExportarLibroCircunstanciado(){  
        
        $fechaInicio = $_POST["fecha_inicio"] ?? null;
        $fechaFin = $_POST["fecha_fin"] ?? null;

        $curl = curl_init();  
        
        $url = $_SESSION["rapi"] . "/libro-circunstanciado";
        if ($fechaInicio && $fechaFin) {
            $url .= "?fecha_inicio=" . urlencode($fechaInicio) . "&fecha_fin=" . urlencode($fechaFin);
        }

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
          
          // Procesar respuesta para exportar
          $data = json_decode($response, true);
          
          if ($data && $data["status"] == 200 && isset($data["detalle"])) {
              $this->generarExcel($data["detalle"], $fechaInicio, $fechaFin);
          } else {
              echo json_encode(array(
                  "status" => 404,
                  "detalle" => "No se encontraron datos para exportar"
              ));
          }
    }  

    /*=============================================  
    /*======== GENERAR EXCEL ================  
    =============================================*/  
    private function generarExcel($datos, $fechaInicio, $fechaFin) {
        
        // Configurar headers para descarga de Excel
        $filename = "libro_circunstanciado_" . date('Y-m-d_H-i-s') . ".csv";
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Expires: 0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados
        fputcsv($output, array(
            'Cliente',
            'Código Despachador', 
            'Número Aceptación',
            'DUS',
            'Tipo Operación',
            'Fecha Aceptación',
            'Fecha Legalización',
            'Estado',
            'Fecha Provisión Fondos',
            'Monto Provisión Fondos',
            'Fecha Pago Tributos',
            'Observaciones Relevantes'
        ));
        
        // Datos
        foreach ($datos as $registro) {
            fputcsv($output, array(
                $registro['NombreCliente'] ?? '',
                $registro['CodDespachador'] ?? '',
                $registro['NumeroAceptacion'] ?? '',
                $registro['DUS'] ?? '',
                $registro['CodTipoOperacion'] ?? '',
                $registro['FechaAceptacion'] ?? '',
                $registro['FechaLegalizacion'] ?? '',
                $registro['Estado'] ?? '',
                $registro['FechaProvisionFondos'] ?? '',
                $registro['MontoProvisionFondos'] ?? '',
                $registro['FechaPagoTributos'] ?? '',
                $registro['ObservacionesRelevantes'] ?? ''
            ));
        }
        
        fclose($output);
        exit;
    }
} 

/*=============================================*/
/*======== OBTENER LIBRO CIRCUNSTANCIADO ================ */ 
/*=============================================*/
if(isset($_POST["obtlibrocircunstanciado"])){  
    $libroCircunstanciado = new AjaxLibroCircunstanciado();  
    $libroCircunstanciado -> ajaxObtLibroCircunstanciado();  
}  

/*=============================================*/
/*======== OBTENER RESUMEN LIBRO ================ */ 
/*=============================================*/
if(isset($_POST["obtresumenlibro"])){  
    $libroCircunstanciado = new AjaxLibroCircunstanciado();  
    $libroCircunstanciado -> ajaxObtResumenLibro();  
}  

/*=============================================*/
/*======== OBTENER POR CLIENTE ================ */ 
/*=============================================*/
if(isset($_POST["obtlibrocircunstanciadoporcliente"])){  
    $libroCircunstanciado = new AjaxLibroCircunstanciado();  
    $libroCircunstanciado -> ajaxObtLibroCircunstanciadoPorCliente();  
}  

/*=============================================*/
/*======== EXPORTAR LIBRO CIRCUNSTANCIADO ================ */ 
/*=============================================*/
if(isset($_POST["exportarlibrocircunstanciado"])){  
    $libroCircunstanciado = new AjaxLibroCircunstanciado();  
    $libroCircunstanciado -> ajaxExportarLibroCircunstanciado();  
}  
