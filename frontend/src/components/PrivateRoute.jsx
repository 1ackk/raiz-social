import { Navigate, Outlet } from 'react-router-dom';
import { useSession } from '../context/SessionContext.jsx';

/** Solo deja pasar a quien ha iniciado sesión. */
export default function PrivateRoute() {
    const { user } = useSession();

    if (!user) {
        return <Navigate to="/login" replace />;
    }

    return <Outlet />;
}