# Product Backlog — RaízSocial

**Proyecto Intermodular (0616) — 2º DAW · Sesión 7 · Práctica 3.1**

| | |
|---|---|
| **Equipo** | RaízSocial (Chumbos) |
| **Fecha** | 04/11/2026 |
| **Product Owner** | Ian Navarro (las prioridades se acuerdan entre todo el equipo) |
| **Acuerdos de trabajo y Definición de Hecho** | [Acuerdos y DoD del equipo](./docs/ACUERDOS.md) |

> Las historias están ordenadas de mayor a menor prioridad, según el valor para el usuario y las dependencias de implementación.
> Los requisitos no funcionales de interfaz responsive, accesibilidad, seguridad de contraseñas y cumplimiento de la LSSI-CE (aviso legal, política de privacidad y banner de cookies) forman parte de la **Definición de Hecho** y se aplican a todas las historias.

---

## 1. Resumen del backlog

| ID | Historia (título breve) | Prioridad (MoSCoW) | Puntos | Origen (caso de uso / requisito) |
|---|---|---|---|---|
| HU-01 | Registrarse con consentimiento, edad mínima y zona | Must | 3 | CU-01 |
| HU-02 | Iniciar y cerrar sesión | Must | 2 | CU-02 |
| HU-03 | Publicar y gestionar listings «ofrezco / busco» | Must | 5 | CU-06 |
| HU-04 | Explorar y filtrar listings por zona y tipo | Must | 5 | CU-03 / CU-07 |
| HU-05 | Gestionar «Mi jardín» | Must | 5 | CU-05 |
| HU-06 | Proponer un intercambio | Must | 5 | CU-08 / CU-18 |
| HU-07 | Responder a una propuesta | Must | 3 | CU-09 |
| HU-08 | Completar un intercambio con doble confirmación | Must | 3 | CU-10 |
| HU-09 | Valorar el intercambio y actualizar la reputación | Must | 3 | CU-11 / CU-17 |
| HU-10 | Recibir notificaciones en tiempo real | Should | 5 | CU-16 |
| HU-11 | Gestionar mi perfil y ver perfiles públicos | Should | 3 | CU-04 |
| HU-12 | Reportar contenido o usuarios | Should | 2 | CU-13 |
| HU-13 | Moderar reportes y usuarios | Should | 5 | CU-14 / CU-15 |
| HU-14 | Chatear con otro usuario | Should | 8 | CU-12 |
| HU-15 | Ver los listings en un mapa | Won't | — | Ficha de requisitos, alcance fuera |
| HU-16 | Pagar y gestionar el envío de una planta | Won't | — | Ficha de requisitos, alcance fuera |

**Total:** 57 puntos (Must: 34 · Should: 23 · Won't: 2 historias sin estimar, fuera de esta versión)

---

## 2. Historias de usuario

### HU-01 — Registrarse con consentimiento, edad mínima y zona

**Como** visitante, **quiero** crear una cuenta indicando mi municipio **para** poder publicar listings e intercambiar plantas con gente de mi zona.

**Criterios de aceptación:**
- **Dado que** estoy en el formulario de registro, **cuando** envío un correo válido, una contraseña de al menos 8 caracteres, mi fecha de nacimiento, mi municipio y acepto la política de privacidad, **entonces** se crea mi cuenta con el rol de usuario registrado.
- **Dado que** mi fecha de nacimiento indica que tengo menos de 14 años, **cuando** intento registrarme, **entonces** el registro se rechaza con un mensaje que explica la edad mínima.
- **Dado que** el correo ya está registrado o falta la aceptación de la política de privacidad, **cuando** envío el formulario, **entonces** no se crea la cuenta y se indica el motivo conservando los datos introducidos.

**Prioridad:** Must · **Puntos:** 3 · **Origen:** CU-01

---

### HU-02 — Iniciar y cerrar sesión

**Como** usuario registrado, **quiero** iniciar y cerrar sesión **para** acceder a mis listings, propuestas e intercambios de forma segura.

**Criterios de aceptación:**
- **Dado que** tengo una cuenta activa, **cuando** introduzco mi correo y contraseña correctos, **entonces** accedo a la aplicación con mi sesión iniciada.
- **Dado que** introduzco datos incorrectos, **cuando** intento entrar, **entonces** se muestra un mensaje genérico de error sin indicar qué dato ha fallado.
- **Dado que** mi cuenta está suspendida por un moderador, **cuando** intento iniciar sesión, **entonces** se me informa de la suspensión y no accedo.
- **Dado que** tengo la sesión iniciada, **cuando** pulso «Cerrar sesión», **entonces** vuelvo a la parte pública y no puedo acceder a las páginas privadas.

**Prioridad:** Must · **Puntos:** 2 · **Origen:** CU-02

---

### HU-03 — Publicar y gestionar listings «ofrezco / busco»

**Como** usuario registrado, **quiero** publicar listings indicando si ofrezco o busco una planta, esqueje o semilla, y poder retirarlos, **para** que otros usuarios de mi zona me propongan intercambios.

**Criterios de aceptación:**
- **Dado que** he iniciado sesión, **cuando** relleno el tipo (ofrezco / busco), la especie, el tipo de planta, una descripción y al menos una foto, **entonces** el listing se publica con mi zona aproximada y aparece en las búsquedas.
- **Dado que** la especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013), **cuando** intento publicar, **entonces** la publicación se bloquea y se explica el motivo.
- **Dado que** falta un campo obligatorio o la imagen supera 5 MB, **cuando** intento publicar, **entonces** el listing no se guarda y se señalan los errores.
- **Dado que** tengo un listing activo, **cuando** lo retiro, **entonces** deja de aparecer en las búsquedas y sus propuestas pendientes pasan a «rechazada».

