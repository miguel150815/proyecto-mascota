import { APP_CONFIG } from '../config.js';

/**
 * Error HTTP con acceso al status y al cuerpo devuelto por el API.
 */
export class HttpError extends Error {
    constructor(message, status, payload = null) {
        super(message);
        this.name = 'HttpError';
        this.status = status;
        this.payload = payload;
    }

    /** Errores de validación por campo devueltos por el backend. */
    get fieldErrors() {
        return this.payload?.errors ?? null;
    }
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

/** Actualiza el token CSRF en caliente (p. ej. tras iniciar sesión). */
export function setCsrfToken(token) {
    if (!token) {
        return;
    }

    let meta = document.querySelector('meta[name="csrf-token"]');

    if (!meta) {
        meta = document.createElement('meta');
        meta.name = 'csrf-token';
        document.head.appendChild(meta);
    }

    meta.content = token;
}

/**
 * Cliente HTTP mínimo sobre fetch.
 * Centraliza cabeceras, serialización JSON, CSRF y manejo de errores.
 */
export async function request(path, { method = 'GET', body = null, headers = {}, signal } = {}) {
    const url = `${APP_CONFIG.apiBase}/${String(path).replace(/^\/+/, '')}`;
    const options = {
        method,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-CSRF-Token': csrfToken(),
            ...headers,
        },
        signal,
    };

    if (body !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
    }

    const response = await fetch(url, options);
    const contentType = response.headers.get('content-type') || '';
    const payload = contentType.includes('application/json') ? await response.json() : null;

    if (!response.ok) {
        const message = payload?.message || `Error ${response.status} al comunicarse con el servidor.`;
        throw new HttpError(message, response.status, payload);
    }

    return payload;
}

export const getJSON = (path, options) => request(path, { ...options, method: 'GET' });
export const postJSON = (path, body, options) => request(path, { ...options, method: 'POST', body });
