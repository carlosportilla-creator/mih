# [Nueva Definición Servicios Web Tramitación y Respuesta DUS](https://www.aduana.cl/aduana/site/docs/20070227/20070227173330/definicion_webservices_envio_y_respuesta_dusnew_v1_7.pdf)

**Diciembre 2020 | Versión 1.6**  

## Tabla de contenido

- [Nueva Definición Servicios Web Tramitación y Respuesta DUS](#nueva-definición-servicios-web-tramitación-y-respuesta-dus)
  - [Tabla de contenido](#tabla-de-contenido)
  - [Seguridad de Veracidad](#seguridad-de-veracidad)
    - [Control de Versiones](#control-de-versiones)
  - [1. Contexto](#1-contexto)
  - [2. Objetivo y Alcance](#2-objetivo-y-alcance)
  - [3. WebServices Envío DUS (Entrada)](#3-webservices-envío-dus-entrada)
    - [XML Entrada (Mensaje: DocumentoAduaneroDUS)](#xml-entrada-mensaje-documentoaduanerodus)
      - [Importante](#importante)
  - [3.1 WebServices Tramitación DUS (Salida)](#31-webservices-tramitación-dus-salida)
  - [4. WebService Respuesta DUS (Entrada)](#4-webservice-respuesta-dus-entrada)
    - [XML Entrada (Mensaje : ConsultaDus)](#xml-entrada-mensaje--consultadus)
  - [4.1 WebService Respuesta DUS (Salida)](#41-webservice-respuesta-dus-salida)
    - [XML Salida (Mensaje: RespuestaDus)](#xml-salida-mensaje-respuestadus)
  - [Anexo 1. Definición XSD y Casilla de Consultas Técnicas](#anexo-1-definición-xsd-y-casilla-de-consultas-técnicas)
  - [Anexo 2. Requisitos para la nueva Tramitación y Respuesta DUS](#anexo-2-requisitos-para-la-nueva-tramitación-y-respuesta-dus)
    - [En la tramitación vía Servicio Web](#en-la-tramitación-vía-servicio-web)
    - [Recepción: Servicio Web Recibe DUS](#recepción-servicio-web-recibe-dus)
    - [Respuesta: Servicio Web Respuesta DUS](#respuesta-servicio-web-respuesta-dus)

## Seguridad de Veracidad  

**Subdirección de Informática**  
**Departamento Operaciones TI**  

### Control de Versiones  

| Versión | Cambios                                                                                                                                        | Fecha      |
| ------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------- |
| 1.0     | Generación documento                                                                                                                           | 26.04.2018 |
| 1.0     | Se modifican largos de los siguientes campos: • numeroident number(10) • sigla String(12) • numeroDocTransp String(35)                         | 26.04.2018 |
| 1.1     | Se actualiza casilla de consultas técnicas                                                                                                     | 17.05.2018 |
| 1.2     | Se modifica título de 5 Anexo por Anexo 1, sin modificación del contenido de anexo. Se agrega Anexo 2                                          | -          |
| 1.3     | Se elimina de los mensajes el TAG IdTransaction                                                                                                | 30.07.2018 |
| 1.3     | Se agrega al mensaje de salida RecibeDus el código de error 2: Este despacho ya fue enviado y está siendo procesado por el sistema             | 30.07.2018 |
| 1.3     | Se agrega al mensaje de entrada ConsultaDus el campo NumAclaracion                                                                             | 30.07.2018 |
| 1.4     | Se agrega al mensaje Tramitación DUS (Salida) el TAG Glosa                                                                                     | 27.08.2018 |
| 1.4     | Se agrega el mensaje Respuesta DUS (Salida) el TAG numericincipiado                                                                            | 27.08.2018 |
| 1.4     | Se modifica link de descarga de especificación XSD para versión 1.4                                                                            | 27.08.2018 |
| 1.5     | Se modifica ejemplo de xml entrada DocumentoAduaneroDUS donde Dice ATRIBUTO-01 Debe Decir ATRIBUTO 01, Dice ATRIBUTO-02 Debe Decir ATRIBUTO 02 | 11.01.2019 |
| 1.6     | Se actualiza información requerida para conexión a ambiente QA. Se modifica URL Endpoint QA.                                                   | 18.12.2020 |

## 1. Contexto

El Servicio Nacional de Aduanas, por medio de la Subdirección de Informática, disponibiliza
la plataforma tecnológica y los sistemas de información Core de negocio requeridos para
las materias del comercio exterior con el objeto de contribuir a la toma de decisiones y
seguir fomentando el crecimiento económico y aumento de competitividad del país. En
este contexto, entre sus principales servicios soporta las aplicaciones que permiten la
operación de tramitaciones electrónicas tales como destinaciones aduaneras (DIN/DUS),
manifiestos de carga, entre otros, así como aquellos sistemas de apoyo a la fiscalización y
gestión propia de la Institución.

Actualmente el Servicio Nacional de Aduanas se ve en la necesidad de abordar el riesgo de
pérdida de continuidad operacional de las Declaraciones de Salida, debido a que su número
de identificación está llegando al límite de su capacidad. En este sentido se prioriza el
desarrollo de un proyecto de actualización tecnológica que permita subsanar dicha
restricción y que mejore el modo de realizar la operación flexibilizándola mediante el uso
del formato XML.

## 2. Objetivo y Alcance

El presente documento tiene por objetivo disponer de la estructura del mensaje que
permitirá reemplazar la actual forma de tramitar Declaraciones de Salida, ambas realizadas
mediante archivo plano, por el uso de mensajes en formato XML. Este cambio impacta las
siguientes alternativas de uso:

- Subida de archivos a través de la aplicación DespachadoresWeb
- Envío de archivos a través de VAN (Editrade)

Ambas alternativas dejarán de estar operativas cuando la capacidad del número de
identificación llegue a su límite.

Aduanas dispondrá de la plataforma para iniciar la etapa de pruebas para la recepción
mediante XML a partir de agosto de este año, luego de lo cual se realizará la marcha blanca
y futura puesta en producción con fecha aproximada de octubre/noviembre de este año.

En las siguientes secciones se presentan las definiciones para cada servicio web dispuesto,
indicando el respectivo mensaje en formato XML, tanto de entrada como de salida, y sus
especificaciones técnicas.

## 3. WebServices Envío DUS (Entrada)

Este servicio permitirá al despachador enviar los mensajes correspondientes a la
tramitación de DUS Primer Mensaje (AT), DUS Segundo Mensaje (LEG), aclaraciones DUS
(AT), se incluye todos los tipos de operación que se tramitan hoy en día.

La siguiente tabla muestra los roles asociados al servicio.

| Actividad              | Responsable                                                        |
| ---------------------- | ------------------------------------------------------------------ |
| Invocador              | Despachador                                                        |
| Responsable desarrollo | Aduana                                                             |
| EndPoint (QA)          | <http://testsoa.aduana.cl/MensajeriaServicios/http/RecibeDus?wsdl> |
| EndPoint (Producción)  | <http://servicios.aduana.cl/MensajeriaServicios/http/RecibeDus>    |

La estructura del mensaje de entrada es la siguiente:

### XML Entrada (Mensaje: DocumentoAduaneroDUS)

<details markdown="1">
<summary>Click to expand</summary>

```xml
<DocumentoAduaneroDUS>
  <Encabezado>
    <TipoEnvio>String(3)</TipoEnvio>
    <CodigoDespachador>String(3)</CodigoDespachador>
    <CodigoOficinaAduana>Number(2)</CodigoOficinaAduana>
    <CodigoTipoOperacion>Number(3)</CodigoTipoOperacion>
    <NumeroInternoDeDespacho>Number(7)</NumeroInternoDeDespacho>
    <CodigoAceptacion>Number(10)</CodigoAceptacion>
    <DvCodigoAceptacion>String(1)</DvCodigoAceptacion>
    <FechaAceptacion>Date</FechaAceptacion>
    <NumeroAclaracion>Number(4)</NumeroAclaracion>
    <CodigoEncriptadoDus>String(16)</CodigoEncriptadoDus>
    <IndicaDocumentoParcialDus>String(2)</IndicaDocumentoParcialDus>
    <CorrelativoParcialidadDus>Number(2)</CorrelativoParcialidadDus>
    <TotalDocumentosParcialesDus>Number(2)</TotalDocumentosParcialesDus>
    <ObservacionesGenerales>String(200)</ObservacionesGenerales>
  </Encabezado>

  <Totales>
    <TotalItems>Number(3)</TotalItems>
    <TotalBultos>Number(6)</TotalBultos>
    <PesoTotalDeclaracion>Number(12,2)</PesoTotalDeclaracion>
    <CantSecuenciasHA>Number(3)</CantSecuenciasHA>
  </Totales>

  <Exportador>
    <CodigoTipoDocumentoIdentificacion>String(1)</CodigoTipoDocumentoIdentificacion>
    <RutExportador>String(11)</RutExportador>
    <NombreExportador>String(30)</NombreExportador>
    <ApellidoExportador>String(70)</ApellidoExportador>
    <PorcentajeExportador>Number(4,1)</PorcentajeExportador>
    <DireccionExportador>String(100)</DireccionExportador>
    <ComunaExportador>Number(5)</ComunaExportador>
    <EmailExportador>String(30)</EmailExportador>
  </Exportador>

  <ExportadorSecundario>
    <TipoRutExportador>String(1)</TipoRutExportador>
    <RutExportadorSecundario>String(11)</RutExportadorSecundario>
    <NombreExportadorSecundario>String(30)</NombreExportadorSecundario>
    <ApellidoExportadorSecundario>String(70)</ApellidoExportadorSecundario>
    <PorcentajeExportadorSecundario>Number(4,1)</PorcentajeExportadorSecundario>
    <DireccionExportadorSecundario>String(100)</DireccionExportadorSecundario>
    <ComunaExportadorSecundario>Number(5)</ComunaExportadorSecundario>
    <EmailExportadorSecundario>String(30)</EmailExportadorSecundario>
  </ExportadorSecundario>

  <Consignatario>
    <NombreConsignatario>String(70)</NombreConsignatario>
  </Consignatario>

  <DestinoyTransporte>
    <CodigoPuertoEmbarque51></CodigoPuertoEmbarque51>
    <GlosaPuertoEmbarque51></GlosaPuertoEmbarque51>
    <RegionOrigen></RegionOrigen>
    <TipoCarga></TipoCarga>
    <ViaTransporte></ViaTransporte>
    <CodigoPuertoDeDesembarque51></CodigoPuertoDeDesembarque51>
    <GlosaPuertoDesembarque51></GlosaPuertoDesembarque51>
    <CodigoPaisDestino51></CodigoPaisDestino51>
    <GlosaPaisDestino51></GlosaPaisDestino51>
    <CodigoPaisAdquisicion51></CodigoPaisAdquisicion51>
    <NombreCompaniaTransportadora></NombreCompaniaTransportadora>
    <CodigoPaisCompaniaTransportadora51></CodigoPaisCompaniaTransportadora51>
    <RUTCompaniaTransportadora></RUTCompaniaTransportadora>
    <EmisorDocumentoTransporte></EmisorDocumentoTransporte>
    <RUTEmisorDocumentoTransporte></RUTEmisorDocumentoTransporte>
  </DestinoyTransporte>

  <Bultos>
    <Bulto>
      <SecuencialBulto></SecuencialBulto>
      <CodigoBulto51></CodigoBulto51>
      <CantidadBultos></CantidadBultos>
      <IdentificacionBulto></IdentificacionBulto>
      <Subcontinente></Subcontinente>
    </Bulto>
  </Bultos>

  <Contenedores>
    <Contenedor>
      <SecuencialContenedor></SecuencialContenedor>
      <SiglaContenedor></SiglaContenedor>
    </Contenedor>
  </Contenedores>

  <DocumentosdeTransporte>
    <DocumentoTransporte>
      <SecuencialDocTransporte></SecuencialDocTransporte>
      <NombreNave></NombreNave>
      <RutaNumeroDeNave></RutaNumeroDeNave>
      <NumeroDocumentoTransporte></NumeroDocumentoTransporte>
      <FechaGeneracionDocumentoTransporte></FechaGeneracionDocumentoTransporte>
    </DocumentoTransporte>
  </DocumentosdeTransporte>

  <RegimenSuspensivo>
    <NumeroRegSusp></NumeroRegSusp>
    <AduanaRegSusp></AduanaRegSusp>
    <PlazoVigenciaRegSusp></PlazoVigenciaRegSusp>
  </RegimenSuspensivo>

  <AntecedentesFinancieros>
    <FechaPagoOperacion></FechaPagoOperacion>
    <CodigoMoneda51></CodigoMoneda51>
    <ModalidadVenta></ModalidadVenta>
    <ClausulaVentaTransaccion51></ClausulaVentaTransaccion51>
    <CodigoFormaPago></CodigoFormaPago>
    <ValorClausulaVenta></ValorClausulaVenta>
    <ComisionesEnElExterior></ComisionesEnElExterior>
    <OtrosGastosDeducibles></OtrosGastosDeducibles>
    <ValorLiquidoRetorno></ValorLiquidoRetorno>
    <ValorTotalFob></ValorTotalFob>
    <CodigoFlete></CodigoFlete>
    <ValorFlete></ValorFlete>
    <CodigoSeguro></CodigoSeguro>
    <ValorSeguro></ValorSeguro>
    <MontoTotalCif></MontoTotalCif>
  </AntecedentesFinancieros>

  <Items>
    <Item>
      <SecuencialItem></SecuencialItem>
      <CodigoArancel></CodigoArancel>
      <CodigoArancelUDM></CodigoArancelUDM>
      <CantidadDeMercancias></CantidadDeMercancias>
      <FobUnitario></FobUnitario>
      <FobUs></FobUs>
      <PesoBrutoItem></PesoBrutoItem>

      <Observaciones>
        <Observacion>
          <CodigoObservacion></CodigoObservacion>
          <ValorObservacion></ValorObservacion>
          <GlosaObservacion></GlosaObservacion>
        </Observacion>
      </Observaciones>

      <ListaDeAtributoProducto>
        <SecuenciaAtributo>1</SecuenciaAtributo>
        <NombreAtributo>NOMBRE</NombreAtributo>
        <ValorAtributo>P105060009P ; BOLSAS CAMISA; LOS TRES CASTILLOS; P105060009P; DE
          P</ValorAtributo>
      </ListaDeAtributoProducto>
      <ListaDeAtributoProducto>
        <SecuenciaAtributo>2</SecuenciaAtributo>
        <NombreAtributo>ATRIBUTO 01</NombreAtributo>
        <ValorAtributo>OLIMERO DE ETILENO, PARA ENVAS</ValorAtributo>
      </ListaDeAtributoProducto>
      <ListaDeAtributoProducto>
        <SecuenciaAtributo>3</SecuenciaAtributo>
        <NombreAtributo>ATRIBUTO 02</NombreAtributo>
        <ValorAtributo>SAR</ValorAtributo>
      </ListaDeAtributoProducto>
    </Item>
  </Items>

  <VistosBuenos>
    <VistoBueno>
      <SecuencialVistoBueno></SecuencialVistoBueno>
      <CodigoVistoBueno51></CodigoVistoBueno51>
      <ResolucionVistoBueno></ResolucionVistoBueno>
      <GlosaVistoBueno51></GlosaVistoBueno51>
      <FechaResolucionVistoBueno></FechaResolucionVistoBueno>
    </VistoBueno>
  </VistosBuenos>

  <HojasAnexas>
    <HojaAnexa>
      <NumeroSecuenciaHA></NumeroSecuenciaHA>
      <NumeroItemRS></NumeroItemRS>
      <NumeroDATPA></NumeroDATPA>
      <FechaDATPA></FechaDATPA>
      <AduanaDATPA></AduanaDATPA>
      <NumeroInsumo></NumeroInsumo>
      <NombreInsumo></NombreInsumo>
      <UnidadMedidaInsumo></UnidadMedidaInsumo>
      <NombreProductoExportado></NombreProductoExportado>
      <CantidadExportada></CantidadExportada>
      <UnidadMedidaProductoExp></UnidadMedidaProductoExp>
      <FactorConsumo></FactorConsumo>
      <InsumosUtilizados></InsumosUtilizados>
      <NumeroItemDus></NumeroItemDus>
    </HojaAnexa>
  </HojasAnexas>

  <NumerosVin>
    <NumeroVin>
      <SecuncialVin></SecuncialVin>
      <NumeroItemVin></NumeroItemVin>
      <CodigoVin></CodigoVin>
    </NumeroVin>
  </NumerosVin>
</DocumentoAduaneroDUS>
```

</details>

La siguiente tabla detalla la especificación técnica de la estructura indicada en el precedente

#### Importante
  
- `AT`: Primer mensaje
- `LEG`: Segundo mensaje
- `ACL`: Aclaraciones AT

| Tag                                | Tipo Dato    | Req | Descripción                                 | Observaciones                                    |
| ---------------------------------- | ------------ | --- | ------------------------------------------- | ------------------------------------------------ |
| `Encabezado`                       |              |     |                                             |                                                  |
| TipoEnvio                          | String(3)    | SI  | Tipo de mensaje                             | `AT`/`LEG`/`ACL`                                 |
| CodigoDespachador                  | String(3)    | SI  | Código de Despachador                       | Anexo51-3                                        |
| CodigoOficinaAduana                | Number(2)    | SI  | Aduana                                      | Anexo51-1                                        |
| CodigoTipoOperacion                | Number(3)    | SI  | Tipo de Operación                           | Anexo51-2                                        |
| NumerointemoDeDespacho             | Number(7)    | SI  | Numero interno de despacho                  |                                                  |
| CodigoAcceptacion                  | Number(10)   | NO  | Numero de Aceptación DUS                    |                                                  |
| DvCodigoAceptacion                 | String(1)    | NO  | DV Numero de Aceptación DUS                 |                                                  |
| FechaAceptacion                    | Date         | NO  | Fecha aceptación DUS                        | YYYY-MM-DD                                       |
| NumeroAclaracion                   | Number(4)    | NO  | Numero correlativo de aclaración            |                                                  |
| CodigoEncriptadoDus                | String(16)   | NO  | Numero Encriptado                           |                                                  |
| IndicaDocumentoParcialDus          | String(2)    | NO  | Parcial                                     | SI/NO                                            |
| CorrelativoParcialidadDus          | Number(2)    | NO  | Numero de Parcialidad                       |                                                  |
| TotalDocumentosParcialesDus        | Number(2)    | NO  | Total Parcialidad                           |                                                  |
| ObservacionesGenerales             | String(200)  | NO  | Observaciones Eco.Central                   |                                                  |
| `Totales`                          |              |     |                                             |                                                  |
| TotalItems                         | Number(3)    | SI  | Total Item DUS                              |                                                  |
| TotalBultos                        | Number(6)    | NO  | Total Bultos DUS                            |                                                  |
| PesoTotalDeclaracion               | Number(12,2) | NO  | Total Peso DUS                              |                                                  |
| CantSecuenciasHA                   | Number(3)    | NO  | Total secuencias Hoja Anexa                 |                                                  |
| `Exportador`                       |              |     |                                             |                                                  |
| CódigoTipoDocumentoIdentificacion  | String(1)    | NO  | Código Rut Exportador                       | 3: Rut; 4: Pasaporte                             |
| RutExportador                      | String(11)   | SI  | Rut Exportador                              | Ej.: 999999999-K                                 |
| NombreExportador                   | String(30)   | NO  | Nombre Exportador Apellido                  |                                                  |
| ApellidoExportador                 | String(70)   | SI  | Exportador                                  |                                                  |
| PorcentajeExportador               | Number(4,1)  | SI  | Porcentaje Exportador                       |                                                  |
| DireccionExportador                | String(100)  | SI  | Dirección Exportador                        |                                                  |
| ComunaExportador                   | Number(5)    | NO  | Comuna Exportador                           |                                                  |
| EmailExportador                    | String(30)   | NO  | Correo Exportador                           |                                                  |
| `ExportadorSecundario`             |              |     |                                             |                                                  |
| TipoRutExportador                  | String(1)    | NO  | Código Rut Exportador                       | Ej.: 999999999-K                                 |
| RutExportadorSecundario            | String(11)   | NO  | Rut Exportador Nombre Exportador            |                                                  |
| NombreExportadorSecundario         | String(30)   | NO  |                                             |                                                  |
| ApellidoExportadorSecundario       | String(70)   | NO  | Apellido Exportador Porcentaje Exportador   |                                                  |
| PorcentajeExportadorSecundario     | Number(4,1)  | NO  |                                             |                                                  |
| DireccionExportadorSecundario      | String(100)  | NO  | Dirección Exportador                        |                                                  |
| ComunaExportadorSecundario         | Number(5)    | NO  |                                             |                                                  |
| EmailExportadorSecundario          | String(30)   | NO  |                                             |                                                  |
| `Consignatario`                    |              |     |                                             |                                                  |
| NombreConsignatario                | String(70)   | NO  | Nombre Consignatario                        |                                                  |
| `DestinoyTransporte`               |              |     |                                             |                                                  |
| CodigoPuertoEmbarque51             | Number(3)    | NO  | Puerto de Embarque                          | Anexo51-11                                       |
| GlosaPuertoEmbarque51              | String(20)   | NO  | Glosa Puerto de Embarque                    | Anexo51-11                                       |
| RegionOrigen                       | Number(2)    | NO  | Región de origen                            | Anexo51-44                                       |
| TipoCarga                          | String(1)    | NO  | Tipo de Carga                               | Anexo51-12                                       |
| ViaTransporte                      | Number(2)    | NO  | Vía de Transporte                           | Anexo51-13                                       |
| CodigoPuertoDeDesembarque51        | Number(3)    | NO  | Puerto Desembarque                          | Anexo51-11                                       |
| GlosaPuertoDesembarque51           | String(20)   | NO  | Glosa Puerto Desembarque                    | Anexo51-11                                       |
| CodigoPaisDestino51                | Number(3)    | NO  | País Destino                                | Anexo51-9                                        |
| GlosaPaisDestino51                 | String(20)   | NO  | Glosa País Destino                          | Anexo51-9                                        |
| CodigoPaisAdquisicion51            | Number(3)    | NO  | País Adquisición                            | Ex campo Dus Numero Informe Expo.                |
| NombreCompaniaTransportadora       | String(50)   | NO  | Cía.Transportadora                          |                                                  |
| CodigoPaisCompaniaTransportadora51 | Number(3)    | NO  | País Cía.Transportadora                     | Anexo51-9                                        |
| RUTCompaniaTransportadora          | String(11)   | NO  | Rut Cía. Transportadora                     | Ej.: 999999999-K                                 |
| EmisorDocumentoTransporte          | String(50)   | NO  | Emisor Documento Transporte                 |                                                  |
| RUTEmisorDocumentoTransporte       | String(11)   | NO  | Rut Emisor                                  | Ej.: 999999999-K                                 |
| `Bultos`                           |              |     |                                             |                                                  |
| Bulto                              |              |     |                                             |                                                  |
| SecuencialBulto                    | Number(3)    | NO  | Secuencia Bulto                             | Anexo51-23                                       |
| CodigoBulto51                      | Number(3)    | NO  | Tipo de Bulto                               |                                                  |
| CantidadBultos                     | Number(6)    | NO  | Cantidad de bultos Identificación de Bultos |                                                  |
| IdentificacionBulto                | String(50)   | NO  | SubContinente                               |                                                  |
| Subcontinente                      | String(200)  | NO  |                                             |                                                  |
| `Contenedores`                     |              |     |                                             |                                                  |
| Contenedor                         |              |     |                                             |                                                  |
| SecuencialContenedor               | Number(3)    | NO  | Secuencia Contenedor                        |                                                  |
| SiglaContenedor                    | String(12)   | NO  | Sigla Contenedor                            | EJ: MRK0432010-8 (4 Str + 6 num + guion + 1 num) |
| `DocumentosdeTransporte`           |              |     |                                             |                                                  |
| DocumentoTransporte                |              |     |                                             | DUS (Declaración Única de Salida)                |
| SecuencialDocTransporte            | Number(2)    | NO  | Secuencia doc.Transporte                    |                                                  |
| NombreNave                         | String(20)   | NO  | Nombre de la Nave                           |                                                  |
| RutaNumeroDeNave                   | String(10)   | NO  | Numero Manifiesto                           |                                                  |
| NumeroDocumentoTransporte          | String(35)   | NO  | Numero Documento de Transporte              |                                                  |
| FechaGeneracionDocumentoTransporte | Date         | NO  | Fecha Documento Transporte                  | YYYY-MM-DD                                       |
| `RegimenSuspensivo`                |              |     |                                             |                                                  |
| NumeroRegSusp                      | Number(10)   | NO  | Numero Régimen Suspensivo                   |                                                  |
| AduanaRegSusp                      | Number(2)    | NO  | Aduana Régimen Suspensivo                   |                                                  |
| PlazoVigenciaRegSusp               | Number(3)    | NO  | Plazo Régimen Suspensivo                    |                                                  |
| `AntecedentesFinancieros`          |              |     |                                             |                                                  |
| FechaPagoOperacion                 | Date         | NO  | Fecha de Pago                               | (Ex campo DUS Fecha Informe Expo.): YYYY-MM-DD   |
| CodigoMoneda51                     | Number(3)    | NO  | Código de Moneda                            | Anexo51-20                                       |
| ModalidadVenta                     | Number(1)    | NO  | Modalidad de venta                          | Anexo51-26                                       |
| ClausuláVentaTransaccion51         | Number(2)    | NO  | Cláusula de venta                           | Anexo51-21                                       |
| CodigoFormaPago                    | Number(2)    | NO  | Forma de Pago                               | Anexo51-22                                       |
| ValorClausuláVenta                 | Number(12,2) | NO  | Valor cláusula de venta                     |                                                  |
| ComisionesEnElExterior             | Number(12,2) | NO  | Comisiones al Exterior                      |                                                  |
| OtrosGastosDeducibles              | Number(12,2) | NO  | Otros gatos                                 |                                                  |
| ValorLiquidoRetorno                | Number(12,2) | NO  | Valor líquido Retorno                       |                                                  |
| ValorTotalFOB                      | Number(13,2) | NO  | Total Fob DUS                               |                                                  |
| CodigoFlete                        | String(1)    | NO  | Código del Flete                            |                                                  |
| ValorFlete                         | Number(12,2) | NO  | Valor Flete                                 |                                                  |
| CodigoSeguro                       | String(1)    | NO  | Código Seguro                               |                                                  |
| ValorSeguro                        | Number(12,2) | NO  | Valor Seguro                                |                                                  |
| MontorTotalCif                     | Number(13,2) | NO  | Valor Cif                                   |                                                  |
| `Items`                            |              |     |                                             |                                                  |
| Item                               |              |     |                                             |                                                  |
| SecuencialItem                     | Number(3)    | SI  | Secuencia Item                              |                                                  |
| CodigoArancel                      | String(8)    | SI  | Código arancel                              |                                                  |
| CodigoArancelUDM                   | Number(2)    | NO  | Unidad de medida                            | Anexo51-24                                       |
| CantidadDeMercancías               | Number(14,4) | NO  | Cantidad de mercancías                      |                                                  |
| FobUnitario                        | Number(16,6) | NO  | Fob unitario                                |                                                  |
| FobUs                              | Number(12,2) | NO  | Valor Fob                                   |                                                  |
| PesoBrutoItem                      | Number(12,2) | NO  | Peso Bruto Item                             |                                                  |
| `Observaciones`                    |              |     |                                             |                                                  |
| Observación                        |              |     |                                             |                                                  |
| CodigoObservacion                  | Number(3)    | NO  | Código de Observación                       |                                                  |
| ValorObservacion                   | String(10)   | NO  | Valor Observación                           |                                                  |
| GiosaObservacion                   | String(30)   | NO  | Giosa Observación                           |                                                  |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 1                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ej.: NOMBRE                                      |
| ValorAtributo                      | String(70)   | NO  | Valor Atributo                              | ej.: SIN-CODIGO; UVAS FRESCAS;                   |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 2                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ATRIBUTO 01                                      |
| ValorAtributo                      | String(30)   | NO  | Valor Atributo                              | ej.: CALIBRES VARIOS; CATEGORIA 1                |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 3                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ej.: ATRIBUTO 02                                 |
| ValorAtributo                      | String(30)   | NO  | Valor Atributo                              |                                                  |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 4                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ej.: ATRIBUTO 03                                 |
| ValorAtributo                      | String(30)   | NO  | Valor Atributo                              |                                                  |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 5                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ej.: ATRIBUTO 04                                 |
| ValorAtributo                      | String(30)   | NO  | Valor Atributo                              |                                                  |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 6                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ej.: ATRIBUTO 05                                 |
| ValorAtributo                      | String(30)   | NO  | Valor Atributo                              |                                                  |
| `ListaDeAtributoProducto`          |              |     |                                             |                                                  |
| SecuenciaAtributo                  | Number(3)    | NO  | Secuencia Atributo                          | ej.: 7                                           |
| NombreAtributo                     | String(30)   | NO  | Nombre Atributo                             | ej.: ATRIBUTO 06                                 |
| ValorAtributo                      | String(30)   | NO  | Valor Atributo                              |                                                  |
| `VistosBuenos`                     |              |     |                                             |                                                  |
| VistoBueno                         |              |     |                                             |                                                  |
| SecuencialVistoBueno               | Number(2)    | NO  | Secuencial Visto Bueno                      |                                                  |
| CodigoVistoBueno51                 | Number(2)    | NO  | Código Visto Bueno                          | Anexo51-38                                       |
| ResolucionVistoBueno               | String(10)   | NO  | Resolucion Visto Bueno                      |                                                  |
| FechaResolucionVistoBueno          | Date         | NO  | Fecha Resolucion Visto                      | YYYY-MM-DD                                       |
| GlosaVistoBueno51                  | String(20)   | NO  | Glosa Visto Bueno                           |                                                  |
| `HojasAnexas`                      |              |     |                                             |                                                  |
| HojaAnexa                          |              |     |                                             |                                                  |
| NumeroSecuenciaHA                  | Number(3)    | NO  | Secuencia Hoja Anexa                        |                                                  |
| NumeroItemRS                       | Number(3)    | NO  | Numero Item Régimen suspensivo              |                                                  |
| NumeroDATPA                        | Number(10)   | NO  | Numero de Aceptación DATPA                  |                                                  |
| FechaDATPA                         | Date         | NO  | Fecha Aceptación DATPA                      | YYYY-MM-DD                                       |
| AduanaDATPA                        | Number(2)    | NO  | Aduana Tramitación DATPA                    | Anexo51-1                                        |
| NumeroInsumo                       | Number(3)    | NO  | Numero Insumo DATPA                         |                                                  |
| NombreInsumo                       | String(50)   | NO  | Nombre Insumo DATPA                         |                                                  |
| UnidadMedidaInsumo                 | Number(2)    | NO  | Unidad de medida Nombre producto exportado  | Anexo51-24                                       |
| NombreProductoExportado            | String(50)   | NO  |                                             |                                                  |
| CantidadExportada                  | Number(12,2) | NO  | Cantidad Exportada                          |                                                  |
| UnidadMedidaProductoExp            | Number(2)    | NO  | Unidad de medida producto Exp.              | Anexo51-24                                       |
| FactorConsumo                      | Number(14,6) | NO  | Factor de consumo                           |                                                  |
| InsumosUtilizados                  | Number(12,4) | NO  | Insumes utilizados                          |                                                  |
| NumeroItemDus                      | Number(3)    | NO  | Numero de Item Dus                          |                                                  |
| `NumerosVin`                       |              |     |                                             |                                                  |
| NumeroVin                          |              |     |                                             |                                                  |
| SecuenciaVin                       | Number(4)    | NO  | Secuencia Hoja VIN                          |                                                  |
| NumeroItemVin                      | Number(3)    | NO  | Numero Item Dus                             |                                                  |
| CodigoVin                          | String(20)   | NO  | Número del VIN                              | ej.: `8GGTFRC162A112728`                         |

## 3.1 WebServices Tramitación DUS ([Salida](./xsd_v1_4/Salida_Dus.xsd))

La estructura de la salida al mensaje es la siguiente:

```xml
<Respuesta> 
  <Codigo></Codigo> 
  <Glosa></Glosa> 
  <Emisor></Emisor> 
  <FechaHora></FechaHora> 
</Respuesta> 
```

La especificación técnica del mensaje de salida es la siguiente:

| Tag       | Tipo de Dato | Req | Observaciones                                                                                                                       |
| --------- | ------------ | --- | ----------------------------------------------------------------------------------------------------------------------------------- |
| Codigo    | Number(7)    | SI  | `0`: Operación exitosa<br>`-1`: Error XML de Entrada<br>`1`: Usuario no tiene acceso al WS<br>`2`: Despacho ya enviado (en proceso) |
| Glosa     | CLOB         | NO  |                                                                                                                                     |
| Emisor    | String(100)  | SI  | ADUANA                                                                                                                              |
| FechaHora | Datetime     | SI  | Formato `yyyy-MM-ddThh:mm:ss`                                                                                                       |

## 4. WebService Respuesta DUS (Entrada)

Este servicio permitirá al Despachador obtener las respuestas del servicio anterior con su
respectiva aceptación o rechazo según corresponda.

La siguiente tabla muestra los roles asociados al servicio.

| Actividad              | Responsable                                                           |
| ---------------------- | --------------------------------------------------------------------- |
| Invocador              | Despachador                                                           |
| Responsable desarrollo | Aduana                                                                |
| EndPoint (QA)          | <http://testsoa.aduana.cl/ConsultaServiciosESB/http/ConsultaDus?wsdl> |
| EndPoint (Producción)  | <http://servicios.aduana.cl/ConsultaServiciosESB/http/ConsultaDus>    |

La estructura del mensaje es la siguiente:

### XML Entrada (Mensaje : ConsultaDus)

```xml
<ConsultaDus> 
  <numeroIdent></numeroIdent> 
  <numeroIntDespacho></numeroIntDespacho> 
  <despachador></despachador> 
  <tipoEnvio></tipoEnvio> 
  <numAclaracion></numAclaracion> 
</ConsultaDus>
````

La siguiente tabla detalla la especificación técnica de la estructura indicada en el precedente.

| Tag               | Tipo Dato  | Req | Observaciones        |
| ----------------- | ---------- | --- | -------------------- |
| numeroIdent       | Number(10) | NO  | Número DUS           |
| numeroIntDespacho | Number(7)  | SI  |                      |
| despachador       | String(3)  | SI  |                      |
| tipoEnvio         | String(5)  | SI  | AT/LEG/ACL           |
| numAclaracion     | String(4)  | NO  | Numero de Aclaración |

## 4.1 WebService Respuesta DUS ([Salida](./xsd_v1_4/Salida_Dus.xsd))

La estructura del mensaje de respuesta es la siguiente:

### XML Salida (Mensaje: [RespuestaDus](./xsd_v1_4/Respuesta_Dus.xsd))

```xml
<RespuestaDus>
  <tipoEnvio></tipoEnvio>
  <despachador></despachador>
  <numeroIntDespacho></numeroIntDespacho>
  <numeroIdent></numeroIdent>
  <dvNumeroIdent></dvNumeroIdent>
  <fechaAcept></fechaAcept>
  <estado></estado>
  <numeroEncriptado></numeroEncriptado>
  <fechaRespuesta></fechaRespuesta>
  <legalizacion>
    <fechaGuia></fechaGuia>
    <tipoSeleccion></tipoSeleccion>
  </legalizacion>
  <aclaracion>
    <numeroAclaracion></numeroAclaracion>
    <numeroResolucion></numeroResolucion>
    <fechaResolucion></fechaResolucion>
  </aclaracion>
  <errores>
    <error>
      <codigoError></codigoError>
      <glosaError></glosaError>
    </error>
  </errores>
</RespuestaDus>
```

La siguiente tabla detalla la especificación técnica de la estructura indicada en el
precedente.

| Tag               | Tipo Dato   | Req | Observaciónes          |
| ----------------- | ----------- | --- | ---------------------- |
| tipoEnvio         | String(3)   | SI  | `AT`/`LEG`/`ACL`       |
| despachador       | String(3)   | SI  |                        |
| numeroIntDespacho | Number(7)   | SI  |                        |
| numeroIdent       | String(10)  | SI  | `Numero DUS`           |
| dvNumeroIdent     | String(1)   | NO  |                        |
| fechaAcept        | Date        | NO  | `YYYY-MM-DD`           |
| estado            | String(10)  | SI  | `Aceptado`/`Rechazado` |
| numeroEncriptado  | String(16)  | NO  |                        |
| fechaRespuesta    | Datetime    | SI  | yyyy-MM-ddThh:mm:ss    |
| `legalizacion`    |             |     |                        |
| fechaGuia         | Date        | NO  | YYYY-MM-DD             |
| tipoSeleccion     | String(2)   | NO  |                        |
| `aclaracion`      |             |     |                        |
| numeroAclaracion  | Number(4)   | NO  |                        |
| numeroResolucion  | Number(10)  | NO  |                        |
| fechaResolucion   | Date        | NO  | YYYY-MM-DD             |
| `errores`         |             |     |                        |
| error             |             |     |                        |
| codigoError       | String(3)   | NO  |                        |
| glosaError        | String(100) | NO  |                        |

## Anexo 1. Definición XSD y Casilla de Consultas Técnicas

En la ruta indicada a continuación se encuentra archivo xsd_v1_4.zip, con la definición de
los XSD para cada servicio.

Archivos disponibles v:`XSD v1.4` [Descargar Archivos Oficiales](http://www.aduana.cl/aduana/site/artic/20070227/asocfile/20070227173330/xsd_v1_4.zip)

- [Dus.xsd](/documents/xsd_v1_4/Consulta_Dus.xsd)
- [Respuesta_Dus.xsd](/documents/xsd_v1_4/Respuesta_Dus.xsd)
- [Consulta_Dus.xsd](/documents/xsd_v1_4/Tramitacion_Dus.xsd)
- [Tipos_Comunes.xsd](/documents/xsd_v1_4/Tipos_Comunes.xsd)
- [Salida_Dus.xsd](/documents/xsd_v1_4/Salida_Dus.xsd)

Para consultas técnicas, se deben realizar mediante correo electrónico a la casilla,
<wsdus@aduana.cl>

## Anexo 2. Requisitos para la nueva Tramitación y Respuesta DUS

Para que el Servicio de Aduanas autorice la transmisión a los Agentes de Aduana y
Exportadores con la nueva tramitación DUS vía Webservice, los usuarios deberán, a lo
menos, cumplir con los siguientes requisitos:

Demostrar la fiabilidad necesaria de sus servicios.

Disponer de personal o una empresa calificada para la prestación de los servicios tanto
en los procedimientos de seguridad y gestión adecuados.

Utilizar sistemas y productos confiables que garanticen la seguridad de sus procesos.

Poseer la capacidad tecnológica necesaria para el desarrollo de la actividad de
tramitación de DUS vía Servicios Web.

Para lo anterior se hace necesario pasar la etapa de pruebas en el ambiente de
Testing de Aduanas.

En términos generales para poder iniciar el proceso de pruebas DUS vía Webservice es
necesario lo siguiente:

1. El Agente de Aduanas debe solicitar claves de acceso para el ambiente de
Testing. Según procedimiento, que se encuentra publicado en la página:
<http://www.aduana.cl/aduana/site/edic/base/port/tramites_linea.html>

Remitiendo formulario del siguiente enlace: [Descargar formulario](http://www.aduana.cl/aduana/site/artic/20130820/asocfile/20130820162409/pr_snav1_solicitud_de_acceso_para_usuarios_y_operadores_externos_v0.pdf)

Debe especificar en Sistema y Modulo al que solicita acceso: Nueva Tramitación DUS
Servicio Web Testing e IP Publica desde donde se realizaran pruebas. Las credenciales
serán remitidas al solicitante y deben ser ocupadas.

### En la tramitación vía Servicio Web

### Recepción: Servicio Web Recibe DUS

| Actividad              | Responsable                                                        |
| ---------------------- | ------------------------------------------------------------------ |
| Invocador              | Despachador                                                        |
| Responsable desarrollo | Aduana                                                             |
| EndPoint (QA)          | <http://testsoa.aduana.cl/MensajeriaServicios/http/RecibeDus?wsdl> |
| EndPoint (Producción)  | <http://servicios.aduana.cl/MensajeriaServicios/http/RecibeDus>    |

----------------------------------------------------------------

### Respuesta: Servicio Web Respuesta DUS

| Actividad              | Responsable                                                           |
| ---------------------- | --------------------------------------------------------------------- |
| Invocador              | Despachador                                                           |
| Responsable desarrollo | Aduana                                                                |
| EndPoint (QA)          | <http://testsoa.aduana.cl/ConsultaServiciosESB/http/ConsultaDus?wsdl> |
| EndPoint (Producción)  | <http://servicios.aduana.cl/ConsultaServiciosESB/http/ConsultaDus>    |

----------------------------------------------------------------
