import { createContext, useContext, useState } from 'react';

const SessionContext = createContext(null);

/** Recuerda quién ha entrado, para que lo pueda leer cualquier página. */
export function SessionProvider({ children }) {
    const [user, setUser] = useState(null);

    return (
        <SessionContext value={{ user, setUser }}>{children}</SessionContext>
    );
}

/** Se usa en cualquier página: const { user } = useSession(); */
export function useSession() {
    return useContext(SessionContext);
}
