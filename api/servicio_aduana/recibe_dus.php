<?php

/**
 * Clase RecibeDUS
 * 
 * Encargada de generar el documento XML para la Declaración Única de Salida (DUS).
 * Implementa la estructura SOAP requerida por el servicio de Aduanas (JAXB).
 * Incluye mecanismos de limpieza de caracteres.
 */
class RecibeDUS
{
    /**
     * @var string Encabezado SOAP del documento XML. Incluye definición de namespaces.
     */
    public $xml_dus_inicio = "<soapenv:Envelope xmlns:soapenv=\"http://schemas.xmlsoap.org/soap/envelope/\" xmlns:elem=\"http://elements.jaxb.dus.mensajeria.aduana.cl\" xmlns:xd=\"http://www.w3.org/2000/09/xmldsig#\">
    <soapenv:Header/>
    <soapenv:Body>
    <elem:DocumentoAduaneroDUS>";

    /**
     * @var string Cierre del documento XML y del sobre SOAP.
     */
    public $xml_dus_fin = "</elem:DocumentoAduaneroDUS>
    </soapenv:Body>
    </soapenv:Envelope>";

    /**
     * Genera el XML completo a partir de un arreglo de datos.
     * Orquesta la construcción de los diferentes nodos según la existencia de datos.
     * 
     * @param array $arreglo_datos Arreglo asociativo con la estructura de datos del DUS.
     * @return string XML generado (SOAP Envelope completo).
     */
    public function obt_xml($arreglo_datos)
    {
        $contenido = "";
        if (array_key_exists("Encabezado",              $arreglo_datos)) $contenido .= $this->obt_nodo("Encabezado",                 $arreglo_datos['Encabezado']);
        if (array_key_exists("Totales",                 $arreglo_datos)) $contenido .= $this->obt_nodo("Totales",                    $arreglo_datos['Totales']);
        if (array_key_exists("Exportador",              $arreglo_datos)) $contenido .= $this->obt_nodo("Exportador",                 $arreglo_datos['Exportador']);
        if (array_key_exists("Consignatario",           $arreglo_datos)) $contenido .= $this->obt_nodo("Consignatario",              $arreglo_datos['Consignatario']);
        if (array_key_exists("DestinoyTransporte",      $arreglo_datos)) $contenido .= $this->obt_nodo("DestinoyTransporte",         $arreglo_datos['DestinoyTransporte']);
        if (array_key_exists("Bultos",                  $arreglo_datos)) $contenido .= $this->obt_nodo_bultos($arreglo_datos['Bultos']);
        if (array_key_exists("Contenedores",            $arreglo_datos)) $contenido .= $this->obt_nodo_contenedores($arreglo_datos['Contenedores']);
        if (array_key_exists("DocumentosDeTransporte",  $arreglo_datos)) $contenido .= $this->obt_nodo_doctos_transp($arreglo_datos['DocumentosDeTransporte']);
        if (array_key_exists("RegimenSuspensivo",       $arreglo_datos)) $contenido .= $this->obt_nodo_regsus("RegimenSuspensivo",     $arreglo_datos['RegimenSuspensivo']);
        if (array_key_exists("AntecedentesFinancieros", $arreglo_datos)) $contenido .= $this->obt_nodo("AntecedentesFinancieros",    $arreglo_datos['AntecedentesFinancieros']);
        if (array_key_exists("Items",                   $arreglo_datos)) $contenido .= $this->obt_nodo_items($arreglo_datos['Items']);
        if (array_key_exists("VistosBuenos",            $arreglo_datos)) $contenido .= $this->obt_nodo_vb($arreglo_datos['VistosBuenos']);
        return  $this->xml_dus_inicio .
            $contenido .
            $this->xml_dus_fin;
    }

    // --- NUEVOS MÉTODOS DE SEGURIDAD (Incremental) --- //

