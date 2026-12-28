/** Cuentas inventadas para trabajar sin el backend. */
const TEST_PASSWORD = 'esqueje123';
const TEST_ACCOUNTS = [
    {
        id: 1,
        name: 'Lucía Martínez',
        email: 'lucia@raizsocial.test',
        suspended: false,
    },
    {
        id: 2,
        name: 'Cuenta suspendida',
        email: 'suspendida@raizsocial.test',
        suspended: true,
    },
];

/** Un error con un código, para que la página sepa qué ha fallado. */
function loginError(code) {
    const error = new Error(code);
    error.code = code;

    return error;
}

/**
 * Inicia sesión. Devuelve el usuario o lanza un error con uno de estos códigos:
 * 'invalid_credentials' o 'account_suspended'.
 *
 * DATOS DE PRUEBA: para conectarla al backend, cambia solo lo de dentro de esta
 * función (POST /login en docs/api.md). La página y la pantalla no se tocan.
 */
export async function login({ email, password }) {
    // Espera un poco, como haría un servidor de verdad.
    await new Promise((resolve) => setTimeout(resolve, 600));

    const account = TEST_ACCOUNTS.find((account) => account.email === email);

    if (!account || password !== TEST_PASSWORD) {
        throw loginError('invalid_credentials');
    }

    if (account.suspended) {
        throw loginError('account_suspended');
    }

    return { id: account.id, name: account.name };
}
