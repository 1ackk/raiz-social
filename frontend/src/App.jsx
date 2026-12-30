import { Outlet, Route, Routes } from 'react-router-dom';
import PrivateRoute from './components/PrivateRoute.jsx';
import AppLayout from './layouts/AppLayout.jsx';
import HomePage from './pages/HomePage.jsx';
import LoginPage from './pages/LoginPage.jsx';
import NotFoundPage from './pages/NotFoundPage.jsx';
import PendingPage from './pages/PendingPage.jsx';

/**
 * Todas las rutas de la app: qué página se muestra en cada dirección.
 * Para hacer una pantalla, cambia su PendingPage por tu página.
 */
export default function App() {
    return (
        <Routes>
            {/* Acceso: sin cabecera ni menú */}
            <Route path="/login" element={<LoginPage />} />
            <Route
                element={
                    <main className="p-6">
                        <Outlet />
                    </main>
                }
            >
                <Route
                    path="/register"
                    element={<PendingPage title="Crear cuenta" />}
                />
            </Route>

            {/* El resto: con cabecera y menú */}
            
                <Route element={<AppLayout />}>
                    <Route index element={<HomePage />} />
                    <Route
                        path="/community"
                        element={<PendingPage title="Comunidad" />}
                    />
                    <Route
                        path="/search"
                        element={<PendingPage title="Buscar" />}
                    />
                
                <Route element={<PrivateRoute />}>
                    <Route
                        path="/exchanges"
                        element={<PendingPage title="Intercambios" />}
                    />
                    <Route
                        path="/profile"
                        element={<PendingPage title="Perfil" />}
                    />
                    <Route
                        path="/publish"
                        element={<PendingPage title="Publicar" />}
                    />
                    <Route
                        path="/notifications"
                        element={<PendingPage title="Notificaciones" />}
                    />
                    <Route
                        path="/messages"
                        element={<PendingPage title="Mensajes" />}
                    />
                </Route>
                    <Route path="*" element={<NotFoundPage />} />
                </Route>
            
        </Routes>
    );
}
