# Vía de Transporte API (V2)

Este documento describe la interfaz del módulo de Vías de Transporte bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{ViatransporteController}
    C -->|GET /v2/viatransporte| D[index]
    C -->|GET /v2/viatransporte/:id| E[show]
    C -->|POST /v2/viatransporte| F[create / update]
    C -->|DELETE /v2/viatransporte/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: viatransporte]
    H -->|BelongsTo| J[Modelo: Usuario]
```

## Endpoints

### 1. Listar Vías de Transporte
- **Ruta**: `/v2/viatransporte`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Viatransporte.

### 2. Ver Vía de Transporte Específica
- **Ruta**: `/v2/viatransporte/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Viatransporte.
  - `400 Bad Request`: ID requerido.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Vía de Transporte
- **Ruta**: `/v2/viatransporte`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
- **Respuestas**:
  - `200 OK`: Registro creado exitosamente.
  - `400 Bad Request`: Si faltan datos o contienen caracteres no válidos (regex), o si el código/nombre ya existe.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Vía de Transporte
- **Ruta**: `/v2/viatransporte/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `400 Bad Request`: Faltan datos obligatorios, regex falló, o código/nombre repetido.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Vía de Transporte
- **Ruta**: `/v2/viatransporte/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `400 Bad Request`: ID requerido.
  - `404 Not Found`: Registro no encontrado.
