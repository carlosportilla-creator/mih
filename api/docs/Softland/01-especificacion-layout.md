Martín,

A continuación te entrego una **plantilla normalizada profesional en Markdown** para documentar el layout completo del archivo de exportación hacia Softland.

Está diseñada para:

* Evitar agrupaciones
* Forzar 1 fila = 1 campo físico
* Permitir trazabilidad
* Documentar validaciones técnicas
* Servir como especificación implementable

Puedes usarla como base en tu repositorio `/docs/integraciones/softland_layout.md`.

---

# Especificación Técnica – Layout Oficial Exportación Excel Softland

## 1. Información General

| Ítem                | Valor                     |
| ------------------- | ------------------------- |
| Sistema destino     | Softland ERP              |
| Módulo              | Ventas / Facturación      |
| Formato             | XLSX                      |
| Hoja                | Sheet1                    |
| Fila 1              | Encabezados obligatorios  |
| Orden columnas      | Estricto (no modificable) |
| Tipo de carga       | Importación masiva        |
| Versión Layout      | v1.0                      |
| Fecha actualización | YYYY-MM-DD                |
| Responsable         | Área TI                   |

---

# 2. Reglas Técnicas Globales

1. No se permite modificar el orden de columnas.
2. No se permiten fórmulas en ninguna celda.
3. Campos definidos como `VARCHAR` deben forzarse como **Texto** en Excel.
4. Los RUT deben conservar formato con guion y sin autoformato numérico.
5. Los `DECIMAL` deben usar punto como separador decimal.
6. Fechas deben ir en formato `dd-mm-aaaa`.
7. Columnas opcionales deben enviarse vacías si no aplican, nunca eliminarse.

---

# 3. Estructura Normalizada del Layout

> ⚠ Cada fila representa exactamente una columna física del archivo.

| Nº  | Nombre Campo                       | Tipo    | Largo | Obligatorio | Valor Default           | Regla de Negocio     | Origen del Dato       | Validaciones             | Observaciones          |
| --- | ---------------------------------- | ------- | ----- | ----------- | ----------------------- | -------------------- | --------------------- | ------------------------ | ---------------------- |
| 1   | Tipo_de_Documento_de_Venta         | VARCHAR | 1     | Sí          | F                       | Tipo Factura         | Configuración sistema | Debe ser F               | Texto forzado          |
| 2   | Subtipo_del_Documento              | VARCHAR | 1     | Sí          | T                       | Tipo Tributario      | Configuración sistema | Debe ser T               | Texto forzado          |
| 3   | Estado_del_Documento               | VARCHAR | 1     | Sí          | V                       | Documento Vigente    | Sistema               | Solo V permitido         | Texto                  |
| 4   | Bodega_Origen_de_los_Productos     | VARCHAR | 2     | Sí          | 01                      | Bodega fija          | Parametrización       | Debe existir en Softland | Texto                  |
| 5   | Numero_de_Documento                | NUMERIC | 10    | Sí          | —                       | Correlativo interno  | Sistema               | No duplicado             | Sin padding automático |
| 6   | Fecha_de_Generacion_del_Documento  | DATE    | —     | Sí          | —                       | Fecha emisión        | Sistema               | dd-mm-aaaa               | No permitir vacío      |
| 7   | Concepto_del_Documento             | VARCHAR | 2     | Sí          | 01                      | Concepto factura     | Parametrización       | Debe existir en Softland | Texto                  |
| 8   | Fecha_de_Vencimiento_del_Documento | DATE    | —     | Sí          | —                       | Según condición pago | Cálculo sistema       | ≥ Fecha emisión          | Formato fecha          |
| 9   | Observacion                        | VARCHAR | 50    | Sí          | SERVICIO DE EXPORTACION | Glosa fija           | Configuración         | Máx 50 caracteres        | Texto                  |
| 10  | Moneda_del_Documento               | VARCHAR | 3     | Sí          | —                       | CLP / USD            | Documento             | Debe existir en Softland | Texto                  |

