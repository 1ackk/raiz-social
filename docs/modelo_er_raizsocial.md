# Modelo Entidad-Relación de RaízSocial

Proyecto intermodular de DAW · Red social de intercambio de esquejes · Versión 1.0

## 1. Introducción y alcance

RaízSocial es una red social donde los usuarios publican consejos de cuidado de plantas y se intercambian esquejes. Este modelo entidad-relación (MER) cubre siete bloques:

- **Usuarios y red social:** cuentas, seguimiento entre usuarios, historias de 24 h, comentarios y «me gusta».
- **Catálogo botánico:** familias y especies de plantas.
- **Plantas de los usuarios:** ejemplares y esquejes que cada persona tiene disponibles.
- **Publicaciones:** posts de cuidados, ofertas de intercambio y solicitudes de intercambio, con etiquetas.
- **Intercambio:** el acuerdo entre dos usuarios y su confirmación por ambas partes.
- **Mensajería:** conversaciones privadas entre usuarios, que pueden vincularse a un intercambio.
- **Reputación:** valoraciones mutuas tras cada intercambio completado.

El modelo tiene 25 entidades y dos jerarquías de especialización (sección 4.24). Parte del borrador aportado, simplificado y con más restricciones de integridad, y se ha ampliado con «me gusta», mensajes privados y valoraciones. Los cambios están en la sección 2.

## 2. Cambios respecto al borrador

- **Fusión de ofertas y solicitudes.** `Post_Ejemplar` y `Post_Especie_Buscada` sustituyen a cuatro tablas que tenían la misma estructura. El tipo de post indica si el sentido es de oferta o de solicitud.
- **Subtipos de post sin tabla propia.** La contrapartida y las notas pasan a columnas opcionales de `Post`.
- **`Intercambio` sin receptor explícito.** El receptor es siempre el autor del post, así que se obtiene con un `JOIN` y no puede quedar incoherente.
- **`Ejemplar_Planta` con `cantidad`.** Un ejemplar puede ser una planta o un lote de esquejes de la misma especie.
- **`Intercambio_Ejemplar`.** Registra qué plantas concretas cambian de manos en cada intercambio.
- **Funcionalidades nuevas.** `Me_Gusta_Post`, `Me_Gusta_Comentario`, `Conversacion`, `Participante_Conversacion` y `Mensaje`, además de `Valoracion`.
- **Roles de usuario como herencia.** `Usuario` se especializa en `Moderador` y `Administrador`, que son subtipos con tabla propia (sección 4.24).
- **Integridad y rendimiento.** Borrado lógico, reglas `ON DELETE`, restricciones `UNIQUE` y `CHECK`, e índices (sección 7).
- **Valores cerrados.** `tipo_post`, `estado_anuncio`, `estado`, `estado_enraizamiento`, `tipo_media` y `rol_parte` se definen con lista de valores permitidos (`ENUM` o `CHECK`).
- **Sin cambios.** `Confirmacion_Intercambio` se mantiene como entidad débil.

## 3. Notación

- **PK:** clave primaria. **FK:** clave foránea. **U:** valor único. **NN:** no nulo. **NULL:** opcional.
- **Entidad fuerte:** existe por sí misma. **Entidad débil:** su identificador depende de otra entidad.
- **Entidad asociativa:** resuelve una relación N:M y puede llevar atributos propios.
- **Cardinalidades:** `1:N` (uno a muchos), `N:M` (muchos a muchos), `1:0..1` (uno a cero o uno).
- **Especialización:** el círculo `d` indica subtipos disjuntos (no solapados) y `o`, solapados. La línea simple indica participación parcial y la doble, total.
- **Borrado:** el borrado lógico (`deleted_at`) y las reglas `CASCADE`, `RESTRICT` y `SET NULL` se resumen en la sección 7.

## 4. Entidades

### 4.1. Usuario

Persona registrada en la plataforma. Es la entidad central: casi todo lo demás pertenece a un usuario o lo relaciona con otros.

**Atributos**

