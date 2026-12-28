# Modelo Entidad-Relación de RaízSocial

Proyecto intermodular de DAW · Red social de intercambio de esquejes · Versión 2.0

## 1. Alcance

Este modelo recoge los datos que necesitan las historias HU-01 a HU-14 del [Product Backlog](../BACKLOG.md) y el [contrato de la API](api.md). Tiene 12 entidades en seis bloques:

- **Usuarios:** cuentas y municipios.
- **Plantas:** «Mi jardín», tipos de planta y catálogo de especies invasoras.
- **Listings:** anuncios «ofrezco» o «busco» y sus fotos.
- **Intercambio:** propuestas, doble confirmación y valoraciones.
- **Comunicación:** chat y notificaciones.
- **Moderación:** reportes y su resolución.

Lo que el backlog no recoge está en la sección 9.

## 2. Cambios respecto a la versión 1.0

La versión 1.0 tenía 25 entidades y se centraba en la red social. Esta se ajusta al alcance acordado. La anterior se conserva en el historial de Git (commit `498d8e1`).

| Versión 1.0 | Versión 2.0 | Motivo |
|---|---|---|
| `Usuario`, `Moderador`, `Administrador` | `users`, con `role` | Los subtipos no tenían datos propios relevantes, y el backlog no define administradores |
| `zona_ubicacion` (texto libre) | `municipalities` | Hay que filtrar por zona, y con texto libre no es fiable |
| `Post` | `listings` | Solo quedan las ofertas y las solicitudes |
| `Post_Ejemplar`, `Post_Especie_Buscada` | Campos de `listings` | Cada listing trata de una sola especie |
| `Familia_Planta`, `Especie_Planta` | Campo `species` y tabla `plant_types` | El contrato define la especie como texto libre |
| `Ejemplar_Planta` | `plants` | Es la planta de «Mi jardín» |
| `Intercambio`, `Intercambio_Ejemplar` | `proposals` | Se ofrece una sola cosa a cambio: una planta o un listing |
| `Confirmacion_Intercambio` | Dos fechas en `proposals` | Siempre son dos partes, así que no hace falta otra tabla |
| `Conversacion`, `Participante_Conversacion`, `Mensaje` | `messages` | Cada propuesta tiene un solo chat, y sus participantes ya se conocen |
| `Valoracion` | `ratings` | Se mantiene igual |
| No existían | `listing_photos`, `invasive_species`, `notifications`, `reports` | Los piden HU-03, HU-10, HU-12 y HU-13 |

## 3. Notación y nombres

- **PK:** clave primaria. **FK:** clave foránea. **U:** valor único. **U\*:** único en combinación con los demás U\* de la tabla. **NN:** no nulo. **NULL:** opcional.
- **FK lógica:** guarda el identificador de otra tabla, pero la base de datos no lo comprueba. Se explica en la sección 6.
- **Cardinalidades (padre : hijo):** `1:N`, `0..1:N` si el padre es opcional, y `1:0..2` si hay dos hijos como máximo.

Los nombres siguen las convenciones de Laravel: tablas en inglés y en plural, `snake_case`, clave primaria `id` y claves foráneas `<singular>_id`. Se conservan los nombres del código que ya estaban en inglés, como `users`, `listings` o `user_id`.

