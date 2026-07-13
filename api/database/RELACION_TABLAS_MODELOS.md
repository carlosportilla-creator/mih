# Relación Tablas - Modelos del Sistema MIH

## Información General

**Base de datos**: `mihsystem_m1h_system_ag3nc1a`  
**Total de tablas**: 84  
**Total de modelos**: 88  
**Fecha de análisis**: $(date)

---

## Relación Completa Tablas ↔ Modelos

### 1. Sistema de Acuerdos Comerciales

| Tabla                     | Modelo                               | Estado |
| ------------------------- | ------------------------------------ | ------ |
| `acuerdocomercial`        | `acuerdocomercial.modelo.php`        | ✅      |
| `acuerdocomercialdetalle` | `acuerdocomercialdetalle.modelo.php` | ✅      |
| `acuerdoscomerciales`     | `acuerdoscomerciales.modelo.php`     | ✅      |

### 2. Sistema Aduanero

| Tabla         | Modelo                   | Estado |
| ------------- | ------------------------ | ------ |
| `aduanas`     | `aduanas.modelo.php`     | ✅      |
| `agents`      | `agentes.modelo.php`     | ✅      |
| `despachador` | `despachador.modelo.php` | ✅      |

### 3. Sistema de Áreas y Organización

| Tabla       | Modelo                 | Estado |
| ----------- | ---------------------- | ------ |
| `areas`     | `areas.modelo.php`     | ✅      |
| `cargos`    | `cargos.modelo.php`    | ✅      |
| `secciones` | `secciones.modelo.php` | ✅      |

### 4. Sistema de Avisos

| Tabla    | Modelo              | Estado |
| -------- | ------------------- | ------ |
| `avisos` | `avisos.modelo.php` | ✅      |

### 5. Sistema Financiero

| Tabla               | Modelo                         | Estado |
| ------------------- | ------------------------------ | ------ |
| `bancos`            | `bancos.modelo.php`            | ✅      |
| `formapago`         | `formapago.modelo.php`         | ✅      |
| `fpgravamenes`      | `fpgravamenes.modelo.php`      | ✅      |
| `monedas`           | `monedas.modelo.php`           | ✅      |
| `tipodocumentopago` | `tipodocumentopago.modelo.php` | ✅      |

### 6. Sistema de Clientes

| Tabla                     | Modelo                | Estado       |
| ------------------------- | --------------------- | ------------ |
| `clientes`                | `clientes.modelo.php` | ✅            |
| `clientes_agente_puerto`  | ❌                     | ⚠️ Sin modelo |
| `clientes_avisos`         | ❌                     | ⚠️ Sin modelo |
| `clientes_cierrenegocio`  | ❌                     | ⚠️ Sin modelo |
| `clientes_consignatarios` | ❌                     | ⚠️ Sin modelo |

### 7. Sistema de Compañías

| Tabla                        | Modelo                                  | Estado |
| ---------------------------- | --------------------------------------- | ------ |
| `companiatransportadora`     | `companiatransportadora.modelo.php`     | ✅      |
| `companias`                  | `companias.modelo.php`                  | ✅      |
| `company`                    | `company.modelo.php`                    | ✅      |
| `tipocompaniatransportadora` | `tipocompaniatransportadora.modelo.php` | ✅      |

### 8. Sistema Geográfico

| Tabla        | Modelo                  | Estado |
| ------------ | ----------------------- | ------ |
| `comunas`    | `comunas.modelo.php`    | ✅      |
| `communes`   | `communes.modelo.php`   | ✅      |
| `paises`     | `paises.modelo.php`     | ✅      |
| `countries`  | `countries.modelo.php`  | ✅      |
| `provincias` | `provincias.modelo.php` | ✅      |
| `regiones`   | `regiones.modelo.php`   | ✅      |
| `regions`    | `regions.modelo.php`    | ✅      |

### 9. Sistema de Consignatarios

| Tabla            | Modelo                      | Estado |
| ---------------- | --------------------------- | ------ |
| `consignatarios` | `consignatarios.modelo.php` | ✅      |

### 10. Sistema de Control de Embarque

| Tabla                 | Modelo                       | Estado |
| --------------------- | ---------------------------- | ------ |
| `controlembarque_cab` | `controlembarque.modelo.php` | ✅      |
| `controlembarque_det` | `controlembarque.modelo.php` | ✅      |

### 11. Sistema DUS (Declaración Única de Salida)

