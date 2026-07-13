# Documentación de Integración: Generación de TXT RAE

## Propósito

Este documento define la arquitectura, estructura técnica y las reglas de negocio utilizadas por MIHSystem (`ReporteRAE.php`) para generar el archivo posicional de Ratificación de Embarque (RAE).
La estructura resultante es consumida por el sistema SAP del cliente y debe cumplir con estrictas reglas de posicionamiento y nomenclatura.

## Arquitectura de Integración (V1)

El proceso de descarga del archivo RAE está dividido en dos capas para garantizar una única fuente de verdad:

1. **Backend (`prod-api-v1`)**: El endpoint `/ratificacionembarque/txt` genera el contenido posicional del archivo y resuelve internamente las homologaciones geográficas requeridas (mediante `PrefixDictionary`). Retorna un objeto **JSON** con la estructura `{"filename": "...", "content": "..."}`.
2. **Frontend Proxy (`prod-client1`)**: Intercepta la petición del usuario y retransmite la solicitud a la API. Al recibir el JSON, inyecta dinámicamente la propiedad `filename` en la cabecera HTTP `Content-Disposition` y entrega el `content` como descarga de texto plano. Esto evita que los clientes dupliquen la lógica de nomenclatura o realicen hardcoding.

## Nomenclatura del Archivo (Filename)

La construcción del nombre del archivo está centralizada en el Backend y obedece al siguiente formato:
`RAE{referencia}{sigla_puerto}.TXT`

- **referencia**: Referencia del exportador (limpiada de guiones y truncada).
- **sigla_puerto**: Resuelto dinámicamente mediante el diccionario centralizado `PrefixDictionary::getPuertoRAE`. 
  - *Ejemplo de excepción*: "San Vicente" (ID 240) se fuerza a **`SV`** en lugar de las dos primeras letras, por imposición de SAP.

## Especificaciones Generales de Generación

- Formato del archivo: Texto plano (TXT) posicional (fixed-width).
- Delimitadores: Ninguno. Los campos se encadenan por su longitud fija.
- Relleno de texto: Alineado a la izquierda, relleno con espacios a la derecha `str_pad(..., " ", STR_PAD_RIGHT)`.
- Relleno numérico: Alineado a la derecha, relleno con ceros a la izquierda `str_pad(..., "0", STR_PAD_LEFT)`.
- Formato de fechas: AAAAMMDD.
- Formato de horas: HH:MM.

## Estructura de Registros

### Registro Tipo 0: Encabezado del Viaje/Nave

Longitud total generada: 41 caracteres.

*Nota:* Por requerimiento específico actual del cliente, la Cabecera no contiene el indicador de tipo de registro (0) y comienza directamente con el año de la temporada. (Ejemplo histórico previo sí contenía el '0', pero actualmente se omite).

*Comportamiento Multi-Puerto:* Si una misma referencia contiene carga asignada a distintos puertos de llegada (destinos), **la estructura completa se itera dentro del mismo archivo**. Esto significa que puede existir múltiples "Registro Tipo 0" intercalados, seguidos por sus respectivos contenedores y patentes asociados a ese destino.

| Origen en MIHSystem (PHP)              | Variable PHP     | Longitud | Formato      | Referencia Cliente (SAP ABAP) |
| -------------------------------------- | ---------------- | -------- | ------------ | ----------------------------- |
| Extraído del año de `fecha_etd`        | `$year`          | 4        | AAAA         | `ctempo(04)`                  |
| `referencia` sin guiones               | `$refStr`        | 4        | Alfanumerico | `c_nave(04)`                  |
| `puerto_origen_id` (Código Homologado) | `$puertoSalida`  | 2        | Alfanumerico | `cptemb(02)`                  |
| `puerto_destino` limpio de chars raros | `$puertoLlegada` | 15       | Alfanumerico | `destin(15)`                  |
| `fecha_etd`                            | `$fechaETD`      | 8        | AAAAMMDD     | `feczar(08)`                  |
| `fecha_eta`                            | `$fechaETA`      | 8        | AAAAMMDD     | `feceta(08)`                  |

### Registro Tipo 1: Detalle de Contenedor y Carga

Longitud total generada: 85 caracteres.
Este registro se repite por cada contenedor o lote asociado a la nave.

| Origen en MIHSystem (PHP)                               | Variable PHP | Longitud | Formato      | Referencia Cliente (SAP ABAP) |
| ------------------------------------------------------- | ------------ | -------- | ------------ | ----------------------------- |
| String fijo (`"1"`)                                     | N/A          | 1        | Constante    | `tipreg(01)`                  |
| `contenedor` sin guiones                                | `$contStr`   | 11       | Alfanumerico | `conten(11)`                  |
| Fijo: `" SOBRE-CUBIERTA 0000000000000000"`              | `$sobrec`    | 32       | Alfanumerico | `sobrec(32)`                  |
| `codigoconsignatario` -> Homologación (`c_cons.codigo`) | `$recib`     | 4        | Alfanumerico | `crecib(04)`                  |
| `especie` (Código Homologado de Especie)                | `$espec`     | 2        | Numerico     | `cespec(02)`                  |
| `arancelvariedad` (Código Homologado de Variedad)       | `$varie`     | 4        | Numerico     | `cvarie(04)`                  |
| Peso Neto Unitario (`totalkn` / `cajas`) en `%05.1fKN`  | `$kn_txt`    | 7        | Numerico     | `kn_txt(07)`                  |

**Nota de Relleno (Padding):**

- El `crecib`, `cespec` y `cvarie` se rellenan **obligatoriamente con ceros a la izquierda** (`STR_PAD_LEFT`).
- El `kn_txt` mantiene formato de peso exacto terminando en `.0KN` o decimal correspondiente (ej: `019.0KN` equivale a **19.0 Kilos Netos Unitarios por caja**). 
  - *Aclaración Histórica*: Anteriormente, el sistema erróneamente pasaba a toneladas el peso total. La especificación real de SAP exige el Kilo Neto Unitario con 1 decimal para cuadrar con el Control de Embarque (FTP).
| Fijo: 4 espacios (`"    "`)                         | `$tvacio`    | 4        | Espacios     | `tvacio(04)`                  |
| `cliente_nombre` cortado a 10                       | `$etique`    | 10       | Alfanumerico | `etique(10)`                  |
| `cajas`                                             | `$cntcaj`    | 6        | Numerico     | `cntcaj(06)`                  |
| `pallets`                                           | `$cntpal`    | 4        | Numerico     | `cntpal(04)`                  |

### Registro Tipo 2: Tiempos Logísticos y Revisiones

Longitud total generada: 61 caracteres.
Detalla las fechas y horas de llegada del camión a puerto.

*Nota Lógica:* Si no existen hitos de embarque separados en BD, el controlador replica la hora de llegada de la guía (`horaguia`) en los campos de revisión, embarque y término para cumplir con la obligatoriedad posicional.

| Origen en MIHSystem (PHP)      | Variable PHP  | Longitud | Formato      | Referencia Cliente (SAP ABAP) |
| ------------------------------ | ------------- | -------- | ------------ | ----------------------------- |
| String fijo (`"2"`)            | N/A           | 1        | Constante    | `tipreg(01)`                  |
| `patente` sin guiones          | `$patenteStr` | 7        | Alfanumerico | `patent(07)`                  |
| `fechaguia` (Fecha de la guía) | `$feclle`     | 8        | AAAAMMDD     | `feclle(08)`                  |
| `horaguia` (Hora de la guía)   | `$horlle`     | 5        | HH:MM        | `horlle(05)`                  |
| Replicado de `$horlle`         | `$horrev`     | 5        | HH:MM        | `horrev(05)`                  |
| Replicado de `$feclle`         | `$fecemb`     | 8        | AAAAMMDD     | `fecemb(08)`                  |
| Replicado de `$horlle`         | `$horemb`     | 5        | HH:MM        | `horemb(05)`                  |
| Replicado de `$horlle`         | `$horter`     | 5        | HH:MM        | `horter(05)`                  |
| Fijo: `"00.00ORIGEN    NO"`    | N/A           | 17       | Alfanumerico | `datfin(17)`                  |