**Los valores también van en inglés** (`offer`, `pending`, `moderator`) y son los mismos que devuelve la API. Las pocas diferencias de nombres están en el [apartado 15 del contrato](api.md#15-correspondencia-con-la-base-de-datos).

## 4. Entidades

### 4.1. users

Persona registrada. Es la entidad central: casi todo pertenece a un usuario o relaciona a dos. Historias: HU-01, HU-02, HU-11, HU-13.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `name` | varchar(60) |  | NN | Nombre público. Puede repetirse. |
| `email` | varchar(255) | U | NN | Correo para iniciar sesión. Solo lo ve su dueño. |
| `email_verified_at` | timestamp |  | NULL | Lo trae Laravel. El backlog no pide verificar el correo. |
| `password` | varchar(255) |  | NN | Contraseña cifrada con hash; nunca en claro. |
| `birth_date` | date |  | NN | Para comprobar los 14 años cumplidos. |
| `municipality_id` | bigint | FK | NN | Municipio del usuario y, por tanto, de sus listings. |
| `role` | varchar(20) |  | NN | `user` o `moderator`. |
| `photo` | varchar(255) |  | NULL | Ruta de la foto de perfil. |
| `bio` | varchar(500) |  | NULL | Descripción del perfil. |
| `privacy_accepted_at` | timestamp |  | NN | Cuándo aceptó la política de privacidad. |
| `suspended_at` | timestamp |  | NULL | Con fecha, la cuenta está suspendida. |
| `remember_token` | varchar(100) |  | NULL | Lo usa Laravel para la sesión. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.2. municipalities

Listado oficial de municipios. Permite filtrar por zona sin guardar direcciones. Historias: HU-01, HU-04.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `name` | varchar(100) | U* | NN | Nombre oficial. |
| `search_name` | varchar(100) |  | NN | Nombre sin tildes ni mayúsculas, para buscar. |
| `province` | varchar(60) | U* | NN | Provincia. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.3. plant_types

Clases de planta con las que se filtra (aromáticas, cactus y suculentas…). Historias: HU-03, HU-04.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `name` | varchar(60) | U | NN | Nombre visible. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.4. invasive_species

Catálogo de especies exóticas invasoras (RD 630/2013) que no se pueden intercambiar. Historias: HU-03, HU-06.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `scientific_name` | varchar(120) | U | NN | Nombre científico. |
| `synonyms` | json |  | NN | Otros nombres científicos. |
| `common_names` | json |  | NN | Nombres populares. |
| `exceptions` | json |  | NN | Nombres parecidos que sí se permiten. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.5. plants

Planta de «Mi jardín». Se puede ofrecer a cambio en una propuesta. Historias: HU-05, HU-06, HU-11.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `user_id` | bigint | FK | NN | Dueño. |
| `name` | varchar(60) |  | NN | Nombre que le da su dueño. |
| `species` | varchar(120) |  | NN | Especie, en texto libre. |
| `photo` | varchar(255) |  | NN | Ruta de la foto. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |
| `deleted_at` | timestamp |  | NULL | Borrado lógico: las propuestas cerradas siguen mostrando la planta. |

### 4.6. listings

Anuncio «ofrezco» o «busco» de una planta, un esqueje o una semilla. Historias: HU-03, HU-04.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `user_id` | bigint | FK | NN | Quien publica. Su municipio es el del listing. |
| `plant_type_id` | bigint | FK | NN | Tipo de planta. |
| `type` | varchar(20) |  | NN | `offer` o `wanted`. |
| `format` | varchar(20) |  | NN | `plant`, `cutting` o `seed`. |
| `species` | varchar(120) |  | NN | Especie, en texto libre. |
| `description` | text |  | NN | Hasta 1000 caracteres, límite que valida la API. |
| `status` | varchar(20) |  | NN | `active`, `reserved`, `completed` o `withdrawn`. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.7. listing_photos

Fotos de un listing, de 1 a 5. Historias: HU-03.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `listing_id` | bigint | FK | NN | Listing al que pertenece. |
| `path` | varchar(255) |  | NN | Ruta del archivo WebP. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.8. proposals

Propuesta de intercambio sobre un listing y, si se acepta, el propio intercambio. Historias: HU-06, HU-07, HU-08.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `listing_id` | bigint | FK | NN | Listing que se quiere conseguir. Su dueño recibe la propuesta. |
| `proposer_id` | bigint | FK | NN | Quien propone. |
| `offered_plant_id` | bigint | FK | NULL | Planta que se da a cambio. |
| `offered_listing_id` | bigint | FK | NULL | Listing que se da a cambio. |
| `message` | varchar(500) |  | NULL | Mensaje opcional. |
| `status` | varchar(20) |  | NN | `pending`, `accepted`, `rejected`, `completed` o `cancelled`. |
| `accepted_at` | timestamp |  | NULL | Cuándo se aceptó. |
| `owner_confirmed_at` | timestamp |  | NULL | Cuándo confirmó el dueño del listing. |
| `proposer_confirmed_at` | timestamp |  | NULL | Cuándo confirmó quien propuso. |
| `completed_at` | timestamp |  | NULL | Cuándo confirmó la segunda parte. |
| `cancelled_at` | timestamp |  | NULL | Cuándo se canceló. |
| `cancelled_by_id` | bigint | FK | NULL | Quién canceló. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.9. ratings

Valoración que cada parte deja a la otra tras completar el intercambio. Historias: HU-09, HU-11.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `proposal_id` | bigint | FK, U* | NN | Intercambio valorado. |
| `author_id` | bigint | FK, U* | NN | Quien valora. |
| `rated_user_id` | bigint | FK | NN | La otra parte. |
| `stars` | tinyint |  | NN | De 1 a 5. |
| `comment` | varchar(500) |  | NULL | Comentario opcional. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.10. messages

Mensaje del chat entre las dos partes de una propuesta. Historias: HU-14.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `proposal_id` | bigint | FK | NN | Propuesta de la conversación. |
| `author_id` | bigint | FK | NN | Quien lo envía. |
| `body` | text |  | NN | Hasta 1000 caracteres, límite que valida la API. |
| `read_at` | timestamp |  | NULL | Cuándo lo leyó la otra parte. |
| `removed_at` | timestamp |  | NULL | Con fecha, un moderador lo ha retirado y su texto no se muestra. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.11. notifications

Avisos del centro de notificaciones. Es la tabla estándar de Laravel. Historias: HU-10, HU-13.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | uuid | PK | NN | Identificador. |
| `type` | varchar(255) |  | NN | Clase de aviso. |
| `notifiable_type` | varchar(255) |  | NN | Lo exige Laravel. Aquí siempre es un usuario. |
| `notifiable_id` | bigint | FK lógica | NN | Usuario que recibe el aviso. |
| `data` | text |  | NN | Contenido en JSON: texto y propuesta relacionada. |
| `read_at` | timestamp |  | NULL | Cuándo se leyó. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

### 4.12. reports

Reporte de un listing, un usuario o un mensaje, con su resolución. Historias: HU-12, HU-13.

| Atributo | Tipo | Clave | Nulo | Descripción |
|---|---|---|---|---|
| `id` | bigint | PK | NN | Identificador. |
| `reporter_id` | bigint | FK | NN | Quien reporta. |
| `reported_type` | varchar(20) |  | NN | `listing`, `user` o `message`. |
| `reported_id` | bigint | FK lógica | NN | Identificador de lo reportado, según `reported_type`. |
| `reported_user_id` | bigint | FK | NN | Persona responsable: el usuario reportado, o el autor del listing o mensaje. |
| `reason` | varchar(30) |  | NN | `spam`, `fraud`, `inappropriate_content`, `harassment`, `prohibited_species` o `other`. |
| `details` | varchar(500) |  | NULL | Explicación opcional. |
| `status` | varchar(20) |  | NN | `pending` o `resolved`. |
| `action` | varchar(20) |  | NULL | `remove_content`, `warn`, `suspend`, `dismiss` o `already_removed`. |
| `resolution_note` | varchar(1000) |  | NULL | Nota del moderador. Obligatoria al resolver. |
| `moderator_id` | bigint | FK | NULL | Moderador que lo resolvió. |
| `resolved_at` | timestamp |  | NULL | Cuándo se resolvió. |
| `created_at` | timestamp |  | NULL | Alta de la fila. La rellena Laravel. |
| `updated_at` | timestamp |  | NULL | Último cambio. La rellena Laravel. |

## 5. Relaciones

| Relación | Cardinalidad | Clave foránea | Al borrar el padre |
|---|---|---|---|
| `municipalities` sitúa `users` | 1:N | `users.municipality_id` | RESTRICT |
| `users` publica `listings` | 1:N | `listings.user_id` | RESTRICT |
| `users` posee `plants` | 1:N | `plants.user_id` | RESTRICT |
| `plant_types` clasifica `listings` | 1:N | `listings.plant_type_id` | RESTRICT |
| `listings` muestra `listing_photos` | 1:N | `listing_photos.listing_id` | CASCADE |
| `listings` recibe `proposals` | 1:N | `proposals.listing_id` | RESTRICT |
| `users` propone `proposals` | 1:N | `proposals.proposer_id` | RESTRICT |
| `plants` se ofrece en `proposals` | 0..1:N | `proposals.offered_plant_id` | RESTRICT |
| `listings` se ofrece en `proposals` | 0..1:N | `proposals.offered_listing_id` | RESTRICT |
| `users` cancela `proposals` | 0..1:N | `proposals.cancelled_by_id` | RESTRICT |
| `proposals` genera `ratings` | 1:0..2 | `ratings.proposal_id` | RESTRICT |
| `users` escribe `ratings` | 1:N | `ratings.author_id` | RESTRICT |
| `users` recibe `ratings` | 1:N | `ratings.rated_user_id` | RESTRICT |
| `proposals` contiene `messages` | 1:N | `messages.proposal_id` | RESTRICT |
| `users` envía `messages` | 1:N | `messages.author_id` | RESTRICT |
| `users` envía `reports` | 1:N | `reports.reporter_id` | RESTRICT |
| `users` es responsable en `reports` | 1:N | `reports.reported_user_id` | RESTRICT |
| `users` resuelve `reports` | 0..1:N | `reports.moderator_id` | RESTRICT |
| `users` recibe `notifications` | 1:N | `notifications.notifiable_id` | Relación lógica, sin clave foránea |
| `listings` es reportado en `reports` | 0..1:N | `reports.reported_id` | Relación lógica, sin clave foránea |
| `messages` es reportado en `reports` | 0..1:N | `reports.reported_id` | Relación lógica, sin clave foránea |

`invasive_species` no tiene relaciones: se consulta comparando nombres, porque la especie se escribe como texto libre.

## 6. Decisiones de diseño

- **El municipio no se repite en `listings`.** Es el del usuario, y al cambiarlo cambia en todos sus listings.
- **La reputación no se guarda.** La media y el número de intercambios completados se calculan al consultarlos, y así no pueden quedar desfasados.
- **El receptor de una propuesta no se guarda.** Es el dueño del listing.
- **`offered_plant_id` y `offered_listing_id` son dos claves foráneas opcionales.** Así la base de datos garantiza que lo ofrecido existe.
- **`reports.reported_id` es una FK lógica,** porque apunta a tres tablas distintas. Los usuarios y los listings no se borran, y los mensajes se marcan como retirados, así que no quedan reportes sin destino.
- **`reports.reported_user_id` se guarda** aunque se pueda deducir. El historial de una persona se consulta en cada reporte, y sin este campo habría que buscar en tres tablas.
- **`notifications` es la tabla estándar de Laravel.** Permite usar su sistema de avisos sin modificarlo.

## 7. Reglas de integridad

Las que no puede garantizar una clave las comprueba la API.

1. Para registrarse hay que tener 14 años y aceptar la política de privacidad.
2. No se publica un listing, ni se ofrece una planta, de una especie de `invasive_species`.
3. Un listing tiene de 1 a 5 fotos.
4. Nadie propone sobre su propio listing.
5. Cada propuesta ofrece una planta o un listing, nunca los dos ni ninguno. Lo ofrecido es de quien propone. Si es un listing, está `active` y es de tipo `offer`.
6. Una persona tiene como máximo una propuesta `pending` por listing. Tras un rechazo o una cancelación puede volver a proponer.
7. Al aceptar una propuesta, el listing pasa a `reserved` y las demás pendientes, a `rejected`. Al listing ofrecido a cambio le ocurre lo mismo.
8. La propuesta pasa a `completed` cuando están las dos fechas de confirmación. Sus listings, también.
9. Solo se cancela una propuesta `accepted`. Sus listings vuelven a `active`.
10. Al retirar un listing, sus propuestas pendientes pasan a `rejected`.
11. Solo se valora un intercambio `completed`, una vez por persona. El autor y el valorado son sus dos partes.
12. Solo las dos partes de una propuesta leen y escriben sus mensajes.
13. Nadie reporta su propio contenido, ni tiene dos reportes `pending` sobre lo mismo.
14. Solo un `moderator` resuelve reportes. Al resolver se guardan la acción, la nota, el moderador y la fecha.
15. No se elimina una planta ofrecida en una propuesta `pending` o `accepted`.

**Restricciones UNIQUE:** `users.email`, `plant_types.name`, `invasive_species.scientific_name`, `municipalities` (`name`, `province`) y `ratings` (`proposal_id`, `author_id`).

**Índices propuestos,** además de los que MySQL crea para las claves foráneas. Los de `listings` se confirman con `EXPLAIN` en la T38.

- `municipalities` (`search_name`): autocompletado del registro.
- `listings` (`status`, `created_at`): exploración, del más reciente al más antiguo.
- `proposals` (`listing_id`, `status`) y (`proposer_id`, `status`): «Mis intercambios».
- `messages` (`proposal_id`, `id`): conversación por bloques.
- `notifications` (`notifiable_type`, `notifiable_id`): avisos de un usuario.
- `reports` (`status`, `created_at`): panel de moderación.

## 8. Trazabilidad con el backlog

| Historia | Dónde se guarda |
|---|---|
| HU-01 Registrarse | `users`, `municipalities` |
| HU-02 Iniciar y cerrar sesión | `users` (`suspended_at`); las sesiones, en la tabla `sessions` de Laravel |
| HU-03 Publicar listings | `listings`, `listing_photos`, `plant_types`, `invasive_species` |
| HU-04 Explorar y filtrar | `listings`, `plant_types`, `users`, `municipalities` |
| HU-05 Mi jardín | `plants` |
| HU-06 Proponer | `proposals` |
| HU-07 Responder | `proposals` (`status`, `accepted_at`) |
| HU-08 Completar o cancelar | `proposals` (confirmaciones, `completed_at`, `cancelled_at`, `cancelled_by_id`) |
| HU-09 Valorar | `ratings` |
| HU-10 Notificaciones | `notifications`; el recordatorio de los 3 días parte de las fechas de confirmación |
| HU-11 Perfil | `users` (`photo`, `bio`), `plants`, `ratings` |
| HU-12 Reportar | `reports` |
| HU-13 Moderar | `reports`, `users` (`role`, `suspended_at`), `messages` (`removed_at`) |
| HU-14 Chat | `messages` |

## 9. Fuera del backlog

Estas funciones estaban en la versión 1.0 o en el README, pero ninguna historia las pide. No se crean tablas para ellas. La última columna muestra que se podrían añadir más adelante sin rehacer lo existente.

| Función | Entidades de la versión 1.0 | Cómo se añadiría |
|---|---|---|
| Publicaciones de cuidados | `Post` de tipo `cuidados`, `Post_Especie` | Tabla `posts` |
| Comentarios | `Comentario` | Tabla `comments`, con `post_id` |
| «Me gusta» | `Me_Gusta_Post`, `Me_Gusta_Comentario` | Tabla `likes` |
| Etiquetas | `Etiqueta`, `Post_Etiqueta` | Tablas `tags` y `post_tag` |
| Seguir a usuarios | `Seguimiento` | Tabla `follows`, con dos claves a `users` |
| Historias de 24 horas | `Historia`, `Visualizacion_Historia` | Tablas `stories` y `story_views` |
| Catálogo botánico | `Familia_Planta`, `Especie_Planta` | Tabla `species` y clave opcional en `plants` y `listings` |
| Rol de administrador | `Administrador` | Un valor más en `users.role` |
| Regalar sin nada a cambio | `admite_contrapartida` | Campo en `listings` y propuestas sin oferta |
| Lotes y varias plantas por intercambio | `cantidad`, `Intercambio_Ejemplar` | Tabla intermedia entre `proposals` y `plants` |
| Estado de enraizamiento | `estado_enraizamiento` | Campo opcional en `listings` |
| Chat sin propuesta | `Conversacion` sin intercambio | Tabla `conversations` |
| Grupos temáticos | Ninguna (solo en el README) | Tablas `groups` y `group_user` |
| Mapa (HU-15) | Ninguna | Coordenadas en `municipalities` |
| Bloqueo de especies invasoras según la región | Ninguna | Columna `regions` en `invasive_species` y las 26 plantas que solo se prohíben en Canarias o Baleares. La región del usuario se deduce de `municipalities.province` |
| Pagos y envíos (HU-16) | `compra`, como ampliación | Tablas `orders` y `shipments` |

HU-15 y HU-16 sí están en el backlog, pero como «Won't»: quedan fuera de esta versión.

## 10. Diagrama

Cada rombo es una relación, con su cardinalidad y su verbo. Las líneas discontinuas son relaciones lógicas.

![Diagrama entidad-relación de RaízSocial, versión 2.0](modelo_er_raizsocial.png)