- `id_usuario` (PK, int, NN): identificador autonumérico.
- `username` (U, varchar, NN): nombre público único, el que se ve en posts y comentarios.
- `email` (U, varchar, NN): correo para el inicio de sesión y las notificaciones.
- `password_hash` (varchar, NN): contraseña cifrada con hash (bcrypt en Laravel). Nunca se guarda en claro.
- `avatar_url` (varchar, NULL): imagen de perfil.
- `biografia` (text, NULL): presentación personal.
- `zona_ubicacion` (varchar, NULL): zona aproximada (ciudad o provincia), no la dirección exacta. Sirve para encontrar intercambios cercanos y protege la privacidad.
- `created_at` (datetime, NN): fecha de registro.
- `deleted_at` (datetime, NULL): borrado lógico. Si no es nulo, la cuenta está dada de baja y sus datos se conservan para no romper intercambios, hilos ni valoraciones.

**Relaciones**

- Con `Ejemplar_Planta`, `1:N`: un usuario posee muchos ejemplares.
- Con `Post`, `1:N`: un usuario publica muchos posts.
- Con `Comentario`, `1:N`: un usuario escribe muchos comentarios.
- Con `Post` y `Comentario`, `N:M`, mediante `Me_Gusta_Post` y `Me_Gusta_Comentario`.
- Con `Historia`, `1:N`: un usuario sube muchas historias.
- Consigo mismo, `N:M`, mediante `Seguimiento`.
- Con `Historia`, `N:M`, mediante `Visualizacion_Historia`.
- Con `Intercambio`, `1:N`, como emisor (quien propone). El receptor es el autor del post.
- Con `Conversacion`, `N:M`, mediante `Participante_Conversacion`; con `Mensaje`, `1:N`, como autor.
- Con `Valoracion`, `1:N` dos veces: como autor y como persona valorada.
- Con `Moderador` y `Administrador`: supertipo de una especialización parcial y disjunta (secciones 4.24 a 4.26).

### 4.2. Seguimiento (entidad asociativa)

Resuelve la relación recursiva «un usuario sigue a otros». Es unidireccional: seguir a alguien no implica que te siga. Define quién puede ver las historias de quién.

**Atributos**

- `id_seguidor` (PK, FK → Usuario, NN): quien sigue.
- `id_seguido` (PK, FK → Usuario, NN): quien es seguido.
- `created_at` (datetime, NN): momento en que empezó a seguirlo.

**Relaciones**

- Con `Usuario`, `N:1` dos veces (una por cada extremo).
- Restricción: `id_seguidor <> id_seguido`, para que nadie se siga a sí mismo.

### 4.3. Familia\_Planta

Nivel superior de la clasificación botánica (por ejemplo, Araceae o Crassulaceae). Permite filtrar el catálogo por grupos de plantas parecidas.

**Atributos**

- `id_familia` (PK, int, NN): identificador.
- `nombre` (U, varchar, NN): nombre de la familia.
- `descripcion` (text, NULL): breve explicación del grupo.

**Relaciones**

- Con `Especie_Planta`, `1:N`: una familia agrupa muchas especies y cada especie pertenece a una sola familia.

### 4.4. Especie\_Planta

Planta del catálogo común, independiente de los usuarios. Es lo que se busca, se etiqueta o se pide en los intercambios.

**Atributos**

- `id_especie` (PK, int, NN): identificador.
- `id_familia` (FK → Familia\_Planta, NN): familia a la que pertenece.
- `nombre_cientifico` (U, varchar, NN): nombre latino, que evita ambigüedades entre nombres populares.
- `nombre_comun` (varchar, NULL): nombre popular (por ejemplo, «potos»).
- `cuidados_base` (text, NULL): resumen de luz, riego y sustrato.

**Relaciones**

- Con `Familia_Planta`, `N:1`: obligatoria.
- Con `Ejemplar_Planta`, `1:N`: una especie define muchos ejemplares.
- Con `Post`, `N:M`, mediante `Post_Especie`: especies de las que trata un post.
- Con `Post`, `N:M`, mediante `Post_Especie_Buscada`: especies que se buscan a cambio o se solicitan.

### 4.5. Ejemplar\_Planta

Planta o lote de esquejes concreto que tiene un usuario. Es lo que realmente se ofrece o se entrega en un intercambio.

**Atributos**

- `id_ejemplar` (PK, int, NN): identificador.
- `id_usuario` (FK → Usuario, NN): propietario actual.
- `id_especie` (FK → Especie\_Planta, NN): especie a la que corresponde.
- `es_esqueje` (boolean, NN): `TRUE` si es un esqueje, `FALSE` si es una planta adulta.
- `estado_enraizamiento` (varchar, NN): estado de las raíces. Valores sugeridos: `sin_raices`, `enraizando`, `enraizado`.
- `cantidad` (int, NN): unidades disponibles en este ejemplar o lote. Debe ser mayor que 0.
- `descripcion` (text, NULL): detalles como tamaño, edad o variedad.
- `foto_principal_url` (varchar, NULL): foto del ejemplar.
- `created_at` (datetime, NN): fecha de alta.

