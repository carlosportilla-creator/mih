# Acuerdo Comercial API (V2)

Este documento describe la interfaz del módulo de Acuerdos Comerciales bajo la arquitectura V2 (FastRoute + Eloquent).

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{AcuerdoComercialController}
    C -->|GET /v2/acuerdoscomerciales| D[index]
    C -->|GET /v2/acuerdoscomerciales/:id| E[show]
    C -->|POST /v2/acuerdoscomerciales| F[create / update]
    C -->|DELETE /v2/acuerdoscomerciales/:id| G[delete]
    
    D --> H((Eloquent ORM))
    E --> H
    F --> H
    G --> H
    
    H -->|withInactive| I[Base de Datos: acuerdoscomerciales]
    H -->|BelongsTo| J[Modelo: Pais]
    H -->|BelongsTo| K[Modelo: TipoAcuerdo]
```

## Endpoints

### 1. Listar Acuerdos Comerciales
- **Ruta**: `/v2/acuerdoscomerciales`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos AcuerdoComercial con relaciones Eager Loaded.
  - `404 Not Found`: Si no hay registros.

### 2. Ver Acuerdo Comercial Específico
- **Ruta**: `/v2/acuerdoscomerciales/{id}`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Objeto AcuerdoComercial.
  - `404 Not Found`: Si el ID no existe.

### 3. Crear Acuerdo Comercial
- **Ruta**: `/v2/acuerdoscomerciales`
- **Método HTTP**: `POST`
- **Parámetros Esperados (Payload JSON)**:
  - `tipoacuerdo` (int, obligatorio)
  - `pais` (int, opcional)
  - `sigla` (string, obligatorio)
  - `nombre` (string, obligatorio)
  - `codigo` (string, obligatorio)
- **Respuestas**:
  - `200 OK`: Acuerdo creado exitosamente.
  - `400 Bad Request`: Si fallan las validaciones del schema.
  - `500 Internal Server Error`: Falla en la inserción de DB.

### 4. Actualizar Acuerdo Comercial
- **Ruta**: `/v2/acuerdoscomerciales/update` o similar (según FastRoute config)
- **Método HTTP**: `POST` / `PUT`
- **Parámetros Esperados (Payload JSON)**:
  - `id` (int, obligatorio)
  - *Demás parámetros son opcionales*
- **Respuestas**:
  - `200 OK`: Actualización exitosa.
  - `404 Not Found`: Si el registro no existe.

### 5. Eliminar Acuerdo Comercial
- **Ruta**: `/v2/acuerdoscomerciales/{id}`
- **Método HTTP**: `DELETE`
- **Respuestas**:
  - `200 OK`: Eliminación (lógica) exitosa.
  - `404 Not Found`: Registro no encontrado.

## Listas Auxiliares
- **Tipos de Acuerdos**: `GET /v2/tiposacuerdos`
- **Países**: `GET /v2/paises`
