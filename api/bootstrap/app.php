<?php

/**
 * Modern Stack Bootstrap
 * 
 * Este archivo centraliza la inicialización de Eloquent y la preparación 
 * del RouteProvider. Incluir este archivo permite usar todas las nuevas 
 * capacidades de la API v2.
 */

// 1. Carga de Autoloader (Composer)
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Inicialización de Base de Datos (Eloquent)
require_once __DIR__ . '/config.php';

// 3. Registro de Espacios de Nombres y Utilidades si es necesario
use App\Providers\RouteProvider;

/**
 * Función para activar el ruteo moderno v2
 */
function bootModernRouter() {
    RouteProvider::loadLegacyRoutes(__DIR__ . '/../rutas/config_rutas.php');
    RouteProvider::dispatch();
}
