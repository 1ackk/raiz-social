/** Los mismos iconos de línea que aparecen en los wireframes. */
const PATHS = {
    home: 'M4 11 12 4l8 7v9H4z M9 20v-5h6v5',
    community:
        'M8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6z M16.5 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6z M2.5 19c.8-3.4 3-5 5.5-5s4.7 1.6 5.5 5 M13 14.6c1-.4 2.2-.6 3.5-.6 2.5 0 4.5 1.6 5 5',
    exchanges: 'M4 8h15l-4-4 M20 16H5l4 4',
    search: 'M10.5 16.5a6 6 0 1 0 0-12 6 6 0 0 0 0 12z M15 15l5 5',
    profile:
        'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M4.5 21c.8-4 3.7-6 7.5-6s6.7 2 7.5 6',
    publish:
        'M8.5 3.5h7a5 5 0 0 1 5 5v7a5 5 0 0 1-5 5h-7a5 5 0 0 1-5-5v-7a5 5 0 0 1 5-5z M12 8v8 M8 12h8',
    notifications: 'M6 17v-6a6 6 0 0 1 12 0v6l1.5 2h-15z M10 21.5h4',
    messages:
        'M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v7a2.5 2.5 0 0 1-2.5 2.5H10l-4.5 4v-4A2.5 2.5 0 0 1 4 13.5z',
};

export default function Icon({ name }) {
    return (
        <svg
            viewBox="0 0 24 24"
            className="size-6 shrink-0"
            fill="none"
            stroke="currentColor"
            strokeWidth="1.7"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
        >
            <path d={PATHS[name]} />
        </svg>
    );
}
