<?php
session_start();

// Eliminamos los require de Guzzle y Traits ya que no se usarán aquí
 require_once  "../Controllers/guzzlecontroladorajax.php";
 require_once  "../Traits/HttpRequestHandlerTrait.php";

class ParserGuia {
    private $mapaGuias = [
        'dus', 'numero_guia', 'fecha_emision_guia', 
        'ref_exportador', 'moto_nave', 'cod_puerto_emb', 'puerto_emb', 
        'cod_puerto_dest', 'puerto_dest', 'patente', 'cod_inspeccion', 
        'desc_inspeccion', 'folio_sag', 'nombre_planta', 'cod_consignatario', 
        'nombre_consignatario', 'rut_chofer', 'nombre_chofer', 'celular_chofer', 
        'vgm', 'patente_carro'
    ];
    private $mapaAnexo = [
        'numero_guia', 'numero_pallet', 'secuencia_pallet', 'cod_especie',
        'nombre_especie', 'cod_variedad', 'nombre_variedad', 'cod_base_pallet',
        'desc_base_pallet', 'productor', 'etiquetas', 'unidades', 'calibre',
        'categoria', 'kilos_netos', 'kilos_brutos', 'fecha_embalaje',
        'contenedor', 'sello_cia', 'termografo'
    ];
    private $mapaSag = [
        'folio_origen', 'cod_fda_planta', 'patente_camion', 'cod_reg_prov_comuna',
        'nombre_comuna', 'guia', 'cod_especie_sag', 'nombre_especie_sag',
        'cantidad', 'total_kilos_netos', 'tratamiento', 'cod_planta', 'glosa_planta'
    ];
    private $mapaTotales = ['guias', 'pallets', 'cajas'];

    public function procesar($contenido) {
        $lineas = explode("\n", $contenido);
        $resultado = ['guias' => [], 'anexo' => [], 'sag' => [], 'totales' => []];
        $seccionActual = '';

        foreach ($lineas as $linea) {
            $linea = trim($linea);
            if (empty($linea)) continue;
            if (strpos($linea, '[') === 0 && strpos($linea, ']') === strlen($linea) - 1) {
                $seccionActual = strtoupper(trim($linea, '[]'));
                continue;
            }
            switch ($seccionActual) {
                case 'GUIAS':
                    $datos = $this->parsearLinea($linea, $this->mapaGuias);
                    if ($datos) $resultado['guias'][] = $datos;
                    break;
                case 'ANEXO':
                    $datos = $this->parsearLinea($linea, $this->mapaAnexo);
                    if ($datos) $resultado['anexo'][] = $datos;
                    break;
                case 'SAG':
                    $datos = $this->parsearLinea($linea, $this->mapaSag);
                    if ($datos) $resultado['sag'][] = $datos;
                    break;
                case 'TOTALES':
                    $datos = $this->parsearLinea($linea, $this->mapaTotales);
                    if ($datos) $resultado['totales'] = $datos;
                    break;
            }
        }
        return $resultado;
    }

    private function parsearLinea($linea, $columnas) {
        $valores = explode(';', $linea);
        $valores = array_slice($valores, 0, count($columnas));
        if (count($valores) < count($columnas)) {
            $valores = array_pad($valores, count($columnas), null);
        }
        return array_combine($columnas, $valores);
    }
}

class AjaxCargas {
      
    // Ya no usamos el Trait de Guzzle
     use HttpRequestHandlerTrait;