**Relaciones**

- Con `Usuario`, `N:1`: obligatoria.
- Con `Especie_Planta`, `N:1`: obligatoria. La familia se obtiene a través de la especie.
- Con `Post`, `N:M`, mediante `Post_Ejemplar`: ofrecido en una oferta o a cambio en una solicitud.
- Con `Intercambio`, `N:M`, mediante `Intercambio_Ejemplar`.

### 4.6. Post

Entidad base de todas las publicaciones. Contiene lo común a los tres tipos (cuidados, oferta y solicitud). Los datos propios de oferta y solicitud (contrapartida y notas) van en columnas opcionales de esta misma tabla.

**Atributos**

- `id_post` (PK, int, NN): identificador.
- `id_usuario` (FK → Usuario, NN): autor.
- `tipo_post` (varchar, NN): `cuidados`, `oferta_intercambio` o `solicitud_intercambio`. Más adelante podrá añadirse `compra`.
- `estado_anuncio` (varchar, NN): `abierto`, `bloqueado_por_intercambio` o `cerrado`. En los posts de cuidados se queda en `abierto`.
- `titulo` (varchar, NN): título visible.
- `contenido` (text, NN): cuerpo del post.
- `admite_contrapartida` (boolean, NULL): solo en ofertas y solicitudes. En una oferta, `TRUE` si el autor acepta propuestas de cambio y `FALSE` si regala; en una solicitud, `TRUE` si otros usuarios pueden proponer qué dar a cambio. Nulo en los posts de cuidados.
- `notas_intercambio` (text, NULL): condiciones adicionales, como recogida en mano, disponibilidad o variedad buscada. Nulo en los posts de cuidados.
- `created_at` (datetime, NN): fecha de publicación.
- `deleted_at` (datetime, NULL): borrado lógico.

**Relaciones**

- Con `Usuario`, `N:1`: obligatoria.
- Con `Ejemplar_Planta`, `N:M`, mediante `Post_Ejemplar`: ejemplares que el autor ofrece.
- Con `Especie_Planta`, `N:M`, mediante `Post_Especie_Buscada`: especies que se buscan a cambio o se solicitan.
- Con `Especie_Planta`, `N:M`, mediante `Post_Especie`: especies de las que trata el post.
- Con `Etiqueta`, `N:M`, mediante `Post_Etiqueta`.
- Con `Comentario`, `1:N`.
- Con `Usuario`, `N:M`, mediante `Me_Gusta_Post`.
- Con `Intercambio`, `1:N`: un post abierto puede recibir varias propuestas.
- Regla: en un post de `cuidados` no hay filas en `Post_Ejemplar` ni en `Post_Especie_Buscada`, y `admite_contrapartida` es nulo.

### 4.7. Post\_Ejemplar (entidad asociativa)

Ejemplares concretos que el autor de una oferta pone a disposición, o que el autor de una solicitud ofrece a cambio. La estructura es la misma en ambos casos y `tipo_post` indica el sentido. Puede estar vacía en una solicitud en la que solo se pide.

**Atributos**

- `id_post` (PK y FK → Post, NN): post al que pertenece.
- `id_ejemplar` (PK y FK → Ejemplar\_Planta, NN): ejemplar ofrecido.
- `cantidad` (int, NN): unidades ofrecidas. No puede superar la cantidad de ejemplares que posee el autor.

**Relaciones**

- `N:1` con `Post` y `N:1` con `Ejemplar_Planta`.
- Regla: el ejemplar debe pertenecer al autor del post, y el post debe ser de tipo `oferta_intercambio` o `solicitud_intercambio`.

### 4.8. Post\_Especie\_Buscada (entidad asociativa)

Especies que el autor quiere recibir. En una oferta son lo que querría a cambio y puede estar vacía si regala; en una solicitud son lo que pide. No debe confundirse con `Post_Especie` (sección 4.9), que indica el tema de un post.

**Atributos**

- `id_post` (PK y FK → Post, NN): post al que pertenece.
- `id_especie` (PK y FK → Especie\_Planta, NN): especie buscada.
- `cantidad` (int, NN): unidades deseadas. Debe ser mayor que 0.

