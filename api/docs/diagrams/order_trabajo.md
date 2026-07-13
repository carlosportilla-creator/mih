# Diseño UML Minimalista - Base de Datos Orden de Trabajo (OT) y DUS

Debido a la gran cantidad de tablas satélites y para mantener la legibilidad vertical del documento, el modelo de datos se ha dividido en dos esquemas principales: **Órdenes de Trabajo** e **Instructivos DUS**.

---

## 1. Modelo de Datos: Órdenes de Trabajo (OT)

Este diagrama ilustra la cabecera de la operación, mostrando cómo la OT se apoya en sus catálogos maestros y tablas transaccionales de puertos y compañías.

```mermaid
erDiagram
    %% Relaciones Principales de la OT
    ot ||--o{ ot_puertoembarque : "tiene_embarque"
    ot ||--o{ ot_puertodestino : "tiene_destino"
    ot ||--o{ ot_compania : "asocia_compania"
    ot ||--o{ dus : "agrupa_instructivos"
    
    %% Relaciones con Catálogos Maestros (OT)
    ot_puertoembarque }o--|| puertos : "referencia_origen"
    ot_puertodestino }o--|| puertos : "referencia_destino"
    ot_compania }o--|| companias_transportadoras : "es_transportadora"
    ot }o--|| viatransporte : "tipo_de_viaje"
    ot }o--|| naves : "zarpa_en"

    %% Entidad OT
    ot {
        int id PK
        int tipo "1=Exportación (Ex-Imp/Exp)"
        int operador
        int tipoviaje FK "Relación con viatransporte"
        int nave FK "Relación con tabla naves"
        int puertoembarque FK "Relación con ot_puertoembarque"
        int puertodestino FK "Relación con ot_puertodestino"
        int compania FK "Relación con ot_compania"
        text obs
        timestamp fecha
        timestamp fechamodificacion
        int usuario FK "Usuario CRUD (Relación implícita)"
        int estado
    }
    
    %% Entidad Principal DUS (Punto de conexión)
    dus {
        int id PK
        int interno
        int ot FK "Relación con tabla ot"
        text dus "Número DUS"
        int usuario FK "Usuario CRUD (Relación implícita)"
        timestamp fecha
        timestamp fechamodificacion
        int estado
    }

    %% Tablas Transaccionales de OT
    ot_puertoembarque {
        int id PK
        int ot FK "Relación con tabla ot"
        int puerto FK "Solo Puertos de Chile"
        int manifiesto
        timestamp fecha
        int estado
    }
    ot_puertodestino {
        int id PK
        int ot FK "Relación con tabla ot"
        int puerto FK "Puertos Internacionales (No Chilenos)"
        timestamp fecha
        int estado
    }
    ot_compania {
        int id PK
        int ot FK "Relación con tabla ot"
        int compania FK "Relación Compañías Transportadoras"
        timestamp fecha
        int estado
    }
```

---

## 2. Modelo de Datos: Instructivo Aduanero (DUS)

Este diagrama detalla toda la orquestación interna de un DUS (Declaración Única de Salida), donde el campo `instructivo` actúa como llave foránea universal hacia la cabecera `dus`.

