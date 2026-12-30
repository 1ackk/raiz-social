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

### Con Docker (recomendado)

Solo hacen falta Git y Docker Desktop. Se ejecuta todo desde la raíz del repositorio:

```bash
# 1. Clonar el repositorio y pasar a la rama de desarrollo
git clone https://github.com/1ackk/raiz-social.git
cd raiz-social
git switch develop

# 2. Crear el .env de Docker Compose (en CMD: copy .env.example .env)
cp .env.example .env

# 3. Construir y arrancar los contenedores (la primera vez tarda varios minutos)
docker compose up -d --build

# 4. Instalar la API: dependencias, backend/.env, clave y migraciones
docker compose exec -u www-data backend composer setup

# 5. Cargar los datos de referencia: municipios, tipos de planta y especies
#    invasoras
docker compose exec -u www-data backend php artisan db:seed
```

Los pasos 4 y 5 son solo la primera vez. Después basta con `docker compose up -d`.

| Qué | Dónde |
|---|---|
| API | <http://localhost:8000/api/health> debe responder `{"status":"ok","database":"ok"}` |
| SPA | <http://localhost:5173> |
| MySQL, por ejemplo con TablePlus | `127.0.0.1`, puerto `3307`; usuario, contraseña y base de datos: `raiz_social` |

```bash
docker compose ps                                          # estado de los contenedores
docker compose logs -f backend                             # ver los registros
docker compose exec -u www-data backend php artisan ...    # cualquier orden de artisan
docker compose exec -u www-data backend composer ...       # cualquier orden de composer
docker compose down                                        # parar; conserva la base de datos
docker compose down -v                                     # parar y BORRAR la base de datos
```

> Si el puerto 8000 está ocupado, para antes `composer dev`. Si ya usabas el contenedor `raizsocial-mysql`, ya no hace falta: sus datos no pasan a la base de datos nueva.

#### Datos de demostración (opcional)

Seis usuarios con sus plantas y 16 listings con fotos, para probar la aplicación. Se puede repetir sin duplicar nada:

```bash
docker compose exec -u www-data backend php artisan db:seed --class=DemoSeeder
```

| Correo | Municipio | Rol |
|---|---|---|
| `lucia@example.com` | Murcia | Usuaria |
| `pablo@example.com` | Molina de Segura | Usuario |
| `carmen@example.com` | Cartagena | Usuaria |
| `diego@example.com` | Madrid | Usuario |
| `marta@example.com` | València | Usuaria |
| `andrea@example.com` | Sevilla | Moderadora |

La contraseña de todas las cuentas es `password`.

> **Solo para desarrollo.** La contraseña es pública y una de las cuentas es moderadora: hay que cambiarlas antes de publicar la demo en internet.

### Sin Docker para PHP

Hacen falta PHP 8.4 (con `pdo_mysql`, `pdo_sqlite`, `gd` y `exif`), Composer y Docker para MySQL.

Las fotos pueden pesar 5 MB, pero PHP solo acepta 2 MB por defecto. Pon estos valores en tu `php.ini` (`php --ini` dice dónde está):

```ini
upload_max_filesize = 5M
post_max_size = 30M
```

En Windows, quita también el `;` de delante de `extension=gd` y `extension=exif`: hacen falta para limpiar las fotos.

```bash
# 1. Arrancar MySQL con las credenciales de backend/.env.example (tarda unos segundos)
docker run -d --name raizsocial-mysql -p 3306:3306 \
  -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=raiz_social \
  -e MYSQL_USER=raiz_social -e MYSQL_PASSWORD=raiz_social mysql:8.4

# 2. Instalar la API, cargar los datos de referencia y arrancarla en http://localhost:8000
cd backend
composer setup
php artisan db:seed
composer dev
```

### Si ya la tenías instalada

- Si tu `backend/.env` usaba SQLite, bórralo antes de `composer setup`: le faltan las variables de la SPA.
- Sin Docker, ejecuta una vez `php artisan storage:link` para que se vean las fotos.
- Cuando cambian las tablas, se rehace la base de datos con `php artisan migrate:fresh --seed`, que **borra todos los datos locales**.

## 🧪 Tests

```bash
cd backend
php artisan test             # solo los tests
php artisan test --parallel  # lo mismo, repartido entre los núcleos del procesador
composer ci:check            # formato (Pint), tipos (PHPStan) y tests (Pest)
```

Con Docker, desde la raíz: `docker compose exec -u www-data backend composer ci:check`.

En local los tests usan SQLite en memoria, así que no necesitan MySQL ni tocan tus datos.

En cada PR y en cada cambio de `develop` y `main`, GitHub ejecuta lo mismo contra MySQL 8.4 y además exige:

- que ninguna dependencia tenga vulnerabilidades conocidas (`composer audit`);
- que los tests cubran al menos el 90 % del código de `app/`.

Del frontend comprueba que compila (`npm run build`) y que sus dependencias no tienen vulnerabilidades graves (`npm audit`). Cuando `frontend/package.json` tenga los scripts `lint` y `test`, los ejecutará también, sin tocar nada más.

Cada PR solo comprueba la parte que toca, `backend/` o `frontend/`; si cambia `.github/workflows/`, las dos. Al añadir una ruta pública hay que apuntarla en `tests/Feature/SecurityTest.php`: si no, el test falla.

## 📁 Estructura del repositorio

```
raiz-social/
├── backend/      # API REST con Laravel
├── frontend/     # SPA React + Vite
├── docker/       # Imagen de PHP y configuración de Nginx
├── docs/         # Documentación de los hitos, diseño y modelo de datos
├── .github/      # Tests automáticos y plantilla de PR
├── BACKLOG.md    # Product Backlog
├── docker-compose.yml  # Entorno de desarrollo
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

Las fotos de demostración y los datos de municipios son de terceros y conservan su propia licencia: ver [ATRIBUCIONES.md](backend/database/data/ATRIBUCIONES.md).

---

<div align="center">
Hecho con 🌿 por el equipo de RaízSocial
</div>