**Relaciones**

- `N:1` con `Post` y `N:1` con `Especie_Planta`.

### 4.9. Post\_Especie (entidad asociativa)

Vincula un post con las especies de las que trata. Sirve sobre todo para filtrar los posts de cuidados («todo sobre monstera»).

**Atributos**

- `id_post` (PK y FK → Post, NN).
- `id_especie` (PK y FK → Especie\_Planta, NN).

**Relaciones**

- `N:1` con `Post` y `N:1` con `Especie_Planta`.

### 4.10. Etiqueta

Palabra clave temática (`#riego`, `#plagas`) para organizar y buscar posts.

**Atributos**

- `id_etiqueta` (PK, int, NN): identificador.
- `nombre` (U, varchar, NN): texto visible.
- `slug` (U, varchar, NN): versión para URL, en minúsculas y sin espacios.

**Relaciones**

- Con `Post`, `N:M`, mediante `Post_Etiqueta`.

### 4.11. Post\_Etiqueta (entidad asociativa)

**Atributos**

- `id_post` (PK y FK → Post, NN).
- `id_etiqueta` (PK y FK → Etiqueta, NN).

**Relaciones**

- `N:1` con `Post` y `N:1` con `Etiqueta`.

### 4.12. Comentario

Respuesta de un usuario a un post, o a otro comentario (hilos anidados).

**Atributos**

- `id_comentario` (PK, int, NN): identificador.
- `id_post` (FK → Post, NN): post comentado.
- `id_usuario` (FK → Usuario, NN): autor del comentario.
- `id_comentario_padre` (FK → Comentario, NULL): si es nulo, es un comentario de primer nivel; si no, es una respuesta.
- `contenido` (text, NN): texto.
- `created_at` (datetime, NN): fecha.
- `deleted_at` (datetime, NULL): borrado lógico. Un comentario con respuestas se oculta, pero el hilo se conserva.

**Relaciones**

- Con `Post`, `N:1`; con `Usuario`, `N:1`.
- Consigo misma, `1:N` recursiva: un comentario puede tener muchas respuestas.
- Con `Usuario`, `N:M`, mediante `Me_Gusta_Comentario`.
- Regla: el comentario padre debe pertenecer al mismo post.

### 4.13. Me\_Gusta\_Post (entidad asociativa)

Registra qué usuarios han dado «me gusta» a un post. Cada usuario puede dar uno solo por post; quitarlo borra la fila.

**Atributos**

- `id_usuario` (PK y FK → Usuario, NN): quien da el «me gusta».
- `id_post` (PK y FK → Post, NN): post que lo recibe.
- `created_at` (datetime, NN): momento en que se dio.

**Relaciones**

- `N:1` con `Usuario` y `N:1` con `Post`.
- La clave compuesta impide duplicados. El número de «me gusta» de un post se obtiene con `COUNT`.

### 4.14. Me\_Gusta\_Comentario (entidad asociativa)

Igual que la anterior, pero para comentarios. Se mantiene como tabla propia para conservar claves foráneas reales hacia `Comentario`.

**Atributos**

- `id_usuario` (PK y FK → Usuario, NN): quien da el «me gusta».
- `id_comentario` (PK y FK → Comentario, NN): comentario que lo recibe.
- `created_at` (datetime, NN): momento en que se dio.

**Relaciones**

- `N:1` con `Usuario` y `N:1` con `Comentario`.

### 4.15. Historia

Contenido efímero (imagen o vídeo) que dura 24 horas. Solo lo ven el autor y sus seguidores.

**Atributos**

- `id_historia` (PK, int, NN): identificador.
- `id_usuario` (FK → Usuario, NN): autor.
- `media_url` (varchar, NN): archivo.
- `tipo_media` (varchar, NN): `imagen` o `video`.
- `texto_superpuesto` (varchar, NULL): texto sobre el contenido.
- `created_at` (datetime, NN): publicación.
- `expira_en` (datetime, NN): fin de la visibilidad (`created_at` + 24 h).

**Relaciones**

- Con `Usuario`, `N:1`: obligatoria.
- Con `Usuario`, `N:M`, mediante `Visualizacion_Historia`.

### 4.16. Visualizacion\_Historia (entidad asociativa)

Registra quién ha visto cada historia.

**Atributos**

- `id_historia` (PK y FK → Historia, NN).
- `id_usuario` (PK y FK → Usuario, NN): quien la vio.
- `vista_en` (datetime, NN): momento de la visualización.

