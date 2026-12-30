import { api, requestCsrfCookie } from './api.js';


function loginError(code) {
    const error = new Error(code);
    error.code = code;

    return error;
}

/**
 * Inicia sesión. Devuelve el usuario o lanza un error con uno de estos códigos:
 * 'invalid_credentials', 'account_suspended' o 'too_many_attemps'.
 */
export async function login({ email, password }) {
    try{
        await requestCsrfCookie();
        const response = await api.post('/login', {email, password});
        return response.data.data;
    
    }catch (error){
        const status = error.response?.status;
        const code = error.response?.data.code;

        if(status === 429){
            throw loginError('too_many_attemps');
        }

        if(status === 429 && !code){
            throw loginError('invalid_email');
        }

        throw loginError(error.response?.data?.code);
    }
}

export async function logout(){
    await api.post("/logout");
}

export async function getCurrentUser(){
    const response = await api.get('/user');

    return response.data.data;
}