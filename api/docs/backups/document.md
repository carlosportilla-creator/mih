# MODELOS

## MODELOS DEL SISTEMA

- Model Conexion DB: [Conexion (2)](../modelo/conexion.php)
- Modelo Login: [ModeloLogin](../modelo/login.modelo.php)
- Modelo Menu: [ModeloMenu](../modelo/menu.modelo.php)
- Modelo Usuarios ``User``: [ModeloUsers](../modelo/users.modelo.php) - [ModeloUsuarios](../modelo/usuarios.modelo.php)
- [ModeloRlog](../modelo/rlog.modelo.php)
- Modelo Roles ``Role`` & Permisos ``Permission``: [ModeloRoles (2)](../modelo/roles.modelo.php) & [ModeloPaginas](../modelo/paginas.modelo.php)
  - [ModeloUsuariosPaginas](../modelo/usuariospaginas.modelo.php)
  - [ModeloPaginasRoles](../modelo/paginasroles.modelo.php)
- Modelo Registo de Log ``ActivityLog``[ModeloLog](../modelo/log.modelo.php)

## MODELOS DE NEGOCIO

1. **Creacion de DUS**:
   - Modelo Clientes ``Customer``: [ModeloCustomer](../modelo/customer.modelo.php) - [ModeloClientes](../modelo/clientes.modelo.php)
     - Modelo Numeros de Despacho: [ModeloPiscina](../modelo/piscina.modelo.php)
   - [ModeloConsignatarios](../modelo/consignatarios.modelo.php)
   - Modelo Naves: [ModeloNaves](../modelo/naves.modelo.php)
   - Modelo Tipo de Naves: [ModeloNavesTipo](../modelo/naves-tipo.modelo.php)
   - Modelo Avisos: [ModeloAvisos](../modelo/avisos.modelo.php)
   - [ModeloSecciones](../modelo/secciones.modelo.php)
   - [ModeloAreas](../modelo/areas.modelo.php)
   - [ModeloCargos](../modelo/cargos.modelo.php)
   - [ModeloVariedades](../modelo/variedades.modelo.php)
   - [ModeloEspecies (2)](../modelo/especies.modelo.php)

2. **Operaciones**:
   - Modelo Orden de Trabajo ``Order``: [ModeloOT](../modelo/ordentrabajo.modelo.php)
   - Modelo DUS: [ModeloDus](../modelo/dus.modelo.php)
     - Modelo Vistos Buenos: [ModeloVistosbuenos](../modelo/vistosbuenos.modelo.php)
     - Modelo Tipo de Embalajes: [ModeloEmbalajes](../modelo/embalajes.modelo.php)
     - [ModeloItems](../modelo/items.modelo.php)
     - [ModeloCarga](../modelo/carga.modelo.php)
   - Modelo Control de Embarques: [ModeloControlembarque](../modelo/controlembarque.modelo.php)
   - Modelo Pre Facturacion: [ModeloFacturacion](../modelo/facturacion.modelo.php)

## MODELOS Y CATEGORIZACION ANEXO 51

1. **Administración y Organización de Aduanas** ``Customs Management``
   - 01 Aduanas ``CustomOffice``: [ModeloAduanas](../modelo/aduanas.modelo.php)
   - 03 Agentes de Aduana ``Agent``: [ModeloAgents](../modelo/agents.modelo.php)
     - [ModeloDespachador](../modelo/despachador.modelo.php)
   - 39 Comunas de Chile y Aduanas de Jurisdicción ``Commune``: [ModeloComunas](../modelo/comunas.modelo.php) - [ModeloCommunes](../modelo/communes.modelo.php)

2. **Operaciones y Procesos Aduaneros** ``Operations Management``
   - 02 Tipos de Operación ``OperationType``:
   - 19 Códigos de regímenes de importación ``ImportRegimeCode``:
   - 38 Código de vistos buenos y reglas de procedimiento de aforo ``InspectionProcedure``:
   - 40 Autorización retiro de mercancías ``MerchandiseAuthorization``:
   - 42 Registro de datos de la Declaración de Ingreso ``EntryDeclarationRecord``:
   - 43 Códigos de campos a aclarar en Declaraciones de Ingreso ``DeclarationFieldCode``:

3. **Agentes y Participantes en el Comercio Exterior** ``Agent Management``
   - 04 Agentes de Cabotaje y Exportación ``CabotageAgent``:
   - 05 Consignantes y consignatarios con licencia para despachar ``LicensedConsignor``:
   - 06 Consignantes y consignatarios especiales ``SpecialConsignor``:
   - 07 Operadores ``Operator``:
     - ``OperatorType``
   - 36 Operadores de Contenedores ``ContainerOperator``: [ModeloOperadorescontenedores](../modelo/operadorescontenedores.modelo.php)
   - 29 Compañías transportadoras y emisores de documentos de transporte ``TransportCompany``: [ModeloTipocompaniatransportadora](../modelo/tipocompaniatransportadora.modelo.php) - [ModeloCompaniastransportadoras](../modelo/companiastransportadoras.modelo2.php) - [ModeloCompanias](../modelo/companias.modelo.php) - [ModeloCompany](../modelo/company.modelo.php) - [ModeloCompaniatransportadora](../modelo/companiatransportadora.modelo.php)
     - ``TransportCompanyType``

