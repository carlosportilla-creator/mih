# Tipo de Acuerdo API (V2)

Este documento describe la interfaz del modelo `TipoAcuerdo` bajo la arquitectura V2. 
Cabe destacar que este modelo actúa como un **catálogo satélite** (diccionario de datos) para el módulo principal de `AcuerdoComercial`, por lo que no posee un controlador CRUD independiente. Sus consultas son servidas por `AcuerdoComercialController`.

## Arquitectura Visual (Mermaid)

```mermaid
graph TD
    A[Frontend] -->|JSON HTTP| B(FastRoute)
    B -->|Middleware| C{AcuerdoComercialController}
    C -->|GET /v2/acuerdoscomerciales/tipos| D[tipos]
    
    D --> E((Eloquent ORM))
    
    E --> F[Base de Datos: tipoacuerdocomercial]
```

## Endpoints

### 1. Listar Tipos de Acuerdos
- **Ruta**: `/v2/acuerdoscomerciales/tipos`
- **Controlador Responsable**: `AcuerdoComercialController@tipos`
- **Método HTTP**: `GET`
- **Autorización**: Token JWT requerido
- **Respuestas**:
  - `200 OK`: Arreglo de objetos `TipoAcuerdo`.
  - `404 Not Found`: Si no hay registros.