---

# 4. Plantilla Base para Resto de Campos

Para continuar con los 155 campos, usar esta estructura repetible:

```
| Nº | Nombre_Campo | Tipo | Largo | Obligatorio | Valor Default | Regla de Negocio | Origen del Dato | Validaciones | Observaciones |
```

---

# 5. Ejemplo Normalizado – Descuentos (SIN AGRUPAR)

❌ Incorrecto:

```
48-57 | Descuentos Generales (1 a 5)
```

✔ Correcto:

| Nº  | Nombre Campo                   | Tipo    | Largo | Obligatorio | Valor Default | Regla              | Origen  | Validaciones | Observaciones |
| --- | ------------------------------ | ------- | ----- | ----------- | ------------- | ------------------ | ------- | ------------ | ------------- |
| 48  | Descuento_General_1_Porcentaje | DECIMAL | 15,2  | No          | 0             | % descuento global | Cálculo | ≥ 0          | Punto decimal |
| 49  | Descuento_General_1_Valor      | DECIMAL | 15,2  | No          | 0             | Monto descuento    | Cálculo | ≥ 0          |               |
| 50  | Descuento_General_2_Porcentaje | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 51  | Descuento_General_2_Valor      | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 52  | Descuento_General_3_Porcentaje | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 53  | Descuento_General_3_Valor      | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 54  | Descuento_General_4_Porcentaje | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 55  | Descuento_General_4_Valor      | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 56  | Descuento_General_5_Porcentaje | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |
| 57  | Descuento_General_5_Valor      | DECIMAL | 15,2  | No          | 0             |                    |         |              |               |

---

# 6. Campos Condicionales (Exportación)

Agregar sección especial:

## Campos Condicionales – Solo Documentos de Exportación

Cada campo debe incluir regla explícita:

| Nº  | Nombre Campo                     | Obligatorio Condicional | Condición                      |
| --- | -------------------------------- | ----------------------- | ------------------------------ |
| 135 | ExportacionPuerto_de_Embarque    | Sí                      | Si TipoDocumento = Exportación |
| 137 | ExportacionPuerto_de_Desembarque | Sí                      | Si Modalidad = Marítima        |

---

# 7. Trazabilidad Técnica

Agregar tabla complementaria:

## Matriz Campo → Modelo Interno

| Campo Softland | Tabla Interna | Campo Interno | Transformación | Observaciones |
| -------------- | ------------- | ------------- | -------------- | ------------- |

---

# 8. Checklist de Validación Pre-Exportación

* [ ] No hay columnas faltantes
* [ ] No hay columnas adicionales
* [ ] No existen celdas con fórmula
* [ ] Tipos correctos
* [ ] RUT en texto
* [ ] Fechas formateadas
* [ ] Decimales con punto
* [ ] Totales cuadran

---

# 9. Control de Versiones

| Versión | Fecha | Cambio | Responsable |
| ------- | ----- | ------ | ----------- |

---

# 10. CAMPOS PARA ARCHIVO EXPORTACION EXCEL SOFTLAND

Martín,

A continuación tienes la **tabla completa expandida desde el campo 1 al 155**, sin agrupaciones, con estructura normalizada y lista para incorporarse directamente en tu repositorio como especificación formal de integración.

> ⚠ Donde la documentación original no definía tipo/largo/obligatoriedad, se deja explícito como `POR DEFINIR` para obligar cierre técnico y evitar ambigüedad en implementación.

---

# Layout Oficial – Archivo Exportación Excel Softland (1–155)

