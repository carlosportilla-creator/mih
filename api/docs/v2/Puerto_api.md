# Puerto API (V2)

Este documento describe la interfaz del módulo de Puertos bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{PuertoController}
    C -->|GET /v2/puertos| D[index]
    C -->|GET /v2/puertos/chile| E[indexChile]
    C -->|GET /v2/puertos/:id| F[show / showCodigo]
    C -->|POST /v2/puertos| G[create / update]
    C -->|DELETE /v2/puertos/:id| H[delete]
    
    C -.->|GET /v2/puertos/embarque/:ot| I[showEmbarque]
    C -.->|GET /v2/puertos/destino/:ot| J[showDestino]
    C -.->|GET /v2/puertos/compania/:ot| K[showCompaniaOt]
    
    D --> L((Eloquent ORM))
    E --> L
    F --> L
    G --> L
    H --> L
    
    L -->|withInactive| M[Base de Datos: puertos]
    L -->|BelongsTo| N[Modelo: Pais]
    L -->|BelongsTo| O[Modelo: Usuario]
    
    I -.->|Query Builder| P[ot_puertoembarque]
    J -.->|Query Builder| Q[ot_puertodestino]
    K -.->|Query Builder| R[companiatransportadora / ot_compania]
```

## Endpoints Principales

### 1. Listar Puertos
- **Ruta**: `/v2/puertos` y `/v2/puertos/chile`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos Puerto.

### 2. Ver Puerto Específico
- **Ruta**: `/v2/puertos/{id}` (o código)
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto Puerto.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Puerto
- **Ruta**: `/v2/puertos`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
  - `pais` (int, obligatorio)
- **Respuestas**:
  - `200 OK`: Registro creado exitosamente.
  - `400 Bad Request`: Si fallan las validaciones.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Puerto
- **Ruta**: `/v2/puertos/update`
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - `nombre` (string, opcional)
  - `codigo` (string, opcional)
  - `estado` (int, opcional)
  - `pais` (int, opcional)
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Puerto
- **Ruta**: `/v2/puertos/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.

## Endpoints Secundarios (Retrocompatibilidad)
- **`/v2/puertos/embarque/{ot}`**: Trae los puertos de embarque asociados a una OT. Utiliza un `Capsule::table` (Query Builder nativo) debido a la complejidad del join con `ot_puertoembarque`.
- **`/v2/puertos/destino/{ot}`**: Trae los puertos de destino asociados a una OT.
- **`/v2/puertos/compania/{ot}`**: Trae la compañía transportadora. (Colocado aquí por herencia del controlador antiguo, emplea `ot_compania` y `companiatransportadora`).
