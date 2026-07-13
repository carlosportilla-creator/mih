# API Modalidad de Venta (V2)

## Información General
- **Módulo:** ModalidadVenta
- **Ruta Base:** `/v2/modalidadventa`
- **Framework:** FastRoute + Eloquent ORM
- **Tabla:** `modalidadventa`

## Endpoints

### 1. Listar Todo
- **Método:** GET
- **Ruta:** `/v2/modalidadventa`
- **Descripción:** Devuelve todos los registros, ordenados por ID de forma descendente.
- **Respuesta Exitosa:** `200 OK` con un array de objetos.
- **Respuesta Fallida:** `404 Not Found` si no hay registros.

### 2. Mostrar Registro
- **Método:** GET
- **Ruta:** `/v2/modalidadventa/{id}`
- **Descripción:** Devuelve un registro específico basado en el ID.
- **Parámetros URL:** `id` (entero).
- **Respuesta Exitosa:** `200 OK` con un array contenedor de un objeto.
- **Respuesta Fallida:** `404 Not Found`.

### 3. Crear Registro
- **Método:** POST
- **Ruta:** `/v2/modalidadventa`
- **Descripción:** Crea un nuevo registro. El campo `usuario` se obtiene automáticamente del JWT token.
- **Payload Requerido:**
  ```json
  {
      "nombre": "String",
      "codigo": "String"
  }
  ```
- **Respuesta Exitosa:** `200 OK` retornando `[{"id": X}]`.
- **Respuesta Fallida:** `404 Not Found`.

### 4. Actualizar Registro
- **Método:** POST
- **Ruta:** `/v2/modalidadventa/update`
- **Descripción:** Actualiza un registro existente.
- **Payload Requerido:**
  ```json
  {
      "id": "Integer",
      "nombre": "String",
      "codigo": "String",
      "estado": "Integer"
  }
  ```
- **Respuesta Exitosa:** `200 OK` con el mensaje `"ok"`.
- **Respuesta Fallida:** `404 Not Found` si el registro no existe.

### 5. Eliminar (Borrado Lógico)
- **Método:** DELETE
- **Ruta:** `/v2/modalidadventa/{id}`
- **Descripción:** Cambia el `estado` del registro a 0.
- **Respuesta Exitosa:** `200 OK`.
- **Respuesta Fallida:** `404 Not Found`.