| Tabla                              | Modelo           | Estado |
| ---------------------------------- | ---------------- | ------ |
| `dus`                              | `dus.modelo.php` | ✅      |
| `dus_antecedentes_financieros`     | `dus.modelo.php` | ✅      |
| `dus_bultos`                       | `dus.modelo.php` | ✅      |
| `dus_consignatario`                | `dus.modelo.php` | ✅      |
| `dus_contenedores`                 | `dus.modelo.php` | ✅      |
| `dus_declarados`                   | `dus.modelo.php` | ✅      |
| `dus_destino_y_transporte`         | `dus.modelo.php` | ✅      |
| `dus_documentos_de_transporte`     | `dus.modelo.php` | ✅      |
| `dus_encabezado`                   | `dus.modelo.php` | ✅      |
| `dus_exportador`                   | `dus.modelo.php` | ✅      |
| `dus_items`                        | `dus.modelo.php` | ✅      |
| `dus_item_listadeatributoproducto` | `dus.modelo.php` | ✅      |
| `dus_item_Observaciones`           | `dus.modelo.php` | ✅      |
| `dus_totales`                      | `dus.modelo.php` | ✅      |
| `dus_vistosbuenos`                 | `dus.modelo.php` | ✅      |

### 12. Sistema de Embalaje y Carga

| Tabla       | Modelo                 | Estado |
| ----------- | ---------------------- | ------ |
| `embalajes` | `embalajes.modelo.php` | ✅      |
| `tipobulto` | `tipobulto.modelo.php` | ✅      |
| `tipocarga` | `tipocarga.modelo.php` | ✅      |
| `carga`     | `carga.modelo.php`     | ✅      |

### 13. Sistema de Especies y Variedades

| Tabla                | Modelo                   | Estado |
| -------------------- | ------------------------ | ------ |
| `especiesvariedades` | `especies.modelo.php`    | ✅      |
| `variedades`         | `variedades.modelo.php`  | ✅      |
| `tipoespecie`        | `tipoespecie.modelo.php` | ✅      |

### 14. Sistema de Flete y Seguro

| Tabla          | Modelo                    | Estado |
| -------------- | ------------------------- | ------ |
| `fleteyseguro` | `fleteyseguro.modelo.php` | ✅      |

### 15. Sistema de Instituciones

| Tabla           | Modelo                     | Estado |
| --------------- | -------------------------- | ------ |
| `instituciones` | `instituciones.modelo.php` | ✅      |

### 16. Sistema de Logging

| Tabla         | Modelo            | Estado |
| ------------- | ----------------- | ------ |
| `log`         | `log.modelo.php`  | ✅      |
| `logrespaldo` | `rlog.modelo.php` | ✅      |

### 17. Sistema de Menús y Navegación

| Tabla        | Modelo                    | Estado |
| ------------ | ------------------------- | ------ |
| `menu`       | `menu.modelo.php`         | ✅      |
| `paginas`    | `paginas.modelo.php`      | ✅      |
| `paginasrol` | `paginasroles.modelo.php` | ✅      |

### 18. Sistema de Modalidades

| Tabla            | Modelo                      | Estado |
| ---------------- | --------------------------- | ------ |
| `modalidadventa` | `modalidadventa.modelo.php` | ✅      |
| `clausulasventa` | `clausulasventa.modelo.php` | ✅      |

### 19. Sistema de Naves

| Tabla       | Modelo                  | Estado |
| ----------- | ----------------------- | ------ |
| `naves`     | `naves.modelo.php`      | ✅      |
| `navestipo` | `naves-tipo.modelo.php` | ✅      |

### 20. Sistema de Operadores

| Tabla                    | Modelo                              | Estado |
| ------------------------ | ----------------------------------- | ------ |
| `operadorescontenedores` | `operadorescontenedores.modelo.php` | ✅      |

### 21. Sistema OT (Órdenes de Trabajo)

| Tabla               | Modelo                    | Estado       |
| ------------------- | ------------------------- | ------------ |
| `ot`                | `ordentrabajo.modelo.php` | ✅            |
| `ot_compania`       | ❌                         | ⚠️ Sin modelo |
| `ot_puertodestino`  | ❌                         | ⚠️ Sin modelo |
| `ot_puertoembarque` | ❌                         | ⚠️ Sin modelo |

### 22. Sistema de Pasos

| Tabla  | Modelo            | Estado |
| ------ | ----------------- | ------ |
| `paso` | `paso.modelo.php` | ✅      |

### 23. Sistema de Piscina

| Tabla            | Modelo               | Estado       |
| ---------------- | -------------------- | ------------ |
| `piscina`        | `piscina.modelo.php` | ✅            |
| `piscinadetalle` | ❌                    | ⚠️ Sin modelo |

### 24. Sistema de Puertos

| Tabla     | Modelo               | Estado |
| --------- | -------------------- | ------ |
| `puertos` | `puertos.modelo.php` | ✅      |
| `ports`   | `ports.modelo.php`   | ✅      |

### 25. Sistema de Proveedores

| Tabla         | Modelo                   | Estado |
| ------------- | ------------------------ | ------ |
| `proveedores` | `proveedores.modelo.php` | ✅      |