| Nº  | Nombre Campo                                     | Tipo    | Largo       | Obligatorio | Valor Default           | Observaciones               |
| --- | ------------------------------------------------ | ------- | ----------- | ----------- | ----------------------- | --------------------------- |
| 1   | Tipo_de_Documento_de_Venta                       | VARCHAR | 1           | Sí          | F                       | Texto                       |
| 2   | Subtipo_del_Documento                            | VARCHAR | 1           | Sí          | T                       | Texto                       |
| 3   | Estado_del_Documento                             | VARCHAR | 1           | Sí          | V                       | Texto                       |
| 4   | Bodega_Origen_de_los_Productos                   | VARCHAR | 2           | Sí          | 01                      | Texto                       |
| 5   | Numero_de_Documento                              | NUMERIC | 10          | Sí          | —                       | Correlativo                 |
| 6   | Fecha_de_Generacion_del_Documento                | DATE    | —           | Sí          | —                       | dd-mm-aaaa                  |
| 7   | Concepto_del_Documento                           | VARCHAR | 2           | Sí          | 01                      | Texto                       |
| 8   | Fecha_de_Vencimiento_del_Documento               | DATE    | —           | Sí          | —                       | dd-mm-aaaa                  |
| 9   | Observacion                                      | VARCHAR | 50          | Sí          | SERVICIO DE EXPORTACION | Texto                       |
| 10  | Moneda_del_Documento                             | VARCHAR | 3           | Sí          | —                       | Texto                       |
| 11  | Equivalencia_de_la_Moneda_de_Venta_del_Documento | DECIMAL | 15,6        | Sí          | —                       | Punto decimal               |
| 12  | NCredito_por_Devolucion_o_Refacturacion          | VARCHAR | 1           | No          | —                       |                             |
| 13  | Guia_de_Entrada_que_Referencia                   | VARCHAR | 20          | No          | —                       |                             |
| 14  | Motivo_Anulacion                                 | VARCHAR | 100         | No          | —                       |                             |
| 15  | Genera_Guia_de_Entrada                           | VARCHAR | 1           | No          | —                       |                             |
| 16  | Precio_Unitario_para_Guia_de_Entrada             | DECIMAL | 15,2        | No          | —                       |                             |
| 17  | Nro_Documento_que_Referencia                     | VARCHAR | 20          | No          | —                       |                             |
| 18  | Tipo_de_documento_que_referencia                 | VARCHAR | 5           | No          | —                       |                             |
| 19  | Codigo_de_Cliente                                | VARCHAR | 12          | Sí          | —                       | RUT texto                   |
| 20  | Nombre_del_Cliente                               | VARCHAR | 200         | Sí          | —                       |                             |
| 21  | Rut_del_Cliente                                  | VARCHAR | 12          | Sí          | —                       | RUT texto                   |
| 22  | Giro_del_Cliente                                 | VARCHAR | 100         | No          | —                       |                             |
| 23  | Mail_DTE_del_Cliente                             | VARCHAR | 200         | No          | —                       | Email válido                |
| 24  | Direccion_del_Cliente                            | VARCHAR | 200         | Sí          | —                       |                             |
| 25  | N_Direccion_del_Cliente                          | VARCHAR | 10          | No          | —                       |                             |
| 26  | Comuna_del_Cliente                               | VARCHAR | 100         | Sí          | —                       |                             |
| 27  | Ciudad_del_Cliente                               | VARCHAR | 100         | Sí          | —                       |                             |
| 28  | Lugar_del_Documento                              | VARCHAR | 100         | No          | —                       |                             |
| 29  | Direccion_del_Documento                          | VARCHAR | 200         | No          | —                       |                             |
| 30  | Codigo_Comuna_del_Documento                      | VARCHAR | 10          | No          | —                       |                             |
| 31  | Codigo_Ciudad_del_Documento                      | VARCHAR | 10          | No          | —                       |                             |
| 32  | Codigo_Region_del_Documento                      | VARCHAR | 10          | No          | —                       |                             |
| 33  | Codigo_Pais_del_Documento                        | VARCHAR | 5           | No          | —                       |                             |
| 34  | Codigo_Lista_de_Precios                          | VARCHAR | 10          | No          | —                       |                             |
| 35  | Codigo_de_Vendedor                               | VARCHAR | 10          | No          | —                       |                             |
| 36  | Codigo_Centro_de_Costo                           | VARCHAR | 10          | Sí          | 200-004                 | Texto                       |
| 37  | Codigo_Condicion_de_Pago                         | VARCHAR | 2           | Sí          | 02                      | Texto                       |
| 38  | Codigo_de_Distribuidor                           | VARCHAR | 10          | No          | —                       |                             |
| 39  | Nombre_de_Distribuidor                           | VARCHAR | 200         | No          | —                       |                             |
| 40  | Codigo_Lugar_de_Despacho                         | VARCHAR | 10          | No          | —                       | Corregido error tipográfico |
| 41  | Retirado_Por                                     | VARCHAR | 100         | No          | —                       |                             |
| 42  | Patente_del_Camion_de_Despacho                   | VARCHAR | 10          | No          | —                       |                             |
| 43  | Solicitado_Por                                   | VARCHAR | 100         | No          | —                       |                             |
| 44  | Rut_Solicitante                                  | VARCHAR | 12          | No          | —                       |                             |
| 45  | Despachado_Por                                   | VARCHAR | 100         | No          | —                       |                             |
| 46  | Rut_Transportista                                | VARCHAR | 12          | No          | —                       |                             |
| 47  | Cuenta_Contable_para_Notas_de_Debito             | VARCHAR | 20          | No          | —                       |                             |
| 48  | Descuento_General_1_Porcentaje                   | DECIMAL | 15,2        | No          | 0                       |                             |
| 49  | Descuento_General_1_Valor                        | DECIMAL | 15,2        | No          | 0                       |                             |
| 50  | Descuento_General_2_Porcentaje                   | DECIMAL | 15,2        | No          | 0                       |                             |
| 51  | Descuento_General_2_Valor                        | DECIMAL | 15,2        | No          | 0                       |                             |
| 52  | Descuento_General_3_Porcentaje                   | DECIMAL | 15,2        | No          | 0                       |                             |
| 53  | Descuento_General_3_Valor                        | DECIMAL | 15,2        | No          | 0                       |                             |
| 54  | Descuento_General_4_Porcentaje                   | DECIMAL | 15,2        | No          | 0                       |                             |
| 55  | Descuento_General_4_Valor                        | DECIMAL | 15,2        | No          | 0                       |                             |
| 56  | Descuento_General_5_Porcentaje                   | DECIMAL | 15,2        | No          | 0                       |                             |
| 57  | Descuento_General_5_Valor                        | DECIMAL | 15,2        | No          | 0                       |                             |
| 58  | Flete                                            | DECIMAL | 15,2        | No          | 0                       |                             |
| 59  | Embalaje                                         | DECIMAL | 15,2        | No          | 0                       |                             |
| 60  | Codigo_de_Canal_de_Ventas                        | VARCHAR | 10          | No          | —                       |                             |
| 61  | Total_Final                                      | DECIMAL | 15,2        | Sí          | —                       | Debe cuadrar                |
| 62  | Codigo_de_Producto                               | VARCHAR | 10          | Sí          | 001                     | Texto                       |
| 63  | Codigo_Unidad_de_Medida                          | VARCHAR | 10          | Sí          | —                       |                             |
| 64  | Detalle_del_Producto                             | VARCHAR | 700         | Sí          | —                       | Max 700                     |
| 65  | Descripcion_del_Producto                         | VARCHAR | 700         | No          | —                       |                             |
| 66  | Cantidad_Facturada                               | DECIMAL | 15,2        | Sí          | 1                       |                             |
| 67  | Cantidad_Despachada                              | DECIMAL | 15,2        | No          | 1                       |                             |
| 68  | Precio_Unitario_Moneda_Base                      | DECIMAL | 15,2        | Sí          | —                       |                             |
| 69  | Precio_Unitario_Moneda_de_Venta                  | DECIMAL | 15,2        | Sí          | —                       |                             |
| 70  | Equivalencia_de_la_moneda_del_producto_vs_base   | DECIMAL | 15,6        | No          | —                       |                             |
| 71  | Porcentaje_de_Descuento_de_Linea_1               | DECIMAL | 15,2        | No          | 0                       | Punto decimal               |
| 72  | Valor_de_Descuento_de_Linea_1                    | DECIMAL | 15,2        | No          | 0                       |                             |
| 73  | Porcentaje_de_Descuento_de_Linea_2               | DECIMAL | 15,2        | No          | 0                       |                             |
| 74  | Valor_de_Descuento_de_Linea_2                    | DECIMAL | 15,2        | No          | 0                       |                             |
| 75  | Porcentaje_de_Descuento_de_Linea_3               | DECIMAL | 15,2        | No          | 0                       |                             |
| 76  | Valor_de_Descuento_de_Linea_3                    | DECIMAL | 15,2        | No          | 0                       |                             |
| 77  | Porcentaje_de_Descuento_de_Linea_4               | DECIMAL | 15,2        | No          | 0                       |                             |
| 78  | Valor_de_Descuento_de_Linea_4                    | DECIMAL | 15,2        | No          | 0                       |                             |
| 79  | Porcentaje_de_Descuento_de_Linea_5               | DECIMAL | 15,2        | No          | 0                       |                             |
| 80  | Valor_de_Descuento_de_Linea_5                    | DECIMAL | 15,2        | No          | 0                       |                             |
| 81  | Valor_Total_Descuentos_de_Linea                  | DECIMAL | 15,2        | No          | 0                       |                             |
| 82  | Porcentaje_de_credito_Empresas_Constructoras     | DECIMAL | 15,2        | No          | 0                       |                             |
| 83  | Valor_Total_de_Credito_Empresas_Constructoras    | DECIMAL | 15,2        | No          | 0                       |                             |
| 84  | Partida_o_Talla                                  | VARCHAR | 10          | No          | —                       |                             |
| 85  | Pieza_o_Color                                    | VARCHAR | 10          | No          | —                       |                             |
| 86  | Fecha_de_Vencimiento_de_la_Partida_o_Pieza       | DATE    | —           | No          | —                       |                             |
| 87  | Serie                                            | VARCHAR | 10          | No          | —                       |                             |
| 88  | Numero_Nota_de_Venta                             | VARCHAR | 10          | No          | —                       |                             |
| 89  | Identificador_Impresora_Fiscal                   | VARCHAR | 10          | No          | —                       |                             |
| 90  | Conserva_Folio_Asignado_al_DTE                   | VARCHAR | 10          | No          | —                       |                             |
| 91  | Referencia_1_Tipo_Documento_SII                  | VARCHAR | 10          | No          | —                       | Código SII                  |
| 92  | Referencia_1_Descripcion                         | VARCHAR | 100         | No          | —                       |                             |
| 93  | Referencia_1_Numero_Documento                    | VARCHAR | 20          | No          | —                       |                             |
| 94  | Referencia_1_Fecha_Documento                     | DATE    | —           | No          | —                       | dd-mm-aaaa                  |
| 95  | Referencia_1_Codigo_Referencia_Boleta            | VARCHAR | 10          | No          | —                       |                             |
| 96  | Referencia_2_Tipo_Documento_SII                  | VARCHAR | 10          | No          | —                       |                             |
| 97  | Referencia_2_Descripcion                         | VARCHAR | 100         | No          | —                       |                             |
| 98  | Referencia_2_Numero_Documento                    | VARCHAR | 20          | No          | —                       |                             |
| 99  | Referencia_2_Fecha_Documento                     | DATE    | —           | No          | —                       |                             |
| 100 | Referencia_2_Codigo_Referencia_Boleta            | VARCHAR | 10          | No          | —                       |                             |
| 101 | Referencia_3_Tipo_Documento_SII                  | VARCHAR | 10          | No          | —                       |                             |
| 102 | Referencia_3_Descripcion                         | VARCHAR | 100         | No          | —                       |                             |
| 103 | Referencia_3_Numero_Documento                    | VARCHAR | 20          | No          | —                       |                             |
| 104 | Referencia_3_Fecha_Documento                     | DATE    | —           | No          | —                       |                             |
| 105 | Referencia_3_Codigo_Referencia_Boleta            | VARCHAR | 10          | No          | —                       |                             |
| 106 | Referencia_4_Tipo_Documento_SII                  | VARCHAR | 10          | No          | —                       |                             |
| 107 | Referencia_4_Descripcion                         | VARCHAR | 100         | No          | —                       |                             |
| 108 | Referencia_4_Numero_Documento                    | VARCHAR | 20          | No          | —                       |                             |
| 109 | Referencia_4_Fecha_Documento                     | DATE    | —           | No          | —                       |                             |
| 110 | Referencia_4_Codigo_Referencia_Boleta            | VARCHAR | 10          | No          | —                       |                             |
| 111 | Referencia_5_Tipo_Documento_SII                  | VARCHAR | 10          | No          | —                       |                             |
| 112 | Referencia_5_Descripcion                         | VARCHAR | 100         | No          | —                       |                             |
| 113 | Referencia_5_Numero_Documento                    | VARCHAR | 20          | No          | —                       |                             |
| 114 | Referencia_5_Fecha_Documento                     | DATE    | —           | No          | —                       |                             |
| 115 | Referencia_5_Codigo_Referencia_Boleta            | VARCHAR | 10          | No          | —                       |                             |
| 116 | Tipo_de_Transaccion                              | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 117 | Forma_Pago_SII                                   | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 118 | ExportacionIndicador_de_Servicio                 | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 119 | ExportacionForma_de_Pago_Exportacion             | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 120 | ExportacionIdAdicional_Receptor_Extranjero       | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 121 | ExportacionRut_Chofer                            | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 122 | ExportacionNombre_Chofer                         | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 123 | ExportacionModalidad_de_Venta                    | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 124 | ExportacionClausula_de_Exportacion               | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 125 | ExportacionTotal_Clausula_de_Ventas_Exportacion  | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 126 | ExportacionRecargo_sTotal_Clausula_de_Venta      | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 127 | ExportacionVia_de_Transporte                     | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 128 | ExportacionIddel_Medio_de_Transporte             | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 129 | ExportacionRut_Compania_Transportista            | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 130 | ExportacionNombre_Compania_Transportadora        | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 131 | ExportacionIdAdicional_Cia_Transportadora        | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 132 | ExportacionBooking                               | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 133 | ExportacionMotoNave                              | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 134 | ExportacionCodigo_de_Operador                    | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 135 | ExportacionPuerto_de_Embarque                    | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 136 | ExportacionIdAdicional_Puerto_de_Embarque        | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 137 | ExportacionPuerto_de_Desembarque                 | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 138 | ExportacionIdAdicional_Puerto_de_Desembarque     | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 139 | ExportacionTara                                  | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 140 | ExportacionUnidad_de_Medida_Tara                 | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 141 | ExportacionTotal_Peso_Bruto                      | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 142 | ExportacionUnidad_Peso_Bruto                     | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 143 | ExportacionTotal_Peso_Neto                       | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 144 | ExportacionUnidad_Peso_Neto                      | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 145 | ExportacionTotal_Items                           | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 146 | ExportacionTotal_Bultos                          | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 147 | ExportacionTipo_de_Bulto                         | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 148 | ExportacionMarca                                 | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 149 | ExportacionId_Container                          | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 150 | ExportacionSello                                 | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 151 | ExportacionEmisor_Sello                          | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 152 | ExportacionFlete                                 | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 153 | ExportacionSeguro                                | DECIMAL | POR DEFINIR | No          | —                       |                             |
| 154 | ExportacionCodigo_Pais_Receptor                  | VARCHAR | POR DEFINIR | No          | —                       |                             |
| 155 | ExportacionTipo_Moneda_Transaccion               | VARCHAR | POR DEFINIR | No          | —                       |                             |

---
