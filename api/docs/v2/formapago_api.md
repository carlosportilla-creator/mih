# API Reference: Forma de Pago (V2)

Este documento describe la especificación técnica de los endpoints V2 para el módulo de Forma de Pago.

## Endpoints

### 1. Obtener listado de formas de pago
- **URL**: `/v2/formapago`
- **Method**: `GET`
- **Descripción**: Retorna todas las formas de pago con su relación de usuario.
- **Respuesta Exitosa (200 OK)**:
```json
{
    "status": 200,
    "detalle": [
        {
            "id": 1,
            "codigo": "1",
            "nombre": "CONTADO",
            "fecha": "2023-01-01 10:00:00",
            "fechamodificacion": "2023-01-01 10:00:00",
            "usuario": 1,
            "nombreusuario": "Admin",
            "estado": 1
        }
    ]
}
```

### 2. Obtener listado de formas de pago para selectores
- **URL**: `/v2/formapagoselect`
- **Method**: `GET`
- **Descripción**: Retorna HTML con opciones `<option>` para poblar selectores.
- **Respuesta Exitosa (200 OK)**:
```html
<option value="0">Seleccione</option>
<option value="1">CONTADO</option>
```

### 3. Obtener detalle de una forma de pago
- **URL**: `/v2/formapago/{id}`
- **Method**: `GET`
- **Descripción**: Retorna el registro específico por su ID.
- **Respuesta Exitosa (200 OK)**:
```json
{
    "status": 200,
    "detalle": [
        {
            "id": 1,
            "codigo": "1",
            "nombre": "CONTADO",
            "estado": 1
        }
    ]
}
```

### 4. Crear forma de pago
- **URL**: `/v2/formapago`
- **Method**: `POST`
- **Payload**:
```json
{
    "codigo": "2",
    "nombre": "CREDITO"
}
```
- **Respuesta Exitosa (200 OK)**:
```json
{
    "status": 200,
    "detalle": [
        [
            {
                "id": 2,
                "codigo": "2",
                "nombre": "CREDITO",
                "estado": 1
            }
        ]
    ]
}
```

### 5. Actualizar forma de pago
- **URL**: `/v2/formapago/update`
- **Method**: `POST`
- **Payload**:
```json
{
    "id": 2,
    "codigo": "2",
    "nombre": "CREDITO MODIFICADO",
    "estado": 1
}
```
- **Respuesta Exitosa (200 OK)**:
String `"ok"` (Mantiene compatibilidad con cliente actual).

### 6. Eliminar (lógico) forma de pago
- **URL**: `/v2/formapago/{id}`
- **Method**: `DELETE`
- **Descripción**: Realiza un borrado lógico estableciendo estado a 0.
- **Respuesta Exitosa (200 OK)**:
String `"ok"`
