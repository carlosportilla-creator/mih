# Documentación API V1 - Forma de Pago

## Estado Actual (Legacy)
- **Controlador:** `controlador/Formapago.php`
- **Modelo:** `modelo/formapago.modelo.php`
- **Tabla DB:** `formapago`

## Endpoints

### 1. Obtener todos los registros (`index`)
- **Tipo:** AJAX / Controlador Interno (`FormaPago::index()`)
- **Retorno:** JSON. Array de objetos con `id`, `codigo`, `nombre`, `fecha`, `fechamodificacion`, `usuario` (ID), `nombreusuario` y `estado`.
- **Filtro:** `estado >= 0`.

### 2. Obtener un registro (`show`)
- **Tipo:** AJAX (`FormaPago::show()`)
- **Payload:** `{"formapago": <id>}`
- **Retorno:** JSON con `status: 200` y `detalle` conteniendo el registro exacto. `status: 404` si no se encuentra.

### 3. Crear registro (`create`)
- **Payload (`$_POST`):**
  - `codigo`: string
  - `nombre`: string
  - `usuario`: int
- **Validaciones:** Expresión regular para rechazar caracteres extraños. Validaciones de duplicidad (por `codigo` y `nombre`).
- **Retorno:** JSON con `status: 200` y `detalle` (que contiene el ID insertado) o `status: 404` en caso de error/duplicado.

### 4. Actualizar registro (`update`)
- **Payload (`$_POST`):**
  - `id`: int
  - `codigo`: string
  - `nombre`: string
  - `estado`: int
  - `usuario`: int
- **Retorno:** `"ok"` (texto plano) si es exitoso. `status: 404` en caso de fallo (con `echo json_encode`).

### 5. Eliminar (Borrado lógico) (`delete`)
- **Tipo:** Controlador Interno (`FormaPago::delete()`)
- **Acción:** `UPDATE formapago SET estado = 0 WHERE id = :id`
- **Retorno:** `"ok"` (texto plano) si es exitoso.
