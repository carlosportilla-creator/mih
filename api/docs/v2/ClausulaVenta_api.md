# Cláusula Venta API (V2)

Este documento describe la interfaz del módulo de Cláusulas de Venta bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{ClausulaVentaController}
    C -->|GET /v2/clausulasventa| D[index]
    C -->|GET /v2/clausulasventa/:id| E[show]
    C -->|POST /v2/clausulasventa| F[create / update]
    C -->|DELETE /v2/clausulasventa/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: clausulasventa]
    H -->|BelongsTo| J[Modelo: Usuario]
```

## Endpoints

### 1. Listar Cláusulas de Venta
- **Ruta**: `/v2/clausulasventa`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos ClausulaVenta.
  - `404 Not Found`: Si no hay registros.

### 2. Ver Cláusula de Venta Específica
- **Ruta**: `/v2/clausulasventa/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto ClausulaVenta.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Cláusula de Venta
- **Ruta**: `/v2/clausulasventa`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
- **Respuestas**:
  - `200 OK`: Cláusula creada exitosamente.
  - `400 Bad Request`: Si fallan las validaciones del schema o si el código ya existe.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Cláusula de Venta
- **Ruta**: `/v2/clausulasventa/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `nombre` (string, opcional)
  - `codigo` (string, opcional)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `400 Bad Request`: Si el código ya existe.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Cláusula de Venta
- **Ruta**: `/v2/clausulasventa/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.