**Relaciones**

- `N:1` con `Historia` y `N:1` con `Usuario`.

### 4.17. Intercambio

Propuesta y acuerdo entre dos usuarios a partir de un post. Es la transacción central de la app.

**Atributos**

- `id_intercambio` (PK, int, NN): identificador.
- `id_post` (FK → Post, NN): anuncio que origina la propuesta.
- `id_usuario_emisor` (FK → Usuario, NN): quien propone. El receptor es el autor del post.
- `estado` (varchar, NN): `pendiente`, `aceptado`, `rechazado`, `cancelado` o `completado`.
- `mensaje_inicial` (text, NULL): mensaje con la propuesta.
- `created_at` (datetime, NN): fecha de la propuesta.
- `aceptado_en` (datetime, NULL): fecha de aceptación.
- `completado_en` (datetime, NULL): fecha de cierre.

**Relaciones**

- Con `Post`, `N:1`: un post abierto admite varias propuestas, y su autor es el receptor.
- Con `Usuario`, `N:1`, como emisor.
- Con `Confirmacion_Intercambio`, `1:2`: exactamente dos confirmaciones.
- Con `Ejemplar_Planta`, `N:M`, mediante `Intercambio_Ejemplar`.
- Con `Conversacion`, `1:0..1`: cada intercambio puede tener una conversación.
- Con `Valoracion`, `1:N`: hasta dos, una por parte.
- Reglas: el emisor no puede ser el autor del post, y cada usuario hace una sola propuesta por post (`UNIQUE` en `id_post` e `id_usuario_emisor`).

### 4.18. Intercambio\_Ejemplar (entidad asociativa)

Plantas concretas que se entregan en un intercambio, de una parte y de otra.

**Atributos**

- `id_intercambio` (PK y FK → Intercambio, NN).
- `id_ejemplar` (PK y FK → Ejemplar\_Planta, NN).
- `cantidad` (int, NN): unidades que se entregan.

**Relaciones**

- `N:1` con `Intercambio` y `N:1` con `Ejemplar_Planta`.
- Quién entrega cada ejemplar se deduce de su propietario.

### 4.19. Confirmacion\_Intercambio (entidad débil)

Confirmación de cada parte de que el intercambio se ha hecho. No tiene sentido sin su intercambio, de ahí que sea débil.

**Atributos**

- `id_intercambio` (PK y FK → Intercambio, NN): intercambio al que pertenece.
- `rol_parte` (PK, varchar, NN): `emisor` o `receptor`.
- `confirmado` (boolean, NN): `TRUE` cuando esa parte confirma.
- `confirmado_en` (datetime, NULL): momento de la confirmación.
- `observacion` (text, NULL): comentario opcional.

**Relaciones**

- Con `Intercambio`, `N:1`, con dependencia existencial total: si se borra el intercambio, se borran sus confirmaciones.

### 4.20. Conversacion

Hilo de mensajes privados entre dos o más usuarios. Puede vincularse a un intercambio para acordar los detalles, como la hora de recogida o el estado de las plantas.

**Atributos**

- `id_conversacion` (PK, int, NN): identificador.
- `id_intercambio` (FK → Intercambio, U, NULL): intercambio al que pertenece. Es nulo en una conversación libre y único para que cada intercambio tenga como mucho una.
- `created_at` (datetime, NN): fecha de creación.

**Relaciones**

- Con `Intercambio`, `1:0..1`.
- Con `Usuario`, `N:M`, mediante `Participante_Conversacion`.
- Con `Mensaje`, `1:N`.

### 4.21. Participante\_Conversacion (entidad asociativa)

Indica quién forma parte de cada conversación y hasta qué mensaje ha leído.

**Atributos**

- `id_conversacion` (PK y FK → Conversacion, NN): conversación.
- `id_usuario` (PK y FK → Usuario, NN): participante.
- `unido_en` (datetime, NN): momento en que entró.
- `ultimo_leido_en` (datetime, NULL): instante hasta el que ha leído. Los mensajes posteriores cuentan como no leídos.

**Relaciones**

- `N:1` con `Conversacion` y `N:1` con `Usuario`.
- Con `Mensaje`, `1:N`: cada mensaje lo envía un participante.

### 4.22. Mensaje

Mensaje enviado dentro de una conversación.

**Atributos**

