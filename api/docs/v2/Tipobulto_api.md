# Tipo de Bulto API (V2)

Este documento describe la interfaz del módulo de Tipos de Bulto bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{TipobultoController}
    C -->|GET /v2/tipobulto| D[index]
    C -->|GET /v2/tipobulto/:id| E[show]
    C -->|POST /v2/tipobulto| F[create / update]
    C -->|DELETE /v2/tipobulto/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: tipobulto]
```

## Endpoints

### 1. Listar Tipos de Bultos
- **Ruta**: `/v2/tipobulto`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Tipobulto.

### 2. Ver Tipo de Bulto Específico
- **Ruta**: `/v2/tipobulto/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Tipobulto.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Tipo de Bulto
- **Ruta**: `/v2/tipobulto`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
- **Respuestas**:
  - `201 Created`: Registro creado exitosamente.
  - `400 Bad Request`: Si faltan datos.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Tipo de Bulto
- **Ruta**: `/v2/tipobulto/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `400 Bad Request`: Faltan datos obligatorios.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Tipo de Bulto
- **Ruta**: `/v2/tipobulto/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.
