<?php

declare(strict_types=1);

/**
 * SoftlandAuditor
 * 
 * Clase experta en la validación y auditoría de datos para la exportación masiva
 * hacia Softland ERP (Layout de 170 columnas).
 */
class SoftlandAuditor
{
    private array $layout = [];
    private array $errors = [];

    public function __construct()
    {
        $this->initializeLayout();
    }

    /**
     * Define el diccionario de datos basado en el layout oficial de 170 columnas.
     */
    private function initializeLayout(): void
    {
        $this->layout = [
            1 => ['name' => 'Tipo_de_Documento_de_Venta', 'type' => 'VARCHAR', 'length' => 1, 'required' => true, 'values' => ['F', 'B', 'N', 'D']],
            2 => ['name' => 'Subtipo_del_Documento', 'type' => 'VARCHAR', 'length' => 1, 'required' => true, 'values' => ['A', 'E', 'X', 'T', 'S']],
            3 => ['name' => 'Estado_del_Documento', 'type' => 'VARCHAR', 'length' => 1, 'required' => false, 'values' => ['V', 'P', 'N']],
            4 => ['name' => 'Bodega_Origen_de_los_Productos', 'type' => 'VARCHAR', 'length' => 10, 'required' => true],
            5 => ['name' => 'Numero_de_Documento', 'type' => 'VARCHAR', 'length' => 14, 'required' => true],
            6 => ['name' => 'Fecha_de_Generacion_del_Documento', 'type' => 'DATE', 'length' => 10, 'required' => true],
            7 => ['name' => 'Concepto_del_Documento', 'type' => 'VARCHAR', 'length' => 2, 'required' => true],
            8 => ['name' => 'Fecha_de_Vencimiento_del_Documento', 'type' => 'DATE', 'length' => 10, 'required' => false],
            9 => ['name' => 'Observacion', 'type' => 'VARCHAR', 'length' => 255, 'required' => false],
            10 => ['name' => 'Moneda_del_Documento', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            11 => ['name' => 'Equivalencia_Moneda_Venta_Documento', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            12 => ['name' => 'NCredito_por_Devolucion_o_Refacturacion', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            13 => ['name' => 'Guia_de_Entrada_que_Referencia', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            14 => ['name' => 'Motivo_Anulacion', 'type' => 'NUMERIC', 'length' => 1, 'required' => false],
            15 => ['name' => 'Genera_Guia_de_Entrada', 'type' => 'VARCHAR', 'length' => 1, 'required' => false],
            16 => ['name' => 'Precio_Unitario_para_Guia_de_Entrada', 'type' => 'VARCHAR', 'length' => 1, 'required' => false],
            17 => ['name' => 'Nro_Documento_que_Referencia', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            18 => ['name' => 'Tipo_de_documento_que_referencia', 'type' => 'VARCHAR', 'length' => 1, 'required' => false],
            19 => ['name' => 'Codigo_de_Cliente', 'type' => 'VARCHAR', 'length' => 10, 'required' => false],
            20 => ['name' => 'Nombre_del_Cliente', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            21 => ['name' => 'Rut_del_Cliente', 'type' => 'RUT', 'length' => 20, 'required' => false],
            22 => ['name' => 'Giro_del_Cliente', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            23 => ['name' => 'Mail_DTE_del_Cliente', 'type' => 'VARCHAR', 'length' => 200, 'required' => false],
            24 => ['name' => 'Direccion_del_Cliente', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            25 => ['name' => 'N_Direccion_del_Cliente', 'type' => 'VARCHAR', 'length' => 10, 'required' => false],
            26 => ['name' => 'Comuna_del_Cliente', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            27 => ['name' => 'Ciudad_del_Cliente', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            28 => ['name' => 'Lugar_del_Documento', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            29 => ['name' => 'Direccion_del_Documento', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            30 => ['name' => 'Codigo_Comuna_del_Documento', 'type' => 'VARCHAR', 'length' => 7, 'required' => false],
            31 => ['name' => 'Codigo_Ciudad_del_Documento', 'type' => 'VARCHAR', 'length' => 7, 'required' => false],
            32 => ['name' => 'Codigo_Region_del_Documento', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            33 => ['name' => 'Codigo_Pais_del_Documento', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            34 => ['name' => 'Codigo_Lista_de_Precios', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            35 => ['name' => 'Codigo_de_Vendedor', 'type' => 'VARCHAR', 'length' => 4, 'required' => false],
            36 => ['name' => 'Codigo_Centro_de_Costo', 'type' => 'VARCHAR', 'length' => 8, 'required' => false],
            37 => ['name' => 'Codigo_Condicion_de_Pago', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            38 => ['name' => 'Codigo_de_Distribuidor', 'type' => 'VARCHAR', 'length' => 10, 'required' => false],
            39 => ['name' => 'Nombre_de_Distribuidor', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            40 => ['name' => 'Codigo_Lugar_de_Despacho', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            41 => ['name' => 'Retirado_Por', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            42 => ['name' => 'Patente_del_Camion_de_Despacho', 'type' => 'VARCHAR', 'length' => 9, 'required' => false],
            43 => ['name' => 'Solicitado_Por', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            44 => ['name' => 'Rut_Solicitante', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            45 => ['name' => 'Despachado_Por', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            46 => ['name' => 'Rut_Transportista', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            47 => ['name' => 'Cuenta_Contable_para_Notas_de_Debito', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            48 => ['name' => 'Porcentaje_de_Descuento_1', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            49 => ['name' => 'Valor_de_Descuento_1', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            50 => ['name' => 'Porcentaje_de_Descuento_2', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            51 => ['name' => 'Valor_de_Descuento_2', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            52 => ['name' => 'Porcentaje_de_Descuento_3', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            53 => ['name' => 'Valor_de_Descuento_3', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            54 => ['name' => 'Porcentaje_de_Descuento_4', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            55 => ['name' => 'Valor_de_Descuento_4', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            56 => ['name' => 'Porcentaje_de_Descuento_5', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            57 => ['name' => 'Valor_de_Descuento_5', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            58 => ['name' => 'Flete', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            59 => ['name' => 'Embalaje', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            60 => ['name' => 'Codigo_de_Canal_de_Ventas', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            61 => ['name' => 'Total_Final', 'type' => 'NUMERIC', 'length' => 20, 'required' => false],
            62 => ['name' => 'Ley_Arriendos_Amoblados_Base_Calculo_Iva', 'type' => 'NUMERIC', 'length' => 20, 'required' => false],
            63 => ['name' => 'Ley_Arriendos_Amoblados_IVA', 'type' => 'NUMERIC', 'length' => 20, 'required' => false],
            64 => ['name' => 'Codigo_de_Producto', 'type' => 'VARCHAR', 'length' => 20, 'required' => true],
            65 => ['name' => 'Codigo_Unidad_de_Medida', 'type' => 'VARCHAR', 'length' => 6, 'required' => false],
            66 => ['name' => 'Detalle_del_Producto', 'type' => 'VARCHAR', 'length' => 700, 'required' => false],
            67 => ['name' => 'Descripcion_del_Producto', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            68 => ['name' => 'N_de_linea_Ref_Orden_de_Compra', 'type' => 'VARCHAR', 'length' => 35, 'required' => false],
            69 => ['name' => 'Cantidad_Facturada', 'type' => 'NUMERIC', 'length' => 10, 'required' => true],
            70 => ['name' => 'Cantidad_Despachada', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            71 => ['name' => 'Precio_Unitario_Moneda_Base', 'type' => 'NUMERIC', 'length' => 13, 'required' => false],
            72 => ['name' => 'Precio_Unitario_Moneda_de_Venta', 'type' => 'NUMERIC', 'length' => 13, 'required' => false],
            73 => ['name' => 'Equivalencia_moneda_producto_vs_base', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            74 => ['name' => 'Porcentaje_de_Descuento_de_Linea_1', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            75 => ['name' => 'Valor_de_Descuento_de_Linea_1', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            76 => ['name' => 'Conserva_Folio_Asignado_al_DTE', 'type' => 'VARCHAR', 'length' => 1, 'required' => false],
            77 => ['name' => 'Porcentaje_de_Descuento_de_Linea_2', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            78 => ['name' => 'Valor_de_Descuento_de_Linea_2', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            79 => ['name' => 'Porcentaje_de_Descuento_de_Linea_3', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            80 => ['name' => 'Valor_de_Descuento_de_Linea_3', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            81 => ['name' => 'Porcentaje_de_Descuento_de_Linea_4', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            82 => ['name' => 'Valor_de_Descuento_de_Linea_4', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            83 => ['name' => 'Porcentaje_de_Descuento_de_Linea_5', 'type' => 'DECIMAL', 'length' => 5, 'required' => false],
            84 => ['name' => 'Valor_de_Descuento_de_Linea_5', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            85 => ['name' => 'Valor_Total_Descuentos_de_Linea', 'type' => 'NUMERIC', 'length' => 10, 'required' => false],
            86 => ['name' => 'Porcentaje_credito_Empresas_Constructoras', 'type' => 'NUMERIC', 'length' => 20, 'required' => false],
            87 => ['name' => 'Valor_Total_Credito_Empresas_Constructoras', 'type' => 'NUMERIC', 'length' => 20, 'required' => false],
            88 => ['name' => 'Partida_o_Talla', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            89 => ['name' => 'Pieza_o_Color', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            90 => ['name' => 'Fecha_Vencimiento_Partida_Pieza', 'type' => 'DATE', 'length' => 10, 'required' => false],
            91 => ['name' => 'Serie', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            92 => ['name' => 'Numero_Nota_de_Venta', 'type' => 'NUMERIC', 'length' => 9, 'required' => false],
            93 => ['name' => 'Identificador_Impresora_Fiscal', 'type' => 'NUMERIC', 'length' => 2, 'required' => false],
            94 => ['name' => 'Referencia_1_Tipo_Documento_SII', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            95 => ['name' => 'Referencia_1_Descripcion', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            96 => ['name' => 'Referencia_1_Numero_Documento', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            97 => ['name' => 'Referencia_1_Fecha_Documento', 'type' => 'DATE', 'length' => 10, 'required' => false],
            98 => ['name' => 'Referencia_1_Codigo_Referencia_Boleta', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            99 => ['name' => 'Referencia_1_Razon_Referencia', 'type' => 'VARCHAR', 'length' => 90, 'required' => false],
            100 => ['name' => 'Referencia_2_Tipo_Documento_SII', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            101 => ['name' => 'Referencia_2_Descripcion', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            102 => ['name' => 'Referencia_2_Numero_Documento', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            103 => ['name' => 'Referencia_2_Fecha_Documento', 'type' => 'DATE', 'length' => 10, 'required' => false],
            104 => ['name' => 'Referencia_2_Codigo_Referencia_Boleta', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            105 => ['name' => 'Referencia_2_Razon_Referencia', 'type' => 'VARCHAR', 'length' => 90, 'required' => false],
            106 => ['name' => 'Referencia_3_Tipo_Documento_SII', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            107 => ['name' => 'Referencia_3_Descripcion', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            108 => ['name' => 'Referencia_3_Numero_Documento', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            109 => ['name' => 'Referencia_3_Fecha_Documento', 'type' => 'DATE', 'length' => 10, 'required' => false],
            110 => ['name' => 'Referencia_3_Codigo_Referencia_Boleta', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            111 => ['name' => 'Referencia_3_Razon_Referencia', 'type' => 'VARCHAR', 'length' => 90, 'required' => false],
            112 => ['name' => 'Referencia_4_Tipo_Documento_SII', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            113 => ['name' => 'Referencia_4_Descripcion', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            114 => ['name' => 'Referencia_4_Numero_Documento', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            115 => ['name' => 'Referencia_4_Fecha_Documento', 'type' => 'DATE', 'length' => 10, 'required' => false],
            116 => ['name' => 'Referencia_4_Codigo_Referencia_Boleta', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            117 => ['name' => 'Referencia_4_Razon_Referencia', 'type' => 'VARCHAR', 'length' => 90, 'required' => false],
            118 => ['name' => 'Referencia_5_Tipo_Documento_SII', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            119 => ['name' => 'Referencia_5_Descripcion', 'type' => 'VARCHAR', 'length' => 60, 'required' => false],
            120 => ['name' => 'Referencia_5_Numero_Documento', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            121 => ['name' => 'Referencia_5_Fecha_Documento', 'type' => 'DATE', 'length' => 10, 'required' => false],
            122 => ['name' => 'Referencia_5_Codigo_Referencia_Boleta', 'type' => 'VARCHAR', 'length' => 18, 'required' => false],
            123 => ['name' => 'Referencia_5_Razon_Referencia', 'type' => 'VARCHAR', 'length' => 90, 'required' => false],
            124 => ['name' => 'Manejo_Madera_Comuna_Rol_Predial', 'type' => 'NUMERIC', 'length' => 6, 'required' => false],
            125 => ['name' => 'Manejo_Madera_Codigo_Plan_Manejo_Conaf', 'type' => 'VARCHAR', 'length' => 40, 'required' => false],
            126 => ['name' => 'Manejo_Madera_Latitud', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            127 => ['name' => 'Manejo_Madera_Longitud', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            128 => ['name' => 'Manejo_Madera_Manzana_Rol_Origen', 'type' => 'NUMERIC', 'length' => 6, 'required' => false],
            129 => ['name' => 'Manejo_Madera_Sistema_Referencia', 'type' => 'NUMERIC', 'length' => 1, 'required' => false],
            130 => ['name' => 'Manejo_Madera_Predial_Rol_Origen', 'type' => 'NUMERIC', 'length' => 6, 'required' => false],
            131 => ['name' => 'Tipo_de_Transaccion', 'type' => 'NUMERIC', 'length' => 1, 'required' => false],
            132 => ['name' => 'Forma_de_Pago_SII', 'type' => 'NUMERIC', 'length' => 1, 'required' => false],
            133 => ['name' => 'Exportacion_Indicador_de_Servicio', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            134 => ['name' => 'Exportacion_Forma_de_Pago', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            135 => ['name' => 'Exportacion_Id_Adicional_Receptor_Extranjero', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            136 => ['name' => 'Exportacion_Rut_Chofer', 'type' => 'VARCHAR', 'length' => 10, 'required' => false],
            137 => ['name' => 'Exportacion_Nombre_Chofer', 'type' => 'VARCHAR', 'length' => 30, 'required' => false],
            138 => ['name' => 'Exportacion_Modalidad_de_Venta', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            139 => ['name' => 'Exportacion_Clausula_de_Exportacion', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            140 => ['name' => 'Exportacion_Total_Clausula_Ventas_Exportacion', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            141 => ['name' => 'Exportacion_Recargo_s_Total_Clausula_Venta', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            142 => ['name' => 'Exportacion_Via_de_Transporte', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            143 => ['name' => 'Exportacion_Id_del_Medio_de_Transporte', 'type' => 'VARCHAR', 'length' => 40, 'required' => false],
            144 => ['name' => 'Exportacion_Rut_Compania_Transportista', 'type' => 'VARCHAR', 'length' => 10, 'required' => false],
            145 => ['name' => 'Exportacion_Nombre_Compania_Transportadora', 'type' => 'VARCHAR', 'length' => 40, 'required' => false],
            146 => ['name' => 'Exportacion_Id_Adicional_Cia_Transportadora', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            147 => ['name' => 'Exportacion_Booking', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            148 => ['name' => 'Exportacion_MotoNave', 'type' => 'VARCHAR', 'length' => 40, 'required' => false],
            149 => ['name' => 'Exportacion_Codigo_de_Operador', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            150 => ['name' => 'Exportacion_Puerto_de_Embarque', 'type' => 'VARCHAR', 'length' => 4, 'required' => false],
            151 => ['name' => 'Exportacion_Id_Adicional_Puerto_Embarque', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            152 => ['name' => 'Exportacion_Puerto_de_Desembarque', 'type' => 'VARCHAR', 'length' => 4, 'required' => false],
            153 => ['name' => 'Exportacion_Id_Adicional_Puerto_Desembarque', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            154 => ['name' => 'Exportacion_Tara', 'type' => 'NUMERIC', 'length' => 4, 'required' => false],
            155 => ['name' => 'Exportacion_Unidad_de_Medida_Tara', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            156 => ['name' => 'Exportacion_Total_Peso_Bruto', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            157 => ['name' => 'Exportacion_Unidad_Peso_Bruto', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            158 => ['name' => 'Exportacion_Total_Peso_Neto', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            159 => ['name' => 'Exportacion_Unidad_Peso_Neto', 'type' => 'VARCHAR', 'length' => 2, 'required' => false],
            160 => ['name' => 'Exportacion_Total_Items', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            161 => ['name' => 'Exportacion_Total_Bultos', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            162 => ['name' => 'Exportacion_Tipo_de_Bulto', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            163 => ['name' => 'Exportacion_Marca', 'type' => 'VARCHAR', 'length' => 255, 'required' => false],
            164 => ['name' => 'Exportacion_Id_Container', 'type' => 'VARCHAR', 'length' => 25, 'required' => false],
            165 => ['name' => 'Exportacion_Sello', 'type' => 'VARCHAR', 'length' => 20, 'required' => false],
            166 => ['name' => 'Exportacion_Emisor_Sello', 'type' => 'VARCHAR', 'length' => 70, 'required' => false],
            167 => ['name' => 'Exportacion_Flete', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            168 => ['name' => 'Exportacion_Seguro', 'type' => 'NUMERIC', 'length' => 8, 'required' => false],
            169 => ['name' => 'Exportacion_Codigo_Pais_Receptor', 'type' => 'VARCHAR', 'length' => 3, 'required' => false],
            170 => ['name' => 'Exportacion_Tipo_Moneda_Transaccion', 'type' => 'VARCHAR', 'length' => 15, 'required' => false],
        ];
    }

    /**
     * Valida una fila completa de 170 columnas.
     * 
     * @param int $rowIndex Índice de la fila para referenciar en errores.
     * @param array $row Array asociativo o indexado con los datos de la fila.
     * @return bool True si es válida, False si tiene errores (registrados en $this->errors).
     */
    public function validateRow(int $rowIndex, array $row): bool
    {
        $isValid = true;

        foreach ($this->layout as $pos => $config) {
            // El layout es 1-based. Accedemos directamente a la posición.
            $value = $row[$pos] ?? null;
            $fieldName = $config['name'];

            // 1. Validar Obligatoriedad
            if ($config['required'] && ($value === null || $value === '')) {
                $this->addError($rowIndex, $pos, $fieldName, "Campo obligatorio vacío.");
                $isValid = false;
                continue;
            }

            if ($value === null || $value === '') {
                continue; // Opcional y vacío, saltar el resto de validaciones
            }

            // 2. Validar Largo Máximo
            if (strlen((string)$value) > $config['length']) {
                $this->addError($rowIndex, $pos, $fieldName, "Excede el largo máximo ({$config['length']}).");
                $isValid = false;
            }

            // 3. Validar Tipos y Formatos Específicos
            switch ($config['type']) {
                case 'DATE':
                    if (!$this->isDateValid((string)$value)) {
                        $this->addError($rowIndex, $pos, $fieldName, "Formato de fecha inválido. Se espera dd/mm/aaaa.");
                        $isValid = false;
                    }
                    break;

                case 'NUMERIC':
                    if (!is_numeric($value)) {
                        $this->addError($rowIndex, $pos, $fieldName, "Debe ser un valor numérico.");
                        $isValid = false;
                    }
                    break;

                case 'RUT':
                    if (!$this->isRutValid((string)$value)) {
                        $this->addError($rowIndex, $pos, $fieldName, "Formato de RUT inválido. Debe incluir guion y sin puntos.");
                        $isValid = false;
                    }
                    break;
            }

            // 4. Validar Valores Permitidos
            if (isset($config['values']) && !in_array($value, $config['values'], true)) {
                $valuesList = implode(', ', $config['values']);
                $this->addError($rowIndex, $pos, $fieldName, "Valor '{$value}' no permitido. Opciones: [{$valuesList}]");
                $isValid = false;
            }
        }

        return $isValid;
    }

    /**
     * Valida si una fecha cumple con el formato dd/mm/aaaa.
     */
    private function isDateValid(string $date): bool
    {
        if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            return false;
        }
        [$d, $m, $y] = explode('/', $date);
        return checkdate((int)$m, (int)$d, (int)$y);
    }

    /**
     * Valida si un RUT tiene el formato correcto (12345678-K).
     */
    private function isRutValid(string $rut): bool
    {
        return (bool)preg_match('/^\d{7,8}-[\dKk]{1}$/', $rut);
    }

    /**
     * Registra un error en el log interno.
     */
    private function addError(int $row, int $col, string $field, string $reason): void
    {
        $this->errors[] = [
            'fila' => $row,
            'columna' => $col,
            'campo' => $field,
            'motivo' => $reason
        ];
    }

    /**
     * Retorna todos los errores encontrados.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Retorna un array con los nombres de las 170 columnas para generar la cabecera.
     */
    public function getLayoutHeaders(): array
    {
        $headers = [];
        for ($i = 1; $i <= 170; $i++) {
            $headers[$i] = $this->layout[$i]['name'] ?? "Columna_$i";
        }
        return $headers;
    }

    /**
     * Limpia y formatea un valor numérico.
     */
    public static function cleanNumeric($value): string
    {
        return preg_replace('/[^0-9.]/', '', (string)$value) ?: '0';
    }
}
