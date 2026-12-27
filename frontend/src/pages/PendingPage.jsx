/** Hueco para las pantallas que todavía no están hechas. */
export default function PendingPage({ title }) {
    return (
        <section>
            <title>{`${title} · Raíz Social`}</title>
            <h1>{title}</h1>
            <p className="mt-2">Esta pantalla todavía no está hecha.</p>
        </section>
    );
}
