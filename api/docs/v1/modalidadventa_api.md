# API V1: Modalidad Venta (Legacy)

Documentación de línea base para el módulo **ModalidadVenta** (V1) antes de su migración a V2.

## Endpoints

### 1. Obtener todas las modalidades de venta
- **Método HTTP:** `GET`
- **Ruta:** `/modalidadventa`
- **Controlador:** `Modalidadventa::index()`
- **Respuesta Exitosa (200 OK):**
  ```json
  {
      "status": 200,
      "detalle": [
          {
              "id": 1,
              "nombre": "A Firme",
              "codigo": "1",
              "usuario": "admin",
              "estado": 1
          }
      ]
  }
  ```

### 2. Obtener lista para Select (HTML crudo)
- **Método HTTP:** `GET`
- **Ruta:** Desconocida (Típicamente `/modalidadventa/select` o similar)
- **Controlador:** `Modalidadventa::indexselect()`
- **Respuesta:**
  String con tags `<option>`. No es un JSON.

### 3. Obtener una modalidad de venta por ID
- **Método HTTP:** `GET`
- **Ruta:** `/modalidadventa/{id}`
- **Controlador:** `Modalidadventa::show($id)`
- **Respuesta Exitosa (200 OK):**
  ```json
  {
      "status": 200,
      "detalle": [...]
  }
  ```

### 4. Crear modalidad de venta
- **Método HTTP:** `POST`
- **Ruta:** `/modalidadventa`
- **Controlador:** `Modalidadventa::create()`
- **Payload (`$_POST`):**
  - `nombre` (string)
  - `codigo` (string)
  - `usuario` (string)
- **Respuesta Exitosa (200 OK):**
  Devuelve un array con el `id` recién insertado.

### 5. Actualizar modalidad de venta
- **Método HTTP:** `POST`
- **Ruta:** `/modalidadventa/update` (o PUT `/modalidadventa/{id}`)
- **Controlador:** `Modalidadventa::update()`
- **Payload (`$_POST`):**
  - `id` (int)
  - `nombre` (string)
  - `codigo` (string)
  - `estado` (int)
  - `usuario` (string)
- **Respuesta Exitosa (200 OK):**
  `"ok"`

### 6. Eliminar (Borrado lógico)
- **Método HTTP:** `DELETE`
- **Ruta:** `/modalidadventa/{id}`
- **Controlador:** `Modalidadventa::delete()`
- **Respuesta Exitosa (200 OK):**
  `"Se ha borrado con exito"`

---

## Observaciones Técnicas (Deuda Técnica V1)
1. **Retorno Inconsistente:** El endpoint de actualización (`update`) devuelve el string `"ok"`, mientras que la creación devuelve un array con el ID, lo cual rompe convenciones REST.
2. **Controlador:** El acceso a los datos del payload se realiza directamente a través de superglobales (`$_POST`), exponiendo la API a problemas de seguridad (SQLi, CSRF).
3. **Manejo de Errores:** Errores SQL (como duplicidad) se imprimen crudos mediante `Conexion::conectar()->errorInfo()` en caso de fallos, y los closures de punteros (`$stmt -= null`) presentan errores sintácticos severos bajo PHP 8.x.
4. **Respuesta HTML:** `indexselect` devuelve string HTML en vez de una estructura serializable.
