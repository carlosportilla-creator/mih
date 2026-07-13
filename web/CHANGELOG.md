## [Unreleased] - 2026-07-06

### Añadido
- Refactorización de la lógica del cliente en `vista/modulos/formapago/formapago.refactored.js`, implementando aislamiento con IIFE, exportación estricta al `window` y consumo de APIs mediante `ApiClient`.

### Cambiado
- Las vistas PHP del módulo Forma de Pago delegan la carga de scripts al autoloader dinámico y consumen funciones estandarizadas.
- Centralización de botones de tabla y notificaciones (UI Components).

### Añadido
- Nuevo script encapsulado `modalidadventa.refactored.js` que utiliza `ApiClient` para interactuar con la API V2.
- Exhaustiva documentación JSDoc en el archivo JS refactorizado.

### Cambiado
- Vistas del módulo Modalidad de Venta (`modalidadventa-create.php`, `modalidadventa-update.php`, `modalidadventa-read.php`) actualizadas a estándar de formularios Bootstrap 5.
- DataTables ahora renderiza UI (botones y badges) consumiendo de la librería de componentes compartidos (`UI`).
- Reemplazo de _radio buttons_ de estado por `<select>` para consistencia con los esquemas de bases de datos.

### Arreglado
- Falso positivo de campo obligatorio ("El campo nombre es obligatorio") al intentar guardar modalidad de venta.
- Error 404 al intentar enviar un payload de actualización con un ID vacío en `modalidadventa-update.php`.


### [Modificado]
- Vistas del módulo Formas de Pago de Gravámenes refactorizadas al estándar V2.
- Refactorización de la lógica del cliente en `[vista/modulos/fpgravamenes/fpgravamenes.refactored.js](vista/modulos/fpgravamenes/fpgravamenes.refactored.js)`, implementando aislamiento con IIFE y consumo de APIs mediante `ApiClient`.
- Estandarización de botones semánticos y DataTables inyectados sin uso de literales HTML, alineado a las reglas V2.

## [Unreleased] - 2026-07-05

### [Corregido]
- **Instructivo de Embarque:** Solucionado el error crítico `TypeError: respuesta.includes is not a function` al guardar un nuevo instructivo. Se adaptó la función de registro de bultos (`regBultos`) en `[vista/modulos/instructivoembarque/instructivoembarque.js](vista/modulos/instructivoembarque/instructivoembarque.js)` para procesar de forma agnóstica tanto el texto plano antiguo como las nuevas respuestas JSON estructuradas de los endpoints V2, evitando que la interfaz se congele durante la creación.
- **Instructivo de Embarque:** Solucionado el fallo crítico donde el menú "Tipo de Operación" aparecía vacío al crear un nuevo instructivo. Se inyectó un sistema de *fallback* defensivo en `[app/ajax/tipooperacion.ajax.php](app/ajax/tipooperacion.ajax.php)` para asegurar que el catálogo oficial de aduanas siempre se imprima, sin importar fallos temporales de la API. Adicionalmente, se forzó el valor por defecto (`200`) en la interfaz.
- **Instructivo de Embarque:** Bloqueadas peticiones AJAX innecesarias de puertos y exportadores en `[vista/modulos/instructivoembarque/instructivoembarque.js](vista/modulos/instructivoembarque/instructivoembarque.js)` al inicializar la pantalla de creación. Esto previene alertas 404 en la consola y evita el congelamiento transitorio del navegador.
- **API Selects:** Se solucionó el crash de PHP (`Trying to access array offset on value of type int`) en `companiatransportadoraotselect.php` y `puertosembarqueselect2.php` al procesar respuestas de la API que devuelven un solo objeto. Ahora se envuelven correctamente en un arreglo y se manejan atributos opcionales (`rut`, `codigopais`) para evitar que opciones válidas se oculten.
- **Frontend (Orden de Trabajo):** Ajustado el retorno de peticiones Fetch asíncronas en `ordentrabajo.refactored.js` para parsear la respuesta como texto (`respuesta.text()`) en lugar de forzar JSON, evitando excepciones de formato.
- **Frontend (Legalización):** Incorporado fallback seguro en la recolección de bultos dentro de `legalizacion.js` para obtener el nombre y código de embalaje directamente de las opciones seleccionadas (`:selected`) en caso de que los inputs ocultos estén vacíos.
- **Frontend (Instructivo):** Desactivados mensajes de consola redundantes (`debugLog`) en `instructivoembarque.js` para limpiar la salida en producción.

### [Añadido]
- **Legalización:** Nueva columna "Nº Guía" en la matriz de contenedores y documentos de transporte rediseñados.

### [Modificado]
- **Legalización:** Refactor funcional de los paneles "Documentos de Transporte" y "Contenedores" hacia una experiencia de guardado automático en línea (*inline*).
- **Legalización:** Habilitada la edición en línea de siglas de contenedores de forma permanente, independientemente del Tipo de Operación.
- **Legalización (Seguridad):** Bloqueo automático de edición y eliminación de contenedores/documentos si el DUS ya se encuentra "Legalizado" (`fechaleg`).
- **AJAX DUS:** Modificado el endpoint `crearRegContenedor` para transmitir el parámetro `old_sigla` al backend.

### Fixed
- **DUS (Validation Error):** Restaurado archivo de vista faltante `includes/tipocarga/tipocargaselect2.php` que causaba que el dropdown de Tipo de Carga no se renderizara en los formularios de Instructivo de Embarque (provocando el envío de un payload con código vacío a la Aduana). El archivo fue reescrito para decodificar correctamente la respuesta estándar V2 (`{"status":200, "detalle":[...]}`) e inyectar el atributo `selected` comparando con el registro guardado (códigos `F`, `R`, etc.), corrigiendo la falla de persistencia y el error de `getElementById` en la consola.
- **DUS (Validation Error):** Refactorizada la función `recDusTipoCarga` en `instructivoembarque.js` para evitar consultas AJAX al endpoint con ID 0, lo que causaba el fallo `respuesta.detalle is undefined`. Se movió el disparador automático al bloque `$(document).ready` exclusivamente para la vista de actualización, garantizando que el código de aduana se cargue correctamente en memoria antes del envío.
- **DUS (Validation Error):** Solucionado fallo crítico `[DUS] Error en validación de payload de consulta. CODIGO TIPO DE CARGA NO EXISTE` que impedía el envío hacia la Aduana. Se inyectó una **Capa de Adaptación V2 -> V1** en los controladores legacy `tipocarga.ajax.php` y `viatransporte.ajax.php`. Esto corrige el formato JSON devuelto (objeto único) y lo envuelve en un array, restaurando la compatibilidad con `instructivoembarque.js` sin alterar el módulo fuente y previniendo el envío de cadenas vacías (`Cadena vacía pasada a getElementById`).

## [Unreleased] - 2026-06-07
### Changed
- **Arquitectura Base V2:** Se inicializó la estructura V2 migrando los módulos core a `prod-api-v1` utilizando Eloquent ORM y FastRoute, estableciendo compatibilidad para futuras migraciones.
