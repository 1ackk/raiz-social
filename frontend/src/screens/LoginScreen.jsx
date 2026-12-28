import { useState } from 'react';
import Button from '../components/Button.jsx';
import Field from '../components/Field.jsx';

/**
 * Lo que se ve al iniciar sesión. No sabe de dónde salen los datos:
 * lo recibe todo por props y avisa llamando a funciones.
 *
 * - onLogin({ email, password }): se llama al pulsar «Entrar»
 * - onProvider('Apple' o 'Google'): se llama al pulsar uno de los dos
 * - registerLink: el enlace para crear cuenta
 * - loading: true mientras se espera la respuesta
 * - notice: mensaje de encima del formulario, { type: 'error' o 'info', text }
 */
export default function LoginScreen({
    onLogin,
    onProvider,
    registerLink,
    loading = false,
    notice,
}) {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    // Los campos vacíos solo se señalan después de intentar entrar.
    const [tried, setTried] = useState(false);

    const emailMissing = !email.trim();
    const passwordMissing = !password;

    function handleSubmit(event) {
        event.preventDefault(); // evita que el navegador recargue la página
        setTried(true);

        // El cursor va al primer campo vacío.
        if (emailMissing) {
            event.currentTarget.elements.email.focus();
        } else if (passwordMissing) {
            event.currentTarget.elements.password.focus();
        } else {
            onLogin({ email: email.trim(), password });
        }
    }

    return (
        <main className="flex min-h-dvh items-center justify-center p-4 sm:p-8">
            <div className="w-full max-w-md rounded-3xl bg-leaf px-6 py-8 sm:p-10">
                <img
                    src="/logos/logo.png"
                    alt="Raíz Social"
                    className="mx-auto mb-6 w-44"
                />
                <h1 className="mb-6">Iniciar sesión</h1>

                {   }
                <div role="alert">
                    {notice && (
                        <p
                            className={`mb-5 rounded-xl px-4 py-3 ${notice.type === 'error' ? 'bg-rejected' : 'bg-pending'}`}
                        >
                            {notice.text}
                        </p>
                    )}
                </div>

                <form onSubmit={handleSubmit} noValidate className="space-y-4">
                    <Field
                        name="email"
                        label="Email"
                        type="email"
                        autoComplete="username"
                        value={email}
                        onChange={(event) => setEmail(event.target.value)}
                        error={
                            tried && emailMissing
                                ? 'Escribe tu email.'
                                : undefined
                        }
                    />
                    <Field
                        name="password"
                        label="Contraseña"
                        type="password"
                        autoComplete="current-password"
                        value={password}
                        onChange={(event) => setPassword(event.target.value)}
                        error={
                            tried && passwordMissing
                                ? 'Escribe tu contraseña.'
                                : undefined
                        }
                    />
                    <Button
                        type="submit"
                        disabled={loading}
                        className="mt-2 w-full"
                    >
                        {loading ? 'Entrando…' : 'Entrar'}
                    </Button>
                </form>

                <p className="my-4 text-center">o continúa con</p>
                <div className="grid grid-cols-2 gap-3">
                    <Button
                        variant="secondary"
                        onClick={() => onProvider('Apple')}
                    >
                        Apple
                    </Button>
                    <Button
                        variant="secondary"
                        onClick={() => onProvider('Google')}
                    >
                        Google
                    </Button>
                </div>

                <p className="mt-6 text-center">
                    ¿No tienes cuenta? {registerLink}
                </p>
            </div>
        </main>
    );
}
