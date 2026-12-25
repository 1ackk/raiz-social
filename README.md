<div align="center">

# 🌱 RaízSocial

**La red social para plantófilos: no compres, intercambia.**

Comparte el cuidado de tu colección y haz trueque de esquejes, semillas y plantas con gente de tu zona.

![Estado](https://img.shields.io/badge/estado-en%20desarrollo-green)
![Laravel](https://img.shields.io/badge/backend-Laravel-FF2D20?logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/frontend-React-61DAFB?logo=react&logoColor=black)
![MySQL](https://img.shields.io/badge/BD-MySQL-4479A1?logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/despliegue-Docker-2496ED?logo=docker&logoColor=white)

</div>

---

## 📖 ¿Qué es RaízSocial?

RaízSocial es una red social de nicho pensada para amantes de las plantas. Combina dos ideas:

- **Comunidad:** enseña tu colección, publica, comenta y sigue a otros plantófilos.
- **Economía circular:** en vez de comprar una planta nueva, la intercambias con alguien cercano.

Es el Trabajo de Fin de Grado (TFG) de Desarrollo Web de un equipo de tres personas.

## 💡 Propuesta de valor

| Qué ofrece | Por qué importa |
|---|---|
| Intercambio en lugar de compra | Ahorro, sostenibilidad y plantas que no se encuentran en tiendas |
| Comunidad local | El trueque funciona porque el otro vive cerca |
| Reputación por intercambios | Valoraciones mutuas que generan confianza |
| Datos propios por zona | Qué especies se piden y se ofrecen en cada área |

## ✨ Funcionalidades

### Social
- Perfiles de usuario
- **Mi jardín:** las plantas de cada usuario
- Posts, likes y comentarios
- Seguir a otros usuarios
- Grupos temáticos

### Intercambio
- Anuncios **"ofrezco / busco"**
- Filtros por ubicación y tipo de planta
- Propuestas de intercambio con estados: `pendiente` → `aceptada` / `rechazada` → `completada` / `cancelada`
- Valoraciones mutuas al completar

### Administración
- Gestión de reportes y de usuarios

### 🧪 Opcionales (si el tiempo lo permite)
- Chat y notificaciones en directo
- Mapa de intercambios
- Identificación de plantas por foto
- Recomendaciones

> **Filosofía del proyecto:** pocas funcionalidades bien terminadas antes que muchas a medias. El núcleo es Social + Intercambio; lo opcional solo entra si el núcleo está sólido.

## 🛠️ Stack tecnológico

| Capa | Tecnología |
|---|---|
| Backend | Laravel (API REST) |
| Frontend | React + Vite, Tailwind CSS, React Router |
| Base de datos | MySQL |
| Despliegue | Docker Compose |
| Testing | Pest (backend) · Jest + React Testing Library (frontend) |

## 🏗️ Arquitectura

```
┌────────────────┐   HTTP / JSON   ┌────────────────┐        ┌─────────┐
│  React + Vite  │ ──────────────► │  Laravel API   │ ─────► │  MySQL  │
│  (SPA)         │ ◄────────────── │  (REST)        │ ◄───── │         │
└────────────────┘                 └────────────────┘        └─────────┘
        └──────────── Docker Compose ────────────────┘
```

## 🚀 Puesta en marcha

> El entorno con Docker Compose (T04) y la SPA de `frontend/` (T05) aún no están en el repositorio. De momento se arranca solo la API, con MySQL en un contenedor.

### Requisitos
- Git
- PHP 8.4 (con `pdo_mysql`, `pdo_sqlite`, `gd` y `exif`) y Composer
- Docker, para MySQL

Las fotos pueden pesar 5 MB, pero PHP solo acepta 2 MB por defecto. Pon estos valores en tu `php.ini` (`php --ini` dice dónde está):

```ini
upload_max_filesize = 5M
post_max_size = 30M
```

En Windows, quita también el `;` de delante de `extension=gd` y `extension=exif`: hacen falta para limpiar las fotos.

### Instalación

```bash
# 1. Clonar el repositorio y pasar a la rama de desarrollo
git clone https://github.com/1ackk/raiz-social.git
cd raiz-social
git switch develop

# 2. Arrancar MySQL con las credenciales de backend/.env.example (tarda unos segundos)
docker run -d --name raizsocial-mysql -p 3306:3306 \
  -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=raiz_social \
  -e MYSQL_USER=raiz_social -e MYSQL_PASSWORD=raiz_social mysql:8.4

# 3. Instalar la API (dependencias, .env, clave, migraciones y enlace a las fotos)
cd backend
composer setup

# 4. Cargar los datos de referencia: municipios (de momento, solo los de la Región
#    de Murcia), tipos de planta y especies invasoras
php artisan db:seed

# 5. Arrancarla en http://localhost:8000
composer dev
```

Para comprobar que funciona, <http://localhost:8000/api/health> debe responder `{"status":"ok","database":"ok"}`.

> Si ya tenías un `backend/.env` anterior, bórralo antes de `composer setup`: usaba SQLite y le faltan las variables de la SPA.

> Si ya tenías la API instalada, ejecuta una vez `php artisan storage:link` para que se vean las fotos.

> Las tablas de la base de datos son provisionales hasta T11 y T13. Cuando cambien, se rehace la base de datos con `php artisan migrate:fresh --seed`, que **borra todos los datos locales**.

## 🧪 Tests

```bash
cd backend
php artisan test             # solo los tests
php artisan test --parallel  # lo mismo, repartido entre los núcleos del procesador
composer ci:check            # formato (Pint), tipos (PHPStan) y tests (Pest)
```

En local los tests usan SQLite en memoria, así que no necesitan MySQL ni tocan tus datos.

En cada PR y en cada cambio de `develop` y `main`, GitHub ejecuta lo mismo contra MySQL 8.4 y además exige:

- que ninguna dependencia tenga vulnerabilidades conocidas (`composer audit`);
- que los tests cubran al menos el 90 % del código de `app/`.

Si un PR no toca `backend/` ni `.github/workflows/`, se salta los tests de la API. Al añadir una ruta pública hay que apuntarla en `tests/Feature/SeguridadTest.php`: si no, el test falla.

## 📁 Estructura del repositorio

```
raiz-social/
├── backend/      # API REST con Laravel
├── frontend/     # SPA React + Vite (pendiente, T05)
├── docs/         # Documentación de los hitos, diseño y modelo de datos
├── .github/      # Tests automáticos y plantilla de PR
├── BACKLOG.md    # Product Backlog
└── README.md
```

## 🌿 Ramas

| Rama | Para qué | Sale de | Se fusiona en |
|---|---|---|---|
| `main` | Versión estable, la que se entrega. Protegida | — | — |
| `develop` | Trabajo integrado del sprint | `main` | `main`, al cerrar el sprint |
| `feature/T15-api-registro` | Una tarea | `develop` | `develop` |
| `hotfix/descripcion` | Arreglo urgente de lo entregado | `main` | `main` y `develop` |

```bash
git switch develop && git pull
git switch -c feature/T15-api-registro
# ...commits...
git push -u origin feature/T15-api-registro
```

Después se abre un pull request hacia `develop` y lo revisa otra persona del equipo.

## 👥 Equipo

| Persona | Responsabilidad |
|---|---|
| **Zaida** | Frontend |
| **Ian** | Backend |
| **Javi** | Base de datos |

## 🗺️ Hoja de ruta

- [ ] Autenticación y perfiles
- [ ] Mi jardín
- [ ] Posts, likes y comentarios
- [ ] Anuncios de intercambio con filtros
- [ ] Propuestas de intercambio y estados
- [ ] Valoraciones mutuas
- [ ] Panel de moderación
- [ ] Opcionales (chat, mapa, recomendaciones)

## 📄 Licencia

Proyecto académico desarrollado como TFG. Licencia por definir.

---

<div align="center">
Hecho con 🌿 por el equipo de RaízSocial
</div>
