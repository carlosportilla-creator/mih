<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . "/../app/Controllers/guzzlecontroladorajax.php";
require_once  __DIR__ . "/../app/Traits/HttpRequestHandlerTrait.php";
// Clase Parser incluida para la lógica interna de procesamiento
class ParserGuia
{
    private $mapaGuias = [
        'dus',
        'numero_guia',
        'fecha_emision',
        'ref_exportador',
        'moto_nave',
        'cod_puerto_emb',
        'puerto_emb',
        'cod_puerto_dest',
        'puerto_dest',
        'patente',
        'cod_inspeccion',
        'desc_inspeccion',
        'folio_sag',
        'nombre_planta',
        'cod_consignatario',
        'nombre_consignatario',
        'rut_chofer',
        'nombre_chofer',
        'celular_chofer',
        'vgm',
        'patente_carro'
    ];
    private $mapaAnexo = [
        'numero_guia',
        'numero_pallet',
        'secuencia_pallet',
        'cod_especie',
        'nombre_especie',
        'cod_variedad',
        'nombre_variedad',
        'cod_base_pallet',
        'desc_base_pallet',
        'productor',
        'etiquetas',
        'unidades',
        'calibre',
        'categoria',
        'kilos_netos',
        'kilos_brutos',
        'fecha_embalaje',
        'contenedor',
        'sello_cia',
        'termografo'
    ];
    private $mapaSag = [
        'folio_origen',
        'cod_fda_planta',
        'patente_camion',
        'cod_reg_prov_comuna',
        'nombre_comuna',
        'guia',
        'cod_especie_sag',
        'nombre_especie_sag',
        'cantidad',
        'total_kilos_netos',
        'tratamiento',
        'cod_planta',
        'glosa_planta'
    ];
    private $mapaTotales = ['guias', 'pallets', 'cajas'];

    public function procesar($contenido)
    {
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

    private function parsearLinea($linea, $columnas)
    {
        $valores = explode(';', $linea);
        $valores = array_slice($valores, 0, count($columnas));
        if (count($valores) < count($columnas)) {
            $valores = array_pad($valores, count($columnas), null);
        }
        return array_combine($columnas, $valores);
    }
}

class AjaxCargas
{

    use HttpRequestHandlerTrait;

    public function proceso()
    {
        $response = ["status" => "success", "procesados" => [], "logs" => [], "errores" => []];

        // Configuración de Sesión para el Controlador Guzzle
        // Se asume que estos valores vienen por POST o ya están en sesión
        if (isset($_POST["idtoken"])) $_SESSION["token"] = $_POST["idtoken"];
        $_SESSION["rapi"] = "http://api-v1.mihsystem.cl";

        $ftp_client = "FRUSAN";
        $dir_entrada   = '../../../public_ftp/frusan/';
        $dir_procesados = '../../../public_ftp/frusan/procesados/';

        if (!file_exists($dir_entrada)) mkdir($dir_entrada, 0777, true);
        if (!file_exists($dir_procesados)) mkdir($dir_procesados, 0777, true);

        $archivos = glob($dir_entrada . "*.txt");
        if (count($archivos) === 0) {
            $response['logs'][] = "No hay archivos para procesar.";
            echo json_encode($response);
            return;
        }

        $archivos_a_procesar = array_slice($archivos, 0, 100);
        $parser = new ParserGuia();

        foreach ($archivos_a_procesar as $ruta_archivo) {
            $nombre_archivo = basename($ruta_archivo);
            $contenido = file_get_contents($ruta_archivo);
            $contenido = mb_convert_encoding($contenido, 'UTF-8', 'ISO-8859-1');
            $datosProcesados = $parser->procesar($contenido);

            if (empty($datosProcesados['guias'])) continue;

            // 1. ENVIAR ENCABEZADO
            $cabecera = $datosProcesados['guias'][0];
            $cabecera['cliente'] = 'FRUSAN';

            $dataEncabezado = $this->formatearParaGuzzle($cabecera);
            $resEncabezado = $this->makeHttpRequest('POST', 'controlembarqueencabezadoftp', $dataEncabezado);
            $jsonEncabezado = json_decode($resEncabezado);

            if (!isset($jsonEncabezado->detalle[0]->id)) {
                $response['errores'][] = "Error al obtener ID para archivo: $nombre_archivo";
                continue;
            }

            $idfinal = $jsonEncabezado->detalle[0]->id;

            // 2. ENVIAR ANEXOS (MASIVO)
            if (!empty($datosProcesados['anexo'])) {
                $anexos = [];
                foreach ($datosProcesados['anexo'] as $anexo) {
                    $anexo['idcab'] = $idfinal;
                    $anexos[] = $anexo;
                }
                $dataAnexos = [['lote', json_encode($anexos)]];
                $resAnexos = $this->makeHttpRequest('POST', 'ftpdet_masivo', $dataAnexos);
                $jsonAnexos = json_decode($resAnexos, true);
                if (isset($jsonAnexos['status']) && $jsonAnexos['status'] != 200) {
                    $response['errores'][] = "Error al procesar anexos para archivo: $nombre_archivo - " . json_encode($jsonAnexos);
                }
            }

            // 3. ENVIAR SAG
            if (!empty($datosProcesados['sag'])) {
                $sag = $datosProcesados['sag'][0];
                $sag['idcab'] = $idfinal;
                $dataSag = $this->formatearParaGuzzle($sag);
                $this->makeHttpRequest('POST', 'ftpsagcarga', $dataSag);
            }

            // 4. ENVIAR TOTALES
            if (!empty($datosProcesados['totales'])) {
                $totales = $datosProcesados['totales'];
                $totales['idcab'] = $idfinal;
                $dataTotales = $this->formatearParaGuzzle($totales);
                $this->makeHttpRequest('POST', 'ftptotalescarga', $dataTotales);
            }

            // Mover archivo
            rename($ruta_archivo, $dir_procesados . $nombre_archivo);
            $response['procesados'][] = $nombre_archivo;
            $response['logs'][] = "Archivo $nombre_archivo procesado con éxito. ID: $idfinal";
        }

        echo json_encode($response);
    }

    /**
     * Auxiliar para convertir array asociativo al formato [ ['campo', 'valor'], ... ]
     * que requiere el método createDatos de guzzleControlador.
     */
    private function formatearParaGuzzle($arreglo)
    {
        $resultado = [];
        foreach ($arreglo as $key => $value) {
            $resultado[] = [$key, $value];
        }
        return $resultado;
    }
}

// Ejecución segura de métodos (Whitelist)
$metodos_permitidos = ['proceso'];

foreach ($_POST as $campo => $valor) {
    if (in_array($campo, $metodos_permitidos)) {
        $items = new AjaxCargas();
        $items->$campo();
    }
}
