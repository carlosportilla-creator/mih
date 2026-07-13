# Flete y Seguro API (V2)

Este documento describe la interfaz del módulo de Flete y Seguro bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{FleteyseguroController}
    C -->|GET /v2/fleteyseguro| D[index]
    C -->|GET /v2/fleteyseguro/:id| E[show]
    C -->|POST /v2/fleteyseguro| F[create / update]
    C -->|DELETE /v2/fleteyseguro/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: fleteyseguro]
    H -->|BelongsTo| J[Modelo: Usuario]
```

## Endpoints

### 1. Listar Fletes y Seguros
- **Ruta**: `/v2/fleteyseguro`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Fleteyseguro.

### 2. Ver Flete y Seguro Específico
- **Ruta**: `/v2/fleteyseguro/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Fleteyseguro.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Flete y Seguro
- **Ruta**: `/v2/fleteyseguro`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `tipo` (int, obligatorio)
  - `codigo` (string, obligatorio)
- **Respuestas**:
  - `200 OK`: Registro creado exitosamente.
  - `400 Bad Request`: Si fallan las validaciones o si el código ya existe.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Flete y Seguro
- **Ruta**: `/v2/fleteyseguro/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `tipo` (int, opcional)
  - `codigo` (string, opcional)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `400 Bad Request`: Si el código modificado ya existe.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Flete y Seguro
- **Ruta**: `/v2/fleteyseguro/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.
