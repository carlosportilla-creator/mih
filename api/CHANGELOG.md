## [Unreleased] - 2026-07-06
### Añadido
- Nuevo modelo Eloquent `FormaPago` y controlador `FormaPagoController` alineados a PHP 8.x.
- Endpoints RESTful V2 para el módulo Forma de Pago.
- Documentación y Testing Automatizado del módulo refactorizado.

### Cambiado
- Modelos y controladores legacy de Formas de Pago marcados como deprecados (Arquitectura V2).
- Optimización SQL en Forma de Pago mediante manejo explícito del scope `withInactive()`.

### Añadido
- Nuevo controlador RESTful `ModalidadVentaController` bajo el estándar V2 (FastRoute + Eloquent).
- Nuevo modelo Eloquent `ModalidadVenta`.
- Endpoints CRUD expuestos en la ruta `v2/modalidadventa`.
- Documentación oficial de la nueva API en `docs/v2/modalidadventa_api.md`.

### Obsoleto
- Módulo Legacy de Modalidad de Venta (`controlador/Modalidadventa.php` y `modelo/modalidadventa.modelo.php`) marcado como deprecated.

### Añadido
- Migración completa del módulo Forma Pago Gravámenes a la arquitectura V2 utilizando Eloquent ORM y controladores FastRoute (`FpGravamenController`, `FpGravamen`).
- Archivos de métricas, pruebas de migración y documentación generada de la API V2 para `FpGravamenes`.

### Modificado
- Marcado explícito de `DEPRECATED` en el controlador y modelo heredados de `Fpgravamenes`.

### Corregido
- Declaración `strict_types` en `MonedaController.php` unificada a la primera línea junto al tag PHP para resolver errores de sintaxis inducidos por saltos de línea (CRLF).


### Añadido
- **Reportes Transversales:** Agregados controladores, modelos y rutas nativas API V2 para `ControlGastos`, `ControlDocumental` y `ReporteDus`.
- **Filtros Avanzados SQL:** `ControlGastos` ahora soporta filtrado estricto por fechas históricas y consultas específicas por `OT` asociadas al cliente, optimizando el rendimiento de base de datos para clientes de alto volumen.

### Corregido
- **Catálogos (Tipo de Operación):** Refactorizado el modelo legacy `ModeloTipooperacion` aplicando reglas de arquitectura estricta (limpieza de código inalcanzable, uso obligatorio de `closeCursor()` y liberación de punteros de memoria previo al retorno). 
- **Catálogos (Tipo de Operación):** Añadida documentación estandarizada (`DocBlocks` minimalistas) al controlador V1 para cumplir con las políticas de calidad del proyecto.
- **UI DataTables:** Resuelto error crítico de JavaScript en el Frontend (`Requested unknown parameter '0'`) que ocurría al intentar ingresar a un Instructivo de Embarque desde una OT sin manifiesto. Se corrigió la inyección literal `"undefined"` en la URL del Frontend.

### Modificado
- **Autorización de Rutas:** Agregadas excepciones en `controlador/Usuarios.php` para permitir lectura directa a las nuevas rutas de reportes transversales desde el Dashboard Cliente.

## [Unreleased] - 2026-07-05
### Added
- Migración completa del módulo TipoDocumentoPago a la arquitectura V2.
- Creados `TipoDocumentoPagoController` y modelo Eloquent `TipoDocumentoPago`.
- Implementadas validaciones estrictas (Regex) y de unicidad en los endpoints de creación y actualización.
- Nuevos endpoints registrados en `rutas/api_v2.php`.
- Creado documento de Línea Base (V1) y Documentación V2 en `/docs`.
- Agregadas pruebas de migración `TipoDocumentoPagoMigracionTest.php` comprobando equivalencia transaccional 100% exitosa.

### Deprecated
- Marcados como obsoletos los archivos legacy `Tipodocumentopago.php` y `tipodocumentopago.modelo.php` (conservando `<?php`).

## [Unreleased] - 2026-07-05
### Added
- Integración de Módulo ViaTransporte a arquitectura V2 (Controlador y Modelo).
- Documentación API y métricas JSON para ViaTransporte.
- Test de migración aislado ViaTransporteMigracionTest.php.

### Fixed
- Restauradas etiquetas <?php eliminadas accidentalmente en los controladores y modelos legacy que corrompían el JSON y la API.

# Historial de Cambios

Todos los cambios notables en el proyecto **MIHSystem API** serán documentados en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/en/1.0.0/)
y este proyecto se adhiere a [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Sin liberar]

### [Corregido]
- **API DUS:** Se solucionó error en la carga y sincronización de contenedores (S/I) corrigiendo falla 500 al consultar el campo `c.guia`.
- **Control de Embarque:** Expresión regular en `syncContenedorDus` ajustada para preservar guiones obligatorios (ej. `MSKU-123`).

### [Modificado]
- **API DUS:** Se implementó sincronización automática bidireccional de siglas de contenedores (utilizando `old_sigla`) entre `Legalización` y `Control de Embarque`.
- **API DUS:** Auto-formateo (mayúsculas y restauración de guiones) antes de generar y enviar XML al WebService de Aduana.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`UnidadmedidaMigracionTest.php`) para blindar el CRUD V2 del catálogo de Unidades de Medida.
- **Documentación:** Generados artefactos V2 faltantes (`Unidadmedida_api.md` y `Unidadmedida_metrics.json`) integrando la topología de la API y su registro de telemetría base.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`TipocargaMigracionTest.php`) para comprobar el estado base de la migración V2 en Tipos de Carga.
- **Documentación:** Generados artefactos V2 faltantes (`Tipocarga_api.md` y `Tipocarga_metrics.json`) integrando la topología de la API a través de diagrama Mermaid.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`TipobultoMigracionTest.php`) para blindar el CRUD V2 de Tipos de Bulto.
- **Documentación:** Generados artefactos V2 faltantes (`Tipobulto_api.md` y `Tipobulto_metrics.json`) integrando la topología de la API a través de diagrama Mermaid y métricas base.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`TipoAcuerdoMigracionTest.php`) para auditar la respuesta en el catálogo satélite de Tipos de Acuerdos.
- **Documentación:** Generados artefactos V2 (`TipoAcuerdo_api.md` y `TipoAcuerdo_metrics.json`), clarificando arquitectónicamente que este modelo es servido mediante `AcuerdoComercialController`.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`PuertoMigracionTest.php`) para blindar el módulo de Puertos en su adaptación V2.
- **Documentación:** Generados artefactos V2 faltantes (`Puerto_api.md` y `Puerto_metrics.json`), clarificando las interacciones entre los endpoints nativos ORM y los endpoints de compatibilidad inter-módulos (Query Builder) mediante diagramas Mermaid.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`PaisMigracionTest.php`) para homologar el módulo pionero de Países al nuevo estándar de validación V2.
- **Documentación:** Generados artefactos V2 faltantes (`Pais_api.md` y `Pais_metrics.json`) integrando la topología de la API (incluyendo endpoints retrocompatibles) a través de diagrama Mermaid.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`FleteyseguroMigracionTest.php`) para comprobar el estado base de la migración V2 en Fletes y Seguros.
- **Documentación:** Generados artefactos V2 faltantes (`Fleteyseguro_api.md` y `Fleteyseguro_metrics.json`) integrando la topología de la API a través de diagrama Mermaid y las métricas del módulo post-auditoría.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`ClausulaVentaMigracionTest.php`) para blindar el ciclo de vida del módulo Cláusulas de Venta V2.
- **Documentación:** Generados artefactos V2 faltantes (`ClausulaVenta_api.md` y `ClausulaVenta_metrics.json`) integrando la topología de la API en diagrama Mermaid y las métricas base del módulo tras auditoría /v2_review.

### Añadido
- **Testing:** Creada prueba unitaria transaccional de equivalencia (`BancoMigracionTest.php`) para certificar la estabilidad de la migración V2 del módulo de Bancos.
- **Documentación:** Generados artefactos V2 faltantes (`Banco_api.md` y `Banco_metrics.json`) integrando la topología Mermaid y las métricas base del módulo tras auditoría /v2_review.

### Añadido
- **Testing:** Generada estructura de aislamiento (`bootstrap_local.php` y `TestBase.php`) y prueba unitaria de migración (`AcuerdoComercialMigracionTest.php`) para certificar la paridad del módulo Acuerdos Comerciales.
- **Documentación:** Generados artefactos de arquitectura V2 (`AcuerdoComercial_api.md` y `AcuerdoComercial_metrics.json`) integrando diagramas Mermaid y métricas base tras auditoría /v2_review.

### Añadido
- **Orquestación V2:** Implementados comandos `[/v2_migrate](.agents/workflows/v2_migrate.md)` y `[/v2_review](.agents/workflows/v2_review.md)` en el ecosistema de Agentes para automatizar migraciones completas y auditar módulos preexistentes.
- **Auditoría Integrada:** Actualizadas las instrucciones base de los agentes (`v2-migrator`, `v2-backend-builder`, `v2-qa-auditor`, `v2-api-documenter`) para inyectar exigencias de recolección de línea base, pruebas de aislamiento transaccional y generación del artefacto `metrics.json`. Todo esto garantizando estricta paridad del modelo de negocio.

### Añadido
- **Arquitectura**: Documentación UML Entidad-Relación (ER) del módulo Orden de Trabajo e Instructivos DUS (`docs/diagrams/order_trabajo.md`). Incluye dos diagramas Mermaid en alto contraste:
  - Diagrama de la cabecera transaccional (OT), segregación de puertos (Chile y Destino) y su relación explícita con el modelo de viajes y naves.
  - Diagrama de orquestación del Instructivo Aduanero (DUS) detallando 13 tablas satélites y clarificando la obsolescencia histórica de llaves pasadas en favor del campo `instructivo`.
- **Auditoría Técnica:** Implementado Framework Automatizado de Diagnóstico (`testing/`) con orquestador de 1000 iteraciones, motor de inyección de fallos, rollback transaccional automático y métricas de desempeño dinámicas.
- **Seguridad y Calidad:** Integración del ecosistema de Análisis Estático (PHPStan, PHPCS, PHPMD y Composer Audit) con generación de Matriz de Riesgos según normativas ISO 25010 / 5055.
- **Documentación de Base:** Añadido `[docs/v1/REPORT.md](docs/v1/REPORT.md)` estableciendo la línea base de deuda técnica (Baseline V1) y `[docs/v1/metrics.json](docs/v1/metrics.json)` para control de regresiones en futuras refactorizaciones.
- **Testing:** Creado archivo de respaldo `testing.zip` que contiene las pruebas locales y scripts de estrés comprimidos.

### Eliminado
- **Testing:** Eliminados los archivos sueltos de pruebas locales, unitarias y de integración de la carpeta `testing/` y sus respectivos módulos para limpiar el repositorio.

### Añadido
- **Módulo Puertos (V2):** Nuevos endpoints para el CRUD de Puertos ([app/Controllers/PuertoController.php](app/Controllers/PuertoController.php), [app/Models/Puerto.php](app/Models/Puerto.php)) bajo la arquitectura V2 (FastRoute + Eloquent).
- **Skills:** Instalación de nuevas skills operativas y analíticas en el lockfile (`design-doc-mermaid`, `documentation-generator`, `architecture-review`, `performance-profiler`, etc.).

### Modificado
- **Reglas Frontend:** Actualización de la skill `v2-frontend-builder` para prohibir la inyección DOM insegura y forzar un estándar en los footers de los formularios CRUD.

### Deprecado
- **Módulo Puertos (Legacy):** Los archivos legacy `controlador/Puertos.php` y `modelo/puertos.modelo.php` han sido marcados oficialmente como obsoletos (DEPRECATED).

### Eliminado
- **Documentación y Basura:** Limpieza profunda de la carpeta `docs/`, eliminando volcados SQL pesados, diagramas `.drawio` en desuso, endpoints json legacy y notas de implementación redundantes.

### Cambiado
- **Backend (API):** Controlador y Modelo `Unidadmedida` auditados con PHPStan (Nivel 6). Refactorizado manejo del Token JWT, firma de funciones nativas y añadidas propiedades mágicas al ORM.

### Deprecado
- **Backend Legacy:** Marcado controlador `controlador/Unidadmedida.php` como obsoleto (DEPRECATED) tras consolidar el endpoint V2.

### Cambiado
- **Backend (Módulo Tipocarga):** Tipado estricto en el controlador principal logrando 0 alertas en PHPStan Nivel 6 y corrección de Eager Loading para apuntar correctamente a la relación `usuarioRel`.
- **Backend (Seguridad):** Uso estricto del analizador JWT (`validar_token()`) en inserción de registros del catálogo Tipocarga.

### Deprecado
- **Backend Legacy (Tipocarga):** Oficialmente marcados el modelo y controlador V1 (`modelo/tipocarga.modelo.php` y `controlador/Tipocarga.php`) como obsoletos ante la arquitectura V2.

### Cambiado
- **Backend (Módulo TipoBulto y TipoAcuerdo):** Inyección de tipado estricto en controladores y propiedades mágicas `@property` en ORM, alcanzando 0 errores en PHPStan Nivel 6.
- **Backend (Seguridad):** Reemplazo de vulnerabilidad en obtención de ID de usuario (`$_SESSION`) por el validador oficial (`validar_token()`) en `TipobultoController`.

