import { createContext, useContext, useEffect, useState } from 'react';
import { getCurrentUser } from '../services/session';

const SessionContext = createContext(null);

export function SessionProvider({children}){
    const [user, setUser] = useState(null);
    const [checking, setChecking] = useState(true); 

    useEffect(() => {
        getCurrentUser()
            .then((user) => setUser(user))
            .catch(() => setUser(null))
            .finally(() => setChecking(false))
        }, []);

    if(checking){
        return <p className="p-6">Cargando...</p>
    }

    return (
        <SessionContext value={{ user, setUser }}>{children}</SessionContext>
    );
}

/** Se usa en cualquier página: const { user } = useSession(); */
export function useSession() {
    return useContext(SessionContext);
}
