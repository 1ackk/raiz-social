const STYLES = {
    primary:
        'bg-sprout text-root enabled:hover:bg-root enabled:hover:text-white',
    secondary:
        'bg-white text-root enabled:hover:bg-root enabled:hover:text-white',
};

/** Un botón normal de HTML con nuestros colores. */
export default function Button({
    variant = 'primary',
    className = '',
    ...rest
}) {
    return (
        <button
            type="button"
            className={`min-h-12 rounded-xl px-5 font-semibold transition-colors disabled:cursor-not-allowed disabled:opacity-60 ${STYLES[variant]} ${className}`}
            {...rest}
        />
    );
}
