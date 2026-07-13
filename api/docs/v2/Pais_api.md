# País API (V2)

Este documento describe la interfaz del módulo de Países bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{PaisController}
    C -->|GET /v2/paises| D[index]
    C -->|GET /v2/paises/:id| E[show]
    C -->|POST /v2/paises| F[create / update]
    C -->|DELETE /v2/paises/:id| G[delete]
    
    C -.->|GET /v2/paises/select| S[indexselect]
    C -.->|GET /v2/paises/destino/:id| T[showdestino]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: paises]
    H -->|BelongsTo| J[Modelo: Usuario]
    
    T -.->|Query Builder| K[ot_puertodestino / puertos]
```

## Endpoints

### 1. Listar Países
- **Ruta**: `/v2/paises`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Pais.

### 2. Ver País Específico
- **Ruta**: `/v2/paises/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Pais.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear País
- **Ruta**: `/v2/paises`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `codigo` (string, obligatorio)
  - `nombre` (string, obligatorio)
  - `nombrecorto` (string, opcional)
  - `iso` (string, opcional)
- **Respuestas**:
  - `200 OK`: País creado exitosamente.
  - `400 Bad Request`: Si fallan las validaciones.
  - `404 Not Found`: Si el código o nombre ya existen.

### 4. Actualizar País
- **Ruta**: `/v2/paises/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `codigo` (string, obligatorio)
  - `nombre` (string, obligatorio)
  - `estado` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `404 Not Found`: Si hay duplicidad o el registro no existe.

### 5. Eliminar País
- **Ruta**: `/v2/paises/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.

## Endpoints Secundarios
- **`/v2/paises/select`**: Genera un `<select>` de HTML nativo para inyectar en vistas Legacy.
- **`/v2/paises/destino/{id}`**: Obtiene el país destino de una OT (Operación). Usa *Query Builder* sobre `ot_puertodestino` y `puertos` por compatibilidad.