4. **Aspectos Económicos y Financieros** ``Financial Management``
   - 15 Almacesnistas ``Warehouse``:
   - 16 Formas de pago de gravámenes ``DutyPaymentMethod``: [ModeloFpgravamenes](../modelo/fpgravamenes.modelo.php)
   - 20 Monedas ``Currency``: [ModeloMonedas](../modelo/monedas.modelo.php)
   - 22 Formas de Pago ``PaymentMethod``: [ModeloFormaPago](../modelo/formapago.modelo.php)
     - Tipo de Formas de Pago``PaymentMethodType``:
   - 26 Modalidad de Venta ``SaleModality``: [ModeloModalidadVenta](../modelo/modalidadventa.modelo.php)
   - 32 Códigos de cuenta a indicar en giros comprobantes de pago ``PaymentVoucherCode``:
   - 30 Operaciones que generan giro comprobante de pago ``PaymentOperation``:
   - 31 Situaciones que generan giro comprobante de pago adicional ``AdditionalPaymentSituation``:
   - 41 Tipo de documento de pago ``PaymentDocumentType``: [ModeloTipodocumentopago](../modelo/tipodocumentopago.modelo.php)

5. **Información Geográfica y de Transporte** ``Geographic Management``
   - 09 Países ``Country``: [ModeloPaises](../modelo/paises.modelo.php) y [ModeloCountries](../modelo/countries.modelo.php)
   - 11 Puertos ``Port``: [ModeloPuertos](../modelo/puertos.modelo.php) - [ModeloPorts](../modelo/ports.modelo.php)
   - 13 Vías de Transporte ``TransportWay``: [ModeloViatransporte](../modelo/viatransporte.modelo.php)
   - 46 Sitios de Atraque ``BerthingSite``:
   - 49 Códigos de Pasos Fronterizos y Puntos Habilitados utilizados en documentos de destinación vía carretera ``BorderCrossingCode``:

6. **Códigos y Clasificaciones Específicas** ``Code Management``
   - 10 Códigos y Siglas a ser usados en operaciones de zona Franca ``FreeZoneCode``:
     - ``FreeZoneType``
   - 12 Tipo Carga ``CargoType``: [ModeloTipocarga](../modelo/tipocarga.modelo.php)
   - 14 Códigos de Flete y Seguro ``FreightInsuranceCode``: [ModeloFleteyseguro](../modelo/fleteyseguro.modelo.php)
   - 23 Tipo de Bulto ``PackageType``: [ModeloTipobulto](../modelo/tipobulto.modelo.php)
   - 24 Unidades de Medida ``MeasurementUnit``: [ModeloUM](../modelo/unidadmedida.modelo.php)
   - 44 Códigos de Regiones de Origen ``Region``: [ModeloRegions](../modelo/regiones.modelo.php) - [ModeloRegiones](../modelo/regiones.modelo.php)
   - 45 Tipo de Documento ``DocumentType``:
   - 47 Emisor de Sellos ``SealIssuer``:
   - 48 Unidades de Cobro ``ChargeUnit``:

7. **Aspectos Legales y Acuerdos** ``Legal Management``
   - 21 Cláusulas de Compraventa ``SaleClause``: [ModeloClausulasventa](../modelo/clausulasventa.modelo.php)
   - 34 Acuerdos Comerciales ``TradeAgreement``: [ModeloAcuerdoscomerciales](../modelo/acuerdocomercial.modelo.php) - [ModeloAcuerdocomercialdetalle](../modelo/acuerdocomercial.modelo.php) - [ModeloAcuerdocomercial](../modelo/acuerdocomercial.modelo.php)

8. **Anexos Eliminados**:
   - 8, 17, 18, 25, 28, 33, 35, 37 Estos anexos han sido eliminados según las resoluciones indicadas en el anexo 51.

- [ModeloProvincias](../modelo/provincias.modelo.php) NO SE USA
- [ModeloNegociossubcategorias](../modelo/negocioscategorias.modelo.php)
- [ModeloNegocioscategorias](../modelo/negocioscategorias.modelo.php)
- [ModeloTipoembarque](../modelo/tipoembarque.modelo.php)
- [ModeloPaso](../modelo/paso.modelo.php)

<!-- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -->
<!-- `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, -->
