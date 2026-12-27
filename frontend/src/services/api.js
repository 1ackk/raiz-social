import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api';

/**
 * La única puerta al backend. Misma configuración que en docs/api.md.
 * Ejemplo: const response = await api.get('/listings');
 */
export const api = axios.create({
    baseURL: API_URL,
    withCredentials: true,
    withXSRFToken: true,
    headers: { Accept: 'application/json' },
});

/** Laravel pide esta cookie de seguridad antes de iniciar sesión o registrarse. */
export function requestCsrfCookie() {
    return api.get('/sanctum/csrf-cookie', {
        baseURL: new URL(API_URL).origin,
    });
}
