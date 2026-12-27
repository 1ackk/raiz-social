import { Link } from 'react-router-dom';

export default function NotFoundPage() {
    return (
        <section>
            <title>Página no encontrada · Raíz Social</title>
            <h1>Página no encontrada</h1>
            <p className="mt-2">
                Esta dirección no existe.{' '}
                <Link to="/" className="font-semibold underline">
                    Volver al inicio
                </Link>
            </p>
        </section>
    );
}