- `id_mensaje` (PK, int, NN): identificador.
- `id_conversacion` (FK → Participante\_Conversacion, NN): conversación en la que se envía.
- `id_usuario_autor` (FK → Participante\_Conversacion, NN): quien lo envía. La clave foránea compuesta (`id_conversacion`, `id_usuario_autor`) garantiza que el autor participa en la conversación.
- `contenido` (text, NN): texto del mensaje.
- `created_at` (datetime, NN): fecha y hora de envío.
- `deleted_at` (datetime, NULL): borrado lógico. El mensaje se oculta y el hilo se conserva.

**Relaciones**

- Con `Conversacion`, `N:1`.
- Con `Usuario`, `N:1`, como autor, a través de `Participante_Conversacion`.

### 4.23. Valoracion

Opinión que cada parte de un intercambio completado deja sobre la otra. Es la base de la reputación de los usuarios.

**Atributos**

- `id_valoracion` (PK, int, NN): identificador.
- `id_intercambio` (FK → Intercambio, NN): intercambio valorado.
- `id_usuario_autor` (FK → Usuario, NN): quien valora.
- `id_usuario_valorado` (FK → Usuario, NN): la otra parte del intercambio.
- `puntuacion` (tinyint, NN): de 1 a 5 (`CHECK`).
- `comentario` (text, NULL): opinión escrita.
- `created_at` (datetime, NN): fecha.

**Relaciones**

- Con `Intercambio`, `N:1`: como máximo dos por intercambio, una de cada parte.
- Con `Usuario`, `N:1` dos veces: autor y persona valorada.
- Reglas: única por (`id_intercambio`, `id_usuario_autor`); el intercambio debe estar `completado`; autor y valorado son las dos partes (emisor y autor del post) y no pueden coincidir.
- La reputación de un usuario es la media (`AVG`) de las puntuaciones recibidas. Se calcula en la consulta y no se guarda, para evitar incoherencias.

### 4.24. Especializaciones (herencia)

El modelo tiene dos jerarquías de especialización. Ambas son **parciales** (no todos los registros pertenecen a un subtipo) y **disjuntas** o no solapadas (un registro pertenece como mucho a un subtipo).

**Usuario → Moderador y Administrador**

- Los subtipos tienen tabla propia (secciones 4.25 y 4.26). Comparten la clave de `Usuario` (`id_usuario`) y heredan todos sus atributos.
- Es parcial porque los usuarios sin fila en `Moderador` ni en `Administrador` son usuarios normales, y disjunta porque un usuario no puede estar en las dos tablas. Si un administrador pudiera ser también moderador, pasaría a ser solapada (`o`).
- No hay atributo discriminante: el rol se deduce de la tabla en la que aparece el usuario.

**Post → Post\_Oferta\_Intercambio y Post\_Solicitud\_Intercambio**

- Discriminante: `tipo_post`. Los posts de `cuidados` no pertenecen a ningún subtipo.
- Atributos propios de ambos subtipos: `admite_contrapartida` (boolean) y `notas_intercambio` (text).
- Implementación: columnas opcionales de `Post`, sin tablas de subtipo. `Post_Ejemplar` y `Post_Especie_Buscada` se relacionan con `Post`.

### 4.25. Moderador (subtipo de Usuario)

Usuario con funciones de moderación. Hereda todos los atributos de `Usuario`.

**Atributos**

- `id_usuario` (PK y FK → Usuario, NN): identifica a la vez al usuario y al subtipo.
- `nombrado_en` (datetime, NN): fecha en que se le dio el rol.

**Relaciones**

- Con `Usuario`, `1:1` de herencia, obligatoria desde el subtipo. Si se borra el usuario, se borra su fila de `Moderador` (`CASCADE`).
- Disjunto con `Administrador`: un usuario no puede estar en las dos tablas.

### 4.26. Administrador (subtipo de Usuario)

Usuario con funciones de administración. Hereda todos los atributos de `Usuario`.

**Atributos**

- `id_usuario` (PK y FK → Usuario, NN): identifica a la vez al usuario y al subtipo.
- `nombrado_en` (datetime, NN): fecha en que se le dio el rol.

**Relaciones**

- Con `Usuario`, `1:1` de herencia, obligatoria desde el subtipo. Si se borra el usuario, se borra su fila de `Administrador` (`CASCADE`).
- Disjunto con `Moderador`: un usuario no puede estar en las dos tablas.

## 5. Resumen de cardinalidades

