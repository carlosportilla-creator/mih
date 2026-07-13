<?php 
session_start();
require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxImportacion  
{
    use HttpRequestHandlerTrait;

    public function obtImportaciones()
    {
        echo $this->makeHttpRequest('GET', "importacion");
    }

    public function nuevaImportacion()
    {
        $arreglo = array();
        $i = 0;
        
        // Cabecera
        $arreglo[$i][0] = "rut_importador"; $arreglo[$i++][1] = $_POST["rut_importador"] ?? null;
        $arreglo[$i][0] = "eta_fecha"; $arreglo[$i++][1] = $_POST["eta_fecha"] ?? null;
        $arreglo[$i][0] = "semana_planificacion"; $arreglo[$i++][1] = $_POST["semana_planificacion"] ?? null;
        $arreglo[$i][0] = "estado_operativo"; $arreglo[$i++][1] = $_POST["estado_operativo"] ?? null;
        $arreglo[$i][0] = "fecha_retiro"; $arreglo[$i++][1] = $_POST["fecha_retiro"] ?? null;
        $arreglo[$i][0] = "proforma_id"; $arreglo[$i++][1] = $_POST["proforma_id"] ?? null;
        $arreglo[$i][0] = "tema_regulatorio_id"; $arreglo[$i++][1] = $_POST["tema_regulatorio_id"] ?? null;
        $arreglo[$i][0] = "usuario"; $arreglo[$i++][1] = $_SESSION["idusuario"] ?? 1;

        // Aduana
        $arreglo[$i][0] = "agente_aduana_id"; $arreglo[$i++][1] = $_POST["agente_aduana_id"] ?? null;
        $arreglo[$i][0] = "numero_di"; $arreglo[$i++][1] = $_POST["numero_di"] ?? null;
        $arreglo[$i][0] = "fecha_aceptacion_din"; $arreglo[$i++][1] = $_POST["fecha_aceptacion_din"] ?? null;
        $arreglo[$i][0] = "numero_dapi"; $arreglo[$i++][1] = $_POST["numero_dapi"] ?? null;
        $arreglo[$i][0] = "estado_documental"; $arreglo[$i++][1] = $_POST["estado_documental"] ?? null;

        // Comercial
        $arreglo[$i][0] = "proveedor_id"; $arreglo[$i++][1] = $_POST["proveedor_id"] ?? null;
        $arreglo[$i][0] = "numero_invoice"; $arreglo[$i++][1] = $_POST["numero_invoice"] ?? null;
        $arreglo[$i][0] = "intercom_id"; $arreglo[$i++][1] = $_POST["intercom_id"] ?? null;
        $arreglo[$i][0] = "moneda_id"; $arreglo[$i++][1] = $_POST["moneda_id"] ?? null;
        $arreglo[$i][0] = "valor_total"; $arreglo[$i++][1] = $_POST["valor_total"] ?? null;
        $arreglo[$i][0] = "valor_fob"; $arreglo[$i++][1] = $_POST["valor_fob"] ?? null;
        $arreglo[$i][0] = "consignante"; $arreglo[$i++][1] = $_POST["consignante"] ?? null;

        // Logística
        $arreglo[$i][0] = "tipo_documento_transporte"; $arreglo[$i++][1] = $_POST["tipo_documento_transporte"] ?? null;
        $arreglo[$i][0] = "numero_documento_transporte"; $arreglo[$i++][1] = $_POST["numero_documento_transporte"] ?? null;
        $arreglo[$i][0] = "nave_id"; $arreglo[$i++][1] = $_POST["nave_id"] ?? null;
        $arreglo[$i][0] = "puerto_origen_id"; $arreglo[$i++][1] = $_POST["puerto_origen_id"] ?? null;
        $arreglo[$i][0] = "puerto_destino_id"; $arreglo[$i++][1] = $_POST["puerto_destino_id"] ?? null;
        $arreglo[$i][0] = "tipo_carga_id"; $arreglo[$i++][1] = $_POST["tipo_carga_id"] ?? null;
        $arreglo[$i][0] = "cantidad_bultos"; $arreglo[$i++][1] = $_POST["cantidad_bultos"] ?? null;
        $arreglo[$i][0] = "peso_bruto"; $arreglo[$i++][1] = $_POST["peso_bruto"] ?? null;

        // Financiero
        $arreglo[$i][0] = "valor_cif"; $arreglo[$i++][1] = $_POST["valor_cif"] ?? null;
        $arreglo[$i][0] = "tributos_iva"; $arreglo[$i++][1] = $_POST["tributos_iva"] ?? null;
        $arreglo[$i][0] = "tributos_derechos"; $arreglo[$i++][1] = $_POST["tributos_derechos"] ?? null;
        $arreglo[$i][0] = "estado_pago"; $arreglo[$i++][1] = $_POST["estado_pago"] ?? null;
        $arreglo[$i][0] = "fecha_pago"; $arreglo[$i++][1] = $_POST["fecha_pago"] ?? null;

        // Regulatorio
        $arreglo[$i][0] = "cda_numero"; $arreglo[$i++][1] = $_POST["cda_numero"] ?? null;
        $arreglo[$i][0] = "cda_estado"; $arreglo[$i++][1] = $_POST["cda_estado"] ?? null;
        $arreglo[$i][0] = "observaciones_excepciones"; $arreglo[$i++][1] = $_POST["observaciones_excepciones"] ?? null;

        // Seguro
        $arreglo[$i][0] = "numero_poliza"; $arreglo[$i++][1] = $_POST["numero_poliza"] ?? null;
        $arreglo[$i][0] = "detalle_poliza"; $arreglo[$i++][1] = $_POST["detalle_poliza"] ?? null;
        $arreglo[$i][0] = "tiene_poliza"; $arreglo[$i++][1] = $_POST["tiene_poliza"] ?? null;
        $arreglo[$i][0] = "valor_prima"; $arreglo[$i++][1] = $_POST["valor_prima"] ?? null;

        echo $this->makeHttpRequest('POST', "importacion/create", $arreglo);
    }

    public function mostrarImportacion()
    {
        $id = $_POST["mostrarImportacion"];
        echo $this->makeHttpRequest('GET', "importacion/$id");
    }

    public function actualizarImportacion()
    {
        $id = $_POST["id"];
        $arreglo = array();
        $i = 0;
        
        // Cabecera
        $arreglo[$i][0] = "rut_importador"; $arreglo[$i++][1] = $_POST["rut_importador"] ?? null;
        $arreglo[$i][0] = "eta_fecha"; $arreglo[$i++][1] = $_POST["eta_fecha"] ?? null;
        $arreglo[$i][0] = "semana_planificacion"; $arreglo[$i++][1] = $_POST["semana_planificacion"] ?? null;
        $arreglo[$i][0] = "estado_operativo"; $arreglo[$i++][1] = $_POST["estado_operativo"] ?? null;
        $arreglo[$i][0] = "fecha_retiro"; $arreglo[$i++][1] = $_POST["fecha_retiro"] ?? null;
        $arreglo[$i][0] = "proforma_id"; $arreglo[$i++][1] = $_POST["proforma_id"] ?? null;
        $arreglo[$i][0] = "tema_regulatorio_id"; $arreglo[$i++][1] = $_POST["tema_regulatorio_id"] ?? null;

        // Aduana
        $arreglo[$i][0] = "agente_aduana_id"; $arreglo[$i++][1] = $_POST["agente_aduana_id"] ?? null;
        $arreglo[$i][0] = "numero_di"; $arreglo[$i++][1] = $_POST["numero_di"] ?? null;
        $arreglo[$i][0] = "fecha_aceptacion_din"; $arreglo[$i++][1] = $_POST["fecha_aceptacion_din"] ?? null;

        // Comercial
        $arreglo[$i][0] = "proveedor_id"; $arreglo[$i++][1] = $_POST["proveedor_id"] ?? null;
        $arreglo[$i][0] = "numero_invoice"; $arreglo[$i++][1] = $_POST["numero_invoice"] ?? null;
        $arreglo[$i][0] = "intercom_id"; $arreglo[$i++][1] = $_POST["intercom_id"] ?? null;
        $arreglo[$i][0] = "moneda_id"; $arreglo[$i++][1] = $_POST["moneda_id"] ?? null;
        $arreglo[$i][0] = "valor_total"; $arreglo[$i++][1] = $_POST["valor_total"] ?? null;
        $arreglo[$i][0] = "valor_fob"; $arreglo[$i++][1] = $_POST["valor_fob"] ?? null;
        $arreglo[$i][0] = "consignante"; $arreglo[$i++][1] = $_POST["consignante"] ?? null;

        // Logística
        $arreglo[$i][0] = "tipo_documento_transporte"; $arreglo[$i++][1] = $_POST["tipo_documento_transporte"] ?? null;
        $arreglo[$i][0] = "numero_documento_transporte"; $arreglo[$i++][1] = $_POST["numero_documento_transporte"] ?? null;
        $arreglo[$i][0] = "nave_id"; $arreglo[$i++][1] = $_POST["nave_id"] ?? null;
        $arreglo[$i][0] = "tipo_carga_id"; $arreglo[$i++][1] = $_POST["tipo_carga_id"] ?? null;

        // Financiero
        $arreglo[$i][0] = "valor_cif"; $arreglo[$i++][1] = $_POST["valor_cif"] ?? null;
        $arreglo[$i][0] = "tributos_iva"; $arreglo[$i++][1] = $_POST["tributos_iva"] ?? null;
        $arreglo[$i][0] = "tributos_derechos"; $arreglo[$i++][1] = $_POST["tributos_derechos"] ?? null;
        $arreglo[$i][0] = "estado_pago"; $arreglo[$i++][1] = $_POST["estado_pago"] ?? null;
        $arreglo[$i][0] = "fecha_pago"; $arreglo[$i++][1] = $_POST["fecha_pago"] ?? null;

        // Regulatorio
        $arreglo[$i][0] = "cda_numero"; $arreglo[$i++][1] = $_POST["cda_numero"] ?? null;
        $arreglo[$i][0] = "cda_estado"; $arreglo[$i++][1] = $_POST["cda_estado"] ?? null;
        $arreglo[$i][0] = "observaciones_excepciones"; $arreglo[$i++][1] = $_POST["observaciones_excepciones"] ?? null;

        // Seguro
        $arreglo[$i][0] = "numero_poliza"; $arreglo[$i++][1] = $_POST["numero_poliza"] ?? null;
        $arreglo[$i][0] = "detalle_poliza"; $arreglo[$i++][1] = $_POST["detalle_poliza"] ?? null;
        $arreglo[$i][0] = "tiene_poliza"; $arreglo[$i++][1] = $_POST["tiene_poliza"] ?? null;
        $arreglo[$i][0] = "valor_prima"; $arreglo[$i++][1] = $_POST["valor_prima"] ?? null;

        echo $this->makeHttpRequest('POST', "importacion/update/$id", $arreglo);
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxImportacion();
    if (method_exists(AjaxImportacion::class, $campo)) {  
        $items->$campo(); 
    }
}
