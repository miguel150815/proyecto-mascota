/**
 * Configuración del cliente.
 * La URL del API se inyecta desde PHP en <html data-api-base="...">.
 */
export const APP_CONFIG = Object.freeze({
    apiBase: (document.documentElement.dataset.apiBase || '/api').replace(/\/+$/, ''),
    environment: document.documentElement.dataset.env || 'local',
    version: '1.0.0',
});