**Prioridad:** Must · **Puntos:** 5 · **Origen:** CU-06

---

### HU-04 — Explorar y filtrar listings por zona y tipo

**Como** visitante o usuario registrado, **quiero** explorar los listings y filtrarlos por zona y tipo de planta **para** encontrar intercambios que me interesen cerca de mí.

**Criterios de aceptación:**
- **Dado que** soy visitante, **cuando** entro en la web, **entonces** puedo ver los listings públicos, pero al pulsar «Proponer intercambio» se me pide iniciar sesión o registrarme.
- **Dado que** he iniciado sesión, **cuando** abro la búsqueda sin filtros, **entonces** veo los listings activos de mi zona, del más reciente al más antiguo.
- **Dado que** elijo una zona, un tipo de planta y «ofrezco» o «busco», **cuando** aplico los filtros, **entonces** solo aparecen los listings que cumplen todos.
- **Dado que** ningún listing cumple los filtros, **cuando** se muestran los resultados, **entonces** aparece un mensaje que sugiere ampliar la búsqueda.

**Prioridad:** Must · **Puntos:** 5 · **Origen:** CU-03 / CU-07

---

### HU-05 — Gestionar «Mi jardín»

**Como** usuario registrado, **quiero** añadir, editar y eliminar las plantas de mi colección **para** mostrar mi jardín y poder ofrecerlas en un intercambio.

**Criterios de aceptación:**
- **Dado que** estoy en «Mi jardín», **cuando** añado una planta con nombre, especie y foto, **entonces** aparece en mi colección.
- **Dado que** tengo una planta en mi jardín, **cuando** edito sus datos o la elimino, **entonces** el cambio se refleja inmediatamente.
- **Dado que** mi jardín está vacío, **cuando** entro en la sección, **entonces** veo un mensaje que me invita a añadir mi primera planta.

**Prioridad:** Must · **Puntos:** 5 · **Origen:** CU-05

---

### HU-06 — Proponer un intercambio

**Como** usuario registrado, **quiero** proponer un intercambio a quien ha publicado un listing, indicando qué ofrezco a cambio, **para** conseguir la planta sin comprarla.

**Criterios de aceptación:**
- **Dado que** abro un listing activo de otro usuario, **cuando** elijo uno de mis listings activos o una planta de «Mi jardín», añado un mensaje opcional y confirmo, **entonces** se crea una propuesta en estado «pendiente» que el propietario ve en «Mis intercambios».
- **Dado que** el listing ya está reservado, completado o retirado, **cuando** pulso «Proponer intercambio», **entonces** se me informa y vuelvo al listado.
- **Dado que** no tengo ningún listing activo ni plantas en «Mi jardín», **cuando** intento proponer, **entonces** se me sugiere publicar un listing o añadir una planta.
- **Dado que** ya tengo una propuesta pendiente para ese listing, **cuando** intento enviar otra, **entonces** se me indica y se enlaza la propuesta existente.

**Prioridad:** Must · **Puntos:** 5 · **Origen:** CU-08 / CU-18