     public function proceso() {
        // Carpeta de origen y destino
        $dir_entrada    = '../../../../public_ftp/frusan/';
        $dir_procesados = '../../../../public_ftp/frusan/procesados/';

        // Crear carpetas si no existen
        if (!file_exists($dir_entrada)) mkdir($dir_entrada, 0777, true);
        if (!file_exists($dir_procesados)) mkdir($dir_procesados, 0777, true);
        
        $archivos = glob($dir_entrada . "*.txt");
        
        if (count($archivos) === 0) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "No hay archivos para procesar."]);
            return;
        }

        // Limitamos a 100 archivos por ejecución
        $archivos_a_procesar = array_slice($archivos, 0, 100);
        $parser = new ParserGuia();
        $resultadoCompleto = [];

        foreach ($archivos_a_procesar as $ruta_archivo) {
            $nombre_archivo = basename($ruta_archivo);
            $contenido = file_get_contents($ruta_archivo);
            
            // Convertir codificación
            $contenido = mb_convert_encoding($contenido, 'UTF-8', 'ISO-8859-1');
            $datosProcesados = $parser->procesar($contenido);

            if (empty($datosProcesados['guias'])) {
                // Opcional: Mover archivos corruptos o vacíos a una carpeta de error 
                // para que no se queden pegados en la entrada
                continue;
            }

            // --- Estructura de datos para el JSON ---
            $archivoData = [
                "archivo" => $nombre_archivo,
                "encabezado" => $this->formatearEstructura($datosProcesados['guias'][0], 'FRUSAN'),
                "anexos" => [],
                "sag" => [],
                "totales" => []
            ];

            foreach ($datosProcesados['anexo'] as $anexo) {
                $archivoData["anexos"][] = $this->formatearEstructura($anexo);
            }

            if (!empty($datosProcesados['sag'])) {
                foreach ($datosProcesados['sag'] as $sagItem) {
                    $archivoData["sag"][] = $this->formatearEstructura($sagItem);
                }
            }

            if (!empty($datosProcesados['totales'])) {
                $archivoData["totales"] = $this->formatearEstructura($datosProcesados['totales']);
            }

            $resultadoCompleto[] = $archivoData;

            // --- PASO CLAVE: MOVER EL ARCHIVO A PROCESADOS ---
            // Definimos la ruta de destino final
            $nueva_ruta = $dir_procesados . $nombre_archivo;
            
            // Intentamos mover el archivo (usamos copy + unlink por si hay problemas de permisos entre discos)
            if (copy($ruta_archivo, $nueva_ruta)) {
                unlink($ruta_archivo);
            } else {
                $archivoData["move_error"] = "Error de permisos: no se pudo mover $nombre_archivo a procesados/";
            }
        }

        // Devolvemos el JSON final al JS
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "data" => $resultadoCompleto
        ]);
    }
 
    public function nuevoencabezado(){
         $campos = [
                 'dus', 'numero_guia', 'fecha_emision_guia', 
        'ref_exportador', 'moto_nave', 'cod_puerto_emb', 'puerto_emb', 
        'cod_puerto_dest', 'puerto_dest', 'patente', 'cod_inspeccion', 
        'desc_inspeccion', 'folio_sag', 'nombre_planta', 'cod_consignatario', 
        'nombre_consignatario', 'rut_chofer', 'nombre_chofer', 'celular_chofer', 
        'vgm', 'patente_carro', 'cliente', 'usuario', 'archivo'
            ];

      
        // 1. Definimos el listado de campos esperados
           

            $arreglo = array();

            // 2. Recorremos el listado y construimos la estructura [índice][0] y [índice][1]
            foreach ($campos as $campo) {
                // Verificamos si el dato existe en el POST, de lo contrario enviamos vacío
                $valor = isset($_POST[$campo]) ? $_POST[$campo] : "";
                
                // Agregamos al arreglo con el formato [campo, valor]
                $arreglo[] = [$campo, $valor];
            }


        echo $this->makeHttpRequest('POST', "controlembarqueencabezadoftp", $arreglo);
        
    }

    public function nuevoanexo(){
       
         $campos = [
               'numero_guia', 'numero_pallet', 'secuencia_pallet', 'cod_especie',
                'nombre_especie', 'cod_variedad', 'nombre_variedad', 'cod_base_pallet',
                'desc_base_pallet', 'productor', 'etiquetas', 'unidades', 'calibre',
                'categoria', 'kilos_netos', 'kilos_brutos', 'fecha_embalaje',
                'contenedor', 'sello_cia', 'termografo', 'idcab'
            ];

      
        // 1. Definimos el listado de campos esperados
           

            $arreglo = array();

            // 2. Recorremos el listado y construimos la estructura [índice][0] y [índice][1]
            foreach ($campos as $campo) {
                // Verificamos si el dato existe en el POST, de lo contrario enviamos vacío
                $valor = isset($_POST[$campo]) ? $_POST[$campo] : "";
                
                // Agregamos al arreglo con el formato [campo, valor]
                $arreglo[] = [$campo, $valor];
            }

           
          echo $this->makeHttpRequest('POST', "ftpdet", $arreglo);
          
    }

    public function nuevoanexo_masivo(){
        $arreglo = array();
        if(isset($_POST['lote'])) {
            $arreglo[] = ['lote', $_POST['lote']];
            echo $this->makeHttpRequest('POST', "ftpdet_masivo", $arreglo);
        } else {
            echo json_encode(['status' => 400, 'detalle' => 'Lote no definido']);
        }
    }

    public function nuevosag(){
       
         $campos = [
                'folio_origen', 'cod_fda_planta', 'patente_camion', 'cod_reg_prov_comuna',
                'nombre_comuna', 'guia', 'cod_especie_sag', 'nombre_especie_sag',
                'cantidad', 'total_kilos_netos', 'tratamiento', 'cod_planta', 'glosa_planta', 'idcab'
                    ];

      
        // 1. Definimos el listado de campos esperados
           

            $arreglo = array();

            // 2. Recorremos el listado y construimos la estructura [índice][0] y [índice][1]
            foreach ($campos as $campo) {
                // Verificamos si el dato existe en el POST, de lo contrario enviamos vacío
                $valor = isset($_POST[$campo]) ? $_POST[$campo] : "";
                
                // Agregamos al arreglo con el formato [campo, valor]
                $arreglo[] = [$campo, $valor];
            }

           
          echo $this->makeHttpRequest('POST', "ftpsagcarga", $arreglo);
          
    }
    public function nuevototal(){
       
         $campos = ['guias', 'pallets', 'cajas', 'idcab' ];

      
        // 1. Definimos el listado de campos esperados
           

            $arreglo = array();

            // 2. Recorremos el listado y construimos la estructura [índice][0] y [índice][1]
            foreach ($campos as $campo) {
                // Verificamos si el dato existe en el POST, de lo contrario enviamos vacío
                $valor = isset($_POST[$campo]) ? $_POST[$campo] : "";
                
                // Agregamos al arreglo con el formato [campo, valor]
                $arreglo[] = [$campo, $valor];
            }

           
          echo $this->makeHttpRequest('POST', "ftptotalescarga", $arreglo);
          
    }
    private function formatearEstructura($arreglo, $cliente = null) {
        if ($cliente) $arreglo['cliente'] = $cliente;
        if (isset($_SESSION["idusuario"])) $arreglo['usuario'] = $_SESSION["idusuario"];

        $resultado = [];
        foreach ($arreglo as $key => $value) {
            $resultado[] = [(string)$key, ($value !== null) ? (string)$value : ""];
        }
        return $resultado;
    }

    public function recargar() {
       
        $nombre_archivo = isset($_POST["archivo"]) ? $_POST["archivo"] : "";
        if (empty($nombre_archivo)) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "Nombre de archivo no proporcionado."]);
            return;
        }

        $dir_entrada    = '../../../../public_ftp/frusan/';
        $dir_procesados = '../../../../public_ftp/frusan/procesados/';
        
        $ruta_archivo = $dir_procesados . $nombre_archivo;
        
        // Si no está en procesados, buscamos en entrada
        if (!file_exists($ruta_archivo)) {
            $ruta_archivo = $dir_entrada . $nombre_archivo;
        }

        if (!file_exists($ruta_archivo)) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "El archivo $nombre_archivo no existe."]);
            return;
        }

        $parser = new ParserGuia();
        $contenido = file_get_contents($ruta_archivo);
        $contenido = mb_convert_encoding($contenido, 'UTF-8', 'ISO-8859-1');
        $datosProcesados = $parser->procesar($contenido);

        if (empty($datosProcesados['guias'])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "Archivo sin datos válidos."]);
            return;
        }

        $archivoData = [
            "archivo" => $nombre_archivo,
            "encabezado" => $this->formatearEstructura($datosProcesados['guias'][0], 'FRUSAN'),
            "anexos" => [],
            "sag" => [],
            "totales" => []
        ];

        foreach ($datosProcesados['anexo'] as $anexo) {
            $archivoData["anexos"][] = $this->formatearEstructura($anexo);
        }

        if (!empty($datosProcesados['sag'])) {
            foreach ($datosProcesados['sag'] as $sagItem) {
                $archivoData["sag"][] = $this->formatearEstructura($sagItem);
            }
        }

        if (!empty($datosProcesados['totales'])) {
            $archivoData["totales"] = $this->formatearEstructura($datosProcesados['totales']);
        }

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "data" => [$archivoData]
        ]);
    }
}

// Ruteador para el llamado AJAX
if (isset($_POST["proceso"])) {
    $instancia = new AjaxCargas();
    $instancia->proceso();
}

// Ruteador para el llamado AJAX
if (isset($_POST["nuevoencabezado"])) {
    
    $instancia = new AjaxCargas();
    $instancia->nuevoencabezado();
}
if (isset($_POST["nuevoanexo"])) {
    
    $instancia = new AjaxCargas();
    $instancia->nuevoanexo();
}

if (isset($_POST["nuevoanexo_masivo"])) {
    $instancia = new AjaxCargas();
    $instancia->nuevoanexo_masivo();
}

if (isset($_POST["nuevosag"])) {
    
    $instancia = new AjaxCargas();
    $instancia->nuevosag();
}

if (isset($_POST["nuevototal"])) {
    
    $instancia = new AjaxCargas();
    $instancia->nuevototal();
}

if (isset($_POST["recargar"])) {
    $instancia = new AjaxCargas();
    $instancia->recargar();
}
