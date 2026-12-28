/** Caja de texto con su etiqueta, un texto de ayuda y su mensaje de error. */
export default function Field({ name, label, help, error, ...rest }) {
    const messageId = `${name}-message`;
    const message = error ?? help;

    return (
        <div>
            <label htmlFor={name} className="mb-1 block text-sm font-semibold">
                {label}
            </label>
            <input
                id={name}
                name={name}
                aria-invalid={Boolean(error)}
                aria-describedby={message ? messageId : undefined}
                className="min-h-12 w-full rounded-xl border border-field bg-white px-4 aria-invalid:border-2 aria-invalid:border-error"
                {...rest}
            />
            {message && (
                <p
                    id={messageId}
                    className={`mt-1 text-[13px] ${error ? 'font-semibold text-error' : ''}`}
                >
                    {message}
                </p>
            )}
        </div>
    );
}