---

### HU-07 — Responder a una propuesta

**Como** propietario de un listing, **quiero** aceptar o rechazar las propuestas que recibo **para** decidir con quién intercambio.

**Criterios de aceptación:**
- **Dado que** tengo una propuesta «pendiente» en «Mis intercambios», **cuando** la acepto, **entonces** pasa a «aceptada», el listing queda reservado y deja de admitir propuestas nuevas.
- **Dado que** tengo una propuesta «pendiente», **cuando** la rechazo, **entonces** pasa a «rechazada» y no puede volver a aceptarse.
- **Dado que** acepto una propuesta, **cuando** había otras pendientes para el mismo listing, **entonces** estas pasan a «rechazada».

**Prioridad:** Must · **Puntos:** 3 · **Origen:** CU-09

---

### HU-08 — Completar un intercambio con doble confirmación

**Como** parte de un intercambio aceptado, **quiero** confirmar que el trueque se ha realizado en persona **para** cerrarlo y que cuente para la reputación de ambos.

**Criterios de aceptación:**
- **Dado que** una propuesta está «aceptada» y soy una de sus partes, **cuando** pulso «Marcar como completado», **entonces** se registra mi confirmación y se indica que falta la de la otra parte.
- **Dado que** las dos partes han confirmado, **cuando** se registra la segunda confirmación, **entonces** la propuesta pasa a «completada» y los listings implicados se cierran.
- **Dado que** la propuesta ya no está «aceptada», **cuando** intento completarla, **entonces** el sistema lo informa y no lo permite.
- **Dado que** una propuesta está «aceptada», soy una de sus partes y no hemos confirmado las dos, **cuando** la cancelo, **entonces** pasa a «cancelada», los listings reservados vuelven a estar activos y se avisa a la otra parte.

**Prioridad:** Must · **Puntos:** 3 · **Origen:** CU-10

---

### HU-09 — Valorar el intercambio y actualizar la reputación

**Como** parte de un intercambio completado, **quiero** valorar a la otra persona **para** que la comunidad sepa en quién puede confiar.

**Criterios de aceptación:**
- **Dado que** un intercambio está «completado», **cuando** pongo de 1 a 5 estrellas y un comentario opcional, **entonces** se guarda la valoración y se recalcula la reputación de la otra persona (media y número de intercambios completados).
- **Dado que** no quiero valorar en ese momento, **cuando** vuelvo más tarde a «Mis intercambios», **entonces** sigo pudiendo hacerlo.
- **Dado que** ya he valorado ese intercambio o no está completado, **cuando** lo consulto, **entonces** la opción de valorar no está disponible.

**Prioridad:** Must · **Puntos:** 3 · **Origen:** CU-11 / CU-17

---

### HU-10 — Recibir notificaciones en tiempo real

**Como** usuario registrado, **quiero** recibir avisos en el momento en que alguien me propone un intercambio o cambia el estado de uno mío **para** responder a tiempo y no perder trueques.

**Criterios de aceptación:**
- **Dado que** tengo la aplicación abierta, **cuando** recibo una propuesta, una respuesta o una confirmación de intercambio, **entonces** aparece un aviso sin recargar la página y aumenta el contador de no leídos.
- **Dado que** no estaba conectado, **cuando** vuelvo a entrar, **entonces** veo los avisos pendientes en el centro de notificaciones.
- **Dado que** una de las partes ha confirmado un intercambio y la otra no, **cuando** pasan 3 días, **entonces** la otra parte recibe un recordatorio.

**Prioridad:** Should · **Puntos:** 5 · **Origen:** CU-16

---

### HU-11 — Gestionar mi perfil y ver perfiles públicos

**Como** usuario registrado, **quiero** editar mi perfil y consultar el de otros usuarios con su jardín y su reputación **para** decidir si me fío antes de intercambiar.

**Criterios de aceptación:**
- **Dado que** estoy en mi perfil, **cuando** cambio mi nombre, foto, descripción o municipio, **entonces** los cambios se guardan y se reflejan en mis listings.
- **Dado que** consulto el perfil de otro usuario, **cuando** se carga, **entonces** veo su nombre, zona aproximada (nunca la dirección exacta), «Mi jardín», puntuación media y número de intercambios completados.
- **Dado que** el usuario aún no tiene valoraciones, **cuando** consulto su perfil, **entonces** aparece como «Nuevo en RaízSocial».

