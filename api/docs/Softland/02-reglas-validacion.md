# Reglas de Validación – Exportación Softland

## Validaciones Generales

- El archivo no debe contener filas vacías intermedias.
- Todos los registros deben tener Centro de Costo.
- El Código de Producto es fijo y no debe alterarse.
- El campo Observación es constante.

---

## Validaciones por Campo

### BodegaOrigen

- Valor fijo: "01"
- Tipo texto obligatorio

### ConceptoDocumento

- Valor fijo: "01"
- Tipo texto obligatorio

### FechaVencimiento

- Formato: dd-mm-aaaa
- Debe corresponder al cierre de negocio
- No puede ser anterior a fecha documento

### CodigoCliente

- Formato: RUT con guion
- Ejemplo: 78036610-9
- No eliminar guion

### RutCliente

- Igual valor que CodigoCliente
- Se permite con guion aunque documentación Softland indique sin guion

### CodigoCentroCosto

- Valor por defecto: 200-004
- Obligatorio

### CodigoCondicion

- Valor fijo: 02
- Crédito 30 días

### CodigoProducto

- Valor fijo: 001
- Tipo texto

### DetalleProducto

- Largo máximo: 700 caracteres
- Debe contener:
  - Código interno (COD:)
  - Tipo servicio
  - Información embarque
  - Puerto
  - Fecha zarpe
  - Referencia interna
