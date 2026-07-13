# Documentación API V1 (Legacy) - Fpgravamenes

## Descripción General
El módulo `fpgravamenes` administra las Formas de Pago de Gravámenes. El controlador legacy `controlador/Fpgravamenes.php` recibe las peticiones y delega en `modelo/fpgravamenes.modelo.php`.

## Endpoints

### 1. Listar Todos
- **Método HTTP:** `GET`
- **Ruta:** `/fpgravamenes` (Asumido desde el enrutador central de MIH)
- **Autorización:** Requerida (JWT en Headers)
- **Parámetros:** Ninguno
- **Respuestas:**
  - `200 OK`: Retorna directamente el JSON Array con todos los registros.
  - `404 Not Found`: `{"status": 404, "total_registros": 0, "detalles": "No hay ningún  registrado"}`

### 2. Ver Registro Único
- **Método HTTP:** `GET`
- **Ruta:** `/fpgravamenes/{id}`
- **Autorización:** Requerida (JWT en Headers)
- **Parámetros:** `id` en la URL.
- **Respuestas:**
  - `200 OK`: `{"status": 200, "detalle": [...]}`
  - `404 Not Found`: `{"status": 404, "total_registros": 0, "detalles": "No hay ningún  registrado"}`

### 3. Crear Registro
- **Método HTTP:** `POST`
- **Ruta:** `/fpgravamenes`
- **Autorización:** Requerida (JWT en Headers)
- **Payload (FormData / `$_POST`):**
  - `codigo`: `int`
  - `tipo`: `string`
  - `sigla`: `string`
  - `usuario`: `int` (ID del creador)
- **Respuestas:**
  - `200 OK`: `{"status": 200, "detalle": [...]}` (Retorna el ID del registro creado).
  - `404 Not Found`: Error de validación regex o error SQL.

### 4. Actualizar Registro
- **Método HTTP:** `PUT`
- **Ruta:** `/fpgravamenes/{id}`
- **Autorización:** Requerida (JWT en Headers)
- **Payload (`x-www-form-urlencoded`):**
  - `codigo`: `int`
  - `tipo`: `string`
  - `sigla`: `string`
- **Respuestas:**
  - `200 OK`: `{"status": 200, "detalle": "Registro exitoso, ha sido actualizado"}`
  - `404 Not Found`: Error de validación regex o error SQL.

### 5. Eliminar Registro
- **Método HTTP:** `DELETE`
- **Ruta:** `/fpgravamenes/{id}`
- **Autorización:** Requerida (JWT en Headers)
- **Parámetros:** `id` en la URL.
- **Respuestas:**
  - `200 OK`: `{"status": 200, "detalle": "Se ha borrado con exito"}`
  - `404 Not Found`: `{"status": 404, "detalle": "No está autorizado para borrar "}`

---

## Arquitectura V1 (Legacy)
```mermaid
sequenceDiagram
    participant Client
    participant FpgravamenesController
    participant ModeloFpgravamenes
    participant Database

    Client->>FpgravamenesController: Solicitud HTTP
    FpgravamenesController->>FpgravamenesController: validar_token()
    FpgravamenesController->>FpgravamenesController: Validar Regex (POST/PUT)
    FpgravamenesController->>ModeloFpgravamenes: Llamar método (create, update, etc)
    ModeloFpgravamenes->>Database: Ejecutar sentencia PDO/SQL
    Database-->>ModeloFpgravamenes: Resultado SQL
    ModeloFpgravamenes-->>FpgravamenesController: Arreglo de resultados o estado
    FpgravamenesController-->>Client: JSON Response
```