**Prioridad:** Should · **Puntos:** 3 · **Origen:** CU-04

---

### HU-12 — Reportar contenido o usuarios

**Como** usuario registrado, **quiero** reportar un listing, un mensaje o un usuario inapropiado **para** mantener una comunidad segura y libre de fraudes.

**Criterios de aceptación:**
- **Dado que** veo un listing, un perfil o una conversación, **cuando** pulso «Reportar» y elijo un motivo, **entonces** el reporte queda registrado como «pendiente» para los moderadores.
- **Dado que** ya he reportado ese mismo contenido, **cuando** intento reportarlo de nuevo, **entonces** se me indica que el reporte ya está en revisión.

**Prioridad:** Should · **Puntos:** 2 · **Origen:** CU-13

---

### HU-13 — Moderar reportes y usuarios

**Como** moderador, **quiero** revisar los reportes pendientes y resolverlos retirando contenido, avisando o suspendiendo usuarios **para** mantener la calidad de la comunidad.

**Criterios de aceptación:**
- **Dado que** tengo el rol de moderador, **cuando** entro en el panel de moderación, **entonces** veo los reportes pendientes filtrables por tipo y fecha, con el motivo y el historial del reportado.
- **Dado que** un reporte procede, **cuando** elijo retirar el contenido, avisar o suspender al usuario y escribo una nota, **entonces** el reporte pasa a «resuelto» con moderador y fecha, y se notifica a quien lo envió.
- **Dado que** un usuario está suspendido, **cuando** el moderador lo reactiva, **entonces** puede volver a iniciar sesión.
- **Dado que** soy un usuario sin rol de moderador, **cuando** intento acceder al panel, **entonces** se me deniega el acceso.

**Prioridad:** Should · **Puntos:** 5 · **Origen:** CU-14 / CU-15

---

### HU-14 — Chatear con otro usuario

**Como** usuario registrado, **quiero** chatear 1:1 con la otra persona de una propuesta **para** negociar los detalles y acordar dónde y cuándo hacer el trueque.

**Criterios de aceptación:**
- **Dado que** existe una propuesta entre dos usuarios, **cuando** uno abre la conversación y envía un mensaje, **entonces** el otro lo recibe en tiempo real si está conectado, o lo ve al volver a entrar.
- **Dado que** no existe ninguna propuesta entre dos usuarios, **cuando** uno consulta el perfil del otro, **entonces** no se muestra la opción de chatear.
- **Dado que** recibo un mensaje inapropiado, **cuando** lo reporto desde la conversación, **entonces** se crea un reporte con ese mensaje (HU-12).

**Prioridad:** Should · **Puntos:** 8 · **Origen:** CU-12

---

### HU-15 — Ver los listings en un mapa

**Como** usuario registrado, **quiero** ver los listings cercanos sobre un mapa **para** localizar de un vistazo los intercambios más próximos a mí.

**Criterios de aceptación:**
- **Dado que** estoy en la búsqueda, **cuando** cambio a la vista de mapa, **entonces** cada listing activo aparece en su zona aproximada, nunca en la dirección exacta.
- **Dado que** pulso un punto del mapa, **cuando** se abre su ficha, **entonces** veo el resumen del listing y puedo ir a su detalle.

**Prioridad:** Won't · **Puntos:** — · **Origen:** Ficha de requisitos (Hito 2), alcance que queda fuera: «mapa de ubicación». En esta versión se filtra por municipio (HU-04).

---

### HU-16 — Pagar y gestionar el envío de una planta

**Como** usuario registrado, **quiero** pagar una planta y que me la envíen a casa **para** conseguirla aunque la otra persona viva lejos.

**Criterios de aceptación:**
- **Dado que** un listing admite venta, **cuando** pago con tarjeta, **entonces** se registra la compra y se avisa al vendedor.
- **Dado que** la compra está pagada, **cuando** el vendedor indica el número de seguimiento, **entonces** el comprador puede consultar el estado del envío.

**Prioridad:** Won't · **Puntos:** — · **Origen:** Ficha de requisitos (Hito 2), alcance que queda fuera: «pagos, compraventa y gestión de envíos». El intercambio se acuerda en la plataforma y se hace en persona.

---

## 3. Registro de la estimación (Planning Poker)

Solo se anotan las historias en las que hubo una diferencia grande entre estimaciones.

