<?php

use App\Providers\RouteProvider;

// ==========================================
// REGISTRO DE RUTAS MODERNAS (V2)
// ==========================================
// Rutas para Bancos (ORM Eloquent)
RouteProvider::get('v2/bancos', 'App\Controllers\BancoController@index');
RouteProvider::get('v2/bancos/{id:[0-9]+}', 'App\Controllers\BancoController@show');
RouteProvider::post('v2/bancos', 'App\Controllers\BancoController@create');
RouteProvider::post('v2/bancos/update', 'App\Controllers\BancoController@update');
RouteProvider::delete('v2/bancos/{id:[0-9]+}', 'App\Controllers\BancoController@delete');

// Rutas para Clausulas de Venta (ORM Eloquent)
RouteProvider::get('v2/clausulasventa', 'App\Controllers\ClausulaVentaController@index');
RouteProvider::get('v2/clausulasventa/{id:[0-9]+}', 'App\Controllers\ClausulaVentaController@show');
RouteProvider::post('v2/clausulasventa', 'App\Controllers\ClausulaVentaController@create');
RouteProvider::post('v2/clausulasventa/update', 'App\Controllers\ClausulaVentaController@update');
RouteProvider::delete('v2/clausulasventa/{id:[0-9]+}', 'App\Controllers\ClausulaVentaController@delete');

// Ruta de estado del sistema (Health Check)
RouteProvider::get('v2/status', 'App\Controllers\V2\HealthCheckController@status');

RouteProvider::get('v2/fleteyseguro', 'App\Controllers\FleteyseguroController@index');
RouteProvider::get('v2/fleteyseguro/{id:[0-9]+}', 'App\Controllers\FleteyseguroController@show');
RouteProvider::post('v2/fleteyseguro', 'App\Controllers\FleteyseguroController@create');
RouteProvider::post('v2/fleteyseguro/update', 'App\Controllers\FleteyseguroController@update');
RouteProvider::delete('v2/fleteyseguro/{id:[0-9]+}', 'App\Controllers\FleteyseguroController@delete');

// Rutas para Forma Pago Gravamenes (ORM Eloquent)
RouteProvider::get('v2/fpgravamenes', 'App\Controllers\FpGravamenController@index');
RouteProvider::get('v2/fpgravamenes/{id:[0-9]+}', 'App\Controllers\FpGravamenController@show');
RouteProvider::post('v2/fpgravamenes', 'App\Controllers\FpGravamenController@create');
RouteProvider::post('v2/fpgravamenes/update', 'App\Controllers\FpGravamenController@update');
RouteProvider::delete('v2/fpgravamenes/{id:[0-9]+}', 'App\Controllers\FpGravamenController@delete');

// Rutas para Tipo de Carga (ORM Eloquent)
RouteProvider::get('v2/tipocarga', 'App\Controllers\TipocargaController@index');
RouteProvider::get('v2/tipocarga/{id:[0-9]+}', 'App\Controllers\TipocargaController@show');
RouteProvider::post('v2/tipocarga', 'App\Controllers\TipocargaController@create');
RouteProvider::post('v2/tipocarga/update', 'App\Controllers\TipocargaController@update');
RouteProvider::delete('v2/tipocarga/{id:[0-9]+}', 'App\Controllers\TipocargaController@delete');

// Rutas para Tipo de Bulto (ORM Eloquent)
RouteProvider::get('v2/tipobulto', 'App\Controllers\TipobultoController@index');
RouteProvider::get('v2/tipobulto/{id:[0-9]+}', 'App\Controllers\TipobultoController@show');
RouteProvider::post('v2/tipobulto', 'App\Controllers\TipobultoController@create');
RouteProvider::post('v2/tipobulto/update', 'App\Controllers\TipobultoController@update');
RouteProvider::delete('v2/tipobulto/{id:[0-9]+}', 'App\Controllers\TipobultoController@delete');

// Rutas para Unidad de Medida (ORM Eloquent)
RouteProvider::get('v2/unidadmedida', 'App\Controllers\UnidadmedidaController@index');
RouteProvider::get('v2/unidadmedida/{id:[0-9]+}', 'App\Controllers\UnidadmedidaController@show');
RouteProvider::post('v2/unidadmedida', 'App\Controllers\UnidadmedidaController@create');
RouteProvider::post('v2/unidadmedida/update', 'App\Controllers\UnidadmedidaController@update');
RouteProvider::delete('v2/unidadmedida/{id:[0-9]+}', 'App\Controllers\UnidadmedidaController@delete');

// Rutas para Modalidad de Venta (ORM Eloquent)
RouteProvider::get('v2/modalidadventa', 'App\Controllers\ModalidadVentaController@index');
RouteProvider::get('v2/modalidadventa/{id:[0-9]+}', 'App\Controllers\ModalidadVentaController@show');
RouteProvider::post('v2/modalidadventa', 'App\Controllers\ModalidadVentaController@create');
RouteProvider::post('v2/modalidadventa/update', 'App\Controllers\ModalidadVentaController@update');
RouteProvider::delete('v2/modalidadventa/{id:[0-9]+}', 'App\Controllers\ModalidadVentaController@delete');