### Deprecado
- **Backend Legacy (TipoBulto):** Oficialmente marcados los modelos y controladores V1 (`modelo/tipobulto.modelo.php` y `controlador/Tipobulto.php`) como obsoletos ante la arquitectura V2.

### Cambiado
- **Backend (Módulo País y Región):** Resolución masiva de tipado estático (PHPStan Nivel 6). Inyección del docblock `@property` en modelos Eloquent y firmas estrictas en controladores.
- **Backend (Convenciones):** Refactorizado el módulo `Regiones` a `Region` (singular) para cumplir con el estándar Eloquent, actualizando el mapa de rutas V2.

### Deprecado
- **Backend Legacy (País y Región):** Marcados los modelos y controladores antiguos (V1) con la etiqueta de deprecación oficial hacia la nueva arquitectura.

### Cambiado
- **Backend (Módulo Flete y Seguro):** Corrección exhaustiva de vulnerabilidades de tipado estático (PHPStan Nivel 6). Inyección de propiedades mágicas en el ORM Eloquent y firmado fuerte en las variables de iteración del controlador.

### Deprecado
- **Backend Legacy (Flete y Seguro):** Inyección de la directiva `DEPRECATED` oficial en el controlador original de `FleteySeguro`, estandarizando su código V1 heredado de cara a los *linters* y la arquitectura final.

### Añadido
- **Agentes V2:** Creación del nuevo *Pipeline* de Orquestación. Inclusión de cinco nuevos perfiles de agentes (`backend`, `frontend`, `qa`, `ui`, `api`) especializados, con validaciones estrictas y checklists de deprecación obligatorios para archivos heredados.

### Cambiado
- **Backend (Módulos V2):** Corrección masiva de vulnerabilidades de tipado estático (PHPStan Nivel 6) en los módulos Acuerdos Comerciales, Bancos y Cláusulas de Venta, inyectando propiedades mágicas y documentación de tipos en el ORM Eloquent.

### Deprecado
- **Backend Legacy:** Marcado formal como `DEPRECATED` en todos los modelos y controladores V1 de los módulos Acuerdos Comerciales, Bancos y Cláusulas de Venta, permitiendo a los *linters* identificarlos como código obsoleto.

### Cambiado
- **Models:** Estandarización masiva y aplicación de principios DRY sobre los modelos legacy (Acuerdos, Bancos, Países, Regiones, etc.). Se eliminaron relaciones duplicadas, se centralizó la seguridad en el `BaseModel` y se protegieron los campos de auditoría contra asignaciones masivas (Vulnerabilidad Mass Assignment mitigada).


### Cambiado
- **Modelos V2:** Refactorización DRY. La relación transversal `usuarioRel()` fue movida al `BaseModel` central y eliminada de los modelos individuales, optimizando la herencia y reduciendo código duplicado.


### Añadido
- **Legal:** Agregado archivo de Licencia de Software Propietario (`LICENSE.md`), estipulando que el código, APIs e interfaces de MIHSystem pertenecen exclusivamente a Agencia de Embarques MIH SPA y prohibiendo tajantemente su uso libre o comercialización sin autorización expresa.


### Añadido
- **Documentación:** Actualizado el `README.md` detallando las directrices de la nueva Arquitectura V2 y el marco de cumplimiento normativo exigido para su desarrollo (Ley 21.719, ISO 27034 e ISO 25010).


### Arreglado
- **Core (API V2):** Solucionado Error Fatal de PHP (`A void method must not return a value`) y (`Argument #2 must be of type array, ServerRequest given`) en `RegionesController`, `TestController` y `HealthCheckController`. Esto restaura la comunicación JSON en el frontend de Regiones.


### Cambiado
- **Core (Rutas):** Refactorizado el `RouteProvider` para cumplir certificación de seguridad SAST, inyectando tipado estricto en el manejo de dependencias (`ServerRequestInterface`), retornos (`mixed`, `void`) y unificando el formato mediante estándar PSR-12.


### Cambiado
- **QA/SAST:** Expandido el alcance de la herramienta PHPStan agregando explícitamente el directorio `utils/` en la configuración global (`phpstan.neon`), solucionando falsos positivos relacionados a dependencias legacy sin namespace.


### Añadido
- **Modelos:** Inyectado soporte para análisis estático de Eloquent añadiendo `@mixin \Illuminate\Database\Eloquent\Builder` en `BaseModel.php`.

### Cambiado
- **Modelos:** Centralizada la lógica del filtrado `scopeActivos` (excluye registros eliminados) dentro del `BaseModel` base y removida de los modelos individuales aplicando el principio DRY.
- **Modelos:** Reforzada la seguridad de asignación masiva de datos tipificando estrictamente la propiedad `$fillable` a `array<int, string>` en todo el core `app/Models`.

### Corregido
- **Controladores:** Reparados 14 errores fatales de sintaxis en 7 controladores V2 que rompían el proceso en PHP debido a comentarios mal posicionados en bloques `try-catch`.
- **Controladores:** Estandarizada la firma estricta de métodos heredados (ej. `show`, `delete`) inyectando `array $params = []`.
- **Modelos:** Solucionado error en tiempo de ejecución donde el modelo `Unidadmedida` buscaba erróneamente invocar a una clase inexistente (`Usuarios::class` en lugar de `Usuario::class`).


### Añadido
- **QA/DevOps:** Integración de herramientas de Análisis Estático (SAST) y formateo (`phpstan` y `php_codesniffer`) como dependencias de desarrollo para asegurar la calidad de código según estándares ISO.
- **Agentes:** Actualizado el skill `v2-migrator` exigiendo formateo estricto (PSR-12) con `phpcbf` y certificación SAST obligatoria con `phpstan` en las fases finales de migración ([.agents/skills/v2-migrator/SKILL.md](.agents/skills/v2-migrator/SKILL.md)).

### Modificado
- **QA/DevOps:** Limpieza del archivo de configuración `phpstan.neon` removiendo directivas obsoletas, garantizando compatibilidad total con PHPStan 2.0.
- **Configuración:** Agregada la carpeta `tmp/` al archivo `.gitignore` para prevenir que la caché local del analizador estático ingrese al control de versiones.

### Corregido
- **Bancos:** Solucionado error de sintaxis (`unexpected variable`) en el controlador principal al añadir la llave de apertura faltante en el bloque `try` durante la creación de registros ([app/Controllers/BancoController.php](app/Controllers/BancoController.php)).

### Añadido
- **Agentes:** Actualizada la regla de controladores del `v2-migrator` para forzar un ordenamiento semántico estricto de las operaciones CRUD (index, show, create, update, delete) y un tipado de datos defensivo.
- **Controladores:** Tipado seguro de firmas en todos los controladores V2 (agregando `array` a `$params` donde era necesario) para evitar fallos de inyección.
- **Limpieza de Código:** Reorganización física del controlador `PaisController` para que cumpla rigurosamente con el estándar de orden de métodos, relegando métodos de selectores al final.
- **Core:** Limpieza masiva de 24 Modelos y Controladores eliminando docblocks redundantes e inyectando trazadores de hitos (Validación, Ejecución de consulta, Retorno).

### Modificado
- **Documentación V2:** Estandarización masiva de todos los DocBlocks a nivel de `app/Models` y `app/Controllers`. Se limpió el ruido (`@author`, separadores gigantes, antiguas `@version`) por PHPDocs minimalistas y técnicos en español.
- **Core (Backend):** Inyectados marcadores lógicos (`// Validación de entrada`, `// Ejecución de consulta`, `// Retorno de respuesta`) en el cuerpo de todos los controladores V2 (operaciones CRUD) para mejorar la trazabilidad.
- **Agentes:** Actualizada la regla de arquitectura V2 (`v2-migrator` y `v2-migration-rules`) para hacer obligatorias estas nuevas políticas de documentación en cualquier futura migración.
- **Core (Backend):** Inyectada masivamente la directiva `declare(strict_types=1);` a todos los Modelos (`app/Models/*`) y Controladores (`app/Controllers/*`) de la arquitectura V2, fortaleciendo la seguridad de los tipos.
- **Agentes:** Actualizada la regla de arquitectura V2 (`v2-migrator` y `v2-migration-rules`) para hacer obligatorio el uso de `strict_types=1` tras la apertura del tag `<?php` en todo código nuevo.

### Modificado
- **Agentes:** Ampliada la regla de arquitectura V2 (`v2-migrator` y `v2-migration-rules`). Ahora es obligatorio marcar explícitamente con `// DEPRECATED` todo tipo de archivo legacy conservado (Controladores, Modelos, JS, AJAX) en vez de solo los modelos.

### Añadido
- **Modelos:** Nuevo modelo Eloquent `App\Models\Regiones` con la relación optimizada `paisRel()`.
- **API V2:** Nuevo `RegionesController` bajo arquitectura FastRoute soportando operaciones CRUD.
- **Agentes:** Estandarización global de reglas para nomenclatura de relaciones Eloquent (obligatoriedad del sufijo `Rel` y no prefijo `rel`).

### Modificado
- **Regiones:** Flexibilización de validaciones estrictas, permitiendo la existencia de códigos `"0"` y registros legacy con campos `iso` o `pais` vacíos, evitando falsos 500 y 400.

### Obsoleto
- **Legacy:** Archivo `modelo/regiones.modelo.php` ha sido marcado como `DEPRECATED`.

### Añadido
- **Unidadmedida:** Creado el modelo Eloquent `App\Models\Unidadmedida` y el controlador `App\Controllers\UnidadmedidaController` para gestionar el módulo mediante la nueva arquitectura V2.
- **Unidadmedida:** Rutas REST V2 expuestas en `rutas/api_v2.php`.
- **Unidadmedida:** Script de pruebas de paridad `UnidadmedidaMigracionTest.php` añadido para garantizar integridad.

### Modificado
- **Unidadmedida:** Se marcó explícitamente como obsoleto (`DEPRECATED`) el modelo legacy en `[modelo/unidadmedida.modelo.php](modelo/unidadmedida.modelo.php)`.


### Añadido
- **Tipobulto:** Creado el modelo Eloquent `App\Models\Tipobulto` para el manejo de la tabla `tipobulto` usando el estándar V2.
- **Tipobulto:** Expuestos los endpoints REST completos (`GET`, `POST`, `DELETE`) en `rutas/api_v2.php`.

### Modificado
- **Tipobulto:** Se marcó como obsoleto (`DEPRECATED`) el modelo legacy `ModeloTipobulto` ([modelo/tipobulto.modelo.php](modelo/tipobulto.modelo.php)), delegando la responsabilidad a la arquitectura V2 (ApiClient y FastRoute).

### [Modificado]
- Migración del backend de `Tipocarga` hacia la arquitectura V2:
  - Creado nuevo controlador REST `[app/Controllers/TipocargaController.php](app/Controllers/TipocargaController.php)`.
  - Creado nuevo modelo Eloquent `[app/Models/Tipocarga.php](app/Models/Tipocarga.php)` con soporte de eliminación lógica.
  - Añadidas las rutas en `[rutas/api_v2.php](rutas/api_v2.php)`.
  - Deprecado el modelo legacy `[modelo/tipocarga.modelo.php](modelo/tipocarga.modelo.php)`.
  - Añadida prueba de paridad en `[testing/modulos/tipocarga/TipocargaMigracionTest.php](testing/modulos/tipocarga/TipocargaMigracionTest.php)`.

### Añadido
- Módulo `Flete y Seguro` refactorizado usando Eloquent (`[app/Models/Fleteyseguro.php](app/Models/Fleteyseguro.php)`) y controlador REST (`[app/Controllers/FleteyseguroController.php](app/Controllers/FleteyseguroController.php)`).

### Modificado
- Actualizadas las rutas API V2 (`[rutas/api_v2.php](rutas/api_v2.php)`) para exponer los endpoints de `Flete y Seguro`.
- Endurecidas las reglas en el skill `/v2-migrator` (`[.agents/skills/v2-migrator/SKILL.md](.agents/skills/v2-migrator/SKILL.md)`) para prohibir metadatos de autor y exigir el uso de JSDoc estricto.

### Deprecado
- Marcado el modelo legacy `[modelo/fleteyseguro.modelo.php](modelo/fleteyseguro.modelo.php)` como obsoleto a favor del ORM V2.

### [Añadido]
- **Clausulas de Venta:** Módulo completamente migrado a la arquitectura V2. Creados `[app/Models/ClausulaVenta.php](app/Models/ClausulaVenta.php)` y `[app/Controllers/ClausulaVentaController.php](app/Controllers/ClausulaVentaController.php)` inyectando JWT y soporte `withInactive()` de Eloquent.
- **Rutas:** Nuevos endpoints RESTful en `[rutas/api_v2.php](rutas/api_v2.php)` (`/v2/clausulasventa/*`).

### [Modificado]
- El modelo legacy de cláusulas (`[modelo/clausulasventa.modelo.php](modelo/clausulasventa.modelo.php)`) ha sido obsoleto y reemplazado lógicamente por el ORM.