| ID | Estimaciones iniciales | Estimación final | Qué se descubrió en la discusión |
|---|---|---|---|
| HU-03 | Ian: 3 · Javier: 8 · Zaida: 5 | 5 | Javier contaba con cargar el catálogo de especies invasoras (RD 630/2013) desde una API; como no hay API oficial, se acuerda una tabla propia en la base de datos cargada con un seeder. |
| HU-08 | Ian: 2 · Javier: 3 · Zaida: 8 | 3 | Zaida pensaba en una pantalla con el estado de ambas confirmaciones en directo; se acuerda mostrar el estado al recargar y dejar el aviso en tiempo real para HU-10. |
| HU-14 | Ian: 13 · Javier: 5 · Zaida: 8 | 8 | Ian contaba con enviar fotos y con la parte de tiempo real en el servidor, que nadie domina; se descartan las imágenes en esta versión y se reutiliza la conexión de HU-10. |

## 4. Historias divididas

| Épica o historia original | Se divide en |
|---|---|
| «Como usuario quiero intercambiar plantas con otros» (épica) | HU-06 Proponer · HU-07 Responder · HU-08 Completar · HU-09 Valorar |
| «Perfil con Mi jardín y reputación» (estimada en 13) | HU-05 Gestionar «Mi jardín» (5) · HU-11 Perfil propio y público (3) |

**Historias agrupadas.** Casos de uso agrupados en una sola historia por ser pequeños o inseparables: CU-03 + CU-07 (HU-04), CU-08 + CU-18 (HU-06), CU-11 + CU-17 (HU-09) y CU-14 + CU-15 (HU-13).

## 5. Comprobación INVEST

| Criterio | ¿Se cumple en todas las historias? | Historias que hay que revisar |
|---|---|---|
| **Independiente** | Parcialmente | HU-07, HU-08 y HU-09 dependen de HU-06 (flujo del intercambio). HU-06 no depende de HU-10: la propuesta se ve en «Mis intercambios» aunque las notificaciones aún no existan. |
| **Negociable** | Sí | — |
| **Valiosa** | Sí | HU-15 y HU-16 (Won't) aportan valor, pero se dejan fuera de esta versión por alcance. |
| **Estimable** | Sí | HU-14: se estima tras acordar la tecnología de tiempo real con HU-10. HU-15 y HU-16 no se estiman por ser Won't. |
| **Pequeña** | Sí | HU-14 (8 puntos) es la mayor; si no cabe en un sprint, separar mensajería básica y mensajes no leídos. |
| **Comprobable** | Sí | Todas tienen criterios Dado / Cuando / Entonces que servirán de base a las pruebas del Hito 4. |

## 6. Trazabilidad con los casos de uso y el alcance del Hito 2

| Caso de uso | Historia |
|---|---|
| CU-01 Registrarse | HU-01 |
| CU-02 Iniciar sesión | HU-02 |
| CU-03 Explorar listings | HU-04 |
| CU-04 Gestionar perfil | HU-11 |
| CU-05 Gestionar «Mi jardín» | HU-05 |
| CU-06 Publicar listing | HU-03 |
| CU-07 Buscar y filtrar listings | HU-04 |
| CU-08 Proponer intercambio | HU-06 |
| CU-09 Responder propuesta | HU-07 |
| CU-10 Completar intercambio | HU-08 |
| CU-11 Valorar intercambio | HU-09 |
| CU-12 Chatear con otro usuario | HU-14 |
| CU-13 Reportar contenido o usuario | HU-12 |
| CU-14 Gestionar reportes | HU-13 |
| CU-15 Gestionar usuarios | HU-13 |
| CU-16 Enviar notificación en tiempo real | HU-10 |
| CU-17 Recalcular reputación | HU-09 |
| CU-18 Verificar disponibilidad del listing | HU-06 |
| Fuera de alcance: mapa de ubicación | HU-15 (Won't) |
| Fuera de alcance: pagos, compraventa y envíos | HU-16 (Won't) |

La ficha de requisitos del Hito 2 no numera requisitos funcionales (RF), por lo que el origen de cada historia se indica con su caso de uso; los requisitos no funcionales se recogen en la Definición de Hecho.

Quedan fuera de esta versión, según el alcance del Hito 2: publicaciones, likes, comentarios y grupos; identificación de plantas por foto, mapa (HU-15) y recomendaciones; pagos, compraventa y envíos (HU-16); resolución formal de disputas; aplicación móvil nativa.
