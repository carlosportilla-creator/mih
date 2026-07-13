/**
 * ApiClient - Cliente HTTP Centralizado para MIHSystem Modern Stack (V2)
 * 
 * Centraliza la comunicación del frontend JavaScript directamente con la API moderna,
 * inyectando de forma automática las cabeceras de autorización y resolviendo el endpoint base.
 */
const ApiClient = (() => {
    'use strict';

    /**
     * Realiza una solicitud HTTP Fetch asíncrona hacia la API V2.
     * 
     * @param {string} method Método HTTP (GET, POST, PUT, DELETE, etc.)
     * @param {string} endpoint Ruta relativa en la API moderna (ej: 'acuerdoscomerciales')
     * @param {object|null} data Datos a enviar (serán serializados a JSON)
     * @returns {Promise<any>}
     */
    const request = async (method, endpoint, data = null) => {
        const token = window.API_TOKEN || "";
        const base = window.API_BASE || "";
        
        // Limpiar el endpoint para asegurar formato correcto
        const cleanEndpoint = endpoint.startsWith('/') ? endpoint.slice(1) : endpoint;
        const url = `${base}/v2/${cleanEndpoint}`;

        const headers = {
            'Authorization': `Bearer ${token}`
        };

        const config = {
            method: method,
            headers: headers
        };

        if (data) {
            // Si los datos son un FormData (para subida de archivos), no ponemos Content-Type
            if (data instanceof FormData) {
                config.body = data;
            } else {
                headers['Content-Type'] = 'application/json';
                config.body = JSON.stringify(data);
            }
        }

        try {
            const response = await fetch(url, config);
            
            if (response.status === 401) {
                if (window.logger) window.logger.warn("Sesión expirada o token inválido. Redirigiendo a salir.");
                window.location = "salir";
                return null;
            }

            const json = await response.json();
            return json;
        } catch (error) {
            if (window.logger) window.logger.error(`Error en ApiClient.${method.toLowerCase()} para [${endpoint}]:`, error);
            throw error;
        }
    };

    return {
        get: (endpoint) => request('GET', endpoint),
        post: (endpoint, data) => request('POST', endpoint, data),
        put: (endpoint, data) => request('PUT', endpoint, data),
        delete: (endpoint) => request('DELETE', endpoint),
        request
    };
})();