- **Familia\_Planta → Especie\_Planta:** 1:N, obligatoria en la especie.
- **Usuario → Ejemplar\_Planta** y **Especie\_Planta → Ejemplar\_Planta:** 1:N, obligatorias en el ejemplar.
- **Usuario → Post:** 1:N, obligatoria en el post.
- **Post ↔ Ejemplar\_Planta:** N:M (`Post_Ejemplar`).
- **Post ↔ Especie\_Planta:** N:M por dos vías: `Post_Especie` (tema del post) y `Post_Especie_Buscada` (especies buscadas o solicitadas).
- **Post ↔ Etiqueta:** N:M (`Post_Etiqueta`).
- **Post → Comentario** y **Usuario → Comentario:** 1:N. **Comentario → Comentario:** 1:N recursiva.
- **Usuario ↔ Post** y **Usuario ↔ Comentario:** N:M («me gusta», `Me_Gusta_Post` y `Me_Gusta_Comentario`).
- **Usuario ↔ Usuario (seguir):** N:M recursiva (`Seguimiento`).
- **Usuario → Historia:** 1:N. **Usuario ↔ Historia (ver):** N:M (`Visualizacion_Historia`).
- **Usuario → Moderador** y **Usuario → Administrador:** 1:0..1, especialización parcial y disjunta.
- **Post → Intercambio:** 1:N. **Usuario → Intercambio:** 1:N como emisor; el receptor es el autor del post.
- **Intercambio ↔ Ejemplar\_Planta:** N:M (`Intercambio_Ejemplar`).
- **Intercambio → Confirmacion\_Intercambio:** 1:2, dependencia existencial.
- **Intercambio → Conversacion:** 1:0..1. **Conversacion ↔ Usuario:** N:M (`Participante_Conversacion`). **Conversacion → Mensaje:** 1:N.
- **Intercambio → Valoracion:** 1:N (hasta dos). **Usuario → Valoracion:** 1:N como autor y 1:N como valorado.

## 6. Reglas de integridad y lógica de negocio

1. **Coherencia del tipo de post.** En un post de `cuidados`, `admite_contrapartida` y `notas_intercambio` son nulos y no hay filas en `Post_Ejemplar` ni en `Post_Especie_Buscada`. En ofertas y solicitudes, `admite_contrapartida` no es nulo.
2. **Contrapartida opcional.** Una oferta tiene al menos una fila en `Post_Ejemplar`, y `Post_Especie_Buscada` puede estar vacía si el autor regala. Una solicitud tiene al menos una fila en `Post_Especie_Buscada`, y `Post_Ejemplar` puede estar vacía si solo pide.
3. **Propiedad de los ejemplares.** Los ejemplares de `Post_Ejemplar` pertenecen al autor del post. Los de `Intercambio_Ejemplar` pertenecen a una de las dos partes.
4. **Propuestas.** El emisor no puede ser el autor del post, y cada usuario hace una sola propuesta por post.
5. **Bloqueo al aceptar.** Un post `abierto` admite varias propuestas. Al pasar una a `aceptado`, el post cambia a `bloqueado_por_intercambio` y el resto de propuestas `pendiente` pasan a `rechazado`.
6. **Cierre por doble confirmación.** `Intercambio` pasa a `completado` (y se rellena `completado_en`) solo si las dos filas de `Confirmacion_Intercambio` tienen `confirmado = TRUE`. Al completarse, el post pasa a `cerrado` y se descuentan o traspasan los ejemplares.
7. **Visibilidad de historias.** Una historia es visible si `expira_en > NOW()` y el lector es su autor o la sigue (existe fila en `Seguimiento`).
8. **Integridad de hilos.** `id_comentario_padre` debe referirse a un comentario del mismo post.
9. **Mensajería.** El autor de un mensaje es participante de la conversación (clave foránea compuesta). Una conversación vinculada a un intercambio solo admite como participantes a sus dos partes.
10. **Valoraciones.** Solo existen sobre intercambios `completado`, una por parte y con puntuación de 1 a 5.
11. **«Me gusta».** Uno por usuario y por post o comentario, garantizado por la clave compuesta.
12. **Valores positivos.** Toda `cantidad` es mayor que 0.
13. **Roles.** Un usuario no puede tener fila a la vez en `Moderador` y en `Administrador`. Los usuarios sin fila en ninguna de las dos son usuarios normales.

## 7. Borrado, restricciones e índices

