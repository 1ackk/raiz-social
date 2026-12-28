# Contrato de la API

Qué rutas tiene la API de RaízSocial, qué recibe cada una y qué devuelve. El frontend programa contra este documento sin esperar a que cada ruta exista, y el backend lo cumple.

- **Tarea:** T06 · **Alcance:** historias HU-01 a HU-14 del [Product Backlog](../BACKLOG.md).
- **Cambios:** se acuerdan entre los tres y se actualiza este fichero **antes** de programarlos.

## Índice

1. [Normas generales](#1-normas-generales)
2. [Resumen de rutas](#2-resumen-de-rutas)
3. [Registro y sesión](#3-registro-y-sesión-hu-01-y-hu-02)
4. [Datos de referencia](#4-datos-de-referencia)
5. [Listings](#5-listings-hu-03-y-hu-04)
6. [Mi jardín](#6-mi-jardín-hu-05)
7. [Propuestas e intercambios](#7-propuestas-e-intercambios-hu-06-a-hu-08)
8. [Valoraciones](#8-valoraciones-hu-09)
9. [Perfil](#9-perfil-hu-11)
10. [Notificaciones y tiempo real](#10-notificaciones-y-tiempo-real-hu-10)
11. [Chat](#11-chat-hu-14)
12. [Reportes](#12-reportes-hu-12)
13. [Moderación](#13-moderación-hu-13)
14. [Decisiones del contrato](#14-decisiones-del-contrato)
15. [Correspondencia con la base de datos](#15-correspondencia-con-la-base-de-datos)

## 1. Normas generales

### Direcciones

| | En desarrollo |
|---|---|
| API | `http://localhost:8000/api` |
| SPA | `http://localhost:5173` |

Usad siempre `localhost` en las dos, no `127.0.0.1`: si no coinciden, el navegador no envía la cookie de sesión.

### Formato

- Se envía y se recibe JSON, con la cabecera `Accept: application/json`. Las rutas con fotos se envían como `multipart/form-data`.
- Rutas, campos y valores van en inglés. Los campos y los valores, en `snake_case`; las rutas de varias palabras, con guiones (`/plant-types`).
- Los textos que ve la gente van en español: los mensajes de error los escribe la API, y los valores fijos (`offer`, `pending`…) los traduce la SPA al mostrarlos.
- Todo objeto o lista va dentro de `data`.
- Fechas con hora en ISO 8601 y UTC (`2027-01-15T17:30:00.000000Z`). Fechas sin hora: `2001-05-20`.
- Los campos sin valor llegan como `null`, no desaparecen.
- Las fotos llegan como dirección completa, en campos acabados en `_url`.

### Fotos

JPG, PNG o WebP de **5 MB** y 50 megapíxeles como máximo cada una. El servidor las guarda en WebP, con 2000 píxeles de lado como máximo y **sin metadatos** (ubicación GPS, fecha, modelo de móvil…). Laravel no lee ficheros en un `PATCH`, así que para editar con foto se envía un `POST` con el campo `_method=PATCH`.

### Listas paginadas

Devuelven 12 elementos por página y se avanza con `?page=2`. Es el formato de Laravel; de `meta` interesan estos campos:

```json
{
  "data": [],
  "links": { "first": "http://localhost:8000/api/listings?page=1", "last": "http://localhost:8000/api/listings?page=3", "prev": null, "next": "http://localhost:8000/api/listings?page=2" },
  "meta": { "current_page": 1, "last_page": 3, "per_page": 12, "total": 31 }
}
```

### Sesión

La sesión va en una **cookie** gestionada por Laravel Sanctum. No hay tokens que guardar en `localStorage`.

1. Antes de registrarse o iniciar sesión, la SPA pide `GET http://localhost:8000/sanctum/csrf-cookie` (sin `/api`). Responde `204` y deja la cookie `XSRF-TOKEN`.
2. Las demás peticiones envían las cookies y la cabecera `X-XSRF-TOKEN`. Axios lo hace solo con esta configuración:

```js
import axios from 'axios';

export const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  withCredentials: true,
  withXSRFToken: true,
  headers: { Accept: 'application/json' },
});

export const requestCsrfCookie = () =>
  api.get('/sanctum/csrf-cookie', { baseURL: 'http://localhost:8000' });
```

3. Al cargar la SPA, `GET /user` dice si hay sesión: `200` con el usuario, o `401` si es un visitante.

### Errores

Todos llevan `message`, un texto en español que se puede mostrar. Los de validación (`422`) añaden `errors`, con los mensajes de cada campo:

```json
{
  "message": "Tienes que tener al menos 14 años para registrarte.",
  "errors": {
    "birth_date": ["Tienes que tener al menos 14 años para registrarte."]
  }
}
```

Los de reglas del negocio añaden `code`, un valor fijo para que la SPA decida qué hacer sin comparar textos:

```json
{
  "message": "Este listing ya no está disponible.",
  "code": "listing_not_available"
}
```

| Estado | Cuándo | Qué hace la SPA |
|---|---|---|
| `401` | No hay sesión o ha caducado | Lleva a iniciar sesión |
| `403` | Hay sesión, pero no permiso | Muestra el mensaje |
| `403` + `account_suspended` | Un moderador ha suspendido la cuenta. Puede llegar en cualquier ruta privada y la sesión se cierra | Informa de la suspensión y vuelve a la parte pública |
| `404` | No existe o ya no es visible | Página de «no encontrado» |
| `409` | La acción no encaja con el estado actual | Según `code` |
| `413` | La petición entera pesa demasiado | Avisa del tamaño de las fotos |
| `419` | Ha caducado la protección CSRF | Pide de nuevo la cookie y repite una vez |
| `422` | Datos no válidos | Muestra cada error junto a su campo, conservando lo escrito |
| `429` | Demasiados intentos | Pide esperar |

En cada ruta solo se detallan los errores propios. `401` y `account_suspended` valen para todas las privadas, y `422` para todas las que reciben datos.

## 2. Resumen de rutas

Todas llevan delante `/api`. **Acceso:** «pública» (también visitantes), «sesión» (usuario registrado) o «moderador».

| Método y ruta | Para qué | Acceso | Historia | Tarea |
|---|---|---|---|---|
| `GET /health` | Comprobar que la API funciona | Pública | — | T09 |
| `POST /register` | Crear cuenta | Pública | HU-01 | T15 |
| `POST /login` | Iniciar sesión | Pública | HU-02 | T18 |
| `POST /logout` | Cerrar sesión | Sesión | HU-02 | T18 |
| `GET /user` | Mis datos | Sesión | HU-02 | T09, T18 |
| `PATCH /user` | Editar mi perfil | Sesión | HU-11 | T32 |
| `GET /municipalities` | Buscar municipios | Pública | HU-01, HU-04 | T15 |
| `GET /plant-types` | Tipos de planta | Pública | HU-03, HU-04 | T22 |
| `GET /listings` | Explorar y filtrar | Pública | HU-04 | T38 |
| `GET /listings/{id}` | Ver un listing | Pública | HU-04 | T22 |
| `POST /listings` | Publicar | Sesión | HU-03 | T22 |
| `POST /listings/{id}/withdraw` | Retirar un listing mío | Sesión | HU-03 | T22 |
| `GET /user/listings` | Mis listings | Sesión | HU-03 | T22 |
| `GET /user/plants` | Mi jardín | Sesión | HU-05 | T20 |
| `POST /plants` | Añadir planta | Sesión | HU-05 | T20 |
| `PATCH /plants/{id}` | Editar planta | Sesión | HU-05 | T20 |
| `DELETE /plants/{id}` | Eliminar planta | Sesión | HU-05 | T20 |
| `POST /listings/{id}/proposals` | Proponer un intercambio | Sesión | HU-06 | T26 |
| `GET /proposals` | Mis intercambios | Sesión | HU-06, HU-07 | T26 |
| `GET /proposals/{id}` | Ver una propuesta | Sesión | HU-06, HU-07 | T26 |
| `POST /proposals/{id}/accept` | Aceptar | Sesión | HU-07 | T30 |
| `POST /proposals/{id}/reject` | Rechazar | Sesión | HU-07 | T30 |
| `POST /proposals/{id}/complete` | Confirmar que se ha hecho | Sesión | HU-08 | T33 |
| `POST /proposals/{id}/cancel` | Cancelar un intercambio aceptado | Sesión | HU-08 | T33 |
| `POST /proposals/{id}/rating` | Valorar a la otra persona | Sesión | HU-09 | T35 |
| `GET /users/{id}` | Perfil de un usuario | Sesión | HU-11 | T32 |
| `GET /users/{id}/plants` | Su jardín | Sesión | HU-11 | T32 |
| `GET /users/{id}/ratings` | Valoraciones que ha recibido | Sesión | HU-09, HU-11 | T35 |
| `GET /notifications` | Centro de avisos | Sesión | HU-10 | T36 |
| `POST /notifications/{id}/read` | Marcar un aviso como leído | Sesión | HU-10 | T36 |
| `POST /notifications/read-all` | Marcar todos como leídos | Sesión | HU-10 | T36 |
| `POST /broadcasting/auth` | Autorizar el canal en tiempo real | Sesión | HU-10, HU-14 | T36 |
| `GET /proposals/{id}/messages` | Leer la conversación | Sesión | HU-14 | T40 |
| `POST /proposals/{id}/messages` | Enviar un mensaje | Sesión | HU-14 | T40 |
| `POST /proposals/{id}/messages/read` | Marcar la conversación como leída | Sesión | HU-14 | T40 |
| `POST /reports` | Reportar | Sesión | HU-12 | T27 |
| `GET /moderation/reports` | Lista de reportes | Moderador | HU-13 | T29 |
| `GET /moderation/reports/{id}` | Ver un reporte y su historial | Moderador | HU-13 | T29 |
| `POST /moderation/reports/{id}/resolve` | Resolver un reporte | Moderador | HU-13 | T29 |
| `GET /moderation/users` | Usuarios suspendidos | Moderador | HU-13 | T29 |
| `POST /moderation/users/{id}/reactivate` | Reactivar a un usuario | Moderador | HU-13 | T29 |

`GET /health` devuelve `200` con `{"status": "ok", "database": "ok"}`, o `503` con `{"status": "error", "database": "error"}` si no conecta con la base de datos.

## 3. Registro y sesión (HU-01 y HU-02)

### `POST /register`

```json
{
  "name": "Lucía Martínez",
  "email": "lucia@example.com",
  "password": "hiedra-verde-22",
  "birth_date": "2001-05-20",
  "municipality_id": 30,
  "privacy_accepted": true
}
```

| Campo | Reglas |
|---|---|
| `name` | Obligatorio, máximo 60 caracteres. Es el nombre público; puede repetirse |
| `email` | Obligatorio, correo válido y sin registrar |
| `password` | Obligatorio, mínimo 8 caracteres |
| `birth_date` | Obligatoria. Hay que tener 14 años cumplidos |
| `municipality_id` | Obligatorio, un `id` de `GET /municipalities` |
| `privacy_accepted` | Obligatorio y `true` |

**`201`**: crea la cuenta, deja la sesión iniciada y devuelve el [usuario propio](#el-usuario-propio).

### `POST /login`

```json
{ "email": "lucia@example.com", "password": "hiedra-verde-22" }
```

**`200`**: el [usuario propio](#el-usuario-propio).

| Error | Cuándo |
|---|---|
| `422` + `invalid_credentials` | El correo o la contraseña no son correctos. No lleva `errors`, para no indicar cuál ha fallado |
| `403` + `account_suspended` | Los datos son correctos, pero la cuenta está suspendida |
| `429` | Más de 5 intentos fallidos en un minuto |

```json
{
  "message": "El correo o la contraseña no son correctos.",
  "code": "invalid_credentials"
}
```

### `POST /logout`

Sin cuerpo. **`204`** sin contenido.

### El usuario propio

Lo devuelven `POST /register`, `POST /login`, `GET /user` y `PATCH /user`. Es el único sitio donde salen el correo y la fecha de nacimiento.

```json
{
  "data": {
    "id": 7,
    "name": "Lucía Martínez",
    "email": "lucia@example.com",
    "birth_date": "2001-05-20",
    "role": "user",
    "photo_url": null,
    "bio": null,
    "municipality": { "id": 30, "name": "Murcia", "province": "Murcia" },
    "reputation": { "average": null, "completed_exchanges": 0 },
    "unread_notifications": 0,
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

`role` es `user` o `moderator`. `unread_notifications` vale `0` hasta que exista HU-10.

## 4. Datos de referencia

### `GET /municipalities?search=mur`

Para el campo de municipio con autocompletado. `search` es obligatorio, de 2 caracteres como mínimo, y no distingue tildes ni mayúsculas. Devuelve 20 resultados como máximo, sin paginar.

```json
{
  "data": [
    { "id": 30, "name": "Murcia", "province": "Murcia" }
  ]
}
```

### `GET /plant-types`

Todos, sin paginar, del más específico al más general. Si una planta encaja en varios, vale el primero de la lista.

```json
{
  "data": [
    { "id": 1, "name": "Acuáticas" },
    { "id": 2, "name": "Cactus y suculentas" },
    { "id": 3, "name": "Aromáticas" },
    { "id": 4, "name": "Huerto y frutales" },
    { "id": 5, "name": "Árboles y arbustos" },
    { "id": 6, "name": "Plantas de flor" },
    { "id": 7, "name": "Plantas de hoja" },
    { "id": 8, "name": "Otras" }
  ]
}
```

## 5. Listings (HU-03 y HU-04)

### El listing

```json
{
  "data": {
    "id": 15,
    "type": "offer",
    "format": "cutting",
    "species": "Monstera deliciosa",
    "plant_type": { "id": 7, "name": "Plantas de hoja" },
    "description": "Esqueje enraizado en agua, con dos hojas.",
    "photos": [
      { "id": 40, "photo_url": "http://localhost:8000/storage/listings/40.webp" }
    ],
    "status": "active",
    "municipality": { "id": 30, "name": "Murcia", "province": "Murcia" },
    "user": {
      "id": 7,
      "name": "Lucía Martínez",
      "photo_url": null,
      "reputation": { "average": 4.5, "completed_exchanges": 3 }
    },
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

| Campo | Valores |
|---|---|
| `type` | `offer`, `wanted` |
| `format` | `plant`, `cutting`, `seed` |
| `status` | `active`, `reserved` (propuesta aceptada), `completed`, `withdrawn` |

El municipio es el del perfil de quien publica: no se pide al publicar y, si cambia en el perfil, cambia en sus listings.

### `GET /listings`

Lista paginada de listings `active`, del más reciente al más antiguo. Los filtros son opcionales y se cumplen todos a la vez:

| Parámetro | Ejemplo |
|---|---|
| `municipality_id` | `30` |
| `plant_type_id` | `1` |
| `type` | `offer` |
| `page` | `2` |

Sin `municipality_id` devuelve los de **todas** las zonas. Para que un usuario con sesión vea primero su zona, la SPA envía el `municipality_id` de su perfil como filtro ya elegido, y así puede quitarlo.

Si nada cumple los filtros llega `200` con `"data": []`, y la SPA sugiere ampliar la búsqueda.

### `GET /listings/{id}`

**`200`**: el listing. Uno `withdrawn` da `404`, salvo a su dueño.

### `POST /listings`

Se envía como `multipart/form-data`:

| Campo | Reglas |
|---|---|
| `type` | Obligatorio: `offer` o `wanted` |
| `format` | Obligatorio: `plant`, `cutting` o `seed` |
| `species` | Obligatorio, texto de 120 caracteres como máximo |
| `plant_type_id` | Obligatorio, un `id` de `GET /plant-types` |
| `description` | Obligatoria, máximo 1000 caracteres |
| `photos[]` | De 1 a 5 fotos, 5 MB cada una |

**`201`**: el listing, en estado `active`.

Si la especie está en el catálogo de invasoras, `422` con el motivo en su campo. El servidor compara sin distinguir tildes ni mayúsculas, con el nombre científico y los comunes:

```json
{
  "message": "Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar.",
  "errors": {
    "species": ["Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar."]
  }
}
```

Los errores de una foto llegan con su posición, empezando en 0: `photos.0`, `photos.1`…

### `POST /listings/{id}/withdraw`

Sin cuerpo. **`200`**: el listing, ya `withdrawn`. Sus propuestas pendientes pasan a `rejected`.

| Error | Cuándo |
|---|---|
| `403` | El listing no es mío |
| `409` + `listing_not_active` | Está reservado, completado o ya retirado |

### `GET /user/listings`

Mis listings en cualquier estado, paginados. Admite `status` y `type` como filtros.

## 6. Mi jardín (HU-05)

### La planta

```json
{
  "data": {
    "id": 21,
    "name": "La del salón",
    "species": "Epipremnum aureum",
    "photo_url": "http://localhost:8000/storage/plants/21.webp",
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

### `GET /user/plants`

Mis plantas, paginadas, de la más reciente a la más antigua. Con el jardín vacío, `"data": []`.

### `POST /plants`

`multipart/form-data` con `name` (máximo 60 caracteres), `species` (máximo 120) y `photo`, los tres obligatorios. **`201`**: la planta.

### `PATCH /plants/{id}`

Los mismos campos, pero solo los que cambian. Con foto nueva se envía como `POST` con `_method=PATCH`. **`200`**: la planta. `403` si no es mía.

### `DELETE /plants/{id}`

**`204`** sin contenido.

| Error | Cuándo |
|---|---|
| `403` | La planta no es mía |
| `409` + `plant_in_proposal` | La he ofrecido en una propuesta pendiente o aceptada |

## 7. Propuestas e intercambios (HU-06 a HU-08)

```mermaid
stateDiagram-v2
    [*] --> pending: proponer
    pending --> accepted: acepta el propietario
    pending --> rejected: rechaza, acepta otra o retira el listing
    accepted --> completed: confirman las dos partes
    accepted --> cancelled: cancela una de las partes
```

### La propuesta

```json
{
  "data": {
    "id": 42,
    "status": "accepted",
    "message": "¿Te interesa un esqueje de poto?",
    "listing": {
      "id": 15,
      "type": "offer",
      "format": "cutting",
      "species": "Monstera deliciosa",
      "photo_url": "http://localhost:8000/storage/listings/40.webp",
      "status": "reserved"
    },
    "offered": {
      "source": "plant",
      "id": 21,
      "species": "Epipremnum aureum",
      "photo_url": "http://localhost:8000/storage/plants/21.webp"
    },
    "owner": { "id": 7, "name": "Lucía Martínez", "photo_url": null, "reputation": { "average": 4.5, "completed_exchanges": 3 } },
    "proposer": { "id": 9, "name": "Pablo Ruiz", "photo_url": null, "reputation": { "average": null, "completed_exchanges": 0 } },
    "confirmations": { "owner": true, "proposer": false },
    "can_rate": false,
    "my_rating": null,
    "unread_messages": 0,
    "created_at": "2027-01-16T10:00:00.000000Z",
    "accepted_at": "2027-01-16T12:00:00.000000Z",
    "completed_at": null,
    "cancelled_at": null,
    "cancelled_by_id": null
  }
}
```

- `offered.source` es `plant` (de «Mi jardín») o `listing`, y `offered.id` es el de esa planta o ese listing.
- `confirmations` dice quién ha pulsado «Marcar como completado». Ahí se ve si falta la otra parte.
- `cancelled_by_id` es el `id` del usuario que canceló, o `null`.
- `can_rate` es `true` si está completada y aún no he valorado.
- `unread_messages` vale `0` hasta que exista HU-14.

### `POST /listings/{id}/proposals`

Se envía **uno** de los dos campos de lo que se ofrece, y el mensaje si se quiere:

```json
{
  "offered_plant_id": 21,
  "message": "¿Te interesa un esqueje de poto?"
}
```

| Campo | Reglas |
|---|---|
| `offered_plant_id` | Una planta de mi jardín |
| `offered_listing_id` | Un listing mío, `active` y de tipo `offer` |
| `message` | Opcional, máximo 500 caracteres |

**`201`**: la propuesta, en estado `pending`.

| Error | Cuándo | Qué hace la SPA |
|---|---|---|
| `403` | El listing es mío | No debería mostrar el botón |
| `409` + `listing_not_available` | Ya está reservado, completado o retirado | Informa y vuelve al listado |
| `409` + `duplicate_proposal` | Ya tengo una pendiente para ese listing | Informa y enlaza la existente |
| `422` en `offered_plant_id` | La planta ofrecida es de una especie invasora | Muestra el motivo |

```json
{
  "message": "Ya tienes una propuesta pendiente para este listing.",
  "code": "duplicate_proposal",
  "proposal_id": 42
}
```

Si no hay nada que ofrecer (`GET /user/plants` y `GET /user/listings?status=active&type=offer` llegan vacías), la SPA sugiere publicar un listing o añadir una planta.

### `GET /proposals`

Lista paginada de mis propuestas, de la más reciente a la más antigua.

| Parámetro | Valores |
|---|---|
| `box` | `received` (sobre mis listings) o `sent`. Sin él, todas |
| `status` | `pending`, `accepted`, `rejected`, `completed` o `cancelled` |

### `GET /proposals/{id}`

**`200`**: la propuesta. `403` si no soy una de las dos partes.

### `POST /proposals/{id}/accept` y `POST /proposals/{id}/reject`

Sin cuerpo. Solo el propietario del listing. **`200`**: la propuesta actualizada.

Al aceptar, el listing pasa a `reserved` y las demás propuestas pendientes sobre él, a `rejected`. Si a cambio se ofrecía un listing, le ocurre lo mismo.

| Error | Cuándo |
|---|---|
| `403` | No soy el propietario del listing |
| `409` + `proposal_not_pending` | Ya se había aceptado o rechazado |
| `409` + `offer_not_available` | Solo al aceptar: el listing que se ofrecía a cambio ya no está activo |

### `POST /proposals/{id}/complete`

Sin cuerpo. Cualquiera de las dos partes. **`200`**: la propuesta actualizada.

- Con la primera confirmación sigue `accepted` y cambia `confirmations`. Repetirla no tiene efecto.
- Con la segunda pasa a `completed`, y sus listings también.

| Error | Cuándo |
|---|---|
| `403` | No soy una de las dos partes |
| `409` + `proposal_not_accepted` | La propuesta no está `accepted` |

### `POST /proposals/{id}/cancel`

Sin cuerpo. Cualquiera de las dos partes, por ejemplo si la otra no se presenta. Se puede mientras no hayan confirmado las dos, aunque ya lo haya hecho una. **`200`**: la propuesta, ya `cancelled`.

- Los listings que estaban `reserved` por ella vuelven a `active` y aparecen de nuevo en las búsquedas.
- Las propuestas que se rechazaron al aceptarla siguen `rejected`, pero esas personas pueden volver a proponer.
- Se avisa a la otra parte. Un intercambio cancelado no se puede valorar ni cuenta para la reputación.

No se puede deshacer, así que la SPA pide confirmación antes.

| Error | Cuándo |
|---|---|
| `403` | No soy una de las dos partes |
| `409` + `proposal_not_accepted` | La propuesta no está `accepted` |

## 8. Valoraciones (HU-09)

### `POST /proposals/{id}/rating`

```json
{ "stars": 5, "comment": "Puntual y la planta estaba perfecta." }
```

`stars` es un entero de 1 a 5. `comment` es opcional, de 500 caracteres como máximo. **`201`**:

```json
{
  "data": {
    "id": 3,
    "stars": 5,
    "comment": "Puntual y la planta estaba perfecta.",
    "author": { "id": 9, "name": "Pablo Ruiz", "photo_url": null },
    "created_at": "2027-01-20T18:00:00.000000Z"
  }
}
```

Es el mismo objeto que llega en `my_rating`.

| Error | Cuándo |
|---|---|
| `403` | No soy una de las dos partes |
| `409` + `proposal_not_completed` | El intercambio no está completado |
| `409` + `already_rated` | Ya lo he valorado |

### `GET /users/{id}/ratings`

Las que ha recibido, paginadas, de la más reciente a la más antigua.

### La reputación

`average` tiene un decimal, o es `null` si nadie le ha valorado: entonces se muestra «Nuevo en RaízSocial». `completed_exchanges` cuenta los completados, valorados o no.

## 9. Perfil (HU-11)

### `PATCH /user`

`name`, `photo`, `bio` (máximo 500 caracteres) y `municipality_id`; solo los que cambian. Con foto, `POST` con `_method=PATCH`. **`200`**: el [usuario propio](#el-usuario-propio).

### `GET /users/{id}`

```json
{
  "data": {
    "id": 7,
    "name": "Lucía Martínez",
    "photo_url": null,
    "bio": "Me encantan las plantas de interior.",
    "municipality": { "id": 30, "name": "Murcia", "province": "Murcia" },
    "reputation": { "average": 4.5, "completed_exchanges": 3 },
    "chat_proposal_id": 42,
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

`chat_proposal_id` es la propuesta más reciente entre esa persona y yo. Si es `null`, no se muestra la opción de chatear.

### `GET /users/{id}/plants`

Su jardín, paginado, con el mismo formato que [la planta](#la-planta).

## 10. Notificaciones y tiempo real (HU-10)

### `GET /notifications`

Lista paginada, de la más reciente a la más antigua. `meta` lleva además `unread`, para el contador.

```json
{
  "data": [
    {
      "id": "9d3f6c1e-6b1a-4f0e-9a51-2f6f0c1b7a10",
      "type": "proposal_received",
      "text": "Pablo Ruiz te propone un intercambio por tu Monstera deliciosa.",
      "proposal_id": 42,
      "read_at": null,
      "created_at": "2027-01-16T10:00:00.000000Z"
    }
  ],
  "links": { "first": "http://localhost:8000/api/notifications?page=1", "last": "http://localhost:8000/api/notifications?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1, "unread": 1 }
}
```

| `type` | Quién lo recibe |
|---|---|
| `proposal_received` | El propietario del listing |
| `proposal_accepted`, `proposal_rejected` | Quien propuso |
| `exchange_confirmed` | La parte que falta por confirmar |
| `exchange_completed` | La parte que confirmó primero |
| `exchange_cancelled` | La parte que no ha cancelado |
| `confirmation_reminder` | La parte que falta, a los 3 días |
| `report_resolved` | Quien envió el reporte |
| `moderation_notice` | El usuario avisado por un moderador |

Los dos últimos llevan `proposal_id` a `null`.

### `POST /notifications/{id}/read` y `POST /notifications/read-all`

Sin cuerpo. **`204`** sin contenido.

### Canal en tiempo real

La SPA escucha con Laravel Echo un único canal privado, `user.{id}`, con el `id` propio. Echo lo autoriza en `POST /broadcasting/auth`.

| Qué llega | Cómo se escucha | Contenido |
|---|---|---|
| Un aviso | `.notification(fn)` | El mismo objeto que en `GET /notifications` |
| Un mensaje de chat | `.listen('.message.new', fn)` | El mismo objeto que en [Chat](#11-chat-hu-14) |

```js
echo.private(`user.${user.id}`)
  .notification((notification) => addUnread(notification))
  .listen('.message.new', (message) => addMessage(message));
```

## 11. Chat (HU-14)

Cada propuesta tiene una conversación entre sus dos partes, en cualquier estado. A cualquier otra persona le da `403`. Solo texto, sin imágenes.

### `GET /proposals/{id}/messages`

Los 30 últimos, del más reciente al más antiguo. Para cargar los anteriores se envía `?before=` con el `id` del más antiguo que se tenga. No usa páginas, porque se desplazarían al llegar mensajes nuevos.

```json
{
  "data": [
    {
      "id": 88,
      "proposal_id": 42,
      "author_id": 9,
      "body": "¿Quedamos el sábado por la mañana?",
      "removed": false,
      "created_at": "2027-01-16T12:30:00.000000Z"
    }
  ],
  "meta": { "has_more": false }
}
```

Si un moderador retira un mensaje, `removed` es `true` y `body` es `null`.

### `POST /proposals/{id}/messages`

```json
{ "body": "¿Quedamos el sábado por la mañana?" }
```

Máximo 1000 caracteres. **`201`**: el mensaje, dentro de `data`.

### `POST /proposals/{id}/messages/read`

Sin cuerpo. Marca como leídos los que he recibido. **`204`** sin contenido.

## 12. Reportes (HU-12)

### `POST /reports`

```json
{
  "reported_type": "listing",
  "reported_id": 15,
  "reason": "fraud",
  "details": "La foto está copiada de una tienda."
}
```

| Campo | Reglas |
|---|---|
| `reported_type` | `listing`, `user` o `message` |
| `reported_id` | El `id` de lo que se reporta |
| `reason` | `spam`, `fraud`, `inappropriate_content`, `harassment`, `prohibited_species` o `other` |
| `details` | Opcional, máximo 500 caracteres |

**`201`**:

```json
{ "data": { "id": 5, "status": "pending", "created_at": "2027-01-17T09:00:00.000000Z" } }
```

| Error | Cuándo |
|---|---|
| `403` | Es contenido mío, o un mensaje de una conversación ajena |
| `409` + `duplicate_report` | Ya lo he reportado y sigue en revisión |

## 13. Moderación (HU-13)

A quien no sea moderador, todas estas rutas le dan `403`.

### `GET /moderation/reports`

Lista paginada, del más antiguo al más reciente.

| Parámetro | Valores |
|---|---|
| `status` | `pending` (por defecto) o `resolved` |
| `type` | `listing`, `user` o `message` |
| `from`, `to` | Fechas, por ejemplo `2027-01-01` |

```json
{
  "data": [
    {
      "id": 5,
      "status": "pending",
      "reported_type": "listing",
      "reported_id": 15,
      "reason": "fraud",
      "details": "La foto está copiada de una tienda.",
      "reporter": { "id": 9, "name": "Pablo Ruiz", "photo_url": null },
      "reported_user": { "id": 7, "name": "Lucía Martínez", "photo_url": null, "status": "active" },
      "resolution": null,
      "created_at": "2027-01-17T09:00:00.000000Z"
    }
  ],
  "links": { "first": "http://localhost:8000/api/moderation/reports?page=1", "last": "http://localhost:8000/api/moderation/reports?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1 }
}
```

`reported_user` es siempre una persona: el propio usuario, o quien publicó el listing o escribió el mensaje. Su `status` es `active` o `suspended`.

### `GET /moderation/reports/{id}`

El mismo objeto con dos campos más: `content` y `history`, los reportes anteriores sobre esa persona.

```json
{
  "data": {
    "id": 5,
    "status": "resolved",
    "reported_type": "listing",
    "reported_id": 15,
    "reason": "fraud",
    "details": "La foto está copiada de una tienda.",
    "reporter": { "id": 9, "name": "Pablo Ruiz", "photo_url": null },
    "reported_user": { "id": 7, "name": "Lucía Martínez", "photo_url": null, "status": "active" },
    "content": {
      "text": "Esqueje enraizado en agua, con dos hojas.",
      "photo_url": "http://localhost:8000/storage/listings/40.webp",
      "available": false
    },
    "history": [
      { "id": 2, "reason": "spam", "action": "warn", "created_at": "2027-01-10T09:00:00.000000Z" }
    ],
    "resolution": {
      "action": "remove_content",
      "note": "La foto pertenece a una tienda en línea.",
      "moderator": { "id": 1, "name": "Moderación", "photo_url": null },
      "resolved_at": "2027-01-17T11:00:00.000000Z"
    },
    "created_at": "2027-01-17T09:00:00.000000Z"
  }
}
```

`content` lleva la descripción y la foto del listing o del perfil, o el texto del mensaje. `available` es `false` si ya no está publicado. En `history`, `action` es `null` si aquel reporte sigue pendiente.

### `POST /moderation/reports/{id}/resolve`

```json
{ "action": "remove_content", "note": "La foto pertenece a una tienda en línea." }
```

| `action` | Efecto |
|---|---|
| `remove_content` | Retira el listing (y rechaza sus propuestas pendientes) u oculta el mensaje. No vale para reportes de usuario |
| `warn` | Envía un aviso al usuario reportado |
| `suspend` | Suspende al usuario reportado y cierra sus sesiones |
| `dismiss` | El reporte no procede |
| `already_removed` | Su autor ya había eliminado el contenido |

`note` es obligatoria, de 1000 caracteres como máximo. **`200`**: el reporte con su `resolution`. Se avisa a quien lo envió.

`409` + `report_already_resolved` si otro moderador se ha adelantado: la SPA avisa y recarga la lista.

### `GET /moderation/users?status=suspended`

Lista paginada para encontrar a quién reactivar. `status` es `suspended` (por defecto) o `active`, y `search` filtra por nombre.

```json
{
  "data": [
    { "id": 7, "name": "Lucía Martínez", "photo_url": null, "status": "suspended", "suspended_at": "2027-01-17T11:00:00.000000Z" }
  ],
  "links": { "first": "http://localhost:8000/api/moderation/users?page=1", "last": "http://localhost:8000/api/moderation/users?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1 }
}
```

### `POST /moderation/users/{id}/reactivate`

Sin cuerpo. **`200`**: el usuario con `status` a `active`, dentro de `data`. `409` + `user_not_suspended` si no estaba suspendido.

## 14. Decisiones del contrato

El backlog no concreta estos puntos. Así quedan en el contrato, y se pueden cambiar si el equipo prefiere otra cosa:

1. **El registro pide `name`.** HU-01 no lo menciona, pero los listings y perfiles lo muestran.
2. **`format` separado de `plant_type`.** HU-03 habla de «planta, esqueje o semilla» y también de «tipo de planta». Son dos datos: qué se entrega y de qué clase es.
3. **`species` es texto libre.** T13 solo carga el catálogo de invasoras, no uno con todas las especies.
4. **Solo se ofrece a cambio un listing de tipo `offer`.** Uno de `wanted` es algo que no se tiene.
5. **El listing ofrecido a cambio también se reserva** al aceptar. Si no, podría comprometerse dos veces.
6. **Tampoco se puede ofrecer una especie invasora desde «Mi jardín»**, para que no se esquive el bloqueo de HU-03.
7. **Los listings de un usuario suspendido no aparecen** en `GET /listings`, y su detalle da `404`.
8. **No se puede editar un listing**, solo retirarlo: HU-03 no lo pide.
9. **Tras un rechazo se puede volver a proponer.** HU-06 solo impide tener dos pendientes a la vez.
10. **Cualquiera de las dos partes puede cancelar** un intercambio aceptado (añadido a HU-08). Sin esto, si alguien no se presenta, el listing se quedaría `reserved` para siempre.
11. **Solo se bloquean las especies invasoras prohibidas en la Península,** sea cual sea el municipio del usuario. Las que solo se prohíben en Canarias o Baleares se pueden publicar. El modelo E-R explica cómo bloquearlas por región más adelante.

## 15. Correspondencia con la base de datos

La API y la base de datos usan los mismos nombres y valores, los del [modelo E-R](modelo_er_raizsocial.md). Solo cambian estos, porque la API no devuelve la columna tal cual:

| En la API | En la base de datos |
|---|---|
| `photo_url`, la dirección completa de una foto | `listing_photos.path`, `plants.photo` y `users.photo`: la ruta del fichero |
| `privacy_accepted`, al registrarse | `users.privacy_accepted_at`: cuándo la aceptó |
| `confirmations.owner` y `confirmations.proposer` | `proposals.owner_confirmed_at` y `proposals.proposer_confirmed_at` |
| `removed`, en un mensaje | `messages.removed_at` |
| `text` y `proposal_id`, en una notificación | Dentro del JSON de `notifications.data` |
| `resolution.note`, en un reporte | `reports.resolution_note` |
| `status` de un usuario: `active` o `suspended` | `users.suspended_at`: con fecha, está suspendido |

Los valores (`offer`, `pending`, `moderator`…) se guardan igual que se devuelven.
