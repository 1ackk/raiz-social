import { Link, NavLink, Outlet } from 'react-router-dom';
import Icon from '../components/Icon.jsx';

const MENU = [
    { path: '/', label: 'Inicio', icon: 'home' },
    { path: '/community', label: 'Comunidad', icon: 'community' },
    { path: '/exchanges', label: 'Intercambios', icon: 'exchanges' },
    { path: '/search', label: 'Buscar', icon: 'search' },
    { path: '/profile', label: 'Perfil', icon: 'profile' },
];

const HEADER_BUTTON =
    'grid size-12 place-items-center rounded-xl hover:bg-white/10';

/**
 * Lo que se repite en todas las páginas: cabecera y menú.
 * En móvil el menú va abajo. En escritorio es una barra lateral estrecha que se
 * ensancha por encima del contenido al pasar el ratón.
 */
export default function AppLayout() {
    return (
        <div className="min-h-dvh bg-root">
            <header className="sticky top-0 z-20 flex h-16 items-center bg-root px-2 text-sage md:px-4">
                <Link
                    to="/publish"
                    aria-label="Publicar"
                    className={`${HEADER_BUTTON} outline-white md:hidden`}
                >
                    <Icon name="publish" />
                </Link>
                <Link
                    to="/"
                    className="absolute left-1/2 grid min-w-12 -translate-x-1/2 place-items-center outline-white md:static md:translate-x-0"
                >
                    <img
                        src="/logos/icon-white.png"
                        alt="Raíz Social"
                        className="h-12"
                    />
                </Link>
                <div className="ml-auto flex items-center gap-1">
                    <Link
                        to="/publish"
                        className="mr-2 hidden min-h-12 items-center gap-2 rounded-xl bg-sprout px-4 font-semibold text-root outline-white hover:bg-sprout-light md:flex"
                    >
                        <Icon name="publish" />
                        Publicar
                    </Link>
                    <Link
                        to="/notifications"
                        aria-label="Notificaciones"
                        className={`${HEADER_BUTTON} outline-white`}
                    >
                        <Icon name="notifications" />
                    </Link>
                    <Link
                        to="/messages"
                        aria-label="Mensajes"
                        className={`${HEADER_BUTTON} outline-white`}
                    >
                        <Icon name="messages" />
                    </Link>
                </div>
            </header>

            <nav
                aria-label="Principal"
                className="group fixed inset-x-0 bottom-0 z-10 flex justify-around bg-root p-2 text-sage md:inset-x-auto md:top-16 md:left-0 md:w-20 md:flex-col md:justify-start md:gap-2 md:overflow-hidden md:p-4 md:transition-[width] md:hover:w-56 md:has-focus-visible:w-56"
            >
                {MENU.map(({ path, label, icon }) => (
                    <NavLink
                        key={path}
                        to={path}
                        className="flex h-12 min-w-12 items-center justify-center gap-4 rounded-xl px-3 outline-white hover:bg-white/10 aria-[current=page]:bg-white/20 aria-[current=page]:shadow-[inset_0_-3px_0_var(--color-sprout)] md:justify-start md:aria-[current=page]:shadow-[inset_3px_0_0_var(--color-sprout)]"
                    >
                        <Icon name={icon} />
                        <span className="sr-only font-semibold md:not-sr-only md:opacity-0 md:transition-opacity md:group-hover:opacity-100 md:group-has-focus-visible:opacity-100">
                            {label}
                        </span>
                    </NavLink>
                ))}
            </nav>

            <main className="min-h-[calc(100dvh-4rem)] bg-mist px-4 pt-6 pb-24 md:ml-20 md:rounded-tl-3xl md:p-8">
                <Outlet />
            </main>
        </div>
    );
}
