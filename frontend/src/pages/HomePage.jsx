import { Link } from 'react-router-dom';
import { useSession } from '../context/SessionContext.jsx';

/** Provisional: aquí irán los listings. De momento dice quién ha entrado. */
export default function HomePage() {
    const { user } = useSession();

    return (
        <section>
            <title>Inicio · Raíz Social</title>
            <h1>Inicio</h1>
            {user ? (
                <p className="mt-2">
                    Hola, <strong>{user.name}</strong>. Esta pantalla todavía no
                    está hecha.
                </p>
            ) : (
                <p className="mt-2">
                    No has iniciado sesión.{' '}
                    <Link to="/login" className="font-semibold underline">
                        Entrar
                    </Link>
                </p>
            )}
        </section>
    );
}