### [Corregido]
- Corregido Fatal Error 500 en la API V2 provocado por la lectura directa de arreglos sobre el objeto PSR-7 Request; implementado `getParsedData()` generalizado en el controlador.
### [Modificado]
- **Bancos**: Refactorización del modelo ORM aplicando reglas de transparencia en asignación masiva de Eloquent (`$fillable`).
- **Arquitectura**: Actualización del protocolo `v2-migrator` con normativas críticas de seguridad sobre UI e integridad de Base de Datos.

### [Corregido]
- **API/Paises**: Reparada la inyección de validaciones (SchemaValidator) en `[app/Controllers/PaisController.php](app/Controllers/PaisController.php)` que causaba errores HTTP 400 en operaciones Create/Update.

### [Añadido]
- **ORM/Modelos**: Agregado tipado de retorno explícito en `[app/Models/Pais.php](app/Models/Pais.php)` y `scopeActivos` a `[app/Models/AcuerdoComercial.php](app/Models/AcuerdoComercial.php)`.

### [Documentación]
- **Skills/V2-Migrator**: Agregadas normativas obligatorias sobre retención de formularios, SweetAlert por defecto y paridad estructural estricta entre archivos `-read.php` y `-update.php` en `[.agents/skills/v2-migrator/SKILL.md](.agents/skills/v2-migrator/SKILL.md)`.

### [Añadido]
- **Core (Frontend)**: Implementación de la librería `[vista/js/components.js](vista/js/components.js)` para inyectar componentes puros y declarativos de UI, aislando la lógica visual de los controladores.
- **Arquitectura (Agentes)**: Actualización estricta del skill `[.agents/skills/v2-migrator/SKILL.md](.agents/skills/v2-migrator/SKILL.md)` documentando las nuevas Reglas de Oro: sincronización de vistas camelCase, carga ansiosa ORM y tipado de relaciones.

### [Modificado]
- **Bancos**: Migración Full-Stack del mantenedor hacia la arquitectura V2. Se reemplazó AJAX por `ApiClient` en JS, y se reconstruyó el backend utilizando `BancoController.php` y Eloquent puro.
- **Acuerdos Comerciales**: Migración Full-Stack del mantenedor a V2. El controlador backend ahora apunta a la tabla correcta pluralizada, implementa tipado estricto PHP 8 y resuelve sus listas maestras con Eager Loading (Países y Tipos). El frontend implementa `pageLength: 25` por defecto en DataTables y camelCase estricto.

### [Corregido]
- **Acuerdos Comerciales**: Solucionado un fallo de validación que forzaba el campo "País" limitando operaciones. Ahora es completamente opcional, removiendo el `validar_select` en JS y la flag `"required"` en el backend.
- **Acuerdos Comerciales**: Solucionado un `ReferenceError` originado por desincronización de nomenclatura; ahora las vistas auxiliares de lectura, creación y actualización apuntan unívocamente a los métodos en camelCase (ej. `cargaUpdAcuerdosComerciales`).


### Corregido
- **Puertos / Legalización**: Se actualizaron las consultas de `showembarque` y `showdestino` en el modelo de Puertos para unir por `idpuerto` manteniendo una condición de respaldo (fallback) por `codigo`. Esto soluciona un error fatal en la API que afectaba la carga del módulo de Legalización en registros legacy.
- **Orden de Trabajo**: Se ajustó el método `createdet` en el modelo de Orden de Trabajo para recibir e insertar correctamente el `idcodigo` como la llave foránea `idpuerto`.


### Cambiado
- En el controlador `Controlembarque.php`, la validación del dígito verificador ISO 6346 para contenedores ahora solo se ejecuta si el `tipocarga` es igual a 2 (Contenedor), permitiendo procesar correctamente despachos de tipo Cámara o Pallet sin falsos errores.

- **Backend / Instructivo de Embarque:** Se eliminó la restricción condicional `IF(e.estado < 2)` en la consulta SQL de actualización de datos del Exportador (modelo DUS). Esto permite que el campo **Booking** pueda ser modificado libremente sin importar si el instructivo ya se encuentra en proceso, sincronizando la lógica del backend con la habilitación de este campo en el frontend. ([modelo/dus.modelo.php](modelo/dus.modelo.php)).
- **Backend / Órdenes de Trabajo:** Se corrigió un bug histórico donde los administradores (Rol 1) no podían eludir el bloqueo de creación de instructivos para OTs con zarpe en el pasado, debido al uso de variables de sesión (`$_SESSION`) en lugar del Token JWT. ([controlador/Dus.php](controlador/Dus.php)).
- **Backend / Órdenes de Trabajo:** Se refactorizó la grabación de puertos para actualizar registros existentes en lugar de duplicarlos, y se añadió sincronización en cascada del manifiesto y la nave hacia los documentos de transporte (DUS). ([modelo/ordentrabajo.modelo.php](modelo/ordentrabajo.modelo.php)).

### Añadido
- **API (Bancos)**: Migración del mantenedor de Bancos a la nueva arquitectura V2 (FastRoute + Eloquent). Creación del controlador `[BancosController.php](app/Controllers/BancosController.php)` y modelo `[Bancos.php](app/Models/Bancos.php)`.
- **Órdenes de Trabajo:** El modelo ahora persiste el `id` real de base de datos (`idpuerto`) junto con el código oficial al guardar puertos de embarque y destino, mejorando la integridad referencial (`ordentrabajo.modelo.php`).

### Modificado
- **Modelos (Puertos)**: Refactorización sistemática de `[puertos.modelo.php](modelo/puertos.modelo.php)` aplicando cierre estricto de cursores PDO (`closeCursor`), estandarización de consultas `INNER JOIN` y documentación formal con DocBlocks.

### Corregido
- **Importaciones (Logística)**: Solucionado fallo crítico en `[importacion.modelo.php](modelo/importacion.modelo.php)` que impedía actualizar los puertos de origen y destino, la cantidad de bultos y el peso bruto al editar un expediente (los parámetros no estaban bindeados en la consulta SQL de `UPDATE`).

### Corregido
- **Órdenes de Trabajo:** Refactorizada la consulta del listado principal (`index`) para resolver los nombres de puertos usando la llave primaria real en lugar del código de aduana genérico, evitando colisiones de datos (`ordentrabajo.modelo.php`).

### Corregido
- **API Puertos:** Solucionado error SQL de "Columna desconocida" (`codigopais`) en la función `showcompaniaot` que impedía devolver la compañía transportadora de una OT específica (`puertos.modelo.php`).
- **Rutas API:** Ajuste de regex en la ruta de búsqueda de puertos por código para admitir carácteres alfanuméricos en vez de estrictamente numéricos (`config_rutas.php`).

### Cambios (Refactor)
- **Aduana (Backend)**: Se unificó la estrategia de logging de operaciones SOAP (AT, LEG, Consultas) moviendo la responsabilidad centralizada hacia `ServiciosAduana::registrarLog()`.
- **Aduana (Backend)**: Se adaptó el formato de logs al estándar Sandbox Aduana (`logs/aduana_webservice.log`, enmascaramiento de credenciales `***masked***`).
- **Controladores (Dus.php)**: Se eliminó el método redundante de logs locales y se inyectó el ID de instructivo directamente en las operaciones `recibe_dus` y `consulta_dus` para asegurar la trazabilidad.


### Reparado
- Bug crítico en el controlador `Dus.php` que bloqueaba la recuperación del Despachador nativo en etapas avanzadas del DUS (como Legalización) debido a una cláusula SQL hermética (`estado = 1`). Esto causaba que la Aduana rechazara silenciosamente las consultas por omisión forzada de credenciales.

### Seguridad
- **Credenciales Aduana:** Implementada clase `utils/Encrypter.php` con cifrado AES-256-CBC para almacenamiento seguro de contraseñas de agentes.
- **Enmascaramiento de Logs:** Las credenciales ahora se ocultan en los registros de auditoría al momento de ser guardadas o actualizadas.
- **Aislamiento de Entorno:** Eliminado el uso de variables de entorno (fallback a `.env`) en Producción dentro de `servicio_aduana/servicios_aduana.php`, forzando extracción estricta desde Base de Datos.

### Añadido
- **Controlador Dus:** Creado método auxiliar privado `instanciarServiciosAduana` para delegar la inyección segura y dinámica de credenciales a los clientes SOAP.
- **Modelo Agentes:** Agregado método `showByCodigo` para facilitar la búsqueda unívoca de agentes aduaneros en las instancias transaccionales.

### Corregido
- **Hardcodeo Removido:** Eliminados los códigos estáticos de agente (`C60`, `B74`) inyectados a nivel de controlador (`Dus.php`). Ahora se toman de forma dinámica de cada registro DUS.
- **Compatibilidad API:** Enrutamiento de actualización de contraseñas (`agentespass/[0-9]+`) migrado de `PUT` a `POST` en `config_rutas.php` para prevenir errores de parsing en payloads de tipo multipart/form-data.

### Arreglado
- **DUS (Controlador):** Removido el envío del nodo `<ValorObservacion>` para la observación 82 en operaciones de Exportación de Servicios (Tipo 202), en estricto cumplimiento del Anexo 35/51 de Aduanas.
- **DUS (Operación 202):** Corregido un error tipográfico en el controlador (`Dus.php`) que impedía la lectura de la **Fecha de Pago** desde la base de datos (`fechapagooperacion` a `fechapago`), garantizando la correcta generación e inclusión de este nodo en el XML hacia Aduana.

### [Añadido]
- `dus`: Se implementó lógica condicional para omitir la etiqueta `<RutaNumeroDeNave>` (número de manifiesto) en la generación de XML para DUS cuya vía de transporte sea Terrestre (código 3). Esto aplica tanto al Primer Envío (AT) como en Aclaraciones (ACLEG) y Legalización (LEG). ([controlador/Dus.php](controlador/Dus.php))

### [Corregido]
- `dus`: Se limitó la regla que omitía la etiqueta `<RutaNumeroDeNave>` en vía terrestre (código 3) para que aplique **únicamente** durante el Primer Envío (AT). En los procesos de Legalización (LEG) y Aclaración (ACLEG), el manifiesto se volverá a enviar con normalidad. ([controlador/Dus.php](controlador/Dus.php))
- `dus`: Se corrigió un error que impedía guardar los campos Moneda, Modalidad de Venta, Cláusula de Venta y Forma de Pago (Antecedentes Financieros) durante la fase de Legalización. Se removió el bloqueo condicional a nivel de base de datos para transferir la responsabilidad de esta regla a capas superiores. ([modelo/dus.modelo.php](modelo/dus.modelo.php))

### [Modificado]
- `importacion`: Actualizada la consulta del modelo para obtener los datos del cliente a través de `impo_proformas` en lugar de una relación directa, mejorando la integridad referencial. ([modelo/importacion.modelo.php](modelo/importacion.modelo.php))
### Añadido
- **Órdenes de Trabajo:** Refactorizada la sincronización en cascada de Manifiestos hacia los instructivos (`updatemanifiesto`). Ahora también propaga automáticamente el nombre de la Nave (`nombrenave`) hacia `dus_documentos_de_transporte` ([modelo/ordentrabajo.modelo.php](modelo/ordentrabajo.modelo.php)).

### Corregido
- **Cargas (Backend):** Solucionado error "Respuesta inválida del servidor" durante la creación de cabeceras de proceso. Se corrigió un problema de concurrencia de salidas JSON en el controlador/modelo que impedía notificar apropiadamente las fallas de base de datos a la vista. Ahora los errores se informan correctamente al usuario y se loguean detalladamente en el servidor (PDOException) ([controlador/Controlembarque.php](controlador/Controlembarque.php), [modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php)).
- **Órdenes de Trabajo:** Inyectado candado de inmutabilidad en la propagación de manifiestos y naves. El sistema bloquea explícitamente la actualización en cascada sobre instructivos que ya hayan sido Legalizados o Transmitidos a Aduana (`status IN (3, 4, 5)`), protegiendo la integridad documental declarada frente a alteraciones tardías en la OT maestra ([modelo/ordentrabajo.modelo.php](modelo/ordentrabajo.modelo.php)).

### Eliminado
- **Base de Datos / Infraestructura:** Depuración de scripts SQL y parches obsoletos de importación y control de DUS (`patch_estados.sql`, `patch_proformas_consignante.sql`, `sp_reparar_huerfanos_dus.sql`, etc.), consolidando los esquemas finales de importación en `patch_proformas.sql`.
### Añadido
- **Candados de Zarpe:** Bloqueo automático para la creación de nuevos Instructivos de Embarque y Solicitudes de Pago en Órdenes de Trabajo (OT) cuya fecha de zarpe (`fechaedt`) se haya cumplido ([controlador/Dus.php](controlador/Dus.php)). Para el caso de Pagos, se exige adicionalmente contar con un DUS válido asignado al instructivo ([controlador/Solicitudesdepago.php](controlador/Solicitudesdepago.php)).
- **UI de Candados:** Integración de alertas preventivas en el frontend (`SweetAlert`) que interceptan el bloqueo (HTTP 403) emitido por el backend, impidiendo continuar el flujo silenciosamente.