Los datos con historia (`Usuario`, `Post`, `Comentario`, `Mensaje`) se borran de forma lógica con `deleted_at`, y las consultas filtran `deleted_at IS NULL`. Las tablas asociativas se borran en cascada con su padre, y el historial de intercambios y valoraciones nunca se elimina.

**Reglas ON DELETE**

| Tabla hija | Padre | Acción | Motivo |
| --- | --- | --- | --- |
| Post\_Ejemplar, Post\_Especie\_Buscada, Post\_Especie, Post\_Etiqueta | Post | CASCADE | Forman parte del propio post. |
| Me\_Gusta\_Post, Me\_Gusta\_Comentario | Post, Comentario, Usuario | CASCADE | Un «me gusta» no tiene sentido sin su objeto o su autor. |
| Seguimiento, Visualizacion\_Historia | Usuario, Historia | CASCADE | Son datos derivados de la actividad del usuario. |
| Comentario | Post | CASCADE | Los comentarios pertenecen al post. |
| Comentario (id\_comentario\_padre) | Comentario | RESTRICT | Un comentario con respuestas se borra de forma lógica. |
| Post\_Ejemplar, Intercambio\_Ejemplar | Ejemplar\_Planta | RESTRICT | Un ejemplar anunciado o entregado no se elimina. |
| Intercambio | Post, Usuario | RESTRICT | El historial de intercambios se conserva. |
| Intercambio\_Ejemplar, Confirmacion\_Intercambio | Intercambio | CASCADE | Dependen del intercambio (entidad débil). |
| Valoracion | Intercambio, Usuario | RESTRICT | La reputación se conserva. |
| Participante\_Conversacion, Mensaje | Conversacion | CASCADE | Forman parte de la conversación. |
| Conversacion (id\_intercambio) | Intercambio | SET NULL | La conversación sobrevive aunque se desvincule. |
| Moderador, Administrador | Usuario | CASCADE | Un rol no tiene sentido sin su usuario. |

**Restricciones UNIQUE y CHECK**

- `UNIQUE`: `username`, `email`, `Familia_Planta.nombre`, `Especie_Planta.nombre_cientifico`, `Etiqueta.nombre` y `Etiqueta.slug`, `Conversacion.id_intercambio`, `Intercambio` (`id_post`, `id_usuario_emisor`) y `Valoracion` (`id_intercambio`, `id_usuario_autor`).
- `CHECK`: `cantidad > 0` en `Ejemplar_Planta`, `Post_Ejemplar`, `Post_Especie_Buscada` e `Intercambio_Ejemplar`; `puntuacion` entre 1 y 5; `id_seguidor <> id_seguido`; `expira_en > created_at`.

**Índices recomendados**

- `Post` (`estado_anuncio`, `tipo_post`, `created_at`): feed de anuncios abiertos.
- `Post` (`id_usuario`, `created_at`): perfil de cada usuario.
- `Ejemplar_Planta` (`id_usuario`) y (`id_especie`): búsqueda de plantas por propietario y por especie.
- `Comentario` (`id_post`, `created_at`): hilo de cada post.
- `Historia` (`id_usuario`, `expira_en`): historias vigentes.
- `Mensaje` (`id_conversacion`, `created_at`): historial de cada conversación.
- `Intercambio` (`id_post`, `estado`) y (`id_usuario_emisor`, `estado`): propuestas por post y por usuario.
- `Valoracion` (`id_usuario_valorado`): cálculo de la reputación.
- `Me_Gusta_Post` (`id_post`) y `Me_Gusta_Comentario` (`id_comentario`): recuento de «me gusta».

## 8. Ampliaciones previstas

- **Compra directa.** Añadir `compra` a `tipo_post` y las columnas opcionales que necesite (por ejemplo, el precio) en `Post`.
- **Opcionales no incluidas:** varias fotos por ejemplar (`Imagen_Ejemplar`), notificaciones, reacciones distintas del «me gusta» y bloqueo o denuncia de usuarios.

## 9. Diagrama entidad-relación

El diagrama entidad-relación se entrega como imagen aparte (`modelo_er_raizsocial.png`). Representa cada relación con un rombo que lleva el verbo y la cardinalidad, y muestra las dos especializaciones de la sección 4.24 con el círculo `d` (parcial y disjunta): `Usuario` en `Moderador` y `Administrador`, y `Post` en `Post_Oferta_Intercambio` y `Post_Solicitud_Intercambio`.
