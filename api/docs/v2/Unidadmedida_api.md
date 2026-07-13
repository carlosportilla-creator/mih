# Unidad de Medida API (V2)

Este documento describe la interfaz del módulo de Unidades de Medida bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{UnidadmedidaController}
    C -->|GET /v2/unidadmedida| D[index]
    C -->|GET /v2/unidadmedida/:id| E[show]
    C -->|POST /v2/unidadmedida| F[create / update]
    C -->|DELETE /v2/unidadmedida/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: unidadmedida]
```

## Endpoints

### 1. Listar Unidades de Medida
- **Ruta**: `/v2/unidadmedida`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Unidadmedida.

### 2. Ver Unidad de Medida Específica
- **Ruta**: `/v2/unidadmedida/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Unidadmedida.
  - `400 Bad Request`: ID requerido.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Unidad de Medida
- **Ruta**: `/v2/unidadmedida`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
  - `descripcion` (string, opcional)
- **Respuestas**:
  - `200 OK`: Registro creado exitosamente.
  - `400 Bad Request`: Si faltan datos.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Unidad de Medida
- **Ruta**: `/v2/unidadmedida/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
  - `descripcion` (string, opcional)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `400 Bad Request`: Faltan datos obligatorios.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Unidad de Medida
- **Ruta**: `/v2/unidadmedida/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `400 Bad Request`: ID requerido.
  - `404 Not Found`: Registro no encontrado.