### 26. Sistema de Roles y Permisos

| Tabla    | Modelo              | Estado |
| -------- | ------------------- | ------ |
| `roles`  | `roles.modelo.php`  | ✅      |
| `roles2` | `roles2.modelo.php` | ✅      |

### 27. Sistema de Servicios

| Tabla                     | Modelo                             | Estado |
| ------------------------- | ---------------------------------- | ------ |
| `servicios_categorias`    | `servicioscategoria.modelo.php`    | ✅      |
| `servicios_items`         | `serviciositem.modelo.php`         | ✅      |
| `servicios_subcategorias` | `serviciossubcategoria.modelo.php` | ✅      |

### 28. Sistema de Tipos

| Tabla           | Modelo                     | Estado |
| --------------- | -------------------------- | ------ |
| `tipoembarque`  | `tipoembarque.modelo.php`  | ✅      |
| `tipooperacion` | `tipooperacion.modelo.php` | ✅      |

### 29. Sistema de Unidades de Medida

| Tabla          | Modelo                    | Estado |
| -------------- | ------------------------- | ------ |
| `unidadmedida` | `unidadmedida.modelo.php` | ✅      |

### 30. Sistema de Usuarios

| Tabla                   | Modelo                       | Estado       |
| ----------------------- | ---------------------------- | ------------ |
| `usuarios`              | `usuarios.modelo.php`        | ✅            |
| `usuariosclientes`      | ❌                            | ⚠️ Sin modelo |
| `usuariosconsignatario` | ❌                            | ⚠️ Sin modelo |
| `usuariosempleados`     | ❌                            | ⚠️ Sin modelo |
| `usuariospaginas`       | `usuariospaginas.modelo.php` | ✅            |
| `usuarioagente`         | ❌                            | ⚠️ Sin modelo |
| `users`                 | `users.modelo.php`           | ✅            |

### 31. Sistema de Vía de Transporte

| Tabla           | Modelo                     | Estado |
| --------------- | -------------------------- | ------ |
| `viatransporte` | `viatransporte.modelo.php` | ✅      |

### 32. Sistema de Vistos Buenos

| Tabla         | Modelo                    | Estado |
| ------------- | ------------------------- | ------ |
| `vistosbueno` | `vistosbuenos.modelo.php` | ✅      |

### 33. Modelos Adicionales (Sin tabla directa)

| Modelo                              | Descripción                    | Estado      |
| ----------------------------------- | ------------------------------ | ----------- |
| `atmosfera.modelo.php`              | Modelo de atmósfera            | ⚠️ Sin tabla |
| `broker.modelo.php`                 | Modelo de broker               | ⚠️ Sin tabla |
| `certificacion.modelo.php`          | Modelo de certificación        | ⚠️ Sin tabla |
| `controlsolicitudespago.modelo.php` | Control de solicitudes de pago | ⚠️ Sin tabla |
| `customer.modelo.php`               | Modelo de customer             | ⚠️ Sin tabla |
| `facturacion.modelo.php`            | Modelo de facturación          | ⚠️ Sin tabla |
| `items.modelo.php`                  | Modelo de items                | ⚠️ Sin tabla |
| `liquidacion.modelo.php`            | Modelo de liquidación          | ⚠️ Sin tabla |
| `libro_circunstanciado.modelo.php`  | Libro circunstanciado          | ⚠️ Sin tabla |
| `login.modelo.php`                  | Modelo de login                | ⚠️ Sin tabla |
| `negocioscategorias.modelo.php`     | Categorías de negocios         | ⚠️ Sin tabla |
| `negociossubcategorias.modelo.php`  | Subcategorías de negocios      | ⚠️ Sin tabla |
| `notadecobro.modelo.php`            | Nota de cobro                  | ⚠️ Sin tabla |
| `servicios.modelo.php`              | Servicios generales            | ⚠️ Sin tabla |
| `solicitudesdepago.modelo.php`      | Solicitudes de pago            | ⚠️ Sin tabla |
| `status.modelo.php`                 | Estados del sistema            | ⚠️ Sin tabla |

---

## Resumen de Estado

### ✅ Modelos con Tabla Correspondiente: 65
### ⚠️ Tablas sin Modelo: 12
### ⚠️ Modelos sin Tabla: 16

### Tablas sin Modelo Identificadas:
1. `clientes_agente_puerto`
2. `clientes_avisos`
3. `clientes_cierrenegocio`
4. `clientes_consignatarios`
5. `ot_compania`
6. `ot_puertodestino`
7. `ot_puertoembarque`
8. `piscinadetalle`
9. `usuariosclientes`
10. `usuariosconsignatario`
11. `usuariosempleados`
12. `usuarioagente`