```mermaid
erDiagram
    %% Relaciones del Instructivo (DUS)
    dus ||--|| dus_encabezado : "detalla_encabezado"
    dus ||--|| dus_antecedentes_financieros : "registra_finanzas"
    dus ||--|| dus_destino_y_transporte : "detalla_transporte"
    dus ||--|| dus_exportador : "detalla_exportador"
    dus ||--|| dus_consignatario : "detalla_consignatario"
    dus ||--|| dus_totales : "resume_totales"
    
    dus ||--o{ dus_bultos : "contiene_bultos"
    dus ||--o{ dus_contenedores : "contiene_contenedores"
    dus ||--o{ dus_documentos_de_transporte : "contiene_ddt"
    dus ||--o{ dus_vistosbuenos : "tiene_vistos_buenos"
    dus ||--o{ dus_items : "contiene_items"

    %% Relaciones de Items (DUS)
    dus_items ||--o{ dus_item_listadeatributoproducto : "tiene_atributos"
    dus_items ||--o{ dus_item_Observaciones : "tiene_observaciones"

    %% Entidad Principal DUS
    dus {
        int id PK
        int interno
        int ot FK "Relación con tabla ot"
        text dus "Número DUS"
        int usuario FK "Usuario CRUD (Relación implícita)"
        timestamp fecha
        timestamp fechamodificacion
        int estado
    }
    
    %% Satélites de DUS (1 a 1)
    dus_encabezado {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int dus "Obsoleto (Sin valor)"
        string tipoenvio
        string codigodespachador
        string codigooficinaaduana
        int codigotipooperacion
        int numeroparcial
        int totalparcial
        int porcentaje
        int numerointernodedespacho
        string indicadocumentoparcialdus
        text aduanadespacho
        string aduanadv
        text aduanaenc
        text aduanafecha
        int estado
    }
    dus_antecedentes_financieros {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int dus "Obsoleto (Sin valor)"
        string codigomoneda51
        int modalidadventa
        int clausulaventatransaccion51
        string codigoformapago
        int valorclausulaventa
        int comisionesenelexterior
        text valortotalfob
        text OtrosGastosDeducibles
        string ValorLiquidoRetorno
        int ValorFlete
        string valorseguro
        text MontoTotalCif
        int otros
        text fechapago
        int estado
    }
    dus_destino_y_transporte {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int dus "Obsoleto (Sin valor)"
        int codigopuertoembarque51
        text glosapuertoembarque51
        int regionorigen
        string tipocarga
        int viatransporte
        int codigopuertodedesembarque51
        text glosapuertodesembarque51
        int codigopaisdestino51
        text glosapaisdestino51
        int codigopaisadquisicion51
        string nombrecompaniatransportadora
        int codigopaiscompaniatransportadora51
        string rutcompaniatransportadora
        string emisordocumentotransporte
        string rutemisordocumentotransporte
        int estado
    }
    dus_exportador {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int dus "Obsoleto (Sin valor)"
        text referencia
        int codigotipodocumentoidentificacion
        string rutexportador
        text nombreexportador
        text apellidoexportador
        int porcentajeexportador
        text direccionexportador
        text comunaexportador
        text emailexportador
        string booking
        string nombre
        int idagente
        string codagente
        text nombreagente
        int estado
    }
    dus_consignatario {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int dus "Obsoleto (Sin valor)"
        text nombreconsignatario
        int estado
    }
    dus_totales {
        int id PK
        int dus "Obsoleto (Sin valor)"
        int instructivo FK "Relación con tabla dus"
        int totalitems
        int totalbultos
        decimal pesototaldeclaracion
        int flete
        int valorfobtotal
        decimal segurototal
        int valorciftotal
        text obsgenerales
        int estado
    }

    %% Satélites de DUS (1 a N)
    dus_bultos {
        int id PK
        int dus "Obsoleto (Sin valor)"
        int instructivo FK "Relación con tabla dus"
        int secuencialbulto
        int codigobulto51
        int cantidadbultos
        text subcontinente
        text nombre
        int estado
    }
    dus_contenedores {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int secuencia
        text sigla
        int estado
    }
    dus_documentos_de_transporte {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int dus "Obsoleto (Sin valor)"
        int secuencia
        string nombrenave
        string rutanumerodenave
        text numerodocumento
        timestamp fecha
        int estado
    }
    dus_vistosbuenos {
        int id PK
        int dus "Obsoleto (Sin valor)"
        int instructivo FK "Relación con tabla dus"
        int secuencia
        int codigo
        string resolucion
        string glosa
        int serie
        date fechavb
        int estado
    }

    %% Satélites de Items
    dus_items {
        int id PK
        int dus "Obsoleto (Sin valor)"
        int instructivo FK "Relación con tabla dus"
        int secuencialitem
        text codigoarancel
        text nombreespecie
        text nombrevariedad
        text codigoaranceludm
        int cantidaddemercancias
        int clausula
        text fobunitario
        text fobus
        text fobcaja
        double pesonetoitem
        double pesobrutoitem
        text kiloneto
        text kilobruto
        text descriptor
        int estado
    }
    dus_item_listadeatributoproducto {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int item FK "Relación con dus_items"
        int secuenciaatributo
        text nombreatributo
        text valoratributo
        int estado
    }
    dus_item_Observaciones {
        int id PK
        int instructivo FK "Relación con tabla dus"
        int item FK "Relación con dus_items"
        text variedad
        int codigoobservacion
        text valorobservacion
        text glosaobservacion
        int usuario FK
        int estado
    }
```
