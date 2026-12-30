import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useSession } from '../context/SessionContext.jsx';
import LoginScreen from '../screens/LoginScreen.jsx';
import { login } from '../services/session.js';

/** Qué se le dice a la persona según el código del error. */
const ERROR_TEXTS = {
    invalid_credentials: 'El correo o la contraseña no son correctos.',
    account_suspended: 'Tu cuenta está suspendida, así que no puedes entrar.',
    too_many_attempts: 'Demasiados intentos. Espera un minuto y vuelve a probar.',
    invalid_email: 'Escribe un correo válido, como nombre@ejemplo.com.',
};
const UNKNOWN_ERROR =
    'No hemos podido conectar. Inténtalo de nuevo en unos minutos.';

/** Une la pantalla con sus datos: pide, espera y le pasa el resultado. */
export default function LoginPage() {
    const navigate = useNavigate();
    const { setUser } = useSession();
    const [loading, setLoading] = useState(false);
    const [notice, setNotice] = useState(null);

    async function handleLogin(credentials) {
        setLoading(true);
        setNotice(null);

        try {
            const user = await login(credentials);
            setUser(user);
            navigate('/', { replace: true });
        } catch (error) {
            setNotice({
                type: 'error',
                text: ERROR_TEXTS[error.code] ?? UNKNOWN_ERROR,
            });
        } finally {
            setLoading(false);
        }
    }

    function handleProvider(provider) {
        setNotice({
            type: 'info',
            text: `Entrar con ${provider} aún no está disponible.`,
        });
    }

    return (
        <>
            <title>Iniciar sesión · Raíz Social</title>
            <LoginScreen
                onLogin={handleLogin}
                onProvider={handleProvider}
                loading={loading}
                notice={notice}
                registerLink={
                    <Link
                        to="/register"
                        className="inline-flex min-h-12 items-center font-semibold underline"
                    >
                        Regístrate
                    </Link>
                }
            />
        </>
    );
}
