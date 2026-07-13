# Tipo de Carga API (V2)

Este documento describe la interfaz del módulo de Tipos de Carga bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{TipocargaController}
    C -->|GET /v2/tipocarga| D[index]
    C -->|GET /v2/tipocarga/:id| E[show]
    C -->|POST /v2/tipocarga| F[create / update]
    C -->|DELETE /v2/tipocarga/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: tipocarga]
    H -->|BelongsTo| J[Modelo: Usuario]
```

## Endpoints

### 1. Listar Tipos de Carga
- **Ruta**: `/v2/tipocarga`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Tipocarga.

### 2. Ver Tipo de Carga Específico
- **Ruta**: `/v2/tipocarga/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Tipocarga.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Tipo de Carga
- **Ruta**: `/v2/tipocarga`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
- **Respuestas**:
  - `200 OK`: Registro creado exitosamente.
  - `400 Bad Request`: Si faltan datos o si el código ya existe.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Tipo de Carga
- **Ruta**: `/v2/tipocarga/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `400 Bad Request`: Faltan datos obligatorios o el código nuevo ya existe.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Tipo de Carga
- **Ruta**: `/v2/tipocarga/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.
