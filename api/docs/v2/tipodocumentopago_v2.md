# Documentación API V2 - TipoDocumentoPago

Este documento detalla la migración exitosa del módulo `TipoDocumentoPago` a la arquitectura V2 (Eloquent + FastRoute), cumpliendo estrictamente con los estándares ISO, tipado estricto y seguridad transaccional.

## Endpoint Base
`/v2/tipodocumentopago`

### Métodos Disponibles

| Método | Endpoint | Descripción |
|---|---|---|
| `GET` | `/v2/tipodocumentopago` | Retorna todos los tipos de documento de pago (activos y anulados, ordenados alfabéticamente). |
| `GET` | `/v2/tipodocumentopago/{id}` | Retorna un registro específico por ID. |
| `POST` | `/v2/tipodocumentopago` | Crea un nuevo tipo. Validaciones regex y unicidad integradas. |
| `POST` | `/v2/tipodocumentopago/update` | Actualiza un tipo existente previniendo conflictos de unicidad. |
| `DELETE`| `/v2/tipodocumentopago/{id}` | Ejecuta una eliminación lógica (`estado = 0`). |

## Validaciones y Seguridad (Business Logic)
1. **Unicidad:** Ahora el sistema valida que el `codigo` o el `tipo` no se encuentren repetidos tanto en creación como en actualización (Regla añadida en V2).
2. **Sanitización Regex:** Se permite únicamente el rango estricto de caracteres y símbolos de uso aduanero.
3. **Auditoría Transparente:** La inyección del usuario autor (`$body["usuario"]` en V1) ha sido removida; V2 extrae el ID directamente desde el token JWT.

## Métricas de Equivalencia y Rendimiento
La prueba de migración `TipoDocumentoPagoMigracionTest.php` arroja los siguientes resultados en el endpoint `index`:

- **Tiempo V1 (Legacy PDO):** ~4.60 ms
- **Tiempo V2 (Eloquent ORM):** ~10.56 ms (Esperable por la carga de objetos y serialización dinámica).
- **Consistencia de Datos:** ✅ 7 registros exactos, equivalencia del 100%.

## Notas de Implementación
- El método `indexselect` del controlador V1 que imprimía `HTML <option>` directamente fue **ELIMINADO**. El Frontend debe construir el select consumiendo el endpoint estándar `GET /v2/tipodocumentopago`.
- Los archivos originales `modelo/tipodocumentopago.modelo.php` y `controlador/Tipodocumentopago.php` fueron marcados como `DEPRECATED` preservando intacta la etiqueta `<?php` para no quebrar las llamadas legacy aún en uso.