    /**
     * Limpia los datos de entrada para asegurar que sean seguros para XML.
     * Escapa caracteres especiales como &, <, >, ", '
     * 
     * @param string $dato
     * @return string
     */
    private function clean($dato)
    {
        if ($dato === null) return '';
        if (is_array($dato) || is_object($dato)) return ''; // Prevent Fatal Error on accidental arrays
        // ENT_XML1 es mejor para XML, pero requiere PHP 5.4+. Si es muy antiguo usar ENT_QUOTES.
        // Asumiendo PHP moderno por el contexto del user (Mac actual).
        return htmlspecialchars((string)$dato, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Genera el nodo XML para Regimen Suspensivo.
     * 
     * @param string $nombre_nodo Nombre del nodo raíz (ej: RegimenSuspensivo).
     * @param array $arr_datos Datos key-value para los elementos hijos.
     * @return string Fragmento XML generado.
     */
    private function obt_nodo_regsus($nombre_nodo, $arr_datos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:" . $nombre_nodo . ">";

        foreach ($arr_datos as $tag => $dato) {
            $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
        }

        $tag_principal .= "</elem:" . $nombre_nodo . ">";
        return $tag_principal;
    }

    /**
     * Método genérico para generar nodos simples (key-value).
     * Utilizado para Encabezado, Totales, Exportador, etc.
     * 
     * @param string $nombre_nodo Nombre del nodo contenedor.
     * @param array $arr_datos Datos a incluir como elementos hijos.
     * @return string Fragmento XML generado.
     */
    private function obt_nodo($nombre_nodo, $arr_datos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:" . $nombre_nodo . ">";

        foreach ($arr_datos as $tag => $dato) {
            $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
        }

        $tag_principal .= "</elem:" . $nombre_nodo . ">";
        return $tag_principal;
    }

    /**
     * Genera la lista de Bultos.
     * Itera sobre un arreglo de bultos para crear múltiples nodos <elem:Bulto>.
     * 
     * @param array $arr_bultos Lista de bultos.
     * @return string Fragmento XML con la lista de bultos encapsulada en <elem:Bultos>.
     */
    private function obt_nodo_bultos($arr_bultos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:Bultos>";

        foreach ($arr_bultos as $bulto) {
            $tag_principal .= "<elem:Bulto>";

            foreach ($bulto as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:Bulto>";
        }

        $tag_principal .= "</elem:Bultos>";
        return $tag_principal;
    }

    /**
     * Genera la lista de Vistos Buenos.
     * 
     * @param array $arr_bultos Lista de vistos buenos (nota: nombre variable heredado $arr_bultos hace referecia a VB).
     * @return string Fragmento XML con la lista de vistos buenos.
     */
    private function obt_nodo_vb($arr_bultos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:VistosBuenos>";

        foreach ($arr_bultos as $bulto) {
            $tag_principal .= "<elem:VistoBueno>";

            foreach ($bulto as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:VistoBueno>";
        }

        $tag_principal .= "</elem:VistosBuenos>";
        return $tag_principal;
    }

    /**
     * Genera la lista de Contenedores.
     * 
     * @param array $arr_contenedores Lista de contenedores.
     * @return string Fragmento XML con la lista de contenedores.
     */
    private function obt_nodo_contenedores($arr_contenedores)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:Contenedores>";

        foreach ($arr_contenedores as $contenedor) {
            $tag_principal .= "<elem:Contenedor>";

            foreach ($contenedor as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:Contenedor>";
        }

        $tag_principal .= "</elem:Contenedores>";
        return $tag_principal;
    }

    /**
     * Genera la lista de Documentos de Transporte.
     * 
     * @param array $arr_doctos_transp Lista de documentos de transporte.
     * @return string Fragmento XML con los documentos de transporte.
     */
    private function obt_nodo_doctos_transp($arr_doctos_transp)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:DocumentosDeTransporte>";

        foreach ($arr_doctos_transp as $docto_transp) {
            $tag_principal .= "<elem:DocumentoTransporte>";

            foreach ($docto_transp as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:DocumentoTransporte>";
        }

        $tag_principal .= "</elem:DocumentosDeTransporte>";
        return $tag_principal;
    }

    /**
     * Genera la lista de Items.
     * 
     * Procesa la sección <Items> del DUS, iterando sobre cada ítem individual.
     * Esta función maneja lógica específica para sub-elementos complejos definidos en el Anexo 35,
     * específicamente las "Observaciones" y la "ListaDeAtributoProducto".
     * 
     * @param array $arr_items Lista de items del DUS.
     * @return string Fragmento XML con los items.
     */
    private function obt_nodo_items($arr_items)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:Items>";

        foreach ($arr_items as $item) {
            $tag_principal .= "<elem:Item>";

            foreach ($item as $tag => $dato) {

                /* 
                 * Manejo especial para 'Observaciones'.
                 * Según Anexo 35, las observaciones pueden ser múltiples por ítem.
                 * Estructura esperada:
                 * <elem:Observaciones>
                 *   <elem:Observacion>
                 *     <elem:SecuenciaObservacion>...</elem:SecuenciaObservacion>
                 *     <elem:ContenidoObservacion>...</elem:ContenidoObservacion>
                 *   </elem:Observacion>
                 * </elem:Observaciones>
                 */
                if ($tag == 'Observaciones') {
                    $tag_principal .= "<elem:Observaciones>";

                    foreach ($dato as $observacion) {
                        $tag_principal .= "<elem:Observacion>";

                        foreach ($observacion as $tag_obs => $dato_obs) {
                            $tag_principal .= "<elem:" . $tag_obs . ">" . $this->clean($dato_obs) . "</elem:" . $tag_obs . ">";
                        }

                        $tag_principal .= "</elem:Observacion>";
                    }
                    $tag_principal .= "</elem:Observaciones>";

                    /*
                 * Manejo especial para 'ListaDeAtributoProducto'.
                 * Requerido para ciertas mercancías que necesitan describir atributos específicos (ej: N de Serie, Marca, Año).
                 * Referencia Anexo 35 - Atributos de Productos.
                 * Estructura esperada:
                 * <elem:ListaDeAtributoProducto>
                 *   <elem:SecuenciaAtributo>...</elem:SecuenciaAtributo>
                 *   <elem:NombreAtributo>...</elem:NombreAtributo>
                 *   <elem:ValorAtributo>...</elem:ValorAtributo>
                 * </elem:ListaDeAtributoProducto>
                 */
                } else if ($tag == 'ListaDeAtributoProducto') {
                    // Manejo de uno o varios atributos (Fragmentación dinámica)
                    // Si $dato[0] existe, es un arreglo de arreglos (múltiples fragmentos)
                    if (isset($dato[0]) && is_array($dato[0])) {
                        foreach ($dato as $atributo) {
                            $tag_principal .= "<elem:ListaDeAtributoProducto>";
                            foreach ($atributo as $tag_atributo => $dato_atributo) {
                                $tag_principal .= "<elem:" . $tag_atributo . ">" . $this->clean($dato_atributo) . "</elem:" . $tag_atributo . ">";
                            }
                            $tag_principal .= "</elem:ListaDeAtributoProducto>";
                        }
                    } else {
                        // Un solo atributo (arreglo asociativo)
                        $tag_principal .= "<elem:ListaDeAtributoProducto>";
                        foreach ($dato as $tag_atributo => $dato_atributo) {
                            $tag_principal .= "<elem:" . $tag_atributo . ">" . $this->clean($dato_atributo) . "</elem:" . $tag_atributo . ">";
                        }
                        $tag_principal .= "</elem:ListaDeAtributoProducto>";
                    }
                } else {
                    // Elementos estándar del Item (ej: CantidadMercancia, ValorFOB, etc.)
                    $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
                }
            }

            $tag_principal .= "</elem:Item>";
        }

        $tag_principal .= "</elem:Items>";

        return $tag_principal;
    }
}


/**
 * Clase RecibeDUSLEG (Legacy)
 * 
 * Versión heredada de la clase RecibeDUS.
 * Mantiene la lógica original de generación XML pero incorpoar mejoras de seguridad.
 * AHORA INCLUYE las mejoras de seguridad (sanitización/validación) para robustez.
 */
class RecibeDUSLEG
{
    /**
     * @var string Encabezado SOAP del documento XML (Legacy).
     */
    public $xml_dus_inicio = "<soapenv:Envelope xmlns:soapenv=\"http://schemas.xmlsoap.org/soap/envelope/\" xmlns:elem=\"http://elements.jaxb.dus.mensajeria.aduana.cl\" xmlns:xd=\"http://www.w3.org/2000/09/xmldsig#\">
    <soapenv:Header/>
    <soapenv:Body>
    <elem:DocumentoAduaneroDUS>";

    /**
     * @var string Cierre del documento XML y del sobre SOAP (Legacy).
     */
    public $xml_dus_fin = "</elem:DocumentoAduaneroDUS>
    </soapenv:Body>
    </soapenv:Envelope>";

    /**
     * Genera el XML completo a partir de un arreglo de datos (Versión Legacy).
     * Orquesta la construcción de los diferentes nodos según la existencia de datos.
     * 
     * @param array $arreglo_datos Arreglo asociativo con la estructura de datos del DUS.
     * @return string XML generado (SOAP Envelope completo).
     */
    public function obt_xml($arreglo_datos)
    {

        $contenido = "";

        if (array_key_exists("Encabezado",              $arreglo_datos)) $contenido .= $this->obt_nodo("Encabezado",                 $arreglo_datos['Encabezado']);
        if (array_key_exists("Totales",                 $arreglo_datos)) $contenido .= $this->obt_nodo("Totales",                    $arreglo_datos['Totales']);
        if (array_key_exists("Exportador",              $arreglo_datos)) $contenido .= $this->obt_nodo("Exportador",                 $arreglo_datos['Exportador']);
        if (array_key_exists("Consignatario",           $arreglo_datos)) $contenido .= $this->obt_nodo("Consignatario",              $arreglo_datos['Consignatario']);
        if (array_key_exists("DestinoyTransporte",      $arreglo_datos)) $contenido .= $this->obt_nodo("DestinoyTransporte",         $arreglo_datos['DestinoyTransporte']);
        if (array_key_exists("Bultos",                  $arreglo_datos)) $contenido .= $this->obt_nodo_bultos($arreglo_datos['Bultos']);
        if (array_key_exists("Contenedores",            $arreglo_datos)) $contenido .= $this->obt_nodo_contenedores($arreglo_datos['Contenedores']);
        if (array_key_exists("DocumentosDeTransporte",  $arreglo_datos)) $contenido .= $this->obt_nodo_doctos_transp($arreglo_datos['DocumentosDeTransporte']);
        if (array_key_exists("RegimenSuspensivo",       $arreglo_datos)) $contenido .= $this->obt_nodo_regsus("RegimenSuspensivo",     $arreglo_datos['RegimenSuspensivo']);
        if (array_key_exists("AntecedentesFinancieros", $arreglo_datos)) $contenido .= $this->obt_nodo("AntecedentesFinancieros",    $arreglo_datos['AntecedentesFinancieros']);
        if (array_key_exists("Items",                   $arreglo_datos)) $contenido .= $this->obt_nodo_items($arreglo_datos['Items']);
        if (array_key_exists("VistosBuenos",            $arreglo_datos)) $contenido .= $this->obt_nodo_vb($arreglo_datos['VistosBuenos']);

        return  $this->xml_dus_inicio .
            $contenido .
            $this->xml_dus_fin;
    }

    // --- NUEVOS MÉTODOS DE SEGURIDAD (Incremental) ---

    /**
     * Limpia los datos de entrada para asegurar que sean seguros para XML.
     * Escapa caracteres especiales como &, <, >, ", '
     * 
     * @param string $dato
     * @return string
     */
    private function clean($dato)
    {
        if ($dato === null) return '';
        if (is_array($dato) || is_object($dato)) return ''; // Prevent Fatal Error on accidental arrays
        // ENT_XML1 es mejor para XML, pero requiere PHP 5.4+. Si es muy antiguo usar ENT_QUOTES.
        // Asumiendo PHP moderno por el contexto del user (Mac actual).
        return htmlspecialchars((string)$dato, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Genera el nodo XML para Regimen Suspensivo (Legacy).
     * 
     * @param string $nombre_nodo Nombre del nodo raíz.
     * @param array $arr_datos Datos clave-valor.
     * @return string Fragmento XML.
     */
    private function obt_nodo_regsus($nombre_nodo, $arr_datos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:" . $nombre_nodo . ">";

        foreach ($arr_datos as $tag => $dato) {
            $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
        }

        $tag_principal .= "</elem:" . $nombre_nodo . ">";
        return $tag_principal;
    }
    /**
     * Método genérico para generar nodos simples (Legacy).
     * 
     * @param string $nombre_nodo Nombre del nodo contenedor.
     * @param array $arr_datos Datos hijos.
     * @return string Fragmento XML.
     */
    private function obt_nodo($nombre_nodo, $arr_datos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:" . $nombre_nodo . ">";

        foreach ($arr_datos as $tag => $dato) {
            $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
        }

        $tag_principal .= "</elem:" . $nombre_nodo . ">";
        return $tag_principal;
    }


    /**
     * Genera la lista de Bultos (Legacy).
     * 
     * @param array $arr_bultos Lista de bultos.
     * @return string Fragmento XML.
     */
    private function obt_nodo_bultos($arr_bultos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:Bultos>";

        foreach ($arr_bultos as $bulto) {
            $tag_principal .= "<elem:Bulto>";

            foreach ($bulto as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:Bulto>";
        }

        $tag_principal .= "</elem:Bultos>";
        return $tag_principal;
    }

    /**
     * Genera la lista de Vistos Buenos (Legacy).
     * 
     * @param array $arr_bultos (sic) Referencia a lista VB.
     * @return string Fragmento XML.
     */
    private function obt_nodo_vb($arr_bultos)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:VistosBuenos>";

        foreach ($arr_bultos as $bulto) {
            $tag_principal .= "<elem:VistoBueno>";

            foreach ($bulto as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:VistoBueno>";
        }

        $tag_principal .= "</elem:VistosBuenos>";
        return $tag_principal;
    }
    /**
     * Genera la lista de Contenedores (Legacy).
     * 
     * @param array $arr_contenedores Lista de contenedores.
     * @return string Fragmento XML.
     */
    private function obt_nodo_contenedores($arr_contenedores)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:Contenedores>";

        foreach ($arr_contenedores as $contenedor) {
            $tag_principal .= "<elem:Contenedor>";

            foreach ($contenedor as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:Contenedor>";
        }

        $tag_principal .= "</elem:Contenedores>";
        return $tag_principal;
    }


    /**
     * Genera la lista de Documentos de Transporte (Legacy).
     * 
     * @param array $arr_doctos_transp Lista de documentos de transporte.
     * @return string Fragmento XML.
     */
    private function obt_nodo_doctos_transp($arr_doctos_transp)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:DocumentosDeTransporte>";

        foreach ($arr_doctos_transp as $docto_transp) {
            $tag_principal .= "<elem:DocumentoTransporte>";

            foreach ($docto_transp as $tag => $dato) {
                $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
            }

            $tag_principal .= "</elem:DocumentoTransporte>";
        }

        $tag_principal .= "</elem:DocumentosDeTransporte>";
        return $tag_principal;
    }


    /**
     * Genera la lista de Items (Legacy).
     * 
     * Procesa la sección <Items> del DUS, iterando sobre cada ítem individual.
     * Esta función maneja lógica específica para sub-elementos complejos definidos en el Anexo 35,
     * específicamente las "Observaciones" y la "ListaDeAtributoProducto".
     * 
     * @param array $arr_items Lista de items. Cada item es un arreglo asociativo con los datos del item.
     * @return string Fragmento XML con la estructura <elem:Items>...</elem:Items>.
     */
    private function obt_nodo_items($arr_items)
    {
        $tag_principal = "";
        $tag_principal .= "<elem:Items>";

        foreach ($arr_items as $item) {
            $tag_principal .= "<elem:Item>";

            foreach ($item as $tag => $dato) {

                if ($tag == 'Observaciones') {
                    $tag_principal .= "<elem:Observaciones>";

                    foreach ($dato as $observacion) {
                        $tag_principal .= "<elem:Observacion>";

                        foreach ($observacion as $tag_obs => $dato_obs) {
                            $tag_principal .= "<elem:" . $tag_obs . ">" . $this->clean($dato_obs) . "</elem:" . $tag_obs . ">";
                        }

                        $tag_principal .= "</elem:Observacion>";
                    }
                    $tag_principal .= "</elem:Observaciones>";
                } else if ($tag == 'ListaDeAtributoProducto') {

                    // $dato puede ser arreglo asociativo o arreglo de arreglos (multiples)
                    if (isset($dato[0])) {
                        // Arreglo de arreglos
                        foreach ($dato as $atributo) {
                            $tag_principal .= "<elem:ListaDeAtributoProducto>";
                            foreach ($atributo as $tag_atributo => $dato_atributo) {
                                $tag_principal .= "<elem:" . $tag_atributo . ">" . $this->clean($dato_atributo) . "</elem:" . $tag_atributo . ">";
                            }
                            $tag_principal .= "</elem:ListaDeAtributoProducto>";
                        }
                    } else {
                        // Un solo atributo
                        $tag_principal .= "<elem:ListaDeAtributoProducto>";
                        foreach ($dato as $tag_atributo => $dato_atributo) {
                            $tag_principal .= "<elem:" . $tag_atributo . ">" . $this->clean($dato_atributo) . "</elem:" . $tag_atributo . ">";
                        }
                        $tag_principal .= "</elem:ListaDeAtributoProducto>";
                    }
                } else {

                    $tag_principal .= "<elem:" . $tag . ">" . $this->clean($dato) . "</elem:" . $tag . ">";
                }
            }

            $tag_principal .= "</elem:Item>";
        }

        $tag_principal .= "</elem:Items>";
        return $tag_principal;
    }
}