### Modelos sin Tabla Identificados:
1. `atmosfera.modelo.php`
2. `broker.modelo.php`
3. `certificacion.modelo.php`
4. `controlsolicitudespago.modelo.php`
5. `customer.modelo.php`
6. `facturacion.modelo.php`
7. `items.modelo.php`
8. `liquidacion.modelo.php`
9. `libro_circunstanciado.modelo.php`
10. `login.modelo.php`
11. `negocioscategorias.modelo.php`
12. `negociossubcategorias.modelo.php`
13. `notadecobro.modelo.php`
14. `servicios.modelo.php`
15. `solicitudesdepago.modelo.php`
16. `status.modelo.php`

---

## Recomendaciones

### 1. Crear Modelos Faltantes
Se recomienda crear modelos para las 12 tablas que no tienen modelo correspondiente.

### 2. Revisar Modelos Huérfanos
Los 16 modelos sin tabla correspondiente deberían ser revisados para:
- Determinar si necesitan una tabla en la base de datos
- Eliminar si no son necesarios
- Integrar con tablas existentes si corresponde

### 3. Modelos Duplicados - Análisis Detallado:

#### 🔍 **Análisis de Modelos en Inglés**

Los siguientes modelos en inglés **NO tienen tablas correspondientes** en la base de datos, pero **SÍ tienen controladores y rutas activas**:

| Modelo Inglés          | Tabla Real | Controlador       | Rutas          | Estado      |
| ---------------------- | ---------- | ----------------- | -------------- | ----------- |
| `communes.modelo.php`  | `comunas`  | ✅ `Communes.php`  | ✅ Configuradas | ⚠️ **ALIAS** |
| `countries.modelo.php` | `paises`   | ✅ `Countries.php` | ✅ Configuradas | ⚠️ **ALIAS** |
| `regions.modelo.php`   | `regiones` | ✅ `Regions.php`   | ✅ Configuradas | ⚠️ **ALIAS** |
| `ports.modelo.php`     | `puertos`  | ✅ `Ports.php`     | ✅ Configuradas | ⚠️ **ALIAS** |

#### 📋 **Funcionalidad de los Modelos en Inglés**

**1. `communes.modelo.php` → Tabla `comunas`**
- **Funciones**: CRUD completo (create, read, update, delete)
- **Query especial**: JOIN con `regiones` para mostrar nombre de región
- **Uso**: API endpoint `/communes` para gestión de comunas
- **Característica**: Hardcoded "CHILE" como país

**2. `countries.modelo.php` → Tabla `paises`**
- **Funciones**: CRUD completo (create, read, update, delete)
- **Query especial**: JOIN con `usuarios` para mostrar nombre de usuario
- **Uso**: API endpoint `/countries` para gestión de países
- **Característica**: Consulta específica en `paises` table

**3. `regions.modelo.php` → Tabla `regiones`**
- **Funciones**: CRUD completo (create, read, update, delete)
- **Query especial**: Hardcoded "CHILE" como país
- **Uso**: API endpoint `/regions` para gestión de regiones
- **Característica**: Incluye campo `iso` en creación

**4. `ports.modelo.php` → Tabla `puertos`**
- **Funciones**: CRUD completo (create, read, update, delete)
- **Query especial**: JOIN con `paises` para mostrar nombre del país
- **Uso**: API endpoint `/ports` para gestión de puertos
- **Característica**: Ordenamiento por nombre

#### 🎯 **Propósito de los Modelos en Inglés**

Estos modelos funcionan como **ALIASES** o **WRAPPERS** para:

1. **Internacionalización**: Proporcionar endpoints en inglés para APIs
2. **Compatibilidad**: Mantener compatibilidad con sistemas externos
3. **Flexibilidad**: Permitir diferentes interfaces para la misma funcionalidad
4. **Legacy Support**: Soporte para código existente que usa nombres en inglés

#### ⚠️ **Problemas Identificados**

1. **Inconsistencia**: Los modelos en inglés consultan tablas en español
2. **Mantenimiento**: Doble mantenimiento de funcionalidad similar
3. **Confusión**: Nombres de clases vs nombres de tablas no coinciden
4. **Redundancia**: Funcionalidad duplicada sin valor agregado significativo

#### 💡 **Recomendaciones**

**Opción 1: Mantener (Recomendado)**
- Documentar claramente que son aliases
- Mantener para compatibilidad con APIs externas
- Considerar como feature de internacionalización

**Opción 2: Consolidar**
- Eliminar modelos en inglés
- Redirigir rutas a controladores en español
- Actualizar documentación de API

**Opción 3: Refactorizar**
- Crear un sistema de traducción de nombres
- Implementar factory pattern para modelos
- Centralizar la lógica de internacionalización

### 4. Sistema DUS
El modelo `dus.modelo.php` maneja 15 tablas relacionadas, lo cual es correcto para el sistema de DUS.

---

*Documento generado automáticamente - Sistema MIH v1*
