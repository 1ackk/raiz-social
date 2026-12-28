# Frontend

SPA de RaízSocial (React + Vite + Tailwind CSS + React Router), que consumirá la API de [`backend/`](../backend). Arranca sola: no hace falta tener el backend en marcha.

El código está en JavaScript y en inglés. Los comentarios y los textos que ve la gente, en español.

## Arrancar

Con Docker, `docker compose up -d` desde la raíz ya la arranca. Sin Docker hace falta Node.js 22.12 o superior:

```bash
cd frontend
npm install
npm run dev
```

Abre <http://localhost:5173>. Con `npm run build` se genera la versión final en `dist/`.

## Carpetas

```
public/             # Favicon y logos
src/
├── main.jsx        # Arranque
├── App.jsx         # Todas las rutas
├── index.css       # Colores y letra de la guía de estilo
├── layouts/        # Cabecera y menú
├── pages/          # Una por ruta: une la pantalla con sus datos
├── screens/        # Lo que se ve; recibe todo por props (desde T10)
├── components/     # Piezas que se repiten
└── services/       # Lo que habla con el backend (api.js)
```

## Cómo reciben los datos las pantallas

Los `screens` nunca piden datos: los **reciben por props** y **avisan con funciones**. Así no dependen de cómo esté hecho el backend.

| Pieza                      | Qué hace                                               |
| -------------------------- | ------------------------------------------------------ |
| `screens/PlantsScreen.jsx` | Pinta lo que recibe por props                          |
| `services/plants.js`       | Consigue los datos: primero de prueba, luego con `api` |
| `pages/PlantsPage.jsx`     | Pide los datos al servicio y se los pasa a la pantalla |

La API usa los mismos nombres en inglés (`birth_date`), así que no hay que traducirlos. Los valores fijos, como `offer` o `pending`, se muestran en español: su texto lo pone la pantalla.

## Conectar con el backend

`services/api.js` llama a `http://localhost:8000/api`. Si tu backend está en otra dirección, copia `.env.example` como `.env` y cámbiala. El contrato está en [`docs/api.md`](../docs/api.md).
