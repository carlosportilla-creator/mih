# Documentación API V2 (FastRoute + Eloquent) - FpGravamen

## Descripción General
El módulo `fpgravamenes` ha sido migrado a la nueva arquitectura. Utiliza `FpGravamenController` con FastRoute y persistencia vía `FpGravamen` Eloquent ORM.

## Endpoints V2

### 1. Listar Todos
- **Método HTTP:** `GET`
- **Ruta:** `/v2/fpgravamenes`
- **Autorización:** Requerida (JWT en Headers)
- **Parámetros Esperados:** Ninguno
- **Respuestas HTTP:**
  - `200 OK`: Retorna un objeto JSON con estado y datos (`{"status": 200, "detalle": [...]}`) donde detalle contiene un array con los registros incluyendo `usuario_rel` hidratado mediante Eager Loading.
  - `404 Not Found`: `{"status": 404, "detalle": "No hay ningún  registrado", "total_registros": 0}`

### 2. Ver Registro Único
- **Método HTTP:** `GET`
- **Ruta:** `/v2/fpgravamenes/{id}`
- **Autorización:** Requerida (JWT en Headers)
- **Parámetros Esperados:** `id` en la URL (Numérico)
- **Respuestas HTTP:**
  - `200 OK`: `{"status": 200, "detalle": [...]}`
  - `404 Not Found`: `{"status": 404, "detalle": "No hay ningún  registrado", "total_registros": 0}`

### 3. Crear Registro
- **Método HTTP:** `POST`
- **Ruta:** `/v2/fpgravamenes`
- **Autorización:** Requerida (JWT en Headers)
- **Payload (JSON / FormData):**
  - `codigo`: `int` (Requerido)
  - `tipo`: `string`
  - `sigla`: `string`
  *(Nota: El `usuario` es extraído automáticamente y de forma segura desde el Token JWT, ya no se inyecta desde el body)*
- **Respuestas HTTP:**
  - `200 OK`: `{"status": 200, "detalle": [{"id": <new_id>}]}`
  - `404 Not Found`: Error de validación regex ("Error en el campo X") o fallo de base de datos.

### 4. Actualizar Registro
- **Método HTTP:** `POST` (Nota: FastRoute lo mapea bajo `v2/fpgravamenes/update` de acuerdo al router actual)
- **Ruta:** `/v2/fpgravamenes/update`
- **Autorización:** Requerida (JWT en Headers)
- **Payload (JSON / FormData):**
  - `id`: `int` (Requerido en el body o query, extraído desde `getParsedData()`)
  - `codigo`: `int`
  - `tipo`: `string`
  - `sigla`: `string`
- **Respuestas HTTP:**
  - `200 OK`: `{"status": 200, "detalle": "Registro exitoso, ha sido actualizado"}`
  - `404 Not Found`: Error de validación regex o si el registro no es hallado.

### 5. Eliminar Registro (Borrado Lógico)
- **Método HTTP:** `DELETE`
- **Ruta:** `/v2/fpgravamenes/{id}`
- **Autorización:** Requerida (JWT en Headers)
- **Parámetros Esperados:** `id` en la URL (Numérico)
- **Respuestas HTTP:**
  - `200 OK`: `{"status": 200, "detalle": "Se ha borrado con exito"}`
  - `404 Not Found`: Si el registro no se encuentra (`"No está autorizado para borrar "`).

---

## Arquitectura Visual (Flujo de Datos V2)
```mermaid
sequenceDiagram
    participant Client
    participant FastRoute
    participant FpGravamenController
    participant AuthToken
    participant EloquentModel
    participant Database

    Client->>FastRoute: HTTP Request (e.g. GET /v2/fpgravamenes)
    FastRoute->>FpGravamenController: Enruta a Controlador V2
    FpGravamenController->>AuthToken: Extraer y Validar JWT
    AuthToken-->>FpGravamenController: Token / ID Usuario
    FpGravamenController->>EloquentModel: Ejecuta CRUD (with 'usuarioRel')
    EloquentModel->>Database: Sentencia Preparada Segura
    Database-->>EloquentModel: Datos
    EloquentModel-->>FpGravamenController: Model/Collection
    FpGravamenController-->>Client: $this->responder(200, Datos)
```