// Rutas para Vía de Transporte (ORM Eloquent)
RouteProvider::get('v2/viatransporte', 'App\Controllers\ViaTransporteController@index');
RouteProvider::get('v2/viatransporte/{id:[0-9]+}', 'App\Controllers\ViaTransporteController@show');
RouteProvider::post('v2/viatransporte', 'App\Controllers\ViaTransporteController@create');
RouteProvider::post('v2/viatransporte/update', 'App\Controllers\ViaTransporteController@update');
RouteProvider::delete('v2/viatransporte/{id:[0-9]+}', 'App\Controllers\ViaTransporteController@delete');


// Rutas para Acuerdos Comerciales (ORM Eloquent)
RouteProvider::get('v2/acuerdoscomerciales', 'App\Controllers\AcuerdoComercialController@index');
RouteProvider::get('v2/acuerdoscomerciales/tipos', 'App\Controllers\AcuerdoComercialController@tipos');
RouteProvider::get('v2/acuerdoscomerciales/paises', 'App\Controllers\AcuerdoComercialController@paises');
RouteProvider::get('v2/acuerdoscomerciales/{id:[0-9]+}', 'App\Controllers\AcuerdoComercialController@show');
RouteProvider::post('v2/acuerdoscomerciales', 'App\Controllers\AcuerdoComercialController@create');
RouteProvider::post('v2/acuerdoscomerciales/update', 'App\Controllers\AcuerdoComercialController@update');
RouteProvider::delete('v2/acuerdoscomerciales/{id:[0-9]+}', 'App\Controllers\AcuerdoComercialController@delete');

// Rutas para Paises (ORM Eloquent)
RouteProvider::get('v2/paises', 'App\Controllers\PaisController@index');
RouteProvider::get('v2/paises/select', 'App\Controllers\PaisController@indexselect');
RouteProvider::get('v2/paises/{id:[0-9]+}', 'App\Controllers\PaisController@showid');
RouteProvider::get('v2/paises/codigo/{id:[0-9]+}', 'App\Controllers\PaisController@show');
RouteProvider::get('v2/paises/destino/{id:[0-9]+}', 'App\Controllers\PaisController@showdestino');
RouteProvider::post('v2/paises', 'App\Controllers\PaisController@create');
RouteProvider::post('v2/paises/update', 'App\Controllers\PaisController@update');
RouteProvider::delete('v2/paises/{id:[0-9]+}', 'App\Controllers\PaisController@delete');

// Rutas V2 para Regiones
RouteProvider::get('v2/regiones', 'App\Controllers\RegionController@index');
RouteProvider::get('v2/regiones/paises', 'App\Controllers\RegionController@paises');
RouteProvider::get('v2/regiones/{id:[0-9]+}', 'App\Controllers\RegionController@show');
RouteProvider::post('v2/regiones', 'App\Controllers\RegionController@create');
RouteProvider::post('v2/regiones/update', 'App\Controllers\RegionController@update');
RouteProvider::delete('v2/regiones/{id:[0-9]+}', 'App\Controllers\RegionController@delete');
 

// Puertos
RouteProvider::get('v2/puertos', 'App\Controllers\PuertoController@index');
RouteProvider::get('v2/puertos/chile', 'App\Controllers\PuertoController@indexChile');
RouteProvider::get('v2/puertos/{id:[0-9]+}', 'App\Controllers\PuertoController@show');
RouteProvider::get('v2/puertos/codigo/{id:[0-9]+}', 'App\Controllers\PuertoController@showCodigo');
RouteProvider::get('v2/puertos/embarque/{ot:[0-9]+}', 'App\Controllers\PuertoController@showEmbarque');
RouteProvider::get('v2/puertos/destino/{ot:[0-9]+}', 'App\Controllers\PuertoController@showDestino');
RouteProvider::get('v2/puertos/companiaot/{ot:[0-9]+}', 'App\Controllers\PuertoController@showCompaniaOt');
RouteProvider::post('v2/puertos', 'App\Controllers\PuertoController@create');
RouteProvider::post('v2/puertos/update', 'App\Controllers\PuertoController@update');
RouteProvider::delete('v2/puertos/{id:[0-9]+}', 'App\Controllers\PuertoController@delete');

// Rutas para Tipo de Documento de Pago
RouteProvider::get('v2/tipodocumentopago', 'App\Controllers\TipoDocumentoPagoController@index');
RouteProvider::get('v2/tipodocumentopago/{id:[0-9]+}', 'App\Controllers\TipoDocumentoPagoController@show');
RouteProvider::post('v2/tipodocumentopago', 'App\Controllers\TipoDocumentoPagoController@create');
RouteProvider::post('v2/tipodocumentopago/update', 'App\Controllers\TipoDocumentoPagoController@update');
RouteProvider::delete('v2/tipodocumentopago/{id:[0-9]+}', 'App\Controllers\TipoDocumentoPagoController@delete');

// Rutas para Forma de Pago (ORM Eloquent)
RouteProvider::get('v2/formapago', 'App\Controllers\FormaPagoController@index');
RouteProvider::get('v2/formapago/select', 'App\Controllers\FormaPagoController@indexselect');
RouteProvider::get('v2/formapago/{id:[0-9]+}', 'App\Controllers\FormaPagoController@show');
RouteProvider::post('v2/formapago', 'App\Controllers\FormaPagoController@create');
RouteProvider::post('v2/formapago/update', 'App\Controllers\FormaPagoController@update');
RouteProvider::delete('v2/formapago/{id:[0-9]+}', 'App\Controllers\FormaPagoController@delete');