### Corregido
- **Solicitudes de Pago:** Resuelto un error crítico (SQL 500 `Unknown column instructivo`) al validar el DUS en una solicitud nueva, redirigiendo correctamente la validación hacia la columna `ot` real de la tabla `dus` ([controlador/Solicitudesdepago.php](controlador/Solicitudesdepago.php)).
- **Adjuntos (UI):** Solucionado error visual en la vista de edición donde la tabla intentaba renderizar registros fantasmas (`undefined`) cuando la petición devolvía cero resultados ([vista/modulos/solicitudesdepago/solicitudesdepago.js](../prod-client1/vista/modulos/solicitudesdepago/solicitudesdepago.js)).


### Corregido
- **Backend / DUS:** Restaurado el barrido de la tabla `dus_documentos_de_transporte` en `ModeloDus::deleteitem` para restablecer la correcta eliminación de registros de transporte huérfanos durante el guardado global de la Legalización ([modelo/dus.modelo.php](modelo/dus.modelo.php)).
### Corregido
- **Backend / Legalización:** El método global de guardado ya no fuerza el estado `0` (eliminado lógico) para los *Documentos de Transporte*, previniendo la pérdida de los registros tras la implementación de la edición *Virtual Inline* ([modelo/dus.modelo.php](modelo/dus.modelo.php)).
- **Backend / API:** Estandarizada la respuesta del controlador de DUS (`showdocumentosdetransportedet`) para devolver siempre el bloque `status` y `detalle`, resolviendo la incompatibilidad con el procesador JavaScript del frontend ([controlador/Dus.php](controlador/Dus.php)).
- **Backend / Legalización:** Deshabilitada la restricción que impedía el guardado en base de datos de los atributos del panel "Destino y Transporte" (ej. Puerto de Embarque) cuando la declaración ya superaba la fase de aceptación (`estado > 2`).
### Corregido
- **DUS (Controlador):** Solucionado error de sintaxis PHP (Unexpected '\') en `[controlador/Dus.php](controlador/Dus.php)` al llamar al método estático `\TextNormalizer::normalize()`. Esto restaura la correcta generación del XML DUS cuando la descripción de la mercancía supera los 70 caracteres (separación en múltiples atributos).
### Solucionado
- **DUS (Aduana XML):** Corregido rechazo de Aduana (*DEBE CONSIGNAR TOTAL VALOR FOB -LG-*) en Declaraciones Tipo 202. El sistema ahora ignora los vacíos de la cabecera y calcula el `ValorTotalFOB` sumando el `FobUs` exacto de cada ítem en tiempo de ejecución.
- **DUS (Controlador):** Error de ciclo de vida del DUS; los instructivos tipo 202 ahora nacen forzosamente como `LEG` desde su creación en la base de datos, evitando desajustes normativos de `AT`.

### Modificado
- **DUS (Arquitectura MVC):** Refactorización técnica trasladando las reglas de bloqueo de edición de transporte (cuando estado > 2) desde el archivo de consultas (`dus.modelo.php`) hacia el procesador central (`controlador/Dus.php`) cumpliendo con el patrón MVC.

- **DUS (Reglas de Negocio):** Modificada la validación estricta en `ModeloDus::actdestinotransporte` para permitir la edición de `RegionOrigen`, `codigopuertoembarque51`, `glosaPuertoEmbarque51` y `tipoCarga` cuando el instructivo se encuentra en estado de Legalización (estado 2). Previamente, el sistema bloqueaba silenciosamente la sobrescritura de estos campos (`e.estado < 2`). Autorizado por Marjorie Vera (24-06-2026).

### Corregido
- **DUS (Controlador):** Reparado el fallo donde la API ignoraba por completo los campos `secuencia`, `nombrenave`, `rutanave`, `numerodocumeot` y `fechadocumento` enviados desde el frontend durante el guardado de Documentos de Transporte, evitando que se guarden como `NULL` en la base de datos.
- **DUS (Modelo):** Reestructurados los métodos de creación de documentos de transporte (`createdocumentot` y `createdocumentoleg`) para operar bajo lógica `UPSERT` transaccional. Además, se transformaron las entradas vacías (`""`, `"undefined"`, `"null"`) a literales `NULL` de SQL para sortear el fallo crítico del *Strict Mode* de MySQL en columnas de tipo `DATE`.
- **DUS (Persistencia):** Excluida temporal y permanentemente la tabla `dus_documentos_de_transporte` del procedimiento masivo de limpieza (`deleteitemins`), previniendo la pérdida estructural de datos al guardar un instructivo de embarque sin interacciones.
- **DUS (Depuración):** Expuesto el mensaje técnico nativo de `errorInfo` de PDO dentro del campo `detalle` de la respuesta JSON (HTTP 404), mejorando radicalmente la depuración de la capa de datos.

### Corregido
- **API Dus:** Se estandarizó el formato de respuesta del endpoint `showconsignatario` para que siempre devuelva el objeto dentro de la llave `detalle`, garantizando homogeneidad con el resto de la API.
- **Base de Datos Dus:** Se mitigaron errores críticos HTTP 500 en la inserción de Vistos Buenos y Documentos de Transporte, transformando las cadenas literales de Javascript `"null"` y `"undefined"` a verdaderos valores nulos (`NULL`) en MySQL Strict Mode.

### [Corregido]
- **Modelo DUS (`dus.modelo.php`):** Eliminada la condición SQL restrictiva `IF(e.estado < 2)` en la función `actdestinotransporte`. Esto soluciona un bug crítico que impedía guardar cambios en la "Compañía Transportadora" y el "Emisor del Documento de Transporte" durante la fase de Legalización (estado >= 2).

### Corregido
- **DUS (Modelo):** Resuelto error de base de datos `SQLSTATE[HY093]: Invalid parameter number` en los métodos de actualización de Instructivo (`actexportador`, `actdestinotransporte` y `actantecedentesfinancieros`) que ocurría al guardar datos en el frontend. Se reemplazaron las subconsultas correlativas por `INNER JOIN dus_encabezado` al validar la inmutabilidad de los estados (`e.estado < 2`), previniendo que PDO lance excepciones por reutilización múltiple del mismo parámetro (`:instructivo`).

### Corregido
- **DUS (Modelo):** Solucionado un error de producto cartesiano en el listado de Instructivos por Manifiesto (`dusmanifiesto()`) que causaba registros duplicados en la interfaz si existían múltiples documentos de transporte. Se implementó una agrupación segura para MySQL Strict Mode (`ONLY_FULL_GROUP_BY`) y una concatenación inteligente para visualización de múltiples naves (`GROUP_CONCAT`).

### Corregido
- **DUS (Modelo):** Se extendió el bloqueo de inmutabilidad SQL a `dus_exportador` (restringiendo el `booking`) y `dus_destino_transporte` (restringiendo puertos y empresas de transporte). Si el instructivo tiene estado igual o mayor a 2, la base de datos rechaza cualquier alteración enviada a estos campos.

### Corregido
- **DUS (Modelo):** Se extendió el bloqueo de seguridad SQL a las tablas secundarias (`dus_destino_transporte` y `dus_antecedentes_financieros`). Ahora los datos sensibles (Oficina de Aduana, Tipo de Carga, Moneda, Modalidades y Forma de Pago) son inmutables desde el backend si el estado del instructivo es igual o superior a 2 (DUS emitido).

### Corregido
- **DUS (Modelo):** Bloqueo a nivel de base de datos en `Dus.modelo.php` para impedir que se altere el `codigotipooperacion` de un instructivo cuyo estado sea igual o mayor a 2 (DUS ya obtenido), garantizando la integridad de operaciones ya declaradas a la aduana.

### Corregido
- **Aduana DUS (Tipo 202):** Eliminados valores estáticos temporales y ajustado el generador de XML (`tdusf202`) para que respete fielmente los registros de la base de datos. Se vinculó de manera dinámica el Número y Fecha del Documento de Transporte, así como la Fecha de Pago Operación. Además, se omitió estructuralmente el nodo `MontoTotalCif` al no aplicar para servicios.
- **Aduana DUS (Tipo 202):** Mejorado el formateador de la Descripción de Ítems (Atributo 1) para que recupere la glosa completa del usuario sin sufrir recortes por caracteres delimitadores (`;`).
- **Legalización DUS (Routing):** Solucionado error `404` en la ruta `/legalizacion-update` originado por migración legacy a V2. Se restauró el ruteador antiguo basado en expresiones regulares para asegurar compatibilidad con la vista nativa de legalización.

### Corregido
- **DUS (Modelo):** Solucionado error crítico en `ModeloDus::createobsitem` por fallos estructurales que provocaban la reversión de transacciones y pérdida de observaciones:
  - Extraídos los `bindValue` PDO fuera del condicional del Ítem 1 para asegurar la vinculación obligatoria de parámetros comunes.
  - Implementado parseo explícito para interceptar el string literal `"null"` (enviado por Javascript al omitir observaciones) y castearlo a `0`, previniendo la excepción MySQL `Incorrect integer value`.
### Corregido
- [controlador/Clientes.php](controlador/Clientes.php): Flexibilización controlada de la expresión regular de seguridad (`preg_match`) en `update()` para soportar correctamente el ingreso de signos más (`+`) y apóstrofes (`'`).
### Añadido
- Nuevos Controladores y Modelos (`Controlsolicitudespagoimpo`) para aislar la lógica de pagos de Importación respecto de Exportación.
- Nuevo script SQL (`database/limpiar_importacion_testing.sql`) destinado exclusivamente a los reinicios rápidos de transacciones locales durante QA.

### Arreglado
- **Crítico:** Ausencia de control de idempotencia en `ModeloProformas`, lo que permitía la inserción duplicada en caso de concurrencia masiva o dobles clics desde la interfaz.
- Condicionales mal formulados para lectura de estados (`$auxEstado` vs `$auxestado`) en la plantilla de correo de Importación.


### Corregido
- Solicitudes de Pago Impo: Se agregó el campo `proforma_id` al cruce de tablas en `solicituddetalle` para reemplazar el concepto obsoleto de OT en la vista.

### Añadido
- Nuevo controlador `[controlador/Solicitudesdepagoimpo.php](controlador/Solicitudesdepagoimpo.php)` dedicado a la gestión de Solicitudes de Pago de Importación.
- Nuevo modelo `[modelo/solicitudesdepagoimpo.modelo.php](modelo/solicitudesdepagoimpo.modelo.php)` optimizado para consultas SQL del flujo de importaciones.

### Modificado
- `[rutas/config_rutas.php](rutas/config_rutas.php)` reestructurado: las rutas clonadas de pago de importación fueron trasladadas a sus métodos HTTP correctos (GET, POST y DELETE).

### Corregido
- Solucionado error HTTP 404 (Ruta no encontrada) en la API moviendo los endpoints de obtención (ej. `solicituddetalleimpo`) al bloque GET.

### Eliminado
- Eliminados endpoints irrelevantes clonados de Exportaciones (`obtbooking`, `obtinstructivos`) en la API.

### Añadido
- **Importaciones:** Creado el trait arquitectónico `ImpoStorageTrait` ([app/Traits/ImpoStorageTrait.php](app/Traits/ImpoStorageTrait.php)) para centralizar de forma segura la subida de archivos del módulo, estandarizando validaciones de *Magic Bytes*, creación de directorios y obtención de códigos de agente.

### Modificado
- **Importaciones:** Refactorizados los controladores de Provisión de Fondos (SP1) y Solicitudes de Pago (SP2) para utilizar el nuevo `ImpoStorageTrait`, eliminando más de 80 líneas de código duplicado y estandarizando de forma estricta las rutas de almacenamiento físico a `archives/impo/...`.

### Corregido
- **Importaciones (Frontend):** Corregido fallo silencioso en la vista de *Fondos Ingresados* (`importacion.js`) ajustando la regla de visualización estricta del icono de clip para reconocer únicamente la ruta correcta en inglés (`archives/`), solucionando la impresión de la ruta en texto plano.

### Corregido
- Deducción de fondos en operaciones de importación: Se ha restringido el cálculo de `Egresos` para que descuente únicamente las solicitudes de pago "Pendientes" y "Pagadas", liberando el saldo secuestrado previamente por las solicitudes en estado "Borrador".

### Modificado
- Refactorización matemática: El controlador `ImpoProvisionFondos` ahora orquesta y retorna un bloque de `resumen` (ingresos, egresos y saldo) delegando las sumas pesadas a consultas nativas de base de datos (`SUM()`).
- Tolerancia a fallos: Eliminada la dependencia estricta de la extensión de PHP `fileinfo` reemplazando `mime_content_type` con una lectura nativa de cabeceras binarias y `getimagesize()` en subidas de comprobantes.

### Corregido
- Join obsoleto en base de datos reparado al cruzar agentes. Se usa `usuarios.id` en lugar del antiguo `idusuario`.

### Añadido
- Nuevo controlador `ImpoProvisionFondos` y modelo `impo_provision_fondos.modelo.php` para la gestión de fondos.
- Nuevas rutas asociadas en [rutas/config_rutas.php](rutas/config_rutas.php) para la manipulación de fondos de importación.

### Corregido
- Extracción de parámetro del enrutador en la API usando `reset()` para prevenir errores de estructura en `preg_match()`.
- Cruce de código de agente en `obtenerCodigoAgentePorExpediente` corregido para relacionar mediante `usuario_creacion`.

### Añadido
- Soporte para intercepción de payloads `php://input` en controladores V1 de Proformas para peticiones mixtas.
- Anexo oficial del *Council* con recomendaciones arquitectónicas para Importaciones documentadas en el Plan de Implementación.
- Implementación de la directiva de prefijos: Los códigos de expediente ahora se almacenan como `EX2{id}` (Prefijo Oficial `EX2` desde `PrefixDictionary` + ID) y se formatean dinámicamente (`EX2-{id}`) en el Controlador para la vista.

### Corregido
- **Importaciones:** Resuelto error `SQLSTATE[HY093]: Invalid parameter number` en `ImpoSolicitudPago` provocado por el doble uso de un placeholder (`:rut`) al consultar clientes con emulación de `prepare` desactivada en PDO.
- **Importaciones:** Añadidos los métodos stubs `obtenerAnticipoTotal` y `obtenerAnticipoConsumido` en `ModeloImpoSolicitudPago` para prevenir errores fatales de llamadas a métodos indefinidos durante la creación de solicitudes de pago.
- Eliminación de la limitante estricta `WHERE estado = 'Aceptada'` en el Modelo de Proformas (`proformas.modelo.php`), permitiendo un listado condicionado manejado puramente por la UI.

### Corregido
- **Control Embarque (API):** Solucionado el bloqueo preventivo al insertar cabeceras de proceso por límite de contenedores excedido. El sistema ahora permite la operación de forma excepcional si el contenedor ingresado ya existía previamente en la declaración, aplicando la restricción de límite únicamente a contenedores nuevos.

### Añadido
- **Control Embarque (API):** Blindado el endpoint de cuadratura (`updatecuadrar`) implementando una restricción de origen (`origen`). Ahora, si una declaración se encuentra en estado Liquidado (3), el backend exige de forma estricta que cualquier modificación de retroceso provenga exclusivamente del módulo de Orden de Trabajo y sea ejecutada por administradores o gerencia (Roles 1 y 2).

### Mejorado
- **Usuarios:** Limpieza de comentarios internos y corrección de errores tipográficos en el controlador principal de validación de rutas y privilegios.
- **Backend Agentes:** Sustitución de `SELECT MAX(id)` por el sistema transaccional `lastInsertId()` de PDO para blindar la generación de registros frente a condiciones de carrera (MySQL Best Practices).
- **Frontend Agentes:** Optimización algorítmica de JavaScript en el panel de Agentes aplicando la estrategia "Cache Property Access", acelerando la inyección al DOM y reduciendo los tiempos de iteración al construir las tablas (Vercel Performance Best Practices).


### Añadido
- **Agentes:** Implementada validación en BD para bloquear la generación de códigos de despacho si el rango interfiere con registros existentes.
- **Agentes:** Nuevo endpoint `POST /agentescodigodespachodelete/[id]` para la eliminación lógica individual de códigos libres no utilizados.
- **Frontend Agentes:** Botón en la tabla de detalle para que los Administradores puedan eliminar códigos individuales de forma segura.
- **Frontend Agentes:** Bloqueo automático de 60 segundos en el botón de generación de códigos para prevenir ataques o dobles clics.

### Añadido
- **Solicitudes de Pago (Importaciones):** Implementada la capacidad de eliminar archivos adjuntos de forma individual en el detalle de la solicitud, privilegio restringido de manera estricta al Rol 1 (Administrador).
- **Interfaz Gráfica:** Integración de cuadros de diálogo estilizados con `SweetAlert2` para la confirmación de eliminación de comprobantes.
- **Auditoría de Documentos:** Las eliminaciones de adjuntos operan mediante "soft-delete" lógico (`estado = 0`) en la base de datos, manteniendo un rastro contable.

### Corregido
- **Flujo de Pago:** Resuelto un fallo crítico donde, al subir el comprobante presionando "Pagado", la solicitud no transicionaba de estado.
- **Lógica de Documentación:** Ahora el sistema bloquea y prohíbe anexar documentos adicionales a la solicitud si esta aún no ha sido pagada.
- **Estabilidad de API:** Evadido un defecto oculto en `HttpRequestHandlerTrait` mediante la reconducción de peticiones AJAX destructivas a través del canal seguro POST.

### Añadido
- **DUS / Aduanas:** Inyectado un interceptor de validación previo a la generación del XML DUS en `[controlador/Dus.php](controlador/Dus.php)` que aborta el proceso devolviendo un HTTP 400 detallado si detecta que el Número Interno de Despacho está vacío o es inválido ("S/I"), previniendo sobrecargar el servicio web de la Aduana con esquemas corruptos.

### Corregido
- **Backend (DUS):** Refactorizada la arquitectura de asignación de números del *pool* de agencia en `[modelo/dus.modelo.php](modelo/dus.modelo.php)`. Se reescribieron los métodos de actualización (`actcodigodespachado`, `actcoddesp`) para usar transacciones atómicas seguras (`BEGIN ... COMMIT`) y cruces estrictos con `INNER JOIN`, erradicando definitivamente las condiciones de carrera y la contaminación cruzada que permitía que el sistema asignara el mismo número de despacho a exportadores distintos simultáneamente.

### Corregido
- Error en liquidación de honorarios para cliente Frusan donde el costo del Agente no cambiaba de tarifa contenedor a pallet, provocando márgenes negativos en UI.

### Modificado
- Matemáticas de liquidación migradas y blindadas dentro del Backend, entregando un DTO inmutable.
- Lógica de negocio comercial (Frusan, Puertos) refactorizada y extraída al helper central estático `evaluarUsoLogicaPallet` en `[modelo/liquidacion.modelo.php](modelo/liquidacion.modelo.php)`.
- Validación del cliente Frusan restringida estrictamente a su RUT para evitar falsos positivos.

### Modificado
- **Agentes / Reglas de Seguridad:** Endurecida la política de uso de herramientas de Git en `[.agents/rules/security-and-safety.md](.agents/rules/security-and-safety.md)`. Se incorporó una regla estricta de *Tolerancia Cero* que bloquea la ejecución autónoma de comandos `git commit` y `git push` sin una autorización humana explícita, directa y literal, previniendo asunciones de permiso en bloque.
- **Liquidaciones (Consolidado):** Completada la erradicación de las validaciones frágiles por nombre comercial de exportador (`LOWER(nombre) LIKE '%frusan%'`) en la consulta principal de `ModeloLiquidacion::obtdetalleConsolidado`. Ahora, el motor de tarifas y vías de transporte utiliza exclusivamente el `rutexportador` (`86381300%`), asegurando integridad matemática independientemente de alteraciones en la razón social.
- **Liquidaciones (Reglas Comerciales):** Se refactorizó la lógica de negocio para la asignación de tarifas y excepciones. La regla forzada para el cliente "Frusan" en `[controlador/Liquidacion.php](controlador/Liquidacion.php)` y el cruce de tarifas en `[modelo/liquidacion.modelo.php](modelo/liquidacion.modelo.php)` ahora se realizan verificando el RUT comercial (`rutexportador LIKE '86381300%'` y `f.rut = e.rutexportador` respectivamente), erradicando las validaciones frágiles basadas en el nombre del cliente (`LOWER(nombre)`) que provocaban fallos al asignar tarifas negociadas o al aplicar cobros por pallet si el nombre sufría variaciones ortográficas en el DUS.

### Añadido
- **Control Embarque / DUS:** Implementada la sincronización automática de "Marcas" hacia el DUS durante el procesamiento o reproceso FTP de las guías. Ahora, el sistema toma las etiquetas (`etiquetas`) declaradas en el detalle de la mercancía, las agrupa sin duplicados y las inyecta directamente en la tabla `dus_bultos` (campo `nombre`), respetando la restricción normativa de Aduanas (máximo 65 caracteres). Esto garantiza la correcta generación del nodo `<IdentificacionBulto>` en el XML de exportación.

### Modificado
- **RAE (Integración):** Refactorizado `[controlador/ReporteRAE.php](controlador/ReporteRAE.php)` para soportar iteración dinámica de puertos de destino. Ahora el sistema genera los bloques jerárquicos (0, 1 y 2) de manera agrupada y secuencial para cada puerto distinto que posea una Referencia Oficial. Adicionalmente, se eliminó el prefijo "0" en la línea de cabecera a solicitud del cliente.

### Documentación
- **RAE:** Actualizada la documentación en `[docs/integraciones/Formato_RAE_SAP.md](docs/integraciones/Formato_RAE_SAP.md)` reflejando el cambio de estructura para múltiples puertos de destino.


### Corregido
- **Control Embarque / DUS:** Corrección de la validación `!empty` en el proceso de creación de encabezado y sincronización de contenedores FTP en `[controlador/Controlembarque.php](controlador/Controlembarque.php)`.
- **Órdenes de Trabajo:** Refactorizado `updatemanifiesto` en `[modelo/ordentrabajo.modelo.php](modelo/ordentrabajo.modelo.php)` inyectando la restricción `ddt.estado = 1` y `d.estado = 1` para asegurar que solo se sincronicen documentos de transporte lógicamente activos.
- **Backend (DUS):** Inyectada la asignación `estado = 1` en las rutinas de actualización `actdocumentos` y `actvistobueno` del `[modelo/dus.modelo.php](modelo/dus.modelo.php)`, resolviendo definitivamente la falla crítica de soft-delete en cascada que dejaba las tablas satélites permanentemente huérfanas (estado 0) al editar un DUS.

### Añadido
- **Infraestructura (BD):** Implementado el Procedimiento Almacenado `sp_reparar_huerfanos_dus` en `[database/Procediminetos/sp_reparar_huerfanos_dus.sql](database/Procediminetos/sp_reparar_huerfanos_dus.sql)` como red de seguridad (*Capa 2*) para monitorear DUS activos y revivir dinámicamente anexos (contenedores, bultos, ítems) desconectados por caídas de red del frontend.

### Documentación
- **SAP (RAE):** Actualizado el archivo `[docs/integraciones/Formato_RAE_SAP.md](docs/integraciones/Formato_RAE_SAP.md)` precisando detalles críticos de alineación y relleno (padding) para la integración RAE.

### Corregido
- **RAE (`reporte_rae.modelo.php`):** Solucionado un defecto crítico de agrupación en la obtención de referencias para el TXT. Anteriormente, si una OT carecía de referencias en el Control de Embarque, el sistema hacía un fallback genérico al DUS promediando y aplastando todos los destinos de la OT en una sola fila (usando `MAX()`). Ahora, el backend cruza e identifica cada contenedor a través de la tabla `dus_contenedores` para mapearlo exactamente con la Referencia Oficial de su DUS respectivo. Esto garantiza que las OTs con múltiples destinos (ej. M784, M770, M768, M789, M792) se separen y visualicen correctamente, habilitando la descarga independiente de TXT para cada destino.
- **RAE (TXT):** Solucionado el fallo de cálculo de Kilos Netos (`kn_txt`) en la generación del archivo posicional. El sistema ahora exporta el Peso Neto Unitario (`totalkn / cajas`) en lugar de dividir el tonelaje total, coincidiendo con la especificación requerida por SAP y los valores de entrada de Control de Embarque (ej. 19.0 KN). Se documentó la corrección técnica en `[docs/integraciones/Formato_RAE_SAP.md](docs/integraciones/Formato_RAE_SAP.md)`.
- **RAE (TXT):** Solucionado el fallo de homologación de puertos (ej. San Vicente a "SV") en la generación del archivo TXT del RAE. La consulta en `[modelo/reporte_rae.modelo.php](modelo/reporte_rae.modelo.php)` fue corregida para extraer el `id` real del puerto de origen (`p_origen.id`) en lugar de su código alfanumérico interno, permitiendo que `PrefixDictionary` capture y asigne correctamente las excepciones geográficas.

### Modificado
- **RAE (API):** El endpoint `/ratificacionembarque/txt` en `[controlador/ReporteRAE.php](controlador/ReporteRAE.php)` ahora retorna un objeto JSON (conteniendo el `filename` oficial resuelto por `PrefixDictionary` y el `content`) en lugar de texto plano, delegando la construcción centralizada del nombre del archivo al backend para evitar duplicidad o hardcoding en los clientes.

### Añadido
- **Autorización de Rutas:** Integrado el submódulo `ratificacionembarque` al arreglo de excepciones directas en `[controlador/Usuarios.php](controlador/Usuarios.php)`, permitiendo el acceso de lectura nativa desde el Dashboard de Clientes sin requerir validación explícita de permisos en la tabla de usuarios.

### Añadido
- **Solicitudes de Pago**: Inyección de campo `num_ie_impo` al dataset de reportes para exponer IDs de instructivos/expedientes ([`modelo.php`](./modelo/controlsolicitudespago.modelo.php)).

### Arreglado
- **Solicitudes de Pago**: Formateo de ID exportado (restauración del prefijo sin guion) ([`Controlsolicitudespago.php`](./controlador/Controlsolicitudespago.php)).

### Modificado
- **Diccionarios (`PrefixDictionary.php`)**: Se simplificaron los prefijos del sistema eliminando el cero a la izquierda en la numeración (ej. `SP01` ahora es `SP1`, `EX01` pasa a `EX1`, etc.) para estandarizar el formato con tres caracteres (dos letras y un número).

### Añadido
- **docs(importaciones)**: Incorporado el resumen de la reunión (15 de junio) y el plan de implementación detallado para la actualización del módulo de importaciones, la gestión de la Pro forma y los pagos (SP2).
- **chore(skills)**: Actualizados los skills de desarrollo (`error-detective`, `vercel-react-best-practices`) y añadido el nuevo skill `council` para análisis multi-perspectiva.

### Seguridad
- **Dashboard Cliente:** Parcheado agujero de seguridad tipo "Fallo Abierto" (Fail Open) en `[modelo/dashboardcliente.modelo.php](modelo/dashboardcliente.modelo.php)`. Anteriormente, si un usuario debía ser filtrado pero no tenía clientes asignados en `usuario_cliente_reporte`, la consulta omitía el filtro `WHERE` y permitía acceso global involuntario. Ahora se inyecta un candado matemático (`AND 1 = 0`) para bloquear la vista por defecto.
- **Dashboard Cliente:** Reforzada la lógica de autorización en `[controlador/DashboardCliente.php](controlador/DashboardCliente.php)` para exigir asociación de cartera obligatoria a TODOS los roles del sistema, a excepción exclusiva del Administrador General (Rol 1).
- **Dashboard Cliente:** Refactorizada la autorización en `[controlador/DashboardCliente.php](controlador/DashboardCliente.php)` para extraer de forma inmutable el ID y Rol del usuario desde el Token JWT, anulando el riesgo de escalamiento de privilegios vía parámetros GET.

### Eliminado
- **Limpieza Interna (Backend):** Remoción de 27 archivos y artefactos técnicos obsoletos o temporales (scripts de `audit/`, reportes de estrés, esquemas de migración `database/` antiguos, documentación `docs/` en desuso y bitácoras `log/*.xml`), consolidando el repositorio hacia un estado puramente productivo.

### Corregido
- **Aduanas (DUS):** Implementada rutina de auto-cuadratura matemática en `[controlador/Dus.php](controlador/Dus.php)`. Ahora el sistema asegura dinámicamente que el Total de Bultos y Peso Bruto coincidan matemáticamente con la suma de los detalles (Evitando Errores Aduana 042, 043 y 227).
- **Aduanas (DUS):** Restaurada la regla normativa del Esquema que restringe el nodo `<FobUnitario>` exclusivamente para operaciones distintas a 201 (Exportación Normal).

### Corregido
- **RAE (`reporte_rae.modelo.php`):** Solucionado un problema severo de producto cartesiano al extraer los tiempos de Zarpe y ETA en la generación de TXT RAE. Se reemplazaron los `LEFT JOIN` directos a `ot_puertodestino` y `ot_puertoembarque` por subconsultas atómicas filtradas por el último registro activo (`MAX(id)`), previniendo que los contenedores se imprimieran múltiples veces (hasta 45 repeticiones por contenedor) debido al historial de itinerarios de las naves. Además, se inyectó el filtro `c_cons.estado = 1` para prevenir la duplicación de ítems causada por registros de homologación de consignatarios eliminados lógicamente (basura `0000`).
- **RAE (`ReporteRAE.php`):** Corregido el registro Tipo 2 del archivo RAE. Las fechas y horas de llegada y embarque ahora extraen y reflejan de manera fiel la ETA y el Zarpe reales extraídos de las tablas del puerto respectivo, en lugar de reutilizar los campos inactivos (`horaguia`, `fechaguia`) que devolvían el valor `00:00`.
- **RAE (`ReporteRAE.php`, `Formato_RAE_SAP.md`):** Actualizada la lógica de relleno (*padding*) del registro Tipo 1 para inyectar estrictamente ceros a la izquierda (`STR_PAD_LEFT`) en los códigos homologados del recibidor, especie y variedad, cumpliendo rigurosamente con los lineamientos estructurales del sistema ABAP de SAP.
### Corregido
- **Backend (DUS):** Se solucionó un error crítico en `ModeloDus::createobsitem` ([modelo/dus.modelo.php](modelo/dus.modelo.php)) donde la inserción de observaciones secundarias fallaba y provocaba el *rollback* completo de la transacción cuando el frontend enviaba valores `undefined`. Ahora se ignoran explícitamente y se aplica un *fallback* seguro a `0` para campos vacíos, respetando el *Strict Mode* de MySQL.

### Modificado
- **Backend (DUS):** Se integró un registro simplificado de depuración (`error_log`) en las rutinas de inserción de observaciones para auditar silenciosamente los valores inyectados por la API.

### Refactorización
- **Backend (DUS):** Refactorización integral de la clase `ModeloDus` ([modelo/dus.modelo.php](modelo/dus.modelo.php)). Se implementó un manejo riguroso de excepciones de base de datos (`try/catch (\Throwable)`) y cierre estricto de cursores PDO (`closeCursor`), solucionando las fugas de memoria y el agotamiento del pool de conexiones que causaban duplicaciones durante peticiones concurrentes masivas (ej. legalización DUS).
- **Backend (DUS):** Reestructuración bajo principios DRY de las rutinas de eliminación en cascada (`deleteitem`, `deleteitemins`) utilizando arreglos estáticos iterables y protegiendo el retorno de cabeceras JSON al remover impresiones nativas (`print_r`).

### Añadido
- **API Clientes**: Soporte de base de datos y endpoints (GET/POST) para asociar un Broker Principal y múltiples Brokers Opcionales a un exportador.



### Corregido
- **Órdenes de Trabajo:** Flexibilizada la consulta cruzada de DUS y Exportador (`modelo/clientes.modelo.php`) integrando validación por RUT y coincidencia parcial para evitar la pérdida de relación de clientes con nombres truncados por Aduanas al declarar carga.
- **DUS:** Corregido el mapeo crítico del parámetro `instructivo` en `ModeloDus::update` ([modelo/dus.modelo.php](modelo/dus.modelo.php)), solucionando el fallo donde el sistema actualizaba 0 registros al intentar buscar la llave primaria (ID) utilizando el `numerointernodedespacho`.
- El controlador de DUS ahora recibe e inyecta dinámicamente el `instructivo` en el arreglo de datos de la función `update` y `createid` ([controlador/Dus.php](controlador/Dus.php)).

### Modificado
- **Logs:** Comentada la regeneración en texto plano de los XML completos en el log de auditoría `log/debug_dus_at.log` para reducir drásticamente el ruido visual y optimizar el análisis de errores de conexión SOAP ([controlador/Dus.php](controlador/Dus.php)).

### Corregido
- **CorreosGraph:** Se ajustó la respuesta del método `proceso()` para devolver un JSON válido (`{"status": 200, "detalle": $respuestaAPI}`) en lugar de un string en texto plano. Esto soluciona un error crítico de parseo en el frontend (`callAjax`) que provocaba que la interfaz se congelara en "Procesando Envío" al enviar notificaciones desde Solicitudes de Pago y otros módulos. ([controlador/CorreosGraph.php](controlador/CorreosGraph.php))
- **Especies:** Modificada la consulta SQL del método `ModeloEspecies::show()` incorporando un `LEFT JOIN` con la tabla `unidadmedida`. Ahora devuelve explícitamente el campo `unidadmedidacodigo` (ej. "KGM"), corrigiendo la inconsistencia que dejaba los selectores vacíos en el frontend ([modelo/especies.modelo.php](modelo/especies.modelo.php)).


### Añadido
- **Clientes:** Ordenamiento alfabético por defecto (A-Z) para la recuperación de Consignatarios vinculados a un Cliente en el modelo de BD (`ModeloClientes::showconsig`).

### Corregido
- **Aduanas:** Se solucionó el bloqueo en el flujo de Primer Envío de DUS (Normal y Servicios) aplicando Output Buffering a las funciones del controlador `[controlador/Dus.php](controlador/Dus.php)` (`tdusf`, `tdusf202` y `consultadus`) para prevenir que las advertencias internas de PHP corrompan el formato JSON de respuesta devuelto al frontend.
- **DUS / XML DUS:** Refactorizado el endpoint `consultadusleg` en [controlador/Dus.php](controlador/Dus.php) para resolver correctamente el `instructivo` de base de datos a partir del `numerointernodedespacho`. Se incorporó además la captura del buffer de salida (`ob_start()`) sobre `registroaduana` para prevenir que eventuales excepciones de base de datos corrompan el formato JSON de la respuesta hacia el frontend.
### Añadido
- **RAE (`Formato_RAE_SAP.md`):** Actualizada la documentación oficial de la integración RAE con SAP, detallando el origen de los datos en PHP y especificando cuáles campos corresponden a códigos homologados.

### Modificado
- **RAE (`ReporteRAE.php`, `reporte_rae.modelo.php`):** La generación del TXT RAE ahora delega la resolución del Puerto de Embarque al servicio centralizado `PrefixDictionary`.
- **Diccionarios (`PrefixDictionary.php`):** Añadido método `getPuertoRAE($id, $nombre)` que prioriza un prefijo asignado manualmente, y en caso de no existir, mantiene la lógica de fallback extrayendo las dos primeras letras del nombre del puerto.

### Añadido
- **Importaciones:** Creado script `limpiar_importaciones.sql` usando sentencias `DELETE` para reiniciar los datos de prueba de importaciones evadiendo conflictos de llaves foráneas.
- **Importaciones:** Nueva lógica de cálculo para la póliza de seguros, incluyendo soporte para un seguro teórico por defecto del 2%.
- **Documentación:** Agregado documento oficial `docs/api_documentosaduanerosdus_resumen.md` que detalla los 7 endpoints de importación, incluyendo Request, Response y validaciones tributarias.
- **DUS (Controladores):** Endpoint `/recibe-dus` (`RecibeDusV1::index()`) documentado a nivel de sistema; recibe la validación y crea el documento en BD.

### Modificado
- **Importaciones:** El campo `proveedor_id` fue reemplazado por un campo de texto libre `consignante` tanto en Backend (Controlador/Modelo).
- **Importaciones:** Actualizados los payloads AJAX de importación para consolidar la recepción del arreglo dinámico de los CDA y los estados de la póliza.
- **Importaciones:** El modelo de base de datos fue adaptado para procesar inserciones iterativas sobre la nueva tabla `impo_cda`.

### Añadido
- **Importaciones / Notas de Cobro**: Implementados endpoints y lógica de backend (`obtsolicitudesdepagoproc`, `createnota`, `updatenota`) en el modelo y controlador de `ImpoSolicitudPago` para permitir la agrupación y generación dinámica de Notas de Cobro (NK) sobre Solicitudes de Pago de Importación, operando y reutilizando eficientemente la tabla centralizada `notadecobro`.

### Añadido
- Nuevo endpoint `GET /dashboardoperaciones` para alimentar el panel principal de los usuarios del área de operaciones y aduanas.
- Modelo de datos que expone métricas en tiempo real: DUS Pendientes, DUS Legalizados del Mes y DUS con Alertas.


### Añadido
- Auto-fix de esquema para crear la columna `notadecobro` en `impo_solicitud_pago` de forma dinámica (Controlador de Reportes).

### Solucionado
- Bug visual crítico que impedía mostrar los prefijos `NK01-` y `NK02-` en la tabla consolidada debido a la sobreescritura de la columna `Prefijo_NC`.
- Fallo de ordenamiento (alfabético vs cronológico) en reportes contables. Se proyecta fecha cruda para que MySQL procese el `ORDER BY` correctamente.

### Añadido
- **Reportes Contables:** Incorporación de las Solicitudes de Pago de Importación en la misma consulta unificada de Exportación.

### Corregido
- **Reportes Contables:** Solucionado el fallo de compatibilidad de base de datos (`Error 1271 Illegal mix of collations`) forzando alineación con `CAST(AS CHAR)` en [modelo/reportescontables.modelo.php](modelo/reportescontables.modelo.php).
- **Controlador API:** Evitado el quiebre silencioso al añadir control de excepciones (500) y registro en log de errores de consultas en [controlador/Reportescontables.php](controlador/Reportescontables.php).


### Modificado
- [modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php): Actualización del binding de datos de `PDO::PARAM_INT` a `PDO::PARAM_STR` para los totales de kilos netos y brutos.

### Corregido
- **DUS / XML DUS:** Corregido el esquema de XML generado en [controlador/Dus.php](controlador/Dus.php) para la **Operación Tipo 220**. Se restauró el envío obligatorio del campo `ValorTotalFOB` dentro de `AntecedentesFinancieros`, omitiendo todos los demás datos financieros y códigos de adquisición. Esto resuelve los errores de rechazo 752 (*DEBE CONSIGNAR TOTAL VALOR FOB*) y 500 (*TOTAL VALOR FOB NO CUADRA CON DETALLE*) en el validador de la Aduana.

### Añadido
- **Usuarios:** Implementación de la autogeneración de contraseñas seguras de 12 caracteres alfanuméricos en el flujo de creación de usuarios ([controlador/Usuarios.php](controlador/Usuarios.php)), enviándolas directamente a la dirección del usuario mediante Microsoft Graph API para prevenir la manipulación de claves por administradores.
- **Usuarios:** Mecanismo de rollback físico automático en base de datos (`DELETE` sobre las tablas `usuarios` y `usuariospaginas`) en caso de fallo al despachar el correo de bienvenida.
- **Usuarios:** Envío de una notificación de aviso secundaria a los administradores (`mpereira@mih.cl` y `maq@mih.cl`) alertando de la creación del nuevo usuario (nombre y correo), pero omitiendo la contraseña generada por seguridad.

### Modificado
- **Usuarios (Correos):** Rediseñado el cuerpo de los correos de bienvenida y de notificación basándose en los estilos, colores, tablas y aviso legal de la plantilla [templates/email_dus.php](templates/email_dus.php), incorporando además un enlace de acceso directo a la plataforma `https://mihsystem.cl`.
- **Usuarios (Modelo):** Refactorización de [modelo/usuarios.modelo.php](modelo/usuarios.modelo.php) bajo directrices de `mysql-best-practices` y las reglas del proyecto: se reemplazó la consulta con condición de carrera `SELECT max(id)` por `lastInsertId()` atómico, se cambiaron los JOINs implícitos por `INNER JOIN` explícitos, se reemplazaron llamadas obsoletas `$stmt->close()` por `$stmt->closeCursor()`, se corrigió la asignación incorrecta `$stmt -= null` por `$stmt = null;` reubicando la liberación de recursos antes de los `return`, se previno la doble ejecución SQL al manejar errores, y se forzó `fechamodificacion = NOW()` en todas las cláusulas de actualización y eliminación lógica.
- **DUS / XML DUS:** Modificada la lógica de serialización de observaciones en [controlador/Dus.php](controlador/Dus.php) (en las funciones `tdusf`, `tdusfXML` y `duslegalizacion`) para interceptar el código de observación `95` bajo el tipo de operación `220`. Si el valor es `CR`, se fuerza la glosa a `REPARACION`; si el valor es `CP`, se fuerza a `PROCESAMIENTO`, garantizando que el XML DUS generado para Aduana cumpla con los estándares normativos. Asimismo, se adaptó la vigencia del régimen suspensivo (`PlazoVigenciaRegSusp`) en `tdusf` y `tdusfXML` para que en la operación `220` use la cantidad de días configurada en base de datos (`regsusp`), cayendo en el fallback de 365 días por defecto si está vacío.
- **Core / DUS:** Refactorización masiva in-situ del controlador principal `Dus.php` (4,600+ líneas) aplicando el estándar de buenas prácticas de PHP sin alterar la lógica de negocio ni el ruteo. Se inyectó `declare(strict_types=1)`, se eliminó la etiqueta de cierre de PHP `?>` para prevenir inyección de caracteres nulos, y se automatizó la reparación de 95 sentencias de `json_encode($var, true)` reemplazándolas por la emisión explícita de cabeceras HTTP (`application/json`) garantizando codificación segura. Además, se documentaron formalmente en español las 72 funciones públicas expuestas en la clase usando *DocBlocks* estandarizados.

### Corregido
- **Memos / Facturas:** Se solucionó un bug crítico introducido por el *MySQL Strict Mode Patch* (donde las liquidaciones nuevas se insertaban con `total = 0`) que causaba que en la grilla de creación de Memos (y en las exportaciones Excel/PDF de Memos) las nuevas liquidaciones, como las de **FRUSAN**, se visualizaran con valor `$ 0`. Para resolver esto, los métodos `indexmemo` y `obtfacturasmemo` de `modelo/memo.modelo.php` fueron reescritos para interceptar dinámicamente si el total de la liquidación en base de datos es `0` (o nulo) y, en dicho caso, calcular y proyectar on-the-fly el total real sumando todos sus honorarios (`SUM(honorario)`) aplicándole el multiplicador del IVA (`* 1.19`).
- **Control Embarque:** Se corrigió código inalcanzable en los métodos `showdeclaracion` y `showdusdeclaracion` de [modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php), asegurando que la liberación de recursos de la consulta PDO (`closeCursor` y asignación a `null`) se ejecute antes de retornar los datos.

### Modificado
- **Memos:** Se modificó la consulta en el método `indexmemo` de [modelo/memo.modelo.php](modelo/memo.modelo.php) para retornar dinámicamente la columna `prefijo` (ej. `NK01`, `LT01`) usando los valores centralizados en [app/Services/PrefixDictionary.php](app/Services/PrefixDictionary.php).
- **Control Embarque:** Se amplió el filtro de estados de declaraciones asociadas a declaraciones DUS en `showdusdeclaracion` de [modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php) pasando de `a.estado = 1` a `a.estado > 0` para permitir la recuperación de instructivos en distintos estados operativos.

### Añadido
- **Memos:** Implementación de los endpoints `/eliminarfacturasmemo` y `/eliminarnotamemo` en el backend para soportar la eliminación (desasociación) individual de Facturas y Notas de Cobro de un Memo sin necesidad de revertirlo completamente ([controlador/Memo.php](controlador/Memo.php), [modelo/memo.modelo.php](modelo/memo.modelo.php), [rutas/config_rutas.php](rutas/config_rutas.php)).
- **Memos:** Implementada la lógica Backend (API) para anular (revertir) Memos generados. Se añadió un nuevo endpoint seguro `/revertirmemo`, junto con un método transaccional (PDO) en el modelo para devolver el `estado = 0` al Memo y establecer `memo = 0` en las Facturas (`liquidado`) y Notas de Cobro (`notadecobro`) vinculadas, garantizando la consistencia y la no violación de restricciones NOT NULL de la base de datos ([controlador/Memo.php](controlador/Memo.php), [modelo/memo.modelo.php](modelo/memo.modelo.php), [rutas/config_rutas.php](rutas/config_rutas.php)).

### Corregido
- **Memos:** Solucionada la duplicación de ítems (Facturas y Notas de Cobro) en la grilla del frontend y en las exportaciones a PDF/Excel. La des-duplicación ahora se procesa mediante lógica en PHP puro (arrays) tras la ejecución SQL (`fetch`), eliminando definitivamente cualquier restricción o error de Strict Mode (`ONLY_FULL_GROUP_BY`) en servidores de producción al utilizar `LEFT JOIN` con tablas de detalle ([modelo/memo.modelo.php](modelo/memo.modelo.php)).

### Corregido
- **Solicitudes de Pago:** Solucionado el error de autorización (Acceso Denegado 403) en la ruta de reasignación administrativa, ajustando el nombre correcto de la clave del JWT (`rol_usuario` en lugar de `rol`) para validar correctamente a los administradores ([controlador/Solicitudesdepago.php](controlador/Solicitudesdepago.php)).

### Corregido
- **Memos:** Corregido el mapeo de rutas para `obtclienteporrut` usando expresiones regulares válidas (`[0-9a-zA-Z\-]+`) en lugar del formato V2 con llaves, evitando errores 500 en el backend ([rutas/config_rutas.php](rutas/config_rutas.php)).
- **Memos:** Restauradas y corregidas las sentencias `LEFT JOIN` en los métodos `obtfacturasmemo` y `obtnotasmemo` para asegurar la correcta recuperación de los campos `rutexportador` y `broker_id` ([modelo/memo.modelo.php](modelo/memo.modelo.php)).

### Añadido
- Endpoint seguro por rol (`/solicitudesdepagoreasignar`) para la reasignación administrativa de Solicitudes de Pago en `controlador/Solicitudesdepago.php`.
- Método `updateAsignacionAdmin` en `modelo/solicitudesdepago.modelo.php` para actualizar de forma atómica el cliente, instructivo y booking.

### Modificado
- Consulta SQL `solicitudesdepagoinfo` en `modelo/solicitudesdepago.modelo.php` ampliada para incluir la columna `booking`.
### Añadido
- **Aviso 10 (Legalizaciones Pendientes):** Se creó la plantilla de correo en [templates/email_legalizaciones_pendientes.php](templates/email_legalizaciones_pendientes.php) con diseño de tablas y estilos en línea compatible con todos los clientes de correo (basado en `email_dus.php`), incorporando las columnas de `Nº Instructivo` y `Prórroga` (Sí/No).
- **Cron de Alertas:** Se implementó el script cron en [cron/aviso_legalizaciones_pendientes.php](cron/aviso_legalizaciones_pendientes.php) para despachar diariamente a las 08:30 AM el reporte de DUS pendientes de legalización con plazos críticos (10 días o menos) a los administradores configurados en base de datos.

### Modificado
- **Logo de Empresa:** Se parametrizó la URL del logo de la empresa en las notificaciones por correo electrónico a través de la constante `EMAIL_LOGO_URL`, la cual se configura dinámicamente desde el archivo `.env` apuntando por defecto al asset local del frontend (`https://mihsystem.cl/assets/images/logo-mih.png`). Se adaptaron 8 plantillas de correo (`templates/email_*.php`) para consumirla.
- **Notificaciones via Graph:** Se agregó soporte para el Aviso 10 en [controlador/CorreosGraph.php](controlador/CorreosGraph.php). Se incorporó el control diario de envíos (anti-spam) y se implementó un reenvío manual temporal restringido exclusivamente al destinatario `mpereira@mih.cl` para pruebas. Se robustecieron además los logs de auditoría en `registrarLog` utilizando `ModeloLog` directo para evitar dependencias innecesarias de clases no inicializadas en CLI.
- **Modelos de Datos:** Se optimizó la consulta en [modelo/avisos.modelo.php](modelo/avisos.modelo.php) para calcular de forma dinámica y correcta la cantidad de días por vencer considerando prórrogas activas (`prorroga_activa = 1`).
- **Libro Circunstanciado:** Adaptados el controlador [controlador/LibroCircunstanciado.php](controlador/LibroCircunstanciado.php) y el modelo [modelo/libro_circunstanciado.modelo.php](modelo/libro_circunstanciado.modelo.php) para soportar y segregar las operaciones bajo el nuevo estado `ANULADO` (status 4).
- **Token:** Robustecida la validación y decodificación de tokens JWT en [utils/Token.php](utils/Token.php) para prevenir warnings o errores críticos de PHP ante cadenas vacías o malformadas.

### Corregido
- **Control Embarque:** Se corrigió el bug de producto cartesiano en el método `showguias` de [modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php) añadiendo la condición de join `a.id = d.declarado`, resolviendo la duplicación de guías devueltas y permitiendo que se habiliten los botones de edición cuando el estado de la declaración se encuentra descuadrado.
- **Control Embarque:** Se corrigió la doble ejecución de sentencias en el método `updatecuadrar` de [modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php), removiendo además la salida directa de JSON (`echo json_encode`) desde el modelo para cumplir con la arquitectura MVC.
- **Control Embarque:** Se incorporó validación en [controlador/Controlembarque.php](controlador/Controlembarque.php) para denegar con código HTTP `400` cualquier intento de modificar o descuadrar un embarque que ya se encuentre en estado liquidado (estado 3).
- **Testing:** Se implementaron pruebas de integración automatizadas para la cuadratura y descuadratura del control de embarques en [testing/modulos/controlembarque/ControlembarqueCuadraturaTest.php](testing/modulos/controlembarque/ControlembarqueCuadraturaTest.php) que comprueban la restricción de liquidados y las actualizaciones normales bajo transacciones limpias.
- **DUS:** Omitido el nodo `TotalBultos` en [controlador/Dus.php](controlador/Dus.php) (`tdusf`, `tdusfXML` y `duslegalizacion`) cuando el total de bultos es menor a 1, previniendo rechazos en el validador de la Aduana.
- **Proveedores:** Sanitización de variables inyectadas en el endpoint `indexselect` (`htmlspecialchars`) para evitar la ruptura del DOM del frontend en selectores.
- **Proveedores:** Exclusión de proveedores eliminados/inactivos en el endpoint de selección HTML (`estado === 1`).

### Modificado
- **Proveedores:** Implementación de ordenamiento alfabético global en el dropdown de selección mediante `usort` para mejorar la UX.

### Arreglado
- **Backend**: Restaurada la ruta POST `/clientesupdate/[id]` en `[rutas/config_rutas.php](rutas/config_rutas.php)` para permitir la actualización de clientes desde la interfaz.
- **Backend**: Corregido el motor de validación (Regex) en el método `update` de `[controlador/Clientes.php](controlador/Clientes.php)` que bloqueaba actualizaciones válidas y reportaba falsos errores en campos como `id`.
### Corregido
- Generación de XML DUS: Omitida la etiqueta `<IdentificacionBulto>` para bultos clasificados como contenedores (códigos 73 al 78) conforme a la exigencia estructural del validador de Aduana, evitando rechazos automáticos.
### Corregido
- Generación de XML DUS: Añadida compatibilidad obligatoria para incluir el nodo `<IdentificacionBulto>` en la secuencia 1 cuando se trate de operaciones "200" (AT) y bultos tipo "22" (Caja Cartón), solucionando el rechazo en el validador de la Aduana.
### Modificado
- **Prefijos**: Estandarizados los prefijos en `[app/Services/PrefixDictionary.php](app/Services/PrefixDictionary.php)` para cumplir con la regla de 2 letras y 2 números (ej. `SP01`, `SP02`, `EX01`, `NK01`, `NK02`). Se restauraron los prefijos `AT` y `LEG` por ser mandatorios normativamente.
- **Solicitudes de Pago Importación**: El controlador `[controlador/ImpoSolicitudPago.php](controlador/ImpoSolicitudPago.php)` ahora inyecta la propiedad dinámica `id_formateado` en las solicitudes de pago leyendo directamente desde el diccionario de prefijos.

### Añadido
- **Memo:** Nuevo endpoint `/memo-excel` en [rutas/config_rutas.php](rutas/config_rutas.php) y método `exportExcel` en [controlador/Memo.php](controlador/Memo.php) que genera un archivo Excel oficial consolidando facturas y notas de cobro, resolviendo dependencias de fechas problemáticas en producción.


### Modificado
- **Arquitectura (Memo):** Refactorizada la gestión de Memos extrayendo sus 7 controladores y 7 métodos de base de datos desde `Liquidacion.php` y `liquidacion.modelo.php` hacia sus propios archivos dedicados `Memo.php` y `memo.modelo.php`, reduciendo drásticamente la deuda técnica de la clase `Liquidacion`.
- **Rutas:** Actualizados los endpoints relacionados a Memos (ej. `/memo`, `/memo-create`) en `config_rutas.php` para apuntar al nuevo controlador independiente.

### Corregido
- **API (Errores):** Cambiada la captura de errores globales en `index.php` de `Exception` a `Throwable`. Esto previene que errores fatales de PHP 8.x (como Clases no encontradas) fallen silenciosamente con un HTTP 500 en Guzzle, retornando en su lugar el detalle estructurado en formato JSON.

### Añadido
- **Testing:** Automatizado masivo local (`MemoCreationTest.php`) con transacciones seguras e idempotentes (solo entorno local).
- **Rutas (API):** Nueva ruta dedicada `/menuupdate` en el backend para actualizaciones de menú.

### Cambiado
- **Rutas (Memo)**: Se homologaron los nombres de las rutas API (`/memo` y `/memo-create`) y sus métodos en el controlador `Liquidacion.php` para mantener consistencia 1:1 con las vistas del frontend.

### Corregido
- **Menú**: Resuelto el error de actualización derivado de un parseo incorrecto de `php://input` vs `$_POST`.

### Añadido
- **Importaciones:** Creados los métodos `guardarDocumento`, `obtenerCodigoAgentePorSolicitud` y `obtenerDocumentos` en el modelo y controlador para gestionar la carga física y listado de archivos adjuntos (comprobantes).
- **Correos:** El servicio `CorreosGraph` ahora soporta el envío de archivos adjuntos y el controlador de importaciones vincula automáticamente los comprobantes al notificar el pago a proveedores.
- **Base de Datos:** Se agregó el script de migración `01_migracion_codigoconsignatario.sql` para normalizar la columna histórica `codigoconsignatario` de texto e ids legacy, llevándola al ID central de `consignatarios`.
- **Infraestructura:** Nuevo script `[cron/monitor_slow_queries.php](cron/monitor_slow_queries.php)` totalmente independiente para monitorear y registrar consultas SQL lentas de forma automatizada en producción, extrayendo credenciales seguras directamente desde `.env`.
- **Arquitectura:** Nuevo servicio `PrefixDictionary` (`app/Services/PrefixDictionary.php`) para centralizar y administrar todos los prefijos del sistema (SPi, SPe, EXi, LEG, etc.).
- Soporte para notificaciones por correo de Solicitudes de Pago de Importación mediante Aviso 9 ([controlador/CorreosGraph.php](controlador/CorreosGraph.php)).
- Plantilla de correo dedicada para notificaciones de pago de importaciones ([templates/email_solicitudespago_impo.php](templates/email_solicitudespago_impo.php)).
- Método `showConDetalles` en el modelo para hidratar plantillas de correo con información relacional de proveedores, bancos, etc ([modelo/impo_solicitud_pago.modelo.php](modelo/impo_solicitud_pago.modelo.php)).
- Añadidos nuevos endpoints y métodos en el controlador y modelo de `Liquidacion` para listar memos creados (`/memoscreados`), obtener facturas asociadas a un memo (`/obtfacturasmemo`) y obtener notas asociadas a un memo (`/obtnotasmemo`).
- Registrada la ruta `/clientesconsignatario/[0-9]+` mapeada a `Clientes@avisosdus` para la gestión de avisos de consignatario DUS.
- Agregado registro de logs de auditoría para la descarga de reportes Excel de solicitudes de pago en `logs/descarga_solicitudes_pago.log` (soportando descarga directa y JSON).
- Añadida la definición del skill `smart-commit-changelog` para automatizar operaciones de Git y la sincronización de documentación.
- Establecido el requisito obligatorio de mantener `CHANGELOG.md` y `README.md` siempre actualizados y redactados en español de forma automática.

### Modificado
- **Correos:** Añadido formato en negrita (`<strong>`) al campo de Tipo de Operación en las plantillas de correo de solicitudes de pago (Importación y Exportación) para facilitar su identificación visual.
- **Correos:** Añadido un guion separador (`-`) en los identificadores de expediente mostrados en el cuerpo del correo, mejorando la legibilidad de prefijos `EX1` (Exportación) y `EX2` (Importación).
- **Correos:** Añadido un guion separador (`-`) en los identificadores de correos para solicitudes de pago, mejorando la legibilidad de prefijos `SP1` (Exportación) y `SP2` (Importación).
- **Liquidaciones:** Inyectado el campo `total = 0` en el método `ModeloLiquidacion::nuevoliquidado` para cumplir con las exigencias normativas del MySQL Strict Mode y evitar el fallo silencioso.
- **Liquidaciones:** Mejorado el manejo de excepciones de base de datos en el modelo; ahora se arroja `Exception` con el `errorInfo` real de PDO en lugar de abortar e imprimir un JSON corrupto.
- **Cargas:** Refactorizados y optimizados los métodos `ftpdspshow`, `actcabproceso`, `homologacionConsignatario`, `homologacionEspecie` y `homologacion` del modelo `ModeloControlembarque` ([modelo/controlembarque.modelo.php](modelo/controlembarque.modelo.php)) para mejorar la gestión de recursos de PDO y corregir la liberación de conexiones antes del retorno.
- **Importaciones:** Se eliminó el envío automático de correos (Aviso 9) desde los métodos `create`, `updateStatus` y `delete` de `ImpoSolicitudPago` para cumplir con la regla de negocio de envíos manuales.
- **Correos:** El prefijo de ID en correos ahora se obtiene dinámicamente desde `\App\Services\PrefixDictionary::PAGO_IMPORTACION`.
- El modelo `ImpoSolicitudPago` ahora arroja Excepciones estructuradas en lugar de devolver códigos de error como string para mejor intercepción ([modelo/impo_solicitud_pago.modelo.php](modelo/impo_solicitud_pago.modelo.php)).
- El controlador de Importación ahora sanitiza las cadenas con `trim()` previniendo strings vacíos con espacios ([controlador/Importacion.php](controlador/Importacion.php)).
- Refactorizado `ImpoSolicitudPago` para lanzar correos en la creación, pago y anulación e incluir capturas mediante try-catch ([controlador/ImpoSolicitudPago.php](controlador/ImpoSolicitudPago.php)).
- Anonimizado el ejemplo de ruta absoluta local en la regla de seguridad crítica del skill `smart-commit-changelog` ([SKILL.md](.agents/skills/smart-commit-changelog/SKILL.md)) empleando un identificador genérico en lugar de exponer credenciales de entorno.
- Establecido de forma global el huso horario `America/Santiago` (Chile) en la configuración del backend para unificar la hora del sistema.
- Redirigido el almacenamiento de logs y archivos temporales de `storage/logs/` a la carpeta raíz `logs/` para evitar conflictos de permisos de archivos (`nobody`) en el servidor cPanel.
- Actualizado el flujo de trabajo `git_smart_commit.md` (en inglés) para explicitar que la documentación, comentarios de código y explicaciones resultantes deben generarse siempre en español.
- Removidas credenciales en desuso y hardcodeadas en `servicio_aduana/config.php`.
- Implementado el control de excepciones, la lógica de reintento automático (retry max 1) y el registro de logs estructurados y sanitizados en `servicio_aduana/servicios_aduana.php`.

### Corregido
- **Backend:** Prevención de fallos 400 en Microsoft Graph API durante envío de Avisos de Pago (Exportación e Importación) al filtrar automáticamente remitentes sin arroba (`@`) de la lista de envío.
- **Backend:** Corrección en el Aviso 9 (Solicitud de Pago Importación) para que incluya correctamente al proveedor en la lista de destinatarios.
- **Solicitudes de Pago:** Añadida la validación de estado activo (`estado > 0`) en la búsqueda de instructivos del modelo ([modelo/solicitudesdepago.modelo.php](modelo/solicitudesdepago.modelo.php)), impidiendo la selección y creación de solicitudes contra documentos eliminados lógicamente.
- **Liquidaciones:** Se solucionaron errores críticos de tipo "Array to string conversion" en los logs de auditoría serializando correctamente el payload con `json_encode` dentro del controlador `Liquidacion.php`.
- **Liquidaciones:** Corregido el mapeo de la variable devuelta en el controlador (renombrando `$facturacion` por `$liquidacion`), solucionando la devolución sistemática de HTTP 404 al crear liquidaciones exitosas.
- **Embarque y RAE:** Se corrigió la extracción de nombres de recibidores y precabeceras para cruzar directamente con el ID final de la tabla `consignatarios`, garantizando compatibilidad con la nueva estructura del frontend.
- **Cargas:** Ajuste en la consulta SQL de validación de códigos de homologación para cruzar correctamente la especie y variedad concatenadas (`homologacion_especie` + `homologacion`), resolviendo los bloqueos (404) injustificados en los archivos de Frusan.
- **Correos:** Solucionado error fatal por método inexistente (`MdlMostrarUsuarios`) al consultar al creador del aviso; reemplazado por método estándar `ModeloUsuarios::show()`.
- **Correos:** Mejorado el reporte de excepciones devueltas por Graph API, exponiendo el detalle técnico exacto junto al error `NO2`.
- **Correos:** Se corrigió el uso de `ob_start()` que causaba el envío de correos con cuerpo vacío y se inicializó la variable faltante `$auxFecha`.
- **Correos:** Formateo estricto a entero de la variable `cantidad` para evitar impresión de decimales.
- **Importaciones:** Corregida consulta `LEFT JOIN` en el modelo para cruzar clientes correctamente usando `id` o `rut`, solucionando la aparición de "N/A" en el nombre del importador.
- **Importaciones:** Sincronizado estado lógico de borrado de `4` a `3` en `ModeloImpoSolicitudPago::delete` para mantener compatibilidad con las plantillas de correos.

### Solucionado
- **Memos:** Corregida la consulta principal de `indexmemo` envolviendo el `UNION ALL` en una subconsulta para forzar la deduplicación en MySQL estricto, y ajustada la lógica para recuperar Notas de Cobro que no contaban con valor por defecto y registraban `NULL` en lugar de `0`.
- Sanitizado el parámetro `manifiesto` mediante `trim()` en las operaciones del controlador de Órdenes de Trabajo ([controlador/Ordentrabajo.php](controlador/Ordentrabajo.php)), mitigando fallos de búsqueda exacta (ej. DUS list vacío con código 404) provocados por tabulaciones invisibles (`	`) inyectadas al copiar datos desde fuentes externas.
- Restaurado el flujo automático de guardado en la base de datos de los atributos del DUS (`aduanadespacho`, `adunadv`, etc) corrigiendo un fallo crítico de parseo de los namespace XML en las respuestas SOAP de Aduana y ajustando la compatibilidad de mensajes con el frontend ([servicio_aduana/servicios_aduana.php](servicio_aduana/servicios_aduana.php)).
- Corregido el filtro del método `ModeloDus::showtdus3` ([dus.modelo.php](modelo/dus.modelo.php#L645)) para usar `e.ot = :id` en lugar de `e.manifiesto = :id`, solucionando el problema de visualización de los despachos (DUS) en el frontend (como en el caso de la OT 424).
- Corregida la lógica de liberación de recursos en la función `registroaduana` ([dus.modelo.php](modelo/dus.modelo.php#L120)), eliminando llamadas redundantes a `closeCursor()` y reasignaciones `null` duplicadas que causaban errores críticos de PHP.

### Eliminado
- Eliminados archivos temporales de prueba XML generados en la ruta `archives/xml/`.
- Eliminados archivos legacy y en desuso en el módulo `servicio_aduana` (`RecibeDuscDOM.php`, `recibe_dus_v1.php` y `recibe_dus_v2.php`).

### Corregido
- **Importaciones:** Solucionado error fatal SQL (`Column not found`) al momento de pagar una solicitud, corrigiendo los `JOIN` del modelo para obtener el código del Agente de Aduana (`codigoagente`) desde la tabla `impo_aduana` y `agentes`.
- **Reportes / Control de Solicitudes:** Homogeneizado el tipo de dato de las fechas de creación para Importaciones convirtiendo de `TIMESTAMP` a `DATE` nativo de MySQL en la consulta unificada, resolviendo el problema donde las solicitudes de Importación (SP2) no se mostraban en el reporte por ser excluidas silenciosamente del rango de búsqueda `BETWEEN`.
