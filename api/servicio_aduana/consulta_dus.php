<?php

class ConsultaDUS {

    public $xml_dus_inicio = "<soapenv:Envelope xmlns:soapenv=\"http://schemas.xmlsoap.org/soap/envelope/\" xmlns:elem=\"http://elements.jaxb.dus.mensajeria.aduana.cl\">
    <soapenv:Header/>
    <soapenv:Body>
    <elem:ConsultaDus>";

    public $xml_dus_fin = "</elem:ConsultaDus>
    </soapenv:Body>
    </soapenv:Envelope>";

    public function obt_xml($tipo_envio, $cod_despachador, $num_interno){
        $contenido = "";

        $contenido .= "<elem:numeroIntDespacho>$num_interno</elem:numeroIntDespacho>";
        $contenido .= "<elem:despachador>$cod_despachador</elem:despachador>";
        $contenido .= "<elem:TipoEnvio>$tipo_envio</elem:TipoEnvio>";

        return  $this->xml_dus_inicio . 
                $contenido .
                $this->xml_dus_fin;
    }

}