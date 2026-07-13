# Reporte de Línea Base (Fase 0) - Módulo TipoDocumentoPago (V1)

## Ubicación de Archivos Legacy
- **Modelo:** `modelo/tipodocumentopago.modelo.php`
- **Controlador:** `controlador/Tipodocumentopago.php`
- **Tabla DB:** `tipodocumentopago`

## Análisis de Comportamiento Actual

### Estructura de Datos
La tabla maneja los siguientes campos que son interactuados por el backend:
- `id` (INT, autoincremental implícito)
- `tipo` (STRING, `$_POST["tipo"]`)
- `codigo` (STRING, `$_POST["codigo"]`)
- `usuario` (STRING, ID/Nombre de usuario `$_POST["usuario"]`)
- `estado` (INT, 1 Activo, 0 Inactivo)

### Endpoints / Métodos del Controlador
1. **`index()`**: Retorna un listado completo (HTTP 200) extrayendo todos los registros (`SELECT * FROM tipodocumentopago`).
2. **`indexselect()`**: Genera y retorna directamente etiquetas `<option>` HTML para poblar selects dinámicos.
3. **`create($datos)`**:
   - Lee `tipo`, `codigo` y `usuario` desde `$_POST`.
   - Inserta forzando el `estado` = 1.
   - Tras el insert, ejecuta un `SELECT id ... limit 1` para retornar el ID recién creado.
4. **`update($datos)`**:
   - Lee `tipo`, `codigo`, `estado`, `id` y `usuario` desde `$_POST`.
   - Ejecuta un `UPDATE` en los campos `tipo`, `codigo`, `estado`.
5. **`show($id)`**:
   - Retorna un registro buscado por ID.
   - En caso de no hallarlo retorna HTTP 404.
6. **`delete($params)`**:
   - Eliminación lógica. Establece `estado = 0`.

### Validaciones Existentes
- **Reglas Normativas o Tributarias:** Ninguna detectada en el código.
- **Validación de Unicidad:** No hay validación (se puede insertar códigos duplicados).
- **Inyección SQL:** Se utilizan Bind Params de PDO en todos los métodos, por lo que está mínimamente protegido.

### Sistema de Auditoría
- Todos los métodos (excepto en el modelo) invocan a la clase legacy `Log::create(...)` guardando los estados `$antes` y `$despues` de cada transacción.

### Observaciones de Riesgo para la Migración
- No existen validaciones de negocio estrictas. En V2 se debe añadir regex para evitar inyección de caracteres anómalos.
- `indexselect` rompe la arquitectura MVC al generar HTML desde el controlador. En V2 este método no se migrará, ya que el Frontend debe construir los selects nativamente consumiendo el endpoint index normal.
