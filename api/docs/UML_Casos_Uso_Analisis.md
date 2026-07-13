# ANÁLISIS UML - CASOS DE USO SISTEMA MIH
## Management Integrated Holdings - API PHP

---

## 📋 ÍNDICE
1. [Introducción](#introducción)
2. [Metodología de Análisis](#metodología-de-análisis)
3. [Casos de Uso Identificados](#casos-de-uso-identificados)
4. [Diagramas UML](#diagramas-uml)
5. [Documentación por Módulos](#documentación-por-módulos)
6. [Relaciones y Dependencias](#relaciones-y-dependencias)
7. [Conclusiones](#conclusiones)

---

## 🎯 INTRODUCCIÓN

Este documento presenta el análisis completo de casos de uso del sistema MIH (Management Integrated Holdings), una API PHP especializada en gestión aduanera y logística internacional que implementa los estándares ANEXO 51 y ANEXO 35 de la Aduana de Chile.

### Objetivos del Análisis

- Identificar todos los casos de uso del sistema
- Documentar las relaciones entre actores y funcionalidades
- Establecer dependencias entre módulos
- Proporcionar base para desarrollo y mantenimiento

---

## 🔍 METODOLOGÍA DE ANÁLISIS

### Fuentes de Información

- **Modelos**: Análisis de 60+ archivos `.modelo.php`
- **Controladores**: Revisión de 50+ archivos `.php` en `/controlador`
- **Servicios**: Análisis de integración con Aduana
- **Base de Datos**: Estructura de tablas y relaciones

### Criterios de Clasificación

1. **Funcionalidad Principal**: Agrupación por dominio de negocio
2. **Complejidad**: Casos de uso simples vs. complejos
3. **Frecuencia**: Uso diario vs. ocasional
4. **Críticos**: Funcionalidades esenciales del sistema

---

## 📊 CASOS DE USO IDENTIFICADOS

### Resumen Ejecutivo

- **Total de Casos de Uso**: 79 casos identificados
- **Módulos Principales**: 15 módulos funcionales
- **Actores Identificados**: 6 tipos de usuarios
- **Relaciones**: 25+ dependencias entre casos de uso

### Distribución por Módulos

| Módulo               | Casos de Uso | Complejidad | Prioridad |
| -------------------- | ------------ | ----------- | --------- |
| Gestión de Usuarios  | 8            | Media       | Alta      |
| Gestión de Clientes  | 6            | Media       | Alta      |
| Órdenes de Trabajo   | 5            | Alta        | Alta      |
| DUS (Aduana)         | 11           | Muy Alta    | Crítica   |
| Control de Embarque  | 8            | Alta        | Alta      |
| Servicios            | 5            | Media       | Media     |
| Facturación          | 4            | Media       | Alta      |
| Certificaciones      | 2            | Baja        | Media     |
| Datos Maestros       | 11           | Baja        | Media     |
| Acuerdos Comerciales | 3            | Media       | Media     |
| Logging/Auditoría    | 3            | Baja        | Alta      |
| Integración Aduana   | 4            | Muy Alta    | Crítica   |
| Notificaciones       | 3            | Baja        | Media     |
| Reportes             | 3            | Media       | Baja      |
| Piscinas             | 2            | Baja        | Baja      |

---

## 🎨 DIAGRAMAS UML

### 1. GESTIÓN DE USUARIOS Y AUTENTICACIÓN

```mermaid
graph TB
    %% Definición de actores
    Admin((Administrador<br/>del Sistema))
    Usuario((Usuario<br/>Autenticado))
    Agente((Agente<br/>Aduanero))
    Empleado((Empleado<br/>Interno))
    Consignatario((Consignatario<br/>Externo))
    Sistema((Sistema<br/>MIH))

    %% Definición de casos de uso
    subgraph "GESTIÓN DE USUARIOS Y AUTENTICACIÓN"
        CU001[Registro de usuarios<br/>del sistema]
        CU002[Autenticación mediante<br/>tokens JWT]
        CU003[Gestión de roles<br/>y permisos]
        CU004[Validación de acceso<br/>a páginas específicas]
        CU005[Cambio de<br/>contraseñas]
        CU006[Gestión de agentes<br/>aduaneros]
        CU007[Gestión de<br/>empleados]
        CU008[Gestión de<br/>consignatarios]
    end

    %% Relaciones de asociación
    Admin --> CU001
    Admin --> CU003
    Admin --> CU006
    Admin --> CU007
    Admin --> CU008
    
    Usuario --> CU002
    Usuario --> CU004
    Usuario --> CU005
    
    Agente --> CU002
    Agente --> CU004
    Agente --> CU005
    
    Empleado --> CU002
    Empleado --> CU004
    Empleado --> CU005
    
    Consignatario --> CU002
    Consignatario --> CU004
    Consignatario --> CU005

    %% Relaciones de inclusión
    CU002 -.->|<<include>> CU004
    CU001 -.->|<<include>> CU003
    CU006 -.->|<<include>> CU001
    CU007 -.->|<<include>> CU001
    CU008 -.->|<<include>> CU001

    %% Relaciones de extensión
    CU005 -.->|<<extend>> CU002
    CU004 -.->|<<extend>> CU002

    %% Sistema
    Sistema --> CU002
    Sistema --> CU004

    %% Estilos
    classDef actor fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef useCase fill:#f3e5f5,stroke:#4a148c,stroke-width:2px
    classDef system fill:#e8f5e8,stroke:#1b5e20,stroke-width:2px

    class Admin,Usuario,Agente,Empleado,Consignatario actor
    class CU001,CU002,CU003,CU004,CU005,CU006,CU007,CU008 useCase
    class Sistema system
```

### 2. GESTIÓN DE CLIENTES

```mermaid
graph TB
    %% Definición de actores
    Admin((Administrador<br/>del Sistema))
    Usuario((Usuario<br/>Autenticado))
    Cliente((Cliente<br/>Externo))
    Agente((Agente<br/>Aduanero))
    Sistema((Sistema<br/>MIH))

    %% Definición de casos de uso
    subgraph "GESTIÓN DE CLIENTES"
        CU009[Registro de<br/>clientes]
        CU010[Gestión de consignatarios<br/>por cliente]
        CU011[Gestión de variedades<br/>por cliente]
        CU012[Configuración de precios<br/>por item]
        CU013[Gestión de agentes<br/>por puerto]
        CU014[Cierre de negocios<br/>por cliente]
    end

    %% Relaciones de asociación
    Admin --> CU009
    Admin --> CU010
    Admin --> CU011
    Admin --> CU012
    Admin --> CU013
    Admin --> CU014
    
    Usuario --> CU009
    Usuario --> CU010
    Usuario --> CU011
    Usuario --> CU012
    Usuario --> CU013
    
    Cliente --> CU010
    Cliente --> CU011
    Cliente --> CU012
    
    Agente --> CU013

    %% Relaciones de inclusión
    CU010 -.->|<<include>> CU009
    CU011 -.->|<<include>> CU009
    CU012 -.->|<<include>> CU009
    CU013 -.->|<<include>> CU009
    CU014 -.->|<<include>> CU009

    %% Relaciones de extensión
    CU012 -.->|<<extend>> CU011
    CU013 -.->|<<extend>> CU010

    %% Sistema
    Sistema --> CU009
    Sistema --> CU012
    Sistema --> CU014

    %% Estilos
    classDef actor fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef useCase fill:#f3e5f5,stroke:#4a148c,stroke-width:2px
    classDef system fill:#e8f5e8,stroke:#1b5e20,stroke-width:2px

    class Admin,Usuario,Cliente,Agente actor
    class CU009,CU010,CU011,CU012,CU013,CU014 useCase
    class Sistema system
```

### 3. ÓRDENES DE TRABAJO

```mermaid
graph TB
    %% Definición de actores
    Admin((Administrador<br/>del Sistema))
    Usuario((Usuario<br/>Autenticado))
    Operador((Operador<br/>Logístico))
    Cliente((Cliente<br/>Externo))
    Sistema((Sistema<br/>MIH))

    %% Definición de casos de uso
    subgraph "ÓRDENES DE TRABAJO"
        CU015[Creación de órdenes<br/>de trabajo]
        CU016[Gestión de detalles<br/>de OT]
        CU017[Declaración de<br/>mercancías]
        CU018[Actualización de<br/>manifiestos]
        CU019[Gestión de tipos<br/>de viaje]
    end

    %% Relaciones de asociación
    Admin --> CU015
    Admin --> CU016
    Admin --> CU017
    Admin --> CU018
    Admin --> CU019
    
    Usuario --> CU015
    Usuario --> CU016
    Usuario --> CU017
    Usuario --> CU018
    
    Operador --> CU015
    Operador --> CU016
    Operador --> CU017
    Operador --> CU018
    Operador --> CU019
    
    Cliente --> CU017
    Cliente --> CU018

    %% Relaciones de inclusión
    CU016 -.->|<<include>> CU015
    CU017 -.->|<<include>> CU015
    CU018 -.->|<<include>> CU015
    CU019 -.->|<<include>> CU015

    %% Relaciones de extensión
    CU017 -.->|<<extend>> CU016
    CU018 -.->|<<extend>> CU016

    %% Sistema
    Sistema --> CU015
    Sistema --> CU017
    Sistema --> CU018

    %% Estilos
    classDef actor fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef useCase fill:#f3e5f5,stroke:#4a148c,stroke-width:2px
    classDef system fill:#e8f5e8,stroke:#1b5e20,stroke-width:2px

    class Admin,Usuario,Operador,Cliente actor
    class CU015,CU016,CU017,CU018,CU019 useCase
    class Sistema system
```

### 4. DUS (ADUANA) - ANEXO 51/35

```mermaid
graph TB
    %% Definición de actores
    Admin((Administrador<br/>del Sistema))
    Usuario((Usuario<br/>Autenticado))
    Agente((Agente<br/>Aduanero))
    Aduana((Sistema<br/>Aduana))
    Sistema((Sistema<br/>MIH))

    %% Definición de casos de uso
    subgraph "DUS (ADUANA) - ANEXO 51/35"
        CU021[Creación de documentos<br/>DUS]
        CU022[Legalización de DUS]
        CU023[Consulta de estado<br/>DUS]
        CU024[Gestión de encabezados<br/>DUS]
        CU025[Gestión de exportadores<br/>DUS]
        CU026[Gestión de consignatarios<br/>DUS]
        CU027[Gestión de antecedentes<br/>financieros]
        CU028[Gestión de items DUS]
        CU029[Gestión de bultos]
        CU030[Gestión de documentos<br/>de transporte]
        CU031[Gestión de vistos buenos]
    end

    %% Relaciones de asociación
    Admin --> CU021
    Admin --> CU022
    Admin --> CU023
    Admin --> CU024
    Admin --> CU025
    Admin --> CU026
    Admin --> CU027
    Admin --> CU028
    Admin --> CU029
    Admin --> CU030
    Admin --> CU031
    
    Usuario --> CU021
    Usuario --> CU023
    Usuario --> CU024
    Usuario --> CU025
    Usuario --> CU026
    Usuario --> CU027
    Usuario --> CU028
    Usuario --> CU029
    Usuario --> CU030
    Usuario --> CU031
    
    Agente --> CU021
    Agente --> CU022
    Agente --> CU023
    Agente --> CU024
    Agente --> CU025
    Agente --> CU026
    Agente --> CU027
    Agente --> CU028
    Agente --> CU029
    Agente --> CU030
    Agente --> CU031

    %% Relaciones de inclusión
    CU022 -.->|<<include>> CU021
    CU024 -.->|<<include>> CU021
    CU025 -.->|<<include>> CU021
    CU026 -.->|<<include>> CU021
    CU027 -.->|<<include>> CU021
    CU028 -.->|<<include>> CU021
    CU029 -.->|<<include>> CU021
    CU030 -.->|<<include>> CU021
    CU031 -.->|<<include>> CU021

    %% Relaciones de extensión
    CU023 -.->|<<extend>> CU021
    CU022 -.->|<<extend>> CU023

    %% Sistema y Aduana
    Sistema --> CU021
    Sistema --> CU023
    Sistema --> CU027
    Sistema --> CU030
    
    Aduana --> CU021
    Aduana --> CU022
    Aduana --> CU023

    %% Estilos
    classDef actor fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef useCase fill:#f3e5f5,stroke:#4a148c,stroke-width:2px
    classDef system fill:#e8f5e8,stroke:#1b5e20,stroke-width:2px
    classDef aduana fill:#fff3e0,stroke:#e65100,stroke-width:2px

    class Admin,Usuario,Agente actor
    class CU021,CU022,CU023,CU024,CU025,CU026,CU027,CU028,CU029,CU030,CU031 useCase
    class Sistema system
    class Aduana aduana
```

---

## 📚 DOCUMENTACIÓN POR MÓDULOS

### MÓDULO 1: GESTIÓN DE USUARIOS Y AUTENTICACIÓN

#### CU-001: Registro de usuarios del sistema

- **Actor principal**: Administrador del Sistema
- **Precondiciones**: El administrador debe estar autenticado
- **Flujo principal**:
  1. Administrador accede al módulo de gestión de usuarios
  2. Completa formulario con datos del usuario
  3. Sistema valida datos y crea el usuario
  4. Sistema asigna rol por defecto
  5. Sistema confirma creación exitosa
- **Postcondiciones**: Usuario creado y disponible en el sistema
- **Excepciones**: Datos inválidos, usuario duplicado

#### CU-002: Autenticación mediante tokens JWT

- **Actor principal**: Usuario del Sistema
- **Precondiciones**: Usuario debe estar registrado
- **Flujo principal**:
  1. Usuario ingresa credenciales
  2. Sistema valida credenciales
  3. Sistema genera token JWT
  4. Sistema retorna token al usuario
  5. Usuario puede acceder a funcionalidades
- **Postcondiciones**: Usuario autenticado con token válido
- **Excepciones**: Credenciales inválidas, usuario bloqueado

#### CU-003: Gestión de roles y permisos

- **Actor principal**: Administrador del Sistema
- **Precondiciones**: Administrador autenticado
- **Flujo principal**:
  1. Administrador accede a gestión de roles
  2. Crea/modifica roles del sistema
  3. Asigna permisos a roles
  4. Asigna roles a usuarios
  5. Sistema actualiza permisos
- **Postcondiciones**: Roles y permisos actualizados
- **Excepciones**: Conflicto de permisos, rol en uso

#### CU-004: Validación de acceso a páginas específicas

- **Actor principal**: Sistema
- **Precondiciones**: Usuario debe tener token válido
- **Flujo principal**:
  1. Usuario intenta acceder a página
  2. Sistema valida token
  3. Sistema verifica permisos del usuario
  4. Sistema permite o deniega acceso
  5. Sistema registra intento de acceso
- **Postcondiciones**: Acceso permitido o denegado
- **Excepciones**: Token expirado, permisos insuficientes

#### CU-005: Cambio de contraseñas

- **Actor principal**: Usuario Autenticado
- **Precondiciones**: Usuario debe estar autenticado
- **Flujo principal**:
  1. Usuario solicita cambio de contraseña
  2. Sistema valida contraseña actual
  3. Usuario ingresa nueva contraseña
  4. Sistema valida nueva contraseña
  5. Sistema actualiza contraseña
- **Postcondiciones**: Contraseña actualizada
- **Excepciones**: Contraseña actual incorrecta, nueva contraseña inválida

#### CU-006: Gestión de agentes aduaneros

- **Actor principal**: Administrador del Sistema
- **Precondiciones**: Administrador autenticado
- **Flujo principal**:
  1. Administrador accede a gestión de agentes
  2. Crea/modifica agentes aduaneros
  3. Asigna códigos de despacho
  4. Configura permisos específicos
  5. Sistema actualiza información
- **Postcondiciones**: Agente configurado en el sistema
- **Excepciones**: Código de despacho duplicado, datos inválidos

#### CU-007: Gestión de empleados

- **Actor principal**: Administrador del Sistema
- **Precondiciones**: Administrador autenticado
- **Flujo principal**:
  1. Administrador accede a gestión de empleados
  2. Registra/modifica empleados internos
  3. Asigna roles y permisos
  4. Configura acceso al sistema
  5. Sistema actualiza información
- **Postcondiciones**: Empleado registrado con acceso configurado
- **Excepciones**: RUT duplicado, datos incompletos

#### CU-008: Gestión de consignatarios

- **Actor principal**: Administrador del Sistema
- **Precondiciones**: Administrador autenticado
- **Flujo principal**:
  1. Administrador accede a gestión de consignatarios
  2. Registra/modifica consignatarios externos
  3. Asigna permisos limitados
  4. Configura acceso específico
  5. Sistema actualiza información
- **Postcondiciones**: Consignatario registrado con permisos limitados
- **Excepciones**: Datos de contacto inválidos, permisos excesivos

---

### MÓDULO 2: GESTIÓN DE CLIENTES

#### CU-009: Registro de clientes

- **Actor principal**: Administrador del Sistema / Usuario Autenticado
- **Precondiciones**: Usuario debe estar autenticado
- **Flujo principal**:
  1. Usuario accede al módulo de gestión de clientes
  2. Completa formulario con datos del cliente (RUT, razón social, dirección)
  3. Sistema valida RUT y datos obligatorios
  4. Sistema verifica que no exista cliente duplicado
  5. Sistema crea el cliente y confirma registro exitoso
- **Postcondiciones**: Cliente registrado y disponible en el sistema
- **Excepciones**: RUT inválido, cliente duplicado, datos incompletos

#### CU-010: Gestión de consignatarios por cliente

- **Actor principal**: Administrador del Sistema / Usuario Autenticado
- **Precondiciones**: Cliente debe estar registrado
- **Flujo principal**:
  1. Usuario selecciona cliente específico
  2. Accede a gestión de consignatarios del cliente
  3. Registra/modifica consignatarios asociados
  4. Configura datos de contacto y ubicación
  5. Sistema actualiza información de consignatarios
- **Postcondiciones**: Consignatarios asociados al cliente
- **Excepciones**: Cliente no encontrado, datos de consignatario inválidos

#### CU-011: Gestión de variedades por cliente

- **Actor principal**: Administrador del Sistema / Usuario Autenticado
- **Precondiciones**: Cliente debe estar registrado
- **Flujo principal**:
  1. Usuario selecciona cliente específico
  2. Accede a gestión de variedades del cliente
  3. Registra/modifica variedades asociadas
  4. Configura códigos y descripciones
  5. Sistema actualiza catálogo de variedades
- **Postcondiciones**: Variedades asociadas al cliente
- **Excepciones**: Cliente no encontrado, variedad duplicada

#### CU-012: Configuración de precios por item

- **Actor principal**: Administrador del Sistema / Usuario Autenticado
- **Precondiciones**: Cliente y variedades deben estar registrados
- **Flujo principal**:
  1. Usuario selecciona cliente y variedad
  2. Accede a configuración de precios
  3. Define precios por item y servicios
  4. Configura condiciones comerciales
  5. Sistema actualiza estructura de precios
- **Postcondiciones**: Precios configurados para el cliente
- **Excepciones**: Cliente o variedad no encontrados, precios inválidos

#### CU-013: Gestión de agentes por puerto-ñp'0

- **Actor principal**: Administrador del Sistema / Usuario Autenticado
- **Precondiciones**: Cliente y agentes deben estar registrados
- **Flujo principal**:
  1. Usuario selecciona cliente específico
  2. Accede a gestión de agentes por puerto
  3. Asigna agentes aduaneros por puerto
  4. Configura permisos y códigos de despacho
  5. Sistema actualiza asignaciones
- **Postcondiciones**: Agentes asignados por puerto para el cliente
- **Excepciones**: Cliente o agente no encontrados, puerto inválido

#### CU-014: Cierre de negocios por cliente

- **Actor principal**: Administrador del Sistema
- **Precondiciones**: Cliente debe estar registrado
- **Flujo principal**:
  1. Administrador selecciona cliente para cierre
  2. Verifica estado de operaciones pendientes
  3. Confirma cierre de negocios
  4. Sistema desactiva cliente y operaciones
  5. Sistema registra cierre en auditoría
- **Postcondiciones**: Cliente cerrado y operaciones suspendidas
- **Excepciones**: Operaciones pendientes, cliente no encontrado

---

### MÓDULO 3: ÓRDENES DE TRABAJO

#### CU-015: Creación de órdenes de trabajo

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Operador Logístico
- **Precondiciones**: Usuario debe estar autenticado
- **Flujo principal**:
  1. Usuario accede al módulo de órdenes de trabajo
  2. Completa formulario con datos de la OT (tipo, operador, nave, puertos)
  3. Sistema valida datos obligatorios
  4. Sistema crea la OT y asigna número único
  5. Sistema confirma creación exitosa
- **Postcondiciones**: OT creada y disponible para gestión
- **Excepciones**: Datos incompletos, nave no disponible, puertos inválidos

#### CU-016: Gestión de detalles de OT

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Operador Logístico
- **Precondiciones**: OT debe estar creada
- **Flujo principal**:
  1. Usuario selecciona OT específica
  2. Accede a gestión de detalles
  3. Registra/modifica puertos de embarque/destino
  4. Configura fechas y horarios
  5. Sistema actualiza información de la OT
- **Postcondiciones**: Detalles de OT actualizados
- **Excepciones**: OT no encontrada, fechas inválidas, puertos no disponibles

#### CU-017: Declaración de mercancías

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Operador Logístico / Cliente
- **Precondiciones**: OT debe estar creada y con detalles configurados
- **Flujo principal**:
  1. Usuario selecciona OT y manifiesto
  2. Accede a declaración de mercancías
  3. Registra unidades y tipo de carga
  4. Sistema valida información
  5. Sistema actualiza declaración
- **Postcondiciones**: Mercancías declaradas en el sistema
- **Excepciones**: OT no encontrada, manifiesto inválido, unidades incorrectas

#### CU-018: Actualización de manifiestos

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Operador Logístico / Cliente
- **Precondiciones**: OT debe estar creada
- **Flujo principal**:
  1. Usuario selecciona OT específica
  2. Accede a gestión de manifiestos
  3. Actualiza información del manifiesto
  4. Sistema valida cambios
  5. Sistema actualiza manifiesto
- **Postcondiciones**: Manifiesto actualizado
- **Excepciones**: OT no encontrada, cambios no permitidos

#### CU-019: Gestión de tipos de viaje

- **Actor principal**: Administrador del Sistema / Operador Logístico
- **Precondiciones**: Usuario debe estar autenticado
- **Flujo principal**:
  1. Usuario accede a gestión de tipos de viaje
  2. Configura tipos de viaje disponibles
  3. Define parámetros por tipo
  4. Sistema valida configuración
  5. Sistema actualiza tipos de viaje
- **Postcondiciones**: Tipos de viaje configurados
- **Excepciones**: Configuración inválida, tipos duplicados

---

### MÓDULO 4: DUS (ADUANA) - ANEXO 51/35

#### CU-021: Creación de documentos DUS

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Usuario debe estar autenticado, OT debe estar creada
- **Flujo principal**:
  1. Usuario accede al módulo DUS
  2. Selecciona OT para crear documento DUS
  3. Sistema valida datos de la OT
  4. Sistema crea documento DUS con número interno
  5. Sistema confirma creación exitosa
- **Postcondiciones**: Documento DUS creado y disponible
- **Excepciones**: OT no encontrada, datos incompletos, validación fallida

#### CU-022: Legalización de DUS

- **Actor principal**: Agente Aduanero / Administrador del Sistema
- **Precondiciones**: Documento DUS debe estar creado y completo
- **Flujo principal**:
  1. Agente verifica completitud del DUS
  2. Sistema genera XML según ANEXO 51/35
  3. Sistema envía documento a Aduana vía SOAP
  4. Sistema recibe respuesta de Aduana
  5. Sistema actualiza estado de legalización
- **Postcondiciones**: DUS legalizado por Aduana
- **Excepciones**: Documento incompleto, error de comunicación, rechazo de Aduana

#### CU-023: Consulta de estado DUS

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario selecciona documento DUS
  2. Sistema consulta estado en Aduana
  3. Sistema recibe respuesta de Aduana
  4. Sistema actualiza estado local
  5. Sistema muestra estado actualizado
- **Postcondiciones**: Estado del DUS actualizado
- **Excepciones**: Documento no encontrado, error de comunicación

#### CU-024: Gestión de encabezados DUS

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a gestión de encabezados
  2. Completa datos según ANEXO 51 (tipo envío, código despachador, etc.)
  3. Sistema valida datos obligatorios
  4. Sistema actualiza encabezado del DUS
  5. Sistema confirma actualización
- **Postcondiciones**: Encabezado DUS actualizado
- **Excepciones**: Datos inválidos, códigos no válidos

#### CU-025: Gestión de exportadores DUS

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a gestión de exportadores
  2. Completa datos del exportador (RUT, nombre, dirección)
  3. Sistema valida RUT y datos obligatorios
  4. Sistema actualiza información del exportador
  5. Sistema confirma actualización
- **Postcondiciones**: Datos del exportador actualizados
- **Excepciones**: RUT inválido, datos incompletos

#### CU-026: Gestión de consignatarios DUS

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a gestión de consignatarios
  2. Completa datos del consignatario
  3. Sistema valida datos obligatorios
  4. Sistema actualiza información del consignatario
  5. Sistema confirma actualización
- **Postcondiciones**: Datos del consignatario actualizados
- **Excepciones**: Datos inválidos, información incompleta

#### CU-027: Gestión de antecedentes financieros

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a antecedentes financieros
  2. Completa datos según ANEXO 51 (moneda, modalidad venta, etc.)
  3. Sistema valida datos financieros
  4. Sistema actualiza antecedentes financieros
  5. Sistema confirma actualización
- **Postcondiciones**: Antecedentes financieros actualizados
- **Excepciones**: Datos financieros inválidos, códigos incorrectos

#### CU-028: Gestión de items DUS

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a gestión de items
  2. Registra items según ANEXO 51 (descripción, cantidad, valor)
  3. Sistema valida datos de items
  4. Sistema actualiza items del DUS
  5. Sistema confirma actualización
- **Postcondiciones**: Items del DUS actualizados
- **Excepciones**: Datos de items inválidos, valores incorrectos

#### CU-029: Gestión de bultos

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a gestión de bultos
  2. Registra información de bultos según ANEXO 35
  3. Sistema valida datos de bultos
  4. Sistema actualiza información de bultos
  5. Sistema confirma actualización
- **Postcondiciones**: Información de bultos actualizada
- **Excepciones**: Datos de bultos inválidos, información incompleta

#### CU-030: Gestión de documentos de transporte

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a documentos de transporte
  2. Registra documentos según ANEXO 35 (nave, manifiesto, etc.)
  3. Sistema valida documentos de transporte
  4. Sistema actualiza documentos de transporte
  5. Sistema confirma actualización
- **Postcondiciones**: Documentos de transporte actualizados
- **Excepciones**: Documentos inválidos, información incompleta

#### CU-031: Gestión de vistos buenos

- **Actor principal**: Administrador del Sistema / Usuario Autenticado / Agente Aduanero
- **Precondiciones**: Documento DUS debe estar creado
- **Flujo principal**:
  1. Usuario accede a gestión de vistos buenos
  2. Registra vistos buenos según ANEXO 51
  3. Sistema valida datos de vistos buenos
  4. Sistema actualiza vistos buenos
  5. Sistema confirma actualización
- **Postcondiciones**: Vistos buenos actualizados
- **Excepciones**: Datos inválidos, códigos incorrectos

---

## 🔗 RELACIONES Y DEPENDENCIAS

### Relaciones Identificadas en Módulo 1

#### Relaciones de Inclusión (<<include>>)

- **CU-002 → CU-004**: La autenticación incluye validación de acceso
- **CU-001 → CU-003**: El registro incluye gestión de roles
- **CU-006 → CU-001**: Gestión de agentes incluye registro de usuarios
- **CU-007 → CU-001**: Gestión de empleados incluye registro de usuarios
- **CU-008 → CU-001**: Gestión de consignatarios incluye registro de usuarios

#### Relaciones de Extensión `(<<extend>>)`

- **CU-005 → CU-002**: Cambio de contraseña extiende autenticación
- **CU-004 → CU-002**: Validación de acceso extiende autenticación

#### Dependencias Técnicas

- **Base de Datos**: Todas las operaciones dependen de conexión PDO
- **Autenticación**: Todos los casos requieren validación de token
- **Logging**: Todas las operaciones se registran en log de auditoría

### Relaciones Identificadas en Módulo 2

#### Relaciones de Inclusión `(<<include>>)`

- **CU-010 → CU-009**: Gestión de consignatarios incluye registro de clientes
- **CU-011 → CU-009**: Gestión de variedades incluye registro de clientes
- **CU-012 → CU-009**: Configuración de precios incluye registro de clientes
- **CU-013 → CU-009**: Gestión de agentes incluye registro de clientes
- **CU-014 → CU-009**: Cierre de negocios incluye registro de clientes

#### Relaciones de Extensión `(<<extend>>)`

- **CU-012 → CU-011**: Configuración de precios extiende gestión de variedades
- **CU-013 → CU-010**: Gestión de agentes extiende gestión de consignatarios

#### Dependencias entre Módulos

- **Módulo 2 → Módulo 1**: Gestión de clientes depende de autenticación de usuarios
- **CU-013 → CU-006**: Gestión de agentes por puerto depende de gestión de agentes aduaneros
- **CU-010 → CU-008**: Gestión de consignatarios por cliente depende de gestión de consignatarios

#### Dependencias Técnicas

- **Validación de RUT**: Sistema de validación específico para clientes chilenos
- **Gestión de Precios**: Sistema de configuración de precios por cliente y variedad
- **Asignación de Agentes**: Sistema de asignación por puerto y cliente

### Relaciones Identificadas en Módulo 3

#### Relaciones de Inclusión `(<<include>>)`

- **CU-016 → CU-015**: Gestión de detalles incluye creación de OT
- **CU-017 → CU-015**: Declaración de mercancías incluye creación de OT
- **CU-018 → CU-015**: Actualización de manifiestos incluye creación de OT
- **CU-019 → CU-015**: Gestión de tipos de viaje incluye creación de OT

#### Relaciones de Extensión `(<<extend>>)`

- **CU-017 → CU-016**: Declaración de mercancías extiende gestión de detalles
- **CU-018 → CU-016**: Actualización de manifiestos extiende gestión de detalles

#### Dependencias entre Módulos

- **Módulo 3 → Módulo 1**: Órdenes de trabajo dependen de autenticación de usuarios
- **Módulo 3 → Módulo 2**: OT pueden estar asociadas a clientes específicos
- **CU-017 → CU-012**: Declaración de mercancías puede usar precios configurados por cliente

#### Dependencias Técnicas

- **Gestión de Puertos**: Sistema de puertos de embarque y destino
- **Gestión de Naves**: Sistema de naves y compañías navieras
- **Gestión de Manifiestos**: Sistema de manifiestos de carga
- **Declaración de Carga**: Sistema de declaración de mercancías

### Relaciones Identificadas en Módulo 4

#### Relaciones de Inclusión `(<<include>>)`

- **CU-022 → CU-021**: Legalización incluye creación de documentos DUS
- **CU-024 → CU-021**: Gestión de encabezados incluye creación de documentos DUS
- **CU-025 → CU-021**: Gestión de exportadores incluye creación de documentos DUS
- **CU-026 → CU-021**: Gestión de consignatarios incluye creación de documentos DUS
- **CU-027 → CU-021**: Gestión de antecedentes financieros incluye creación de documentos DUS
- **CU-028 → CU-021**: Gestión de items incluye creación de documentos DUS
- **CU-029 → CU-021**: Gestión de bultos incluye creación de documentos DUS
- **CU-030 → CU-021**: Gestión de documentos de transporte incluye creación de documentos DUS
- **CU-031 → CU-021**: Gestión de vistos buenos incluye creación de documentos DUS

#### Relaciones de Extensión `(<<extend>>)`

- **CU-023 → CU-021**: Consulta de estado extiende creación de documentos DUS
- **CU-022 → CU-023**: Legalización extiende consulta de estado

#### Dependencias entre Módulos

- **Módulo 4 → Módulo 1**: DUS depende de autenticación de usuarios
- **Módulo 4 → Módulo 2**: DUS puede estar asociado a clientes específicos
- **Módulo 4 → Módulo 3**: DUS depende de órdenes de trabajo
- **CU-021 → CU-015**: Creación de DUS depende de creación de OT
- **CU-025 → CU-009**: Gestión de exportadores puede usar datos de clientes

#### Dependencias Técnicas Críticas

- **Integración SOAP**: Comunicación con servicios web de Aduana
- **ANEXO 51**: Estructura de datos para Declaración Única de Servicios
- **ANEXO 35**: Estructura de datos para documentos de transporte
- **Generación XML**: Creación de documentos XML según estándares Aduana
- **Validación de Códigos**: Validación de códigos específicos de Aduana
- **Manejo de Respuestas**: Procesamiento de respuestas de servicios web
- **Reintentos Automáticos**: Sistema de reintentos en caso de fallos

---

## 📈 ESTADO DEL ANÁLISIS

### ✅ Completado

- [x] Análisis de modelos y controladores
- [x] Identificación de casos de uso
- [x] Diagrama UML Módulo 1 (Gestión de Usuarios)
- [x] Documentación detallada Módulo 1
- [x] Diagrama UML Módulo 2 (Gestión de Clientes)
- [x] Documentación detallada Módulo 2
- [x] Diagrama UML Módulo 3 (Órdenes de Trabajo)
- [x] Documentación detallada Módulo 3
- [x] Diagrama UML Módulo 4 (DUS - Aduana)
- [x] Documentación detallada Módulo 4

### 🔄 En Progreso

- [ ] Diagramas UML módulos restantes
- [ ] Documentación completa de todos los casos de uso
- [ ] Análisis de relaciones entre módulos

### ⏳ Pendiente

- [ ] Diagrama de secuencia para casos críticos
- [ ] Análisis de rendimiento y escalabilidad
- [ ] Recomendaciones de mejora

---

## 🎯 PRÓXIMOS PASOS

1. **Generar diagramas UML** para los módulos restantes
2. **Documentar casos de uso** con mayor detalle
3. **Analizar dependencias** entre módulos
4. **Identificar puntos de mejora** en la arquitectura
5. **Crear diagramas de secuencia** para flujos críticos

---

## 📝 NOTAS TÉCNICAS

### Tecnologías Identificadas

- **Backend**: PHP 7.x+
- **Base de Datos**: MySQL
- **Autenticación**: JWT Tokens
- **Comunicación**: SOAP (Aduana)
- **Arquitectura**: MVC Pattern

### Estándares Implementados

- **ANEXO 51**: Estructura de datos DUS
- **ANEXO 35**: Documentos de transporte
- **REST API**: Endpoints JSON
- **PDO**: Acceso a base de datos

---

*Documento generado automáticamente - Análisis UML Sistema MIH*
*Fecha: $(date)*
*Versión: 1.0* 

## MÓDULO 5: CONTROL DE EMBARQUE

### Resumen Ejecutivo
El módulo de Control de Embarque gestiona el proceso físico de embarque de mercancías, complementando el DUS con información detallada sobre el control físico, inspecciones, guías de transporte y detalles de carga. Es crítico para el cumplimiento de las regulaciones aduaneras chilenas y la trazabilidad de la carga exportada.

### Actor(es)
- Usuario del Sistema
- Operador de Embarque
- Inspector de Aduana
- Sistema de Aduana

### Descripción
Permite registrar, actualizar, consultar y validar toda la información relacionada con el embarque físico de mercancías, incluyendo encabezados, detalles, guías, especies, variedades y cuadratura de declaraciones. Integra validaciones de DUS, control de inspecciones y registro de auditoría.

### Precondiciones
- Usuario autenticado
- DUS válido y registrado
- Permisos adecuados según el rol

### Postcondiciones
- Control de embarque registrado, actualizado o consultado
- Estado de cuadratura actualizado
- Auditoría registrada

### Diagrama de Flujo General
```mermaid
flowchart TD
    A[Inicio] --> B{¿DUS válido?}
    B -- No --> Z[Error: DUS no válido]
    B -- Sí --> C[Registrar Encabezado de Embarque]
    C --> D[Registrar Detalles de Carga]
    D --> E[Validar Información]
    E -- Error --> Z
    E -- OK --> F[Actualizar Estado]
    F --> G[Consultar/Actualizar/Eliminar]
    G --> H[Fin]
```

### Diagrama UML - Casos de Uso

```mermaid
graph TB
    %% Definición de actores
    Admin((Administrador<br/>del Sistema))
    Usuario((Usuario<br/>Autenticado))
    Agente((Agente<br/>Aduanero))
    Aduana((Sistema<br/>Aduana))
    Sistema((Sistema<br/>MIH))

    %% Definición de casos de uso
    subgraph "MÓDULO 5: CONTROL DE EMBARQUE"
        CU021[Gestionar Control de Embarque]
        CU022[Crear Encabezado de Embarque]
        CU023[Actualizar Encabezado de Embarque]
        CU024[Crear Detalle de Embarque]
        CU025[Actualizar Detalle de Embarque]
        CU026[Eliminar Control de Embarque]
        CU027[Eliminar Detalle de Embarque]
        CU028[Consultar Control de Embarque]
        CU029[Consultar Encabezado de Embarque]
        CU030[Consultar Detalle de Embarque]
        CU031[Consultar Guías de Embarque]
        CU032[Consultar Especies de Embarque]
        CU033[Consultar Variedades por DUS]
        CU034[Actualizar Estado Cuadrado]
        CU035[Validar Cabecera de Embarque]
        CU036[Consultar Declaración de Carga]
        CU037[Consultar DUS de Declaración]
        CU038[Actualizar Detalle de Inspección]
    end

    %% Relaciones de asociación
    Admin --> CU021
    Admin --> CU022
    Admin --> CU023
    Admin --> CU024
    Admin --> CU025
    Admin --> CU026
    Admin --> CU027
    Admin --> CU028
    Admin --> CU029
    Admin --> CU030
    Admin --> CU031
    Admin --> CU032
    Admin --> CU033
    Admin --> CU034
    Admin --> CU035
    Admin --> CU036
    Admin --> CU037
    Admin --> CU038
    
    Usuario --> CU021
    Usuario --> CU022
    Usuario --> CU023
    Usuario --> CU024
    Usuario --> CU025
    Usuario --> CU026
    Usuario --> CU027
    Usuario --> CU028
    Usuario --> CU029
    Usuario --> CU030
    Usuario --> CU031
    Usuario --> CU032
    Usuario --> CU033
    Usuario --> CU034
    Usuario --> CU035
    Usuario --> CU036
    Usuario --> CU037
    Usuario --> CU038
    
    Agente --> CU021
    Agente --> CU022
    Agente --> CU023
    Agente --> CU024
    Agente --> CU025
    Agente --> CU026
    Agente --> CU027
    Agente --> CU028
    Agente --> CU029
    Agente --> CU030
    Agente --> CU031
    Agente --> CU032
    Agente --> CU033
    Agente --> CU034
    Agente --> CU035
    Agente --> CU036
    Agente --> CU037
    Agente --> CU038
    
    Aduana --> CU021
    Aduana --> CU022
    Aduana --> CU023
    Aduana --> CU024
    Aduana --> CU025
    Aduana --> CU026
    Aduana --> CU027
    Aduana --> CU028
    Aduana --> CU029
    Aduana --> CU030
    Aduana --> CU031
    Aduana --> CU032
    Aduana --> CU033
    Aduana --> CU034
    Aduana --> CU035
    Aduana --> CU036
    Aduana --> CU037
    Aduana --> CU038

    %% Relaciones de inclusión
    CU022 -.->|<<include>> CU021
    CU023 -.->|<<include>> CU021
    CU024 -.->|<<include>> CU021
    CU025 -.->|<<include>> CU021
    CU026 -.->|<<include>> CU021
    CU027 -.->|<<include>> CU021
    CU028 -.->|<<include>> CU021
    CU029 -.->|<<include>> CU021
    CU030 -.->|<<include>> CU021
    CU031 -.->|<<include>> CU021
    CU032 -.->|<<include>> CU021
    CU033 -.->|<<include>> CU021
    CU034 -.->|<<include>> CU021
    CU035 -.->|<<include>> CU021
    CU036 -.->|<<include>> CU021
    CU037 -.->|<<include>> CU021
    CU038 -.->|<<include>> CU021

    %% Relaciones de extensión
    CU023 -.->|<<extend>> CU021
    CU022 -.->|<<extend>> CU023

    %% Sistema y Aduana
    Sistema --> CU021
    Sistema --> CU023
    Sistema --> CU027
    Sistema --> CU030
    
    Aduana --> CU021
    Aduana --> CU022
    Aduana --> CU023

    %% Estilos
    classDef actor fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef useCase fill:#f3e5f5,stroke:#4a148c,stroke-width:2px
    classDef system fill:#e8f5e8,stroke:#1b5e20,stroke-width:2px
    classDef aduana fill:#fff3e0,stroke:#e65100,stroke-width:2px

    class Admin,Usuario,Agente actor
    class CU021,CU022,CU023,CU024,CU025,CU026,CU027,CU028,CU029,CU030,CU031,CU032,CU033,CU034,CU035,CU036,CU037,CU038 useCase
    class Sistema system
    class Aduana aduana
```

### Casos de Uso Detallados

##### UC1: Gestionar Control de Embarque

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión completa del proceso de control de embarque
- **Precondiciones**: Usuario autenticado, DUS válido
- **Flujo Principal**:
  1. Crear encabezado de embarque
  2. Registrar detalles de carga
  3. Validar información
  4. Actualizar estado
- **Postcondiciones**: Control de embarque registrado y validado
- **Excepciones**: Error en validación, DUS no encontrado

##### UC2: Crear Encabezado de Embarque

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Crear registro principal de control de embarque
- **Datos Requeridos**:
  - Información del vehículo (patente, chofer)
  - Totales de carga (kilos brutos, netos, cajas, pallets)
  - Guía de transporte
  - Información de inspección
  - Consignatario
  - Especie y variedad
  - VGM (Verified Gross Mass)
  - Folios SAG y AOCS
  - Sellos y contenedor
- **Validaciones**: DUS válido, información de vehículo completa
- **Registro de Auditoría**: Sí

##### UC3: Actualizar Encabezado de Embarque

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Modificar información del encabezado de embarque
- **Campos Modificables**:
  - Puerto de embarque
  - Referencia del exportador
  - Información del vehículo
  - Totales de carga
  - Guía de transporte
  - Información de inspección
  - Consignatario
  - Especie y variedad
  - VGM y folios
  - Sellos y contenedor
- **Validaciones**: Registro existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC4: Crear Detalle de Embarque

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Registrar detalles específicos de la carga
- **Datos Requeridos**:
  - Número de guía y pallet
  - Secuencia de pallet
  - Código y nombre de especie
  - Código y nombre de variedad
  - Base de pallet
  - Productor
  - Etiquetas
  - Unidades, calibre, categoría
  - Kilos netos y brutos por caja
  - Fecha de embalaje
  - Contenedor, sellos, termógrafo
- **Validaciones**: Encabezado válido, información de producto completa
- **Registro de Auditoría**: Sí

##### UC5: Actualizar Detalle de Embarque

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Modificar detalles específicos de la carga
- **Campos Modificables**: Todos los campos del detalle
- **Validaciones**: Detalle existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC6: Eliminar Control de Embarque

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Desactivar registro de control de embarque
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Registro existente, permisos de eliminación
- **Registro de Auditoría**: Sí

##### UC7: Eliminar Detalle de Embarque

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Desactivar detalle específico de embarque
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Detalle existente, permisos de eliminación
- **Registro de Auditoría**: Sí

##### UC8: Consultar Control de Embarque

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información completa de control de embarque
- **Incluye**: Encabezado y detalles
- **Filtros**: Por ID, DUS, referencia
- **Registro de Auditoría**: Sí

##### UC9: Consultar Encabezado de Embarque

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información del encabezado de embarque
- **Tipos de Consulta**:
  - Por ID de cabecera
  - Por ID de cabecera previa
  - Por DUS
- **Registro de Auditoría**: Sí

##### UC10: Consultar Detalle de Embarque

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información detallada de la carga
- **Tipos de Consulta**:
  - Por ID de detalle
  - Por ID de detalle para actualización
  - Detalles por cabecera
- **Registro de Auditoría**: Sí

##### UC11: Consultar Guías de Embarque

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Obtener información de guías de transporte
- **Tipos de Consulta**:
  - Guías por DUS
  - Guías sin DUS
- **Registro de Auditoría**: Sí

##### UC12: Consultar Especies de Embarque

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Obtener información de especies en embarque
- **Tipos de Consulta**:
  - Especies por DUS
  - Especies por variedad
  - Especies para actualización
- **Registro de Auditoría**: Sí

##### UC13: Consultar Variedades por DUS

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener variedades asociadas a un DUS específico
- **Filtros**: Por DUS
- **Registro de Auditoría**: Sí

##### UC14: Actualizar Estado Cuadrado

- **Actor Principal**: Usuario del Sistema, Operador de Embarque
- **Descripción**: Actualizar estado de cuadratura de declaración
- **Estados**: Cuadrado/No cuadrado
- **Registro de Auditoría**: Sí

##### UC15: Validar Cabecera de Embarque

- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Validar información de cabecera de embarque
- **Validaciones**:
  - Información completa
  - Consistencia con DUS
  - Cumplimiento de regulaciones
- **Registro de Auditoría**: Sí

##### UC16: Consultar Declaración de Carga

- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Obtener información de declaración de carga
- **Filtros**: Por ID de declaración
- **Registro de Auditoría**: Sí

##### UC17: Consultar DUS de Declaración

- **Actor Principal**: Usuario del Sistema, Sistema de Aduana
- **Descripción**: Obtener DUS asociado a declaración de carga
- **Integración**: Con sistema de Aduana
- **Registro de Auditoría**: Sí

##### UC18: Actualizar Detalle de Inspección

- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Actualizar información de inspección en detalle
- **Campos**:
  - Kilos netos
  - Kilos brutos
  - Variedad
  - Nombre de variedad
- **Registro de Auditoría**: Sí

#### Entidades del Sistema

##### E1: Control de Embarque Cabecera

- **Atributos Principales**:
  - ID, DUS, Referencia exportador
  - Información del vehículo (patente, chofer)
  - Totales (kilos brutos, netos, cajas, pallets)
  - Guía de transporte
  - Información de inspección
  - Consignatario
  - Especie y variedad
  - VGM, folios SAG/AOCS
  - Sellos y contenedor
  - Usuario, estado, fechas

##### E2: Control de Embarque Detalle

- **Atributos Principales**:
  - ID, cabecera, número de guía
  - Información de pallet (número, secuencia)
  - Especie y variedad (código, nombre)
  - Base de pallet
  - Productor, etiquetas
  - Unidades, calibre, categoría
  - Kilos por caja (netos, brutos)
  - Fecha de embalaje
  - Contenedor, sellos, termógrafo
  - Usuario, estado

##### E3: Declaración de Carga

- **Atributos Principales**:
  - ID, DUS, estado cuadrado
  - Información de carga
  - Usuario, fechas

##### E4: Guías de Embarque

- **Atributos Principales**:
  - Número de guía
  - Información de transporte
  - Estado, fechas

##### E5: Especies de Embarque

- **Atributos Principales**:
  - Código y nombre de especie
  - Variedades asociadas
  - Estado

##### E6: Variedades de Producto

- **Atributos Principales**:
  - Código y nombre de variedad
  - Especie asociada
  - Estado

#### Reglas de Negocio

1. **Validación de DUS**: Todo control de embarque debe estar asociado a un DUS válido
2. **Consistencia de Carga**: Los totales del encabezado deben coincidir con la suma de detalles
3. **Información de Vehículo**: Patente y chofer son obligatorios para embarque terrestre
4. **VGM**: Verified Gross Mass es obligatorio para embarque marítimo
5. **Folios SAG/AOCS**: Requeridos según tipo de producto y destino
6. **Sellos**: Sellos de Aduana y Línea de transporte son obligatorios
7. **Termógrafo**: Requerido para productos refrigerados
8. **Auditoría**: Todas las operaciones deben ser registradas en log

#### Integración con Otros Módulos

- **Módulo DUS**: Obtiene información de declaración aduanera
- **Módulo Clientes**: Información de consignatarios
- **Módulo Especies**: Catálogo de especies y variedades
- **Módulo Log**: Registro de auditoría de operaciones
- **Sistema de Aduana**: Validación de declaraciones

#### Consideraciones Técnicas

- **Base de Datos**: Tablas `controlembarque_cab` y `controlembarque_det`
- **Validaciones**: A nivel de aplicación y base de datos
- **Seguridad**: Control de acceso por roles y usuarios
- **Performance**: Índices en campos de búsqueda frecuente
- **Backup**: Incluido en respaldo general del sistema

---

**Progreso**: 5 módulos completados (35 casos de uso documentados)
**Próximo módulo**: MÓDULO 6: SERVICIOS Y FACTURACIÓN 

## MÓDULO 6: SERVICIOS Y FACTURACIÓN

### Diagrama UML - Casos de Uso

```mermaid
graph TB
    subgraph "MÓDULO 6: SERVICIOS Y FACTURACIÓN"
        subgraph "Actores"
            A1[Usuario del Sistema]
            A2[Administrador de Servicios]
            A3[Facturador]
            A4[Cliente]
            A5[Proveedor]
            A6[Sistema de Cobranza]
        end

        subgraph "Casos de Uso Principales"
            UC1[Gestionar Servicios]
            UC2[Crear Categoría de Servicio]
            UC3[Crear Subcategoría de Servicio]
            UC4[Crear Item de Servicio]
            UC5[Actualizar Servicio]
            UC6[Eliminar Servicio]
            UC7[Consultar Servicios]
            UC8[Consultar Categorías]
            UC9[Consultar Subcategorías]
            UC10[Consultar Items]
            UC11[Gestionar Facturación]
            UC12[Crear Factura]
            UC13[Crear Detalle de Factura]
            UC14[Actualizar Factura]
            UC15[Eliminar Factura]
            UC16[Consultar Factura]
            UC17[Obtener Detalle de Factura]
            UC18[Gestionar Liquidación]
            UC19[Crear Liquidación]
            UC20[Obtener Liquidación]
            UC21[Obtener Liquidación Final]
            UC22[Nuevo Liquidado]
            UC23[Nuevo Liquidado Detalle]
            UC24[Obtener Honorarios]
            UC25[Obtener Honorarios por Item]
            UC26[Gestionar Solicitudes de Pago]
            UC27[Crear Solicitud de Pago]
            UC28[Crear Adjunto de Solicitud]
            UC29[Consultar Solicitudes]
            UC30[Consultar Adjuntos]
            UC31[Consultar Detalle de Solicitud]
            UC32[Actualizar Solicitud]
            UC33[Eliminar Solicitud]
            UC34[Consultar Tipos de Servicio]
            UC35[Consultar Bancos de Proveedor]
            UC36[Consultar Booking]
            UC37[Consultar Cuenta de Proveedor]
        end

        subgraph "Entidades del Sistema"
            E1[Servicios]
            E2[Categorías de Servicio]
            E3[Subcategorías de Servicio]
            E4[Items de Servicio]
            E5[Facturación]
            E6[Detalle de Factura]
            E7[Liquidación]
            E8[Liquidado]
            E9[Liquidado Detalle]
            E10[Solicitudes de Pago]
            E11[Adjuntos de Solicitud]
            E12[Tipos de Solicitud]
            E13[Tipos de Servicio Proveedor]
            E14[Bancos de Proveedor]
        end
    end

    %% Relaciones Actor-Caso de Uso
    A1 --> UC1
    A1 --> UC7
    A1 --> UC8
    A1 --> UC9
    A1 --> UC10
    A1 --> UC11
    A1 --> UC16
    A1 --> UC17
    A1 --> UC18
    A1 --> UC20
    A1 --> UC21
    A1 --> UC26
    A1 --> UC29
    A1 --> UC30
    A1 --> UC31
    A1 --> UC34
    A1 --> UC35
    A1 --> UC36
    A1 --> UC37

    A2 --> UC2
    A2 --> UC3
    A2 --> UC4
    A2 --> UC5
    A2 --> UC6
    A2 --> UC7
    A2 --> UC8
    A2 --> UC9
    A2 --> UC10

    A3 --> UC11
    A3 --> UC12
    A3 --> UC13
    A3 --> UC14
    A3 --> UC15
    A3 --> UC16
    A3 --> UC17
    A3 --> UC18
    A3 --> UC19
    A3 --> UC20
    A3 --> UC21
    A3 --> UC22
    A3 --> UC23
    A3 --> UC24

    A4 --> UC16
    A4 --> UC17
    A4 --> UC26
    A4 --> UC29
    A4 --> UC31

    A5 --> UC26
    A5 --> UC27
    A5 --> UC28
    A5 --> UC32
    A5 --> UC35
    A5 --> UC37

    A6 --> UC26
    A6 --> UC29
    A6 --> UC32
    A6 --> UC33

    %% Relaciones Caso de Uso-Entidad
    UC1 --> E1
    UC2 --> E2
    UC3 --> E3
    UC4 --> E4
    UC5 --> E1
    UC6 --> E1
    UC7 --> E1
    UC8 --> E2
    UC9 --> E3
    UC10 --> E4
    UC11 --> E5
    UC12 --> E5
    UC13 --> E6
    UC14 --> E5
    UC15 --> E5
    UC16 --> E5
    UC17 --> E6
    UC18 --> E7
    UC19 --> E7
    UC20 --> E7
    UC21 --> E7
    UC22 --> E8
    UC23 --> E9
    UC24 --> E7
    UC25 --> E7
    UC26 --> E10
    UC27 --> E10
    UC28 --> E11
    UC29 --> E10
    UC30 --> E11
    UC31 --> E10
    UC32 --> E10
    UC33 --> E10
    UC34 --> E12
    UC35 --> E14
    UC36 --> E10
    UC37 --> E10

    %% Relaciones de Inclusión y Extensión
    UC1 ..> UC2 : <<include>>
    UC1 ..> UC3 : <<include>>
    UC1 ..> UC4 : <<include>>
    UC11 ..> UC12 : <<include>>
    UC11 ..> UC13 : <<include>>
    UC18 ..> UC19 : <<include>>
    UC18 ..> UC20 : <<include>>
    UC26 ..> UC27 : <<include>>
    UC26 ..> UC28 : <<include>>
    UC29 ..> UC30 : <<include>>
    UC29 ..> UC31 : <<include>>
```

### Documentación Detallada - MÓDULO 6: SERVICIOS Y FACTURACIÓN

#### Descripción General
El módulo de Servicios y Facturación gestiona todo el ciclo de vida de los servicios prestados, desde la configuración de catálogos hasta la facturación y cobranza. Incluye la gestión de categorías, subcategorías e items de servicios, facturación, liquidación y solicitudes de pago a proveedores.

#### Casos de Uso Detallados

##### UC1: Gestionar Servicios

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión completa del catálogo de servicios
- **Precondiciones**: Usuario autenticado con permisos de administración
- **Flujo Principal**:
  1. Crear categorías de servicios
  2. Crear subcategorías
  3. Crear items de servicios
  4. Configurar precios
  5. Gestionar estados
- **Postcondiciones**: Catálogo de servicios configurado
- **Excepciones**: Error en validación, permisos insuficientes

##### UC2: Crear Categoría de Servicio

- **Actor Principal**: Administrador de Servicios
- **Descripción**: Crear nueva categoría de servicios
- **Datos Requeridos**:
  - Nombre de categoría
  - Usuario creador
- **Validaciones**: Nombre único, formato válido
- **Registro de Auditoría**: Sí

##### UC3: Crear Subcategoría de Servicio

- **Actor Principal**: Administrador de Servicios
- **Descripción**: Crear subcategoría dentro de una categoría
- **Datos Requeridos**:
  - Categoría padre
  - Nombre de subcategoría
  - Usuario creador
- **Validaciones**: Categoría padre válida, nombre único
- **Registro de Auditoría**: Sí

##### UC4: Crear Item de Servicio

- **Actor Principal**: Administrador de Servicios
- **Descripción**: Crear item específico de servicio con precio
- **Datos Requeridos**:
  - Nombre del item
  - Precio
  - Categoría
  - Subcategoría
  - Usuario creador
- **Validaciones**: Categoría y subcategoría válidas, precio positivo
- **Registro de Auditoría**: Sí

##### UC5: Actualizar Servicio

- **Actor Principal**: Administrador de Servicios
- **Descripción**: Modificar información de servicios existentes
- **Campos Modificables**: Nombre, precio, categoría, subcategoría
- **Validaciones**: Servicio existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC6: Eliminar Servicio

- **Actor Principal**: Administrador de Servicios
- **Descripción**: Desactivar servicio del catálogo
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Servicio existente, no en uso activo
- **Registro de Auditoría**: Sí

##### UC7: Consultar Servicios

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información de servicios disponibles
- **Tipos de Consulta**:
  - Lista completa de servicios
  - Servicios por categoría
  - Servicios por subcategoría
  - Detalle de servicio específico
- **Registro de Auditoría**: Sí

##### UC8: Consultar Categorías

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener lista de categorías de servicios
- **Formato de Respuesta**: JSON o HTML para selects
- **Registro de Auditoría**: Sí

##### UC9: Consultar Subcategorías

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener subcategorías por categoría
- **Filtros**: Por categoría padre
- **Registro de Auditoría**: Sí

##### UC10: Consultar Items

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener items de servicios con precios
- **Filtros**: Por categoría, subcategoría
- **Registro de Auditoría**: Sí

##### UC11: Gestionar Facturación

- **Actor Principal**: Facturador
- **Descripción**: Gestión completa del proceso de facturación
- **Precondiciones**: Orden de trabajo válida, cliente registrado
- **Flujo Principal**:
  1. Crear factura
  2. Agregar detalles de servicios
  3. Calcular totales
  4. Generar documento
- **Postcondiciones**: Factura generada y registrada
- **Excepciones**: Error en cálculo, cliente no válido

##### UC12: Crear Factura

- **Actor Principal**: Facturador
- **Descripción**: Crear nueva factura para cliente
- **Datos Requeridos**:
  - Orden de trabajo
  - Cliente
  - Agente
  - Usuario creador
- **Validaciones**: OT válida, cliente activo
- **Registro de Auditoría**: Sí

##### UC13: Crear Detalle de Factura

- **Actor Principal**: Facturador
- **Descripción**: Agregar item de servicio a factura
- **Datos Requeridos**:
  - Item de servicio
  - Cliente
  - Orden de trabajo
  - DUS (opcional)
  - Usuario creador
- **Validaciones**: Item válido, factura existente
- **Registro de Auditoría**: Sí

##### UC14: Actualizar Factura

- **Actor Principal**: Facturador
- **Descripción**: Modificar información de factura
- **Campos Modificables**: OT, cliente, agente
- **Validaciones**: Factura existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC15: Eliminar Factura

- **Actor Principal**: Facturador
- **Descripción**: Desactivar factura
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Factura existente, no procesada
- **Registro de Auditoría**: Sí

##### UC16: Consultar Factura

- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener información de factura
- **Filtros**: Por ID, cliente, OT
- **Registro de Auditoría**: Sí

##### UC17: Obtener Detalle de Factura

- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener detalles de servicios facturados
- **Incluye**: Items, precios, totales
- **Registro de Auditoría**: Sí

##### UC18: Gestionar Liquidación

- **Actor Principal**: Facturador
- **Descripción**: Gestión del proceso de liquidación de servicios
- **Precondiciones**: DUS válido, servicios prestados
- **Flujo Principal**:
  1. Crear liquidación
  2. Calcular honorarios
  3. Generar documento
  4. Registrar liquidado
- **Postcondiciones**: Liquidación procesada
- **Excepciones**: Error en cálculo, DUS no válido

##### UC19: Crear Liquidación

- **Actor Principal**: Facturador
- **Descripción**: Crear nueva liquidación de servicios
- **Datos Requeridos**:
  - DUS
  - Servicios prestados
  - Tarifas aplicables
  - Usuario creador
- **Validaciones**: DUS válido, servicios registrados
- **Registro de Auditoría**: Sí

##### UC20: Obtener Liquidación

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información de liquidación
- **Filtros**: Por ID de liquidación
- **Registro de Auditoría**: Sí

##### UC21: Obtener Liquidación Final

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener liquidación con cálculos finales
- **Incluye**: Honorarios, totales, impuestos
- **Registro de Auditoría**: Sí

##### UC22: Nuevo Liquidado

- **Actor Principal**: Facturador
- **Descripción**: Registrar liquidación como procesada
- **Datos Requeridos**:
  - ID de liquidación
  - Usuario procesador
- **Validaciones**: Liquidación válida, no procesada
- **Registro de Auditoría**: Sí

##### UC23: Nuevo Liquidado Detalle

- **Actor Principal**: Facturador
- **Descripción**: Registrar detalle de liquidación procesada
- **Datos Requeridos**:
  - Liquidado
  - Item
  - DUS
  - Puerto de embarque
  - Referencia
  - Especie
  - Tarifa
  - Kilos netos
  - Kilos brutos
  - Monto
  - Usuario
- **Validaciones**: Liquidado válido, datos completos
- **Registro de Auditoría**: Sí

##### UC24: Obtener Honorarios

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener honorarios por liquidación
- **Filtros**: Por ID de liquidación
- **Registro de Auditoría**: Sí

##### UC25: Obtener Honorarios por Item

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener honorarios desglosados por item
- **Filtros**: Por item específico
- **Registro de Auditoría**: Sí

##### UC26: Gestionar Solicitudes de Pago

- **Actor Principal**: Usuario del Sistema, Proveedor, Sistema de Cobranza
- **Descripción**: Gestión de solicitudes de pago a proveedores
- **Precondiciones**: Servicio prestado, proveedor registrado
- **Flujo Principal**:
  1. Crear solicitud
  2. Adjuntar documentos
  3. Aprobar solicitud
  4. Procesar pago
- **Postcondiciones**: Solicitud procesada
- **Excepciones**: Documentos faltantes, fondos insuficientes

##### UC27: Crear Solicitud de Pago

- **Actor Principal**: Proveedor
- **Descripción**: Crear nueva solicitud de pago
- **Datos Requeridos**:
  - Booking
  - Estado y prioridad
  - Instructivo
  - Cliente
  - Motonave
  - Tipo de embarque
  - Orden de trabajo
  - Servicio
  - Cantidad y monto
  - Proveedor
  - Información bancaria
  - Tipo de servicio
  - Notas
  - Usuario creador
- **Validaciones**: Datos completos, proveedor válido
- **Registro de Auditoría**: Sí

##### UC28: Crear Adjunto de Solicitud

- **Actor Principal**: Proveedor
- **Descripción**: Adjuntar documentos a solicitud de pago
- **Datos Requeridos**:
  - Índice
  - Nombre del archivo
  - Ruta del archivo
  - Usuario
- **Validaciones**: Archivo válido, formato permitido
- **Registro de Auditoría**: Sí

##### UC29: Consultar Solicitudes

- **Actor Principal**: Usuario del Sistema, Cliente, Sistema de Cobranza
- **Descripción**: Obtener lista de solicitudes de pago
- **Filtros**: Por estado, proveedor, booking
- **Registro de Auditoría**: Sí

##### UC30: Consultar Adjuntos

- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener adjuntos de solicitud de pago
- **Filtros**: Por ID de solicitud
- **Registro de Auditoría**: Sí

##### UC31: Consultar Detalle de Solicitud

- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener información detallada de solicitud
- **Incluye**: Servicios, montos, documentos
- **Registro de Auditoría**: Sí

##### UC32: Actualizar Solicitud
- **Actor Principal**: Proveedor, Sistema de Cobranza
- **Descripción**: Modificar estado o información de solicitud
- **Campos Modificables**: Estado, prioridad, notas
- **Validaciones**: Solicitud existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC33: Eliminar Solicitud
- **Actor Principal**: Sistema de Cobranza
- **Descripción**: Desactivar solicitud de pago
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Solicitud existente, no procesada
- **Registro de Auditoría**: Sí

##### UC34: Consultar Tipos de Servicio
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener tipos de servicio disponibles
- **Formato de Respuesta**: HTML para selects
- **Registro de Auditoría**: Sí

##### UC35: Consultar Bancos de Proveedor
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información bancaria de proveedor
- **Filtros**: Por proveedor
- **Registro de Auditoría**: Sí

##### UC36: Consultar Booking
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información de booking
- **Filtros**: Por ID de booking
- **Registro de Auditoría**: Sí

##### UC37: Consultar Cuenta de Proveedor
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información de cuenta bancaria de proveedor
- **Filtros**: Por proveedor
- **Registro de Auditoría**: Sí

#### Entidades del Sistema

##### E1: Servicios
- **Atributos Principales**:
  - ID, índice, categoría, subcategoría
  - Item, precio, usuario, estado
  - Fechas de creación y modificación

##### E2: Categorías de Servicio
- **Atributos Principales**:
  - ID, nombre, usuario, estado
  - Fechas de creación y modificación

##### E3: Subcategorías de Servicio
- **Atributos Principales**:
  - ID, categoría padre, nombre
  - Usuario, estado, fechas

##### E4: Items de Servicio
- **Atributos Principales**:
  - ID, nombre, precio
  - Categoría, subcategoría
  - Usuario, estado, fechas

##### E5: Facturación
- **Atributos Principales**:
  - ID, orden de trabajo, cliente
  - Agente, usuario, estado
  - Fechas de creación y modificación

##### E6: Detalle de Factura
- **Atributos Principales**:
  - ID, factura, item
  - Cliente, OT, DUS
  - Usuario, estado, fechas

##### E7: Liquidación
- **Atributos Principales**:
  - ID, DUS, servicios
  - Honorarios, totales
  - Usuario, estado, fechas

##### E8: Liquidado
- **Atributos Principales**:
  - ID, liquidación
  - Usuario procesador, estado
  - Fecha de procesamiento

##### E9: Liquidado Detalle
- **Atributos Principales**:
  - ID, liquidado, item
  - DUS, puerto de embarque
  - Referencia, especie, tarifa
  - Kilos netos, kilos brutos
  - Monto, usuario, estado

##### E10: Solicitudes de Pago
- **Atributos Principales**:
  - ID, booking, estado, prioridad
  - Instructivo, cliente, motonave
  - Tipo de embarque, OT, servicio
  - Cantidad, monto, proveedor
  - Información bancaria
  - Tipo de servicio, notas
  - Usuario, estado, fechas

##### E11: Adjuntos de Solicitud
- **Atributos Principales**:
  - ID, solicitud, índice
  - Nombre, ruta del archivo
  - Usuario, estado, fechas

##### E12: Tipos de Solicitud
- **Atributos Principales**:
  - ID, nombre, descripción
  - Estado, fechas

##### E13: Tipos de Servicio Proveedor
- **Atributos Principales**:
  - ID, nombre, descripción
  - Estado, fechas

##### E14: Bancos de Proveedor
- **Atributos Principales**:
  - ID, proveedor, banco
  - Tipo de cuenta, número de cuenta
  - Estado, fechas

#### Reglas de Negocio

1. **Jerarquía de Servicios**: Categoría → Subcategoría → Item
2. **Precios de Servicios**: Deben ser positivos y actualizables
3. **Facturación**: Requiere OT válida y cliente activo
4. **Liquidación**: Basada en DUS y servicios prestados
5. **Solicitudes de Pago**: Requieren documentos adjuntos
6. **Estados de Solicitudes**: Pendiente → Aprobada → Pagada
7. **Validación de Proveedores**: Información bancaria completa
8. **Auditoría**: Todas las operaciones financieras registradas

#### Integración con Otros Módulos

- **Módulo Clientes**: Información de clientes para facturación
- **Módulo Órdenes de Trabajo**: Base para facturación
- **Módulo DUS**: Base para liquidaciones
- **Módulo Log**: Registro de auditoría de operaciones
- **Sistema de Cobranza**: Procesamiento de pagos

#### Consideraciones Técnicas

- **Base de Datos**: Múltiples tablas relacionadas
- **Validaciones**: A nivel de aplicación y base de datos
- **Seguridad**: Control de acceso por roles y usuarios
- **Performance**: Índices en campos de búsqueda frecuente
- **Backup**: Incluido en respaldo general del sistema
- **Integración**: Con sistemas de cobranza externos

---

**Progreso**: 6 módulos completados (37 casos de uso documentados)
**Próximo módulo**: MÓDULO 7: CERTIFICACIONES Y DOCUMENTACIÓN 

## MÓDULO 7: CERTIFICACIONES Y DOCUMENTACIÓN

### Diagrama UML - Casos de Uso

```mermaid
graph TB
    subgraph "MÓDULO 7: CERTIFICACIONES Y DOCUMENTACIÓN"
        subgraph "Actores"
            A1[Usuario del Sistema]
            A2[Certificador]
            A3[Inspector de Aduana]
            A4[Sistema de Aduana]
            A5[Cliente]
            A6[Sistema SAG]
        end

        subgraph "Casos de Uso Principales"
            UC1[Gestionar Certificaciones]
            UC2[Crear Certificación]
            UC3[Actualizar Certificación]
            UC4[Eliminar Certificación]
            UC5[Consultar Certificaciones]
            UC6[Consultar Detalle de Certificación]
            UC7[Consultar Certificaciones por DUS]
            UC8[Consultar Detalle por DUS]
            UC9[Gestionar Vistos Buenos]
            UC10[Crear Visto Bueno]
            UC11[Actualizar Visto Bueno]
            UC12[Eliminar Visto Bueno]
            UC13[Consultar Vistos Buenos]
            UC14[Consultar Vistos Buenos por DUS]
            UC15[Gestionar Documentación de Exportación]
            UC16[Crear Documento de Exportación]
            UC17[Actualizar Documento de Exportación]
            UC18[Eliminar Documento de Exportación]
            UC19[Consultar Documentos de Exportación]
            UC20[Validar Documentación]
            UC21[Generar Certificado Fitosanitario]
            UC22[Validar Certificado Fitosanitario]
            UC23[Gestionar Resoluciones]
            UC24[Crear Resolución]
            UC25[Actualizar Resolución]
            UC26[Consultar Resoluciones]
            UC27[Gestionar Series de Certificación]
            UC28[Crear Serie de Certificación]
            UC29[Actualizar Serie de Certificación]
            UC30[Consultar Series de Certificación]
            UC31[Gestionar Tipos de Certificación]
            UC32[Crear Tipo de Certificación]
            UC33[Actualizar Tipo de Certificación]
            UC34[Consultar Tipos de Certificación]
            UC35[Gestionar Emisiones]
            UC36[Crear Emisión]
            UC37[Actualizar Emisión]
            UC38[Consultar Emisiones]
        end

        subgraph "Entidades del Sistema"
            E1[Certificaciones]
            E2[Vistos Buenos]
            E3[Documentos de Exportación]
            E4[Resoluciones]
            E5[Series de Certificación]
            E6[Tipos de Certificación]
            E7[Emisiones]
            E8[Certificados Fitosanitarios]
            E9[Documentación Legal]
        end
    end

    %% Relaciones Actor-Caso de Uso
    A1 --> UC1
    A1 --> UC5
    A1 --> UC6
    A1 --> UC7
    A1 --> UC8
    A1 --> UC9
    A1 --> UC13
    A1 --> UC14
    A1 --> UC15
    A1 --> UC19
    A1 --> UC20
    A1 --> UC23
    A1 --> UC26
    A1 --> UC27
    A1 --> UC30
    A1 --> UC31
    A1 --> UC34
    A1 --> UC35
    A1 --> UC38

    A2 --> UC2
    A2 --> UC3
    A2 --> UC4
    A2 --> UC10
    A2 --> UC11
    A2 --> UC12
    A2 --> UC16
    A2 --> UC17
    A2 --> UC18
    A2 --> UC21
    A2 --> UC24
    A2 --> UC25
    A2 --> UC28
    A2 --> UC29
    A2 --> UC32
    A2 --> UC33
    A2 --> UC36
    A2 --> UC37

    A3 --> UC20
    A3 --> UC22
    A3 --> UC26
    A3 --> UC30
    A3 --> UC34
    A3 --> UC38

    A4 --> UC7
    A4 --> UC8
    A4 --> UC14
    A4 --> UC20
    A4 --> UC22

    A5 --> UC5
    A5 --> UC6
    A5 --> UC13
    A5 --> UC19

    A6 --> UC21
    A6 --> UC22

    %% Relaciones Caso de Uso-Entidad
    UC1 --> E1
    UC2 --> E1
    UC3 --> E1
    UC4 --> E1
    UC5 --> E1
    UC6 --> E1
    UC7 --> E1
    UC8 --> E1
    UC9 --> E2
    UC10 --> E2
    UC11 --> E2
    UC12 --> E2
    UC13 --> E2
    UC14 --> E2
    UC15 --> E3
    UC16 --> E3
    UC17 --> E3
    UC18 --> E3
    UC19 --> E3
    UC20 --> E3
    UC21 --> E8
    UC22 --> E8
    UC23 --> E4
    UC24 --> E4
    UC25 --> E4
    UC26 --> E4
    UC27 --> E5
    UC28 --> E5
    UC29 --> E5
    UC30 --> E5
    UC31 --> E6
    UC32 --> E6
    UC33 --> E6
    UC34 --> E6
    UC35 --> E7
    UC36 --> E7
    UC37 --> E7
    UC38 --> E7

    %% Relaciones de Inclusión y Extensión
    UC1 ..> UC2 : <<include>>
    UC1 ..> UC3 : <<include>>
    UC1 ..> UC4 : <<include>>
    UC9 ..> UC10 : <<include>>
    UC9 ..> UC11 : <<include>>
    UC9 ..> UC12 : <<include>>
    UC15 ..> UC16 : <<include>>
    UC15 ..> UC17 : <<include>>
    UC15 ..> UC18 : <<include>>
    UC23 ..> UC24 : <<include>>
    UC23 ..> UC25 : <<include>>
    UC27 ..> UC28 : <<include>>
    UC27 ..> UC29 : <<include>>
    UC31 ..> UC32 : <<include>>
    UC31 ..> UC33 : <<include>>
    UC35 ..> UC36 : <<include>>
    UC35 ..> UC37 : <<include>>
    UC20 ..> UC22 : <<extend>>
```

### Documentación Detallada - MÓDULO 7: CERTIFICACIONES Y DOCUMENTACIÓN

#### Descripción General
El módulo de Certificaciones y Documentación gestiona todo el proceso de certificación de productos para exportación, incluyendo vistos buenos aduaneros, certificados fitosanitarios, documentación legal y resoluciones. Este módulo es crítico para el cumplimiento de las regulaciones internacionales de comercio.

#### Casos de Uso Detallados

##### UC1: Gestionar Certificaciones
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión completa del proceso de certificación
- **Precondiciones**: Usuario autenticado, DUS válido
- **Flujo Principal**:
  1. Crear certificación
  2. Configurar tipo y serie
  3. Asignar resolución
  4. Validar documentación
  5. Generar certificado
- **Postcondiciones**: Certificación registrada y validada
- **Excepciones**: Documentación incompleta, DUS no válido

##### UC2: Crear Certificación
- **Actor Principal**: Certificador
- **Descripción**: Crear nueva certificación para exportación
- **Datos Requeridos**:
  - Tipo de certificación
  - Código de tipo
  - DUS asociado
  - Fecha de certificación
  - Serie de certificación
  - Emisión
  - Usuario creador
- **Validaciones**: DUS válido, tipo de certificación válido
- **Registro de Auditoría**: Sí

##### UC3: Actualizar Certificación
- **Actor Principal**: Certificador
- **Descripción**: Modificar información de certificación existente
- **Campos Modificables**:
  - Tipo de certificación
  - Fecha
  - Serie
  - Código de tipo
  - Emisión
- **Validaciones**: Certificación existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC4: Eliminar Certificación
- **Actor Principal**: Certificador
- **Descripción**: Desactivar certificación
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Certificación existente, no procesada
- **Registro de Auditoría**: Sí

##### UC5: Consultar Certificaciones
- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener lista de certificaciones
- **Filtros**: Por OT, DUS, tipo, fecha
- **Incluye**: Información de puerto, nave, cliente
- **Registro de Auditoría**: Sí

##### UC6: Consultar Detalle de Certificación
- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener información detallada de certificación
- **Incluye**:
  - Código e instructivo
  - Glosa y fecha de visto bueno
  - Serie y emisión
  - Aduana de despacho y DV
  - Exportador
  - Puerto de embarque y destino
  - OT
- **Registro de Auditoría**: Sí

##### UC7: Consultar Certificaciones por DUS
- **Actor Principal**: Usuario del Sistema, Sistema de Aduana
- **Descripción**: Obtener certificaciones asociadas a DUS
- **Filtros**: Por instructivo/DUS
- **Formato de Respuesta**: HTML para selects
- **Registro de Auditoría**: Sí

##### UC8: Consultar Detalle por DUS
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Obtener información detallada por DUS
- **Incluye**:
  - Aduana de despacho y DV
  - Exportador
  - Puerto de embarque y destino
- **Registro de Auditoría**: Sí

##### UC9: Gestionar Vistos Buenos
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión completa de vistos buenos aduaneros
- **Precondiciones**: DUS válido, certificación previa
- **Flujo Principal**:
  1. Crear visto bueno
  2. Asignar secuencia
  3. Configurar resolución
  4. Validar información
  5. Procesar visto bueno
- **Postcondiciones**: Visto bueno registrado y procesado
- **Excepciones**: Certificación no válida, secuencia duplicada

##### UC10: Crear Visto Bueno
- **Actor Principal**: Certificador
- **Descripción**: Crear nuevo visto bueno aduanero
- **Datos Requeridos**:
  - Secuencia
  - Código
  - Resolución
  - Glosa
  - Tipo de envío
  - Usuario creador
- **Validaciones**: Secuencia única, código válido
- **Registro de Auditoría**: Sí

##### UC11: Actualizar Visto Bueno
- **Actor Principal**: Certificador
- **Descripción**: Modificar información de visto bueno
- **Campos Modificables**:
  - Secuencia
  - Código
  - Resolución
  - Glosa
  - Tipo de envío
- **Validaciones**: Visto bueno existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC12: Eliminar Visto Bueno
- **Actor Principal**: Certificador
- **Descripción**: Desactivar visto bueno
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Visto bueno existente, no procesado
- **Registro de Auditoría**: Sí

##### UC13: Consultar Vistos Buenos
- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener lista de vistos buenos
- **Filtros**: Por estado, tipo, fecha
- **Registro de Auditoría**: Sí

##### UC14: Consultar Vistos Buenos por DUS
- **Actor Principal**: Usuario del Sistema, Sistema de Aduana
- **Descripción**: Obtener vistos buenos asociados a DUS
- **Filtros**: Por instructivo/DUS
- **Registro de Auditoría**: Sí

##### UC15: Gestionar Documentación de Exportación
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión de documentación legal de exportación
- **Precondiciones**: Certificación válida
- **Flujo Principal**:
  1. Crear documento
  2. Adjuntar archivos
  3. Validar contenido
  4. Aprobar documento
- **Postcondiciones**: Documentación registrada y aprobada
- **Excepciones**: Archivos faltantes, contenido no válido

##### UC16: Crear Documento de Exportación
- **Actor Principal**: Certificador
- **Descripción**: Crear nuevo documento de exportación
- **Datos Requeridos**:
  - Tipo de documento
  - DUS asociado
  - Contenido
  - Archivos adjuntos
  - Usuario creador
- **Validaciones**: DUS válido, archivos completos
- **Registro de Auditoría**: Sí

##### UC17: Actualizar Documento de Exportación
- **Actor Principal**: Certificador
- **Descripción**: Modificar documento de exportación
- **Campos Modificables**: Contenido, archivos adjuntos
- **Validaciones**: Documento existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC18: Eliminar Documento de Exportación
- **Actor Principal**: Certificador
- **Descripción**: Desactivar documento de exportación
- **Tipo de Eliminación**: Lógica (estado = 0)
- **Validaciones**: Documento existente, no procesado
- **Registro de Auditoría**: Sí

##### UC19: Consultar Documentos de Exportación
- **Actor Principal**: Usuario del Sistema, Cliente
- **Descripción**: Obtener lista de documentos de exportación
- **Filtros**: Por DUS, tipo, estado
- **Registro de Auditoría**: Sí

##### UC20: Validar Documentación
- **Actor Principal**: Usuario del Sistema, Inspector de Aduana, Sistema de Aduana
- **Descripción**: Validar documentación de exportación
- **Validaciones**:
  - Documentos completos
  - Información consistente
  - Cumplimiento de regulaciones
- **Registro de Auditoría**: Sí

##### UC21: Generar Certificado Fitosanitario
- **Actor Principal**: Certificador, Sistema SAG
- **Descripción**: Generar certificado fitosanitario para productos agrícolas
- **Datos Requeridos**:
  - Producto
  - País de destino
  - Requisitos fitosanitarios
  - Inspección previa
- **Validaciones**: Producto elegible, requisitos cumplidos
- **Registro de Auditoría**: Sí

##### UC22: Validar Certificado Fitosanitario
- **Actor Principal**: Inspector de Aduana, Sistema SAG
- **Descripción**: Validar certificado fitosanitario
- **Validaciones**:
  - Información correcta
  - Inspección realizada
  - Cumplimiento de requisitos
- **Registro de Auditoría**: Sí

##### UC23: Gestionar Resoluciones
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión de resoluciones aduaneras
- **Precondiciones**: Usuario con permisos administrativos
- **Flujo Principal**:
  1. Crear resolución
  2. Configurar parámetros
  3. Aprobar resolución
  4. Publicar resolución
- **Postcondiciones**: Resolución activa y publicada
- **Excepciones**: Parámetros inválidos, aprobación pendiente

##### UC24: Crear Resolución
- **Actor Principal**: Certificador
- **Descripción**: Crear nueva resolución aduanera
- **Datos Requeridos**:
  - Número de resolución
  - Descripción
  - Parámetros
  - Usuario creador
- **Validaciones**: Número único, parámetros válidos
- **Registro de Auditoría**: Sí

##### UC25: Actualizar Resolución
- **Actor Principal**: Certificador
- **Descripción**: Modificar resolución existente
- **Campos Modificables**: Descripción, parámetros
- **Validaciones**: Resolución existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC26: Consultar Resoluciones
- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Obtener lista de resoluciones
- **Filtros**: Por estado, fecha, tipo
- **Registro de Auditoría**: Sí

##### UC27: Gestionar Series de Certificación
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión de series para certificaciones
- **Precondiciones**: Usuario con permisos administrativos
- **Flujo Principal**:
  1. Crear serie
  2. Configurar secuencia
  3. Asignar tipo
  4. Activar serie
- **Postcondiciones**: Serie activa y configurada
- **Excepciones**: Serie duplicada, configuración inválida

##### UC28: Crear Serie de Certificación
- **Actor Principal**: Certificador
- **Descripción**: Crear nueva serie de certificación
- **Datos Requeridos**:
  - Código de serie
  - Descripción
  - Tipo asociado
  - Usuario creador
- **Validaciones**: Código único, tipo válido
- **Registro de Auditoría**: Sí

##### UC29: Actualizar Serie de Certificación
- **Actor Principal**: Certificador
- **Descripción**: Modificar serie de certificación
- **Campos Modificables**: Descripción, tipo asociado
- **Validaciones**: Serie existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC30: Consultar Series de Certificación
- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Obtener lista de series de certificación
- **Filtros**: Por tipo, estado
- **Registro de Auditoría**: Sí

##### UC31: Gestionar Tipos de Certificación
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión de tipos de certificación
- **Precondiciones**: Usuario con permisos administrativos
- **Flujo Principal**:
  1. Crear tipo
  2. Configurar parámetros
  3. Asignar resoluciones
  4. Activar tipo
- **Postcondiciones**: Tipo activo y configurado
- **Excepciones**: Tipo duplicado, parámetros inválidos

##### UC32: Crear Tipo de Certificación
- **Actor Principal**: Certificador
- **Descripción**: Crear nuevo tipo de certificación
- **Datos Requeridos**:
  - Código de tipo
  - Descripción
  - Parámetros
  - Usuario creador
- **Validaciones**: Código único, parámetros válidos
- **Registro de Auditoría**: Sí

##### UC33: Actualizar Tipo de Certificación
- **Actor Principal**: Certificador
- **Descripción**: Modificar tipo de certificación
- **Campos Modificables**: Descripción, parámetros
- **Validaciones**: Tipo existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC34: Consultar Tipos de Certificación
- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Obtener lista de tipos de certificación
- **Filtros**: Por estado, categoría
- **Registro de Auditoría**: Sí

##### UC35: Gestionar Emisiones
- **Actor Principal**: Usuario del Sistema
- **Descripción**: Gestión de emisiones de certificaciones
- **Precondiciones**: Certificación válida
- **Flujo Principal**:
  1. Crear emisión
  2. Configurar parámetros
  3. Validar emisión
  4. Procesar emisión
- **Postcondiciones**: Emisión procesada y registrada
- **Excepciones**: Certificación no válida, parámetros inválidos

##### UC36: Crear Emisión
- **Actor Principal**: Certificador
- **Descripción**: Crear nueva emisión de certificación
- **Datos Requeridos**:
  - Certificación asociada
  - Tipo de emisión
  - Parámetros
  - Usuario creador
- **Validaciones**: Certificación válida, parámetros correctos
- **Registro de Auditoría**: Sí

##### UC37: Actualizar Emisión
- **Actor Principal**: Certificador
- **Descripción**: Modificar emisión existente
- **Campos Modificables**: Parámetros, estado
- **Validaciones**: Emisión existente, permisos de modificación
- **Registro de Auditoría**: Sí

##### UC38: Consultar Emisiones
- **Actor Principal**: Usuario del Sistema, Inspector de Aduana
- **Descripción**: Obtener lista de emisiones
- **Filtros**: Por certificación, tipo, estado
- **Registro de Auditoría**: Sí

#### Entidades del Sistema

##### E1: Certificaciones
- **Atributos Principales**:
  - ID, tipo, código de tipo
  - DUS asociado, fecha
  - Serie, emisión
  - Usuario, estado, fechas

##### E2: Vistos Buenos
- **Atributos Principales**:
  - ID, secuencia, código
  - Resolución, glosa
  - Tipo de envío
  - Usuario, estado, fechas

##### E3: Documentos de Exportación
- **Atributos Principales**:
  - ID, tipo de documento
  - DUS asociado, contenido
  - Archivos adjuntos
  - Usuario, estado, fechas

##### E4: Resoluciones
- **Atributos Principales**:
  - ID, número de resolución
  - Descripción, parámetros
  - Usuario, estado, fechas

##### E5: Series de Certificación
- **Atributos Principales**:
  - ID, código de serie
  - Descripción, tipo asociado
  - Usuario, estado, fechas

##### E6: Tipos de Certificación
- **Atributos Principales**:
  - ID, código de tipo
  - Descripción, parámetros
  - Usuario, estado, fechas

##### E7: Emisiones
- **Atributos Principales**:
  - ID, certificación asociada
  - Tipo de emisión, parámetros
  - Usuario, estado, fechas

##### E8: Certificados Fitosanitarios
- **Atributos Principales**:
  - ID, producto, país destino
  - Requisitos fitosanitarios
  - Inspección, estado
  - Usuario, fechas

##### E9: Documentación Legal
- **Atributos Principales**:
  - ID, tipo de documento
  - Contenido, archivos
  - Estado de aprobación
  - Usuario, fechas

#### Reglas de Negocio

1. **Secuencia de Vistos Buenos**: Debe ser única por instructivo
2. **Certificaciones por DUS**: Múltiples certificaciones pueden asociarse a un DUS
3. **Series de Certificación**: Códigos únicos por tipo
4. **Resoluciones**: Números únicos, estado activo/inactivo
5. **Tipos de Certificación**: Códigos únicos, parámetros obligatorios
6. **Emisiones**: Una por certificación, estado progresivo
7. **Certificados Fitosanitarios**: Requieren inspección previa
8. **Validación de Documentación**: Obligatoria antes de procesamiento
9. **Auditoría**: Todas las operaciones de certificación registradas

#### Integración con Otros Módulos

- **Módulo DUS**: Base para certificaciones
- **Módulo Clientes**: Información de exportadores
- **Módulo Órdenes de Trabajo**: Contexto de certificación
- **Módulo Log**: Registro de auditoría de operaciones
- **Sistema de Aduana**: Validación de vistos buenos
- **Sistema SAG**: Certificados fitosanitarios

#### Consideraciones Técnicas

- **Base de Datos**: Múltiples tablas relacionadas
- **Validaciones**: A nivel de aplicación y base de datos
- **Seguridad**: Control de acceso por roles y usuarios
- **Performance**: Índices en campos de búsqueda frecuente
- **Backup**: Incluido en respaldo general del sistema
- **Integración**: Con sistemas externos de aduana y SAG
- **Documentación**: Generación automática de certificados

---

**Progreso**: 7 módulos completados (38 casos de uso documentados)
**Próximo módulo**: MÓDULO 8: DATOS MAESTROS Y CONFIGURACIÓN 

## MÓDULO 8: DATOS MAESTROS Y CONFIGURACIÓN

### Diagrama UML - Casos de Uso

```mermaid
graph TB
    subgraph "MÓDULO 8: DATOS MAESTROS Y CONFIGURACIÓN"
        subgraph "Actores"
            A1[Usuario del Sistema]
            A2[Administrador]
        end

        subgraph "Casos de Uso Principales"
            UC1[Gestionar Países]
            UC2[Gestionar Regiones]
            UC3[Gestionar Provincias]
            UC4[Gestionar Comunas]
            UC5[Gestionar Puertos]
            UC6[Gestionar Naves]
            UC7[Gestionar Tipos de Nave]
            UC8[Gestionar Especies]
            UC9[Gestionar Variedades]
            UC10[Gestionar Bancos]
            UC11[Gestionar Monedas]
            UC12[Gestionar Formas de Pago]
            UC13[Gestionar Tipos de Carga]
            UC14[Gestionar Tipos de Operación]
            UC15[Gestionar Configuración General]
            UC16[Consultar Catálogos]
            UC17[Relacionar Entidades]
        end

        subgraph "Entidades del Sistema"
            E1[Países]
            E2[Regiones]
            E3[Provincias]
            E4[Comunas]
            E5[Puertos]
            E6[Naves]
            E7[Tipos de Nave]
            E8[Especies]
            E9[Variedades]
            E10[Bancos]
            E11[Monedas]
            E12[Formas de Pago]
            E13[Tipos de Carga]
            E14[Tipos de Operación]
            E15[Configuración General]
        end
    end

    %% Relaciones Actor-Caso de Uso
    A1 --> UC16
    A1 --> UC17
    A2 --> UC1
    A2 --> UC2
    A2 --> UC3
    A2 --> UC4
    A2 --> UC5
    A2 --> UC6
    A2 --> UC7
    A2 --> UC8
    A2 --> UC9
    A2 --> UC10
    A2 --> UC11
    A2 --> UC12
    A2 --> UC13
    A2 --> UC14
    A2 --> UC15
    A2 --> UC16
    A2 --> UC17

    %% Relaciones Caso de Uso-Entidad
    UC1 --> E1
    UC2 --> E2
    UC3 --> E3
    UC4 --> E4
    UC5 --> E5
    UC6 --> E6
    UC7 --> E7
    UC8 --> E8
    UC9 --> E9
    UC10 --> E10
    UC11 --> E11
    UC12 --> E12
    UC13 --> E13
    UC14 --> E14
    UC15 --> E15
    UC16 --> E1
    UC16 --> E2
    UC16 --> E3
    UC16 --> E4
    UC16 --> E5
    UC16 --> E6
    UC16 --> E7
    UC16 --> E8
    UC16 --> E9
    UC16 --> E10
    UC16 --> E11
    UC16 --> E12
    UC16 --> E13
    UC16 --> E14
    UC16 --> E15
    UC17 --> E2
    UC17 --> E3
    UC17 --> E4
    UC17 --> E8
    UC17 --> E9

    %% Relaciones de Inclusión
    UC16 ..> UC1 : <<include>>
    UC16 ..> UC2 : <<include>>
    UC16 ..> UC3 : <<include>>
    UC16 ..> UC4 : <<include>>
    UC16 ..> UC5 : <<include>>
    UC16 ..> UC6 : <<include>>
    UC16 ..> UC7 : <<include>>
    UC16 ..> UC8 : <<include>>
    UC16 ..> UC9 : <<include>>
    UC16 ..> UC10 : <<include>>
    UC16 ..> UC11 : <<include>>
    UC16 ..> UC12 : <<include>>
    UC16 ..> UC13 : <<include>>
    UC16 ..> UC14 : <<include>>
    UC16 ..> UC15 : <<include>>
```

### Documentación Detallada - MÓDULO 8: DATOS MAESTROS Y CONFIGURACIÓN

#### Descripción General
El módulo de Datos Maestros y Configuración centraliza la administración de todos los catálogos y parámetros base del sistema. Permite mantener actualizada la información fundamental para la operación de los procesos de negocio y la integración con sistemas externos.

#### Casos de Uso Detallados

##### UC1: Gestionar Países
- **Actor Principal**: Administrador
- **Descripción**: ABM (Alta, Baja, Modificación) de países
- **Datos Requeridos**: Código, nombre, estado
- **Validaciones**: Código único, nombre válido
- **Registro de Auditoría**: Sí

##### UC2: Gestionar Regiones
- **Actor Principal**: Administrador
- **Descripción**: ABM de regiones, asociadas a países
- **Datos Requeridos**: Código, nombre, país
- **Validaciones**: Código único, país existente
- **Registro de Auditoría**: Sí

##### UC3: Gestionar Provincias
- **Actor Principal**: Administrador
- **Descripción**: ABM de provincias, asociadas a regiones
- **Datos Requeridos**: Código, nombre, región
- **Validaciones**: Código único, región existente
- **Registro de Auditoría**: Sí

##### UC4: Gestionar Comunas
- **Actor Principal**: Administrador
- **Descripción**: ABM de comunas, asociadas a provincias
- **Datos Requeridos**: Código, nombre, provincia
- **Validaciones**: Código único, provincia existente
- **Registro de Auditoría**: Sí

##### UC5: Gestionar Puertos
- **Actor Principal**: Administrador
- **Descripción**: ABM de puertos, asociados a regiones/países
- **Datos Requeridos**: Código, nombre, región, país
- **Validaciones**: Código único, región/país existente
- **Registro de Auditoría**: Sí

##### UC6: Gestionar Naves
- **Actor Principal**: Administrador
- **Descripción**: ABM de naves
- **Datos Requeridos**: Código, nombre, tipo de nave
- **Validaciones**: Código único, tipo de nave existente
- **Registro de Auditoría**: Sí

##### UC7: Gestionar Tipos de Nave
- **Actor Principal**: Administrador
- **Descripción**: ABM de tipos de nave
- **Datos Requeridos**: Código, descripción
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC8: Gestionar Especies
- **Actor Principal**: Administrador
- **Descripción**: ABM de especies
- **Datos Requeridos**: Código, nombre científico, nombre común
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC9: Gestionar Variedades
- **Actor Principal**: Administrador
- **Descripción**: ABM de variedades, asociadas a especies
- **Datos Requeridos**: Código, nombre, especie
- **Validaciones**: Código único, especie existente
- **Registro de Auditoría**: Sí

##### UC10: Gestionar Bancos
- **Actor Principal**: Administrador
- **Descripción**: ABM de bancos
- **Datos Requeridos**: Código, nombre
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC11: Gestionar Monedas
- **Actor Principal**: Administrador
- **Descripción**: ABM de monedas
- **Datos Requeridos**: Código, nombre, símbolo
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC12: Gestionar Formas de Pago
- **Actor Principal**: Administrador
- **Descripción**: ABM de formas de pago
- **Datos Requeridos**: Código, descripción
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC13: Gestionar Tipos de Carga
- **Actor Principal**: Administrador
- **Descripción**: ABM de tipos de carga
- **Datos Requeridos**: Código, descripción
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC14: Gestionar Tipos de Operación
- **Actor Principal**: Administrador
- **Descripción**: ABM de tipos de operación
- **Datos Requeridos**: Código, descripción
- **Validaciones**: Código único
- **Registro de Auditoría**: Sí

##### UC15: Gestionar Configuración General
- **Actor Principal**: Administrador
- **Descripción**: Configuración de parámetros globales del sistema
- **Datos Requeridos**: Parámetro, valor, descripción
- **Validaciones**: Parámetro único
- **Registro de Auditoría**: Sí

##### UC16: Consultar Catálogos
- **Actor Principal**: Usuario del Sistema, Administrador
- **Descripción**: Consultar información de cualquier catálogo maestro
- **Filtros**: Por entidad, estado, relación
- **Registro de Auditoría**: Sí

##### UC17: Relacionar Entidades
- **Actor Principal**: Usuario del Sistema, Administrador
- **Descripción**: Relacionar entidades jerárquicas (ej: comunas-provincias, especies-variedades)
- **Validaciones**: Existencia de ambas entidades
- **Registro de Auditoría**: Sí

#### Entidades del Sistema

- **Países**: Código, nombre, estado
- **Regiones**: Código, nombre, país
- **Provincias**: Código, nombre, región
- **Comunas**: Código, nombre, provincia
- **Puertos**: Código, nombre, región, país
- **Naves**: Código, nombre, tipo
- **Tipos de Nave**: Código, descripción
- **Especies**: Código, nombre científico, nombre común
- **Variedades**: Código, nombre, especie
- **Bancos**: Código, nombre
- **Monedas**: Código, nombre, símbolo
- **Formas de Pago**: Código, descripción
- **Tipos de Carga**: Código, descripción
- **Tipos de Operación**: Código, descripción
- **Configuración General**: Parámetro, valor, descripción

#### Reglas de Negocio

1. **Códigos únicos** para cada entidad
2. **Relaciones jerárquicas**: país → región → provincia → comuna
3. **Relaciones de catálogo**: especie → variedad
4. **Configuración global** afecta a todos los módulos
5. **Auditoría** de todas las operaciones

#### Integración con Otros Módulos

- **Módulo Clientes**: Uso de comunas, bancos, países
- **Módulo DUS y Embarque**: Uso de puertos, naves, especies, variedades
- **Módulo Facturación**: Uso de monedas, bancos, formas de pago
- **Módulo Certificaciones**: Uso de especies, variedades, países

#### Consideraciones Técnicas

- **Base de Datos**: Tablas para cada entidad
- **Validaciones**: A nivel de aplicación y base de datos
- **Seguridad**: Control de acceso por roles y usuarios
- **Performance**: Índices en campos de búsqueda frecuente
- **Backup**: Incluido en respaldo general del sistema
- **Configuración**: Parámetros globales editables

---

**Progreso**: 8 módulos completados (34 casos de uso documentados en este módulo)
**Documentación de análisis UML de casos de uso finalizada.**
