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
- Rutas, campos y valores van en español, sin tildes y en `snake_case`. Se respetan los nombres propios de Laravel: `data`, `meta`, `links`, `message`, `errors`, `email`, `password` y `created_at`.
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

export const pedirCookieCsrf = () =>
  api.get('/sanctum/csrf-cookie', { baseURL: 'http://localhost:8000' });
```

3. Al cargar la SPA, `GET /usuario` dice si hay sesión: `200` con el usuario, o `401` si es un visitante.

### Errores

Todos llevan `message`, un texto en español que se puede mostrar. Los de validación (`422`) añaden `errors`, con los mensajes de cada campo:

```json
{
  "message": "Tienes que tener al menos 14 años para registrarte.",
  "errors": {
    "fecha_nacimiento": ["Tienes que tener al menos 14 años para registrarte."]
  }
}
```

Los de reglas del negocio añaden `codigo`, un valor fijo para que la SPA decida qué hacer sin comparar textos:

```json
{
  "message": "Este listing ya no está disponible.",
  "codigo": "listing_no_disponible"
}
```

| Estado | Cuándo | Qué hace la SPA |
|---|---|---|
| `401` | No hay sesión o ha caducado | Lleva a iniciar sesión |
| `403` | Hay sesión, pero no permiso | Muestra el mensaje |
| `403` + `cuenta_suspendida` | Un moderador ha suspendido la cuenta. Puede llegar en cualquier ruta privada y la sesión se cierra | Informa de la suspensión y vuelve a la parte pública |
| `404` | No existe o ya no es visible | Página de «no encontrado» |
| `409` | La acción no encaja con el estado actual | Según `codigo` |
| `413` | La petición entera pesa demasiado | Avisa del tamaño de las fotos |
| `419` | Ha caducado la protección CSRF | Pide de nuevo la cookie y repite una vez |
| `422` | Datos no válidos | Muestra cada error junto a su campo, conservando lo escrito |
| `429` | Demasiados intentos | Pide esperar |

En cada ruta solo se detallan los errores propios. `401` y `cuenta_suspendida` valen para todas las privadas, y `422` para todas las que reciben datos.

## 2. Resumen de rutas

Todas llevan delante `/api`. **Acceso:** «pública» (también visitantes), «sesión» (usuario registrado) o «moderador».

| Método y ruta | Para qué | Acceso | Historia | Tarea |
|---|---|---|---|---|
| `GET /health` | Comprobar que la API funciona | Pública | — | T09 |
| `POST /registro` | Crear cuenta | Pública | HU-01 | T15 |
| `POST /login` | Iniciar sesión | Pública | HU-02 | T18 |
| `POST /logout` | Cerrar sesión | Sesión | HU-02 | T18 |
| `GET /usuario` | Mis datos | Sesión | HU-02 | T09, T18 |
| `PATCH /usuario` | Editar mi perfil | Sesión | HU-11 | T32 |
| `GET /municipios` | Buscar municipios | Pública | HU-01, HU-04 | T15 |
| `GET /tipos-planta` | Tipos de planta | Pública | HU-03, HU-04 | T22 |
| `GET /listings` | Explorar y filtrar | Pública | HU-04 | T38 |
| `GET /listings/{id}` | Ver un listing | Pública | HU-04 | T22 |
| `POST /listings` | Publicar | Sesión | HU-03 | T22 |
| `POST /listings/{id}/retirar` | Retirar un listing mío | Sesión | HU-03 | T22 |
| `GET /usuario/listings` | Mis listings | Sesión | HU-03 | T22 |
| `GET /usuario/plantas` | Mi jardín | Sesión | HU-05 | T20 |
| `POST /plantas` | Añadir planta | Sesión | HU-05 | T20 |
| `PATCH /plantas/{id}` | Editar planta | Sesión | HU-05 | T20 |
| `DELETE /plantas/{id}` | Eliminar planta | Sesión | HU-05 | T20 |
| `POST /listings/{id}/propuestas` | Proponer un intercambio | Sesión | HU-06 | T26 |
| `GET /propuestas` | Mis intercambios | Sesión | HU-06, HU-07 | T26 |
| `GET /propuestas/{id}` | Ver una propuesta | Sesión | HU-06, HU-07 | T26 |
| `POST /propuestas/{id}/aceptar` | Aceptar | Sesión | HU-07 | T30 |
| `POST /propuestas/{id}/rechazar` | Rechazar | Sesión | HU-07 | T30 |
| `POST /propuestas/{id}/completar` | Confirmar que se ha hecho | Sesión | HU-08 | T33 |
| `POST /propuestas/{id}/cancelar` | Cancelar un intercambio aceptado | Sesión | HU-08 | T33 |
| `POST /propuestas/{id}/valoracion` | Valorar a la otra persona | Sesión | HU-09 | T35 |
| `GET /usuarios/{id}` | Perfil de un usuario | Sesión | HU-11 | T32 |
| `GET /usuarios/{id}/plantas` | Su jardín | Sesión | HU-11 | T32 |
| `GET /usuarios/{id}/valoraciones` | Valoraciones que ha recibido | Sesión | HU-09, HU-11 | T35 |
| `GET /notificaciones` | Centro de avisos | Sesión | HU-10 | T36 |
| `POST /notificaciones/{id}/leer` | Marcar un aviso como leído | Sesión | HU-10 | T36 |
| `POST /notificaciones/leer-todas` | Marcar todos como leídos | Sesión | HU-10 | T36 |
| `POST /broadcasting/auth` | Autorizar el canal en tiempo real | Sesión | HU-10, HU-14 | T36 |
| `GET /propuestas/{id}/mensajes` | Leer la conversación | Sesión | HU-14 | T40 |
| `POST /propuestas/{id}/mensajes` | Enviar un mensaje | Sesión | HU-14 | T40 |
| `POST /propuestas/{id}/mensajes/leer` | Marcar la conversación como leída | Sesión | HU-14 | T40 |
| `POST /reportes` | Reportar | Sesión | HU-12 | T27 |
| `GET /moderacion/reportes` | Lista de reportes | Moderador | HU-13 | T29 |
| `GET /moderacion/reportes/{id}` | Ver un reporte y su historial | Moderador | HU-13 | T29 |
| `POST /moderacion/reportes/{id}/resolver` | Resolver un reporte | Moderador | HU-13 | T29 |
| `GET /moderacion/usuarios` | Usuarios suspendidos | Moderador | HU-13 | T29 |
| `POST /moderacion/usuarios/{id}/reactivar` | Reactivar a un usuario | Moderador | HU-13 | T29 |

`GET /health` devuelve `200` con `{"status": "ok", "database": "ok"}`, o `503` con `{"status": "error", "database": "error"}` si no conecta con la base de datos.

## 3. Registro y sesión (HU-01 y HU-02)

### `POST /registro`

```json
{
  "nombre": "Lucía Martínez",
  "email": "lucia@example.com",
  "password": "hiedra-verde-22",
  "fecha_nacimiento": "2001-05-20",
  "municipio_id": 30,
  "acepta_privacidad": true
}
```

| Campo | Reglas |
|---|---|
| `nombre` | Obligatorio, máximo 60 caracteres. Es el nombre público; puede repetirse |
| `email` | Obligatorio, correo válido y sin registrar |
| `password` | Obligatorio, mínimo 8 caracteres |
| `fecha_nacimiento` | Obligatoria. Hay que tener 14 años cumplidos |
| `municipio_id` | Obligatorio, un `id` de `GET /municipios` |
| `acepta_privacidad` | Obligatorio y `true` |

**`201`**: crea la cuenta, deja la sesión iniciada y devuelve el [usuario propio](#el-usuario-propio).

### `POST /login`

```json
{ "email": "lucia@example.com", "password": "hiedra-verde-22" }
```

**`200`**: el [usuario propio](#el-usuario-propio).

| Error | Cuándo |
|---|---|
| `422` + `credenciales_incorrectas` | El correo o la contraseña no son correctos. No lleva `errors`, para no indicar cuál ha fallado |
| `403` + `cuenta_suspendida` | Los datos son correctos, pero la cuenta está suspendida |
| `429` | Más de 5 intentos fallidos en un minuto |

```json
{
  "message": "El correo o la contraseña no son correctos.",
  "codigo": "credenciales_incorrectas"
}
```

### `POST /logout`

Sin cuerpo. **`204`** sin contenido.

### El usuario propio

Lo devuelven `POST /registro`, `POST /login`, `GET /usuario` y `PATCH /usuario`. Es el único sitio donde salen el correo y la fecha de nacimiento.

```json
{
  "data": {
    "id": 7,
    "nombre": "Lucía Martínez",
    "email": "lucia@example.com",
    "fecha_nacimiento": "2001-05-20",
    "rol": "usuario",
    "foto_url": null,
    "descripcion": null,
    "municipio": { "id": 30, "nombre": "Murcia", "provincia": "Murcia" },
    "reputacion": { "media": null, "intercambios_completados": 0 },
    "notificaciones_no_leidas": 0,
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

`rol` es `usuario` o `moderador`. `notificaciones_no_leidas` vale `0` hasta que exista HU-10.

## 4. Datos de referencia

### `GET /municipios?buscar=mur`

Para el campo de municipio con autocompletado. `buscar` es obligatorio, de 2 caracteres como mínimo, y no distingue tildes ni mayúsculas. Devuelve 20 resultados como máximo, sin paginar.

```json
{
  "data": [
    { "id": 30, "nombre": "Murcia", "provincia": "Murcia" }
  ]
}
```

### `GET /tipos-planta`

Todos, sin paginar. Los valores definitivos los fija T13.

```json
{
  "data": [
    { "id": 1, "nombre": "Interior" },
    { "id": 2, "nombre": "Cactus y suculentas" }
  ]
}
```

## 5. Listings (HU-03 y HU-04)

### El listing

```json
{
  "data": {
    "id": 15,
    "tipo": "ofrezco",
    "formato": "esqueje",
    "especie": "Monstera deliciosa",
    "tipo_planta": { "id": 1, "nombre": "Interior" },
    "descripcion": "Esqueje enraizado en agua, con dos hojas.",
    "fotos": [
      { "id": 40, "foto_url": "http://localhost:8000/storage/listings/40.webp" }
    ],
    "estado": "activo",
    "municipio": { "id": 30, "nombre": "Murcia", "provincia": "Murcia" },
    "usuario": {
      "id": 7,
      "nombre": "Lucía Martínez",
      "foto_url": null,
      "reputacion": { "media": 4.5, "intercambios_completados": 3 }
    },
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

| Campo | Valores |
|---|---|
| `tipo` | `ofrezco`, `busco` |
| `formato` | `planta`, `esqueje`, `semilla` |
| `estado` | `activo`, `reservado` (propuesta aceptada), `completado`, `retirado` |

El municipio es el del perfil de quien publica: no se pide al publicar y, si cambia en el perfil, cambia en sus listings.

### `GET /listings`

Lista paginada de listings `activo`, del más reciente al más antiguo. Los filtros son opcionales y se cumplen todos a la vez:

| Parámetro | Ejemplo |
|---|---|
| `municipio_id` | `30` |
| `tipo_planta_id` | `1` |
| `tipo` | `ofrezco` |
| `page` | `2` |

Sin `municipio_id` devuelve los de **todas** las zonas. Para que un usuario con sesión vea primero su zona, la SPA envía el `municipio_id` de su perfil como filtro ya elegido, y así puede quitarlo.

Si nada cumple los filtros llega `200` con `"data": []`, y la SPA sugiere ampliar la búsqueda.

### `GET /listings/{id}`

**`200`**: el listing. Uno `retirado` da `404`, salvo a su dueño.

### `POST /listings`

Se envía como `multipart/form-data`:

| Campo | Reglas |
|---|---|
| `tipo` | Obligatorio: `ofrezco` o `busco` |
| `formato` | Obligatorio: `planta`, `esqueje` o `semilla` |
| `especie` | Obligatorio, texto de 120 caracteres como máximo |
| `tipo_planta_id` | Obligatorio, un `id` de `GET /tipos-planta` |
| `descripcion` | Obligatoria, máximo 1000 caracteres |
| `fotos[]` | De 1 a 5 fotos, 5 MB cada una |

**`201`**: el listing, en estado `activo`.

Si la especie está en el catálogo de invasoras, `422` con el motivo en su campo. El servidor compara sin distinguir tildes ni mayúsculas, con el nombre científico y los comunes:

```json
{
  "message": "Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar.",
  "errors": {
    "especie": ["Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar."]
  }
}
```

Los errores de una foto llegan con su posición, empezando en 0: `fotos.0`, `fotos.1`…

### `POST /listings/{id}/retirar`

Sin cuerpo. **`200`**: el listing, ya `retirado`. Sus propuestas pendientes pasan a `rechazada`.

| Error | Cuándo |
|---|---|
| `403` | El listing no es mío |
| `409` + `listing_no_activo` | Está reservado, completado o ya retirado |

### `GET /usuario/listings`

Mis listings en cualquier estado, paginados. Admite `estado` y `tipo` como filtros.

## 6. Mi jardín (HU-05)

### La planta

```json
{
  "data": {
    "id": 21,
    "nombre": "La del salón",
    "especie": "Epipremnum aureum",
    "foto_url": "http://localhost:8000/storage/plantas/21.webp",
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

### `GET /usuario/plantas`

Mis plantas, paginadas, de la más reciente a la más antigua. Con el jardín vacío, `"data": []`.

### `POST /plantas`

`multipart/form-data` con `nombre` (máximo 60 caracteres), `especie` (máximo 120) y `foto`, los tres obligatorios. **`201`**: la planta.

### `PATCH /plantas/{id}`

Los mismos campos, pero solo los que cambian. Con foto nueva se envía como `POST` con `_method=PATCH`. **`200`**: la planta. `403` si no es mía.

### `DELETE /plantas/{id}`

**`204`** sin contenido.

| Error | Cuándo |
|---|---|
| `403` | La planta no es mía |
| `409` + `planta_en_propuesta` | La he ofrecido en una propuesta pendiente o aceptada |

## 7. Propuestas e intercambios (HU-06 a HU-08)

```mermaid
stateDiagram-v2
    [*] --> pendiente: proponer
    pendiente --> aceptada: acepta el propietario
    pendiente --> rechazada: rechaza, acepta otra o retira el listing
    aceptada --> completada: confirman las dos partes
    aceptada --> cancelada: cancela una de las partes
```

### La propuesta

```json
{
  "data": {
    "id": 42,
    "estado": "aceptada",
    "mensaje": "¿Te interesa un esqueje de poto?",
    "listing": {
      "id": 15,
      "tipo": "ofrezco",
      "formato": "esqueje",
      "especie": "Monstera deliciosa",
      "foto_url": "http://localhost:8000/storage/listings/40.webp",
      "estado": "reservado"
    },
    "ofrece": {
      "origen": "planta",
      "id": 21,
      "especie": "Epipremnum aureum",
      "foto_url": "http://localhost:8000/storage/plantas/21.webp"
    },
    "propietario": { "id": 7, "nombre": "Lucía Martínez", "foto_url": null, "reputacion": { "media": 4.5, "intercambios_completados": 3 } },
    "proponente": { "id": 9, "nombre": "Pablo Ruiz", "foto_url": null, "reputacion": { "media": null, "intercambios_completados": 0 } },
    "confirmaciones": { "propietario": true, "proponente": false },
    "puede_valorar": false,
    "mi_valoracion": null,
    "mensajes_no_leidos": 0,
    "created_at": "2027-01-16T10:00:00.000000Z",
    "aceptada_at": "2027-01-16T12:00:00.000000Z",
    "completada_at": null,
    "cancelada_at": null,
    "cancelada_por_id": null
  }
}
```

- `ofrece.origen` es `planta` (de «Mi jardín») o `listing`, y `ofrece.id` es el de esa planta o ese listing.
- `confirmaciones` dice quién ha pulsado «Marcar como completado». Ahí se ve si falta la otra parte.
- `cancelada_por_id` es el `id` del usuario que canceló, o `null`.
- `puede_valorar` es `true` si está completada y aún no he valorado.
- `mensajes_no_leidos` vale `0` hasta que exista HU-14.

### `POST /listings/{id}/propuestas`

Se envía **uno** de los dos campos de lo que se ofrece, y el mensaje si se quiere:

```json
{
  "planta_ofrecida_id": 21,
  "mensaje": "¿Te interesa un esqueje de poto?"
}
```

| Campo | Reglas |
|---|---|
| `planta_ofrecida_id` | Una planta de mi jardín |
| `listing_ofrecido_id` | Un listing mío, `activo` y de tipo `ofrezco` |
| `mensaje` | Opcional, máximo 500 caracteres |

**`201`**: la propuesta, en estado `pendiente`.

| Error | Cuándo | Qué hace la SPA |
|---|---|---|
| `403` | El listing es mío | No debería mostrar el botón |
| `409` + `listing_no_disponible` | Ya está reservado, completado o retirado | Informa y vuelve al listado |
| `409` + `propuesta_duplicada` | Ya tengo una pendiente para ese listing | Informa y enlaza la existente |
| `422` en `planta_ofrecida_id` | La planta ofrecida es de una especie invasora | Muestra el motivo |

```json
{
  "message": "Ya tienes una propuesta pendiente para este listing.",
  "codigo": "propuesta_duplicada",
  "propuesta_id": 42
}
```

Si no hay nada que ofrecer (`GET /usuario/plantas` y `GET /usuario/listings?estado=activo&tipo=ofrezco` llegan vacías), la SPA sugiere publicar un listing o añadir una planta.

### `GET /propuestas`

Lista paginada de mis propuestas, de la más reciente a la más antigua.

| Parámetro | Valores |
|---|---|
| `bandeja` | `recibidas` (sobre mis listings) o `enviadas`. Sin él, todas |
| `estado` | `pendiente`, `aceptada`, `rechazada`, `completada` o `cancelada` |

### `GET /propuestas/{id}`

**`200`**: la propuesta. `403` si no soy una de las dos partes.

### `POST /propuestas/{id}/aceptar` y `POST /propuestas/{id}/rechazar`

Sin cuerpo. Solo el propietario del listing. **`200`**: la propuesta actualizada.

Al aceptar, el listing pasa a `reservado` y las demás propuestas pendientes sobre él, a `rechazada`. Si a cambio se ofrecía un listing, le ocurre lo mismo.

| Error | Cuándo |
|---|---|
| `403` | No soy el propietario del listing |
| `409` + `propuesta_no_pendiente` | Ya se había aceptado o rechazado |
| `409` + `oferta_no_disponible` | Solo al aceptar: el listing que se ofrecía a cambio ya no está activo |

### `POST /propuestas/{id}/completar`

Sin cuerpo. Cualquiera de las dos partes. **`200`**: la propuesta actualizada.

- Con la primera confirmación sigue `aceptada` y cambia `confirmaciones`. Repetirla no tiene efecto.
- Con la segunda pasa a `completada`, y sus listings, a `completado`.

| Error | Cuándo |
|---|---|
| `403` | No soy una de las dos partes |
| `409` + `propuesta_no_aceptada` | La propuesta no está `aceptada` |

### `POST /propuestas/{id}/cancelar`

Sin cuerpo. Cualquiera de las dos partes, por ejemplo si la otra no se presenta. Se puede mientras no hayan confirmado las dos, aunque ya lo haya hecho una. **`200`**: la propuesta, ya `cancelada`.

- Los listings que estaban `reservado` por ella vuelven a `activo` y aparecen de nuevo en las búsquedas.
- Las propuestas que se rechazaron al aceptarla siguen `rechazada`, pero esas personas pueden volver a proponer.
- Se avisa a la otra parte. Un intercambio cancelado no se puede valorar ni cuenta para la reputación.

No se puede deshacer, así que la SPA pide confirmación antes.

| Error | Cuándo |
|---|---|
| `403` | No soy una de las dos partes |
| `409` + `propuesta_no_aceptada` | La propuesta no está `aceptada` |

## 8. Valoraciones (HU-09)

### `POST /propuestas/{id}/valoracion`

```json
{ "estrellas": 5, "comentario": "Puntual y la planta estaba perfecta." }
```

`estrellas` es un entero de 1 a 5. `comentario` es opcional, de 500 caracteres como máximo. **`201`**:

```json
{
  "data": {
    "id": 3,
    "estrellas": 5,
    "comentario": "Puntual y la planta estaba perfecta.",
    "autor": { "id": 9, "nombre": "Pablo Ruiz", "foto_url": null },
    "created_at": "2027-01-20T18:00:00.000000Z"
  }
}
```

Es el mismo objeto que llega en `mi_valoracion`.

| Error | Cuándo |
|---|---|
| `403` | No soy una de las dos partes |
| `409` + `propuesta_no_completada` | El intercambio no está completado |
| `409` + `ya_valorada` | Ya lo he valorado |

### `GET /usuarios/{id}/valoraciones`

Las que ha recibido, paginadas, de la más reciente a la más antigua.

### La reputación

`media` tiene un decimal, o es `null` si nadie le ha valorado: entonces se muestra «Nuevo en RaízSocial». `intercambios_completados` cuenta los completados, valorados o no.

## 9. Perfil (HU-11)

### `PATCH /usuario`

`nombre`, `foto`, `descripcion` (máximo 500 caracteres) y `municipio_id`; solo los que cambian. Con foto, `POST` con `_method=PATCH`. **`200`**: el [usuario propio](#el-usuario-propio).

### `GET /usuarios/{id}`

```json
{
  "data": {
    "id": 7,
    "nombre": "Lucía Martínez",
    "foto_url": null,
    "descripcion": "Me encantan las plantas de interior.",
    "municipio": { "id": 30, "nombre": "Murcia", "provincia": "Murcia" },
    "reputacion": { "media": 4.5, "intercambios_completados": 3 },
    "chat_propuesta_id": 42,
    "created_at": "2027-01-15T17:30:00.000000Z"
  }
}
```

`chat_propuesta_id` es la propuesta más reciente entre esa persona y yo. Si es `null`, no se muestra la opción de chatear.

### `GET /usuarios/{id}/plantas`

Su jardín, paginado, con el mismo formato que [la planta](#la-planta).

## 10. Notificaciones y tiempo real (HU-10)

### `GET /notificaciones`

Lista paginada, de la más reciente a la más antigua. `meta` lleva además `no_leidas`, para el contador.

```json
{
  "data": [
    {
      "id": "9d3f6c1e-6b1a-4f0e-9a51-2f6f0c1b7a10",
      "tipo": "propuesta_recibida",
      "texto": "Pablo Ruiz te propone un intercambio por tu Monstera deliciosa.",
      "propuesta_id": 42,
      "leida_at": null,
      "created_at": "2027-01-16T10:00:00.000000Z"
    }
  ],
  "links": { "first": "http://localhost:8000/api/notificaciones?page=1", "last": "http://localhost:8000/api/notificaciones?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1, "no_leidas": 1 }
}
```

| `tipo` | Quién lo recibe |
|---|---|
| `propuesta_recibida` | El propietario del listing |
| `propuesta_aceptada`, `propuesta_rechazada` | Quien propuso |
| `intercambio_confirmado` | La parte que falta por confirmar |
| `intercambio_completado` | La parte que confirmó primero |
| `intercambio_cancelado` | La parte que no ha cancelado |
| `recordatorio_confirmacion` | La parte que falta, a los 3 días |
| `reporte_resuelto` | Quien envió el reporte |
| `aviso_moderacion` | El usuario avisado por un moderador |

Los dos últimos llevan `propuesta_id` a `null`.

### `POST /notificaciones/{id}/leer` y `POST /notificaciones/leer-todas`

Sin cuerpo. **`204`** sin contenido.

### Canal en tiempo real

La SPA escucha con Laravel Echo un único canal privado, `usuario.{id}`, con el `id` propio. Echo lo autoriza en `POST /broadcasting/auth`.

| Qué llega | Cómo se escucha | Contenido |
|---|---|---|
| Un aviso | `.notification(fn)` | El mismo objeto que en `GET /notificaciones` |
| Un mensaje de chat | `.listen('.mensaje.nuevo', fn)` | El mismo objeto que en [Chat](#11-chat-hu-14) |

```js
echo.private(`usuario.${usuario.id}`)
  .notification((aviso) => sumarNoLeido(aviso))
  .listen('.mensaje.nuevo', (mensaje) => anadirMensaje(mensaje));
```

## 11. Chat (HU-14)

Cada propuesta tiene una conversación entre sus dos partes, en cualquier estado. A cualquier otra persona le da `403`. Solo texto, sin imágenes.

### `GET /propuestas/{id}/mensajes`

Los 30 últimos, del más reciente al más antiguo. Para cargar los anteriores se envía `?antes_de=` con el `id` del más antiguo que se tenga. No usa páginas, porque se desplazarían al llegar mensajes nuevos.

```json
{
  "data": [
    {
      "id": 88,
      "propuesta_id": 42,
      "autor_id": 9,
      "texto": "¿Quedamos el sábado por la mañana?",
      "retirado": false,
      "created_at": "2027-01-16T12:30:00.000000Z"
    }
  ],
  "meta": { "hay_mas": false }
}
```

Si un moderador retira un mensaje, `retirado` es `true` y `texto` es `null`.

### `POST /propuestas/{id}/mensajes`

```json
{ "texto": "¿Quedamos el sábado por la mañana?" }
```

Máximo 1000 caracteres. **`201`**: el mensaje, dentro de `data`.

### `POST /propuestas/{id}/mensajes/leer`

Sin cuerpo. Marca como leídos los que he recibido. **`204`** sin contenido.

## 12. Reportes (HU-12)

### `POST /reportes`

```json
{
  "reportado_tipo": "listing",
  "reportado_id": 15,
  "motivo": "fraude",
  "detalle": "La foto está copiada de una tienda."
}
```

| Campo | Reglas |
|---|---|
| `reportado_tipo` | `listing`, `usuario` o `mensaje` |
| `reportado_id` | El `id` de lo que se reporta |
| `motivo` | `spam`, `fraude`, `contenido_inapropiado`, `acoso`, `especie_prohibida` u `otro` |
| `detalle` | Opcional, máximo 500 caracteres |

**`201`**:

```json
{ "data": { "id": 5, "estado": "pendiente", "created_at": "2027-01-17T09:00:00.000000Z" } }
```

| Error | Cuándo |
|---|---|
| `403` | Es contenido mío, o un mensaje de una conversación ajena |
| `409` + `reporte_duplicado` | Ya lo he reportado y sigue en revisión |

## 13. Moderación (HU-13)

A quien no sea moderador, todas estas rutas le dan `403`.

### `GET /moderacion/reportes`

Lista paginada, del más antiguo al más reciente.

| Parámetro | Valores |
|---|---|
| `estado` | `pendiente` (por defecto) o `resuelto` |
| `tipo` | `listing`, `usuario` o `mensaje` |
| `desde`, `hasta` | Fechas, por ejemplo `2027-01-01` |

```json
{
  "data": [
    {
      "id": 5,
      "estado": "pendiente",
      "reportado_tipo": "listing",
      "reportado_id": 15,
      "motivo": "fraude",
      "detalle": "La foto está copiada de una tienda.",
      "denunciante": { "id": 9, "nombre": "Pablo Ruiz", "foto_url": null },
      "usuario_reportado": { "id": 7, "nombre": "Lucía Martínez", "foto_url": null, "estado": "activo" },
      "resolucion": null,
      "created_at": "2027-01-17T09:00:00.000000Z"
    }
  ],
  "links": { "first": "http://localhost:8000/api/moderacion/reportes?page=1", "last": "http://localhost:8000/api/moderacion/reportes?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1 }
}
```

`usuario_reportado` es siempre una persona: el propio usuario, o quien publicó el listing o escribió el mensaje. Su `estado` es `activo` o `suspendido`.

### `GET /moderacion/reportes/{id}`

El mismo objeto con dos campos más: `contenido` e `historial`, los reportes anteriores sobre esa persona.

```json
{
  "data": {
    "id": 5,
    "estado": "resuelto",
    "reportado_tipo": "listing",
    "reportado_id": 15,
    "motivo": "fraude",
    "detalle": "La foto está copiada de una tienda.",
    "denunciante": { "id": 9, "nombre": "Pablo Ruiz", "foto_url": null },
    "usuario_reportado": { "id": 7, "nombre": "Lucía Martínez", "foto_url": null, "estado": "activo" },
    "contenido": {
      "texto": "Esqueje enraizado en agua, con dos hojas.",
      "foto_url": "http://localhost:8000/storage/listings/40.webp",
      "disponible": false
    },
    "historial": [
      { "id": 2, "motivo": "spam", "accion": "avisar", "created_at": "2027-01-10T09:00:00.000000Z" }
    ],
    "resolucion": {
      "accion": "retirar_contenido",
      "nota": "La foto pertenece a una tienda en línea.",
      "moderador": { "id": 1, "nombre": "Moderación", "foto_url": null },
      "resuelto_at": "2027-01-17T11:00:00.000000Z"
    },
    "created_at": "2027-01-17T09:00:00.000000Z"
  }
}
```

`contenido` lleva la descripción y la foto del listing o del perfil, o el texto del mensaje. `disponible` es `false` si ya no está publicado. En `historial`, `accion` es `null` si aquel reporte sigue pendiente.

### `POST /moderacion/reportes/{id}/resolver`

```json
{ "accion": "retirar_contenido", "nota": "La foto pertenece a una tienda en línea." }
```

| `accion` | Efecto |
|---|---|
| `retirar_contenido` | Retira el listing (y rechaza sus propuestas pendientes) u oculta el mensaje. No vale para reportes de usuario |
| `avisar` | Envía un aviso al usuario reportado |
| `suspender` | Suspende al usuario reportado y cierra sus sesiones |
| `descartar` | El reporte no procede |
| `sin_objeto` | Su autor ya había eliminado el contenido |

`nota` es obligatoria, de 1000 caracteres como máximo. **`200`**: el reporte con su `resolucion`. Se avisa a quien lo envió.

`409` + `reporte_ya_resuelto` si otro moderador se ha adelantado: la SPA avisa y recarga la lista.

### `GET /moderacion/usuarios?estado=suspendido`

Lista paginada para encontrar a quién reactivar. `estado` es `suspendido` (por defecto) o `activo`, y `buscar` filtra por nombre.

```json
{
  "data": [
    { "id": 7, "nombre": "Lucía Martínez", "foto_url": null, "estado": "suspendido", "suspendido_at": "2027-01-17T11:00:00.000000Z" }
  ],
  "links": { "first": "http://localhost:8000/api/moderacion/usuarios?page=1", "last": "http://localhost:8000/api/moderacion/usuarios?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "last_page": 1, "per_page": 12, "total": 1 }
}
```

### `POST /moderacion/usuarios/{id}/reactivar`

Sin cuerpo. **`200`**: el usuario con `estado` a `activo`, dentro de `data`. `409` + `usuario_no_suspendido` si no estaba suspendido.

## 14. Decisiones del contrato

El backlog no concreta estos puntos. Así quedan en el contrato, y se pueden cambiar si el equipo prefiere otra cosa:

1. **El registro pide `nombre`.** HU-01 no lo menciona, pero los listings y perfiles lo muestran.
2. **`formato` separado de `tipo_planta`.** HU-03 habla de «planta, esqueje o semilla» y también de «tipo de planta». Son dos datos: qué se entrega y de qué clase es.
3. **`especie` es texto libre.** T13 solo carga el catálogo de invasoras, no uno con todas las especies.
4. **Solo se ofrece a cambio un listing de tipo `ofrezco`.** Uno de `busco` es algo que no se tiene.
5. **El listing ofrecido a cambio también se reserva** al aceptar. Si no, podría comprometerse dos veces.
6. **Tampoco se puede ofrecer una especie invasora desde «Mi jardín»**, para que no se esquive el bloqueo de HU-03.
7. **Los listings de un usuario suspendido no aparecen** en `GET /listings`, y su detalle da `404`.
8. **No se puede editar un listing**, solo retirarlo: HU-03 no lo pide.
9. **Tras un rechazo se puede volver a proponer.** HU-06 solo impide tener dos pendientes a la vez.
10. **Cualquiera de las dos partes puede cancelar** un intercambio aceptado (añadido a HU-08). Sin esto, si alguien no se presenta, el listing se quedaría `reservado` para siempre.

## 15. Correspondencia con la base de datos

Las tablas y columnas están en inglés, como se describe en el [modelo E-R](modelo_er_raizsocial.md). **Este contrato no cambia:** las rutas, los campos y los valores siguen en español, así que la SPA no tiene que adaptar nada.

| En la API | En la base de datos |
|---|---|
| Usuario: `nombre`, `fecha_nacimiento`, `municipio_id`, `rol` | `users`: `name`, `birth_date`, `municipality_id`, `role` |
| Municipio: `nombre`, `provincia` | `municipalities`: `name`, `province` |
| Tipo de planta: `nombre` | `plant_types`: `name` |
| Listing: `tipo`, `formato`, `especie`, `tipo_planta_id`, `descripcion`, `estado` | `listings`: `type`, `format`, `species`, `plant_type_id`, `description`, `status` |
| Foto de un listing: `foto_url` | `listing_photos`: `path` |
| Propuesta: `planta_ofrecida_id`, `listing_ofrecido_id`, `mensaje`, `estado` | `proposals`: `offered_plant_id`, `offered_listing_id`, `message`, `status` |
| Notificación: `tipo`, `texto`, `propuesta_id`, `leida_at` | `notifications`: `type`, `text` y `proposal_id` (dentro de `data`), `read_at` |

Los nombres se convierten en dos sitios:

- **Al recibir datos,** en el controlador: `'species' => $request->validated('especie')`. No se pueden pasar los datos validados directamente al modelo, porque sus nombres no coinciden con las columnas.
- **Al responder,** en los Resources: `'especie' => $this->species`.

**Por qué se hace así:**

- La base de datos sigue las convenciones de Laravel, que deduce las tablas y las claves foráneas a partir de nombres en inglés.
- El contrato se mantiene en español para no obligar a cambiar el frontend ni la documentación ya acordada.
- Los valores guardados (`ofrezco`, `pendiente`, `moderador`) también siguen en español, porque la API los devuelve tal cual.
