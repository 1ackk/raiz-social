# Memoria de RaízSocial: análisis y planificación

Proyecto Intermodular (0616), 2º DAW. Equipo Chumbos: Zaida Castejón, Ian Navarro y Javier Gallego.

## 1. Introducción

### 1.1. Contexto y problema

RaízSocial es una aplicación web para que los aficionados a las plantas intercambien esquejes, semillas y plantas con personas de su misma zona. Nace de tres problemas que recogimos en el Lean Canvas:

- **Conseguir plantas poco comunes es caro**, y no hay un canal fiable para intercambiarlas con gente cercana.
- **Los intercambios actuales son desordenados.** Se acuerdan en grupos de redes sociales, sin reputación, sin seguimiento de cada propuesta y sin filtro por cercanía.
- **Quien empieza no tiene una comunidad local** donde resolver sus dudas de cuidado.

### 1.2. Propuesta

La propuesta de valor se resume en una frase: intercambia esquejes y plantas con otros plantófilos de tu zona, en vez de comprarlas.

El recorrido principal tiene cuatro pasos. Un usuario publica un anuncio (*listing*) de «ofrezco» o «busco», otro le propone un intercambio, los dos quedan en persona y, cuando ambos confirman que se ha hecho, se valoran. Esas valoraciones forman la reputación de cada usuario, que ayuda a confiar en alguien a quien no se conoce.

### 1.3. Objetivos

El objetivo general es desarrollar una red social de nicho centrada en el cuidado de la colección personal y en el trueque entre usuarios de una misma zona. Los objetivos específicos son:

1. Fomentar la economía circular entre aficionados: intercambiar en lugar de comprar.
2. Generar confianza entre desconocidos con valoraciones mutuas y una reputación basada en intercambios completados.
3. Facilitar el contacto y la coordinación con chat 1:1 y notificaciones en tiempo real.
4. Entregar una aplicación web funcional, probada y fácil de desplegar.

### 1.4. Equipo

| Persona | Área principal | Otras responsabilidades |
| --- | --- | --- |
| Zaida Castejón | Frontend | Guía de estilo, accesibilidad y páginas legales |
| Ian Navarro | Backend | Product Owner, tiempo real y manual de usuario |
| Javier Gallego | Base de datos | Docker, despliegue, moderación y Scrum Master del sprint 1 |

## 2. Alcance

La primera versión cubre el ciclo completo del trueque, desde el registro hasta la valoración, y deja fuera todo lo que no es imprescindible para probarlo. Con tres personas y plazo limitado, preferimos pocas funciones terminadas a muchas a medias.

### 2.1. Qué incluye

- Registro, inicio de sesión y roles de usuario y moderador.
- Perfil de usuario y «Mi jardín», con las plantas de la colección personal.
- Listings «ofrezco» y «busco», con filtros por zona aproximada y tipo de planta.
- Propuestas de intercambio con cinco estados: pendiente, aceptada, rechazada, completada y cancelada.
- Valoraciones mutuas y reputación.
- Chat 1:1 y notificaciones en tiempo real.
- Reporte de contenido y usuarios, y panel de moderación.
- Interfaz adaptable a móvil, tableta y escritorio.

### 2.2. Qué queda fuera

| Función excluida | Motivo |
| --- | --- |
| Publicaciones, «me gusta», comentarios, seguidores y grupos temáticos | No hacen falta para completar un trueque. Son una ampliación posible si el plazo lo permite |
| Mapa de ubicación | Filtrar por municipio cubre la necesidad en esta versión |
| Identificación de plantas por foto y recomendaciones | La identificación depende de una API externa con cuota limitada, y ninguna de las dos es necesaria para el trueque |
| Pagos, compraventa y envíos | El intercambio se acuerda en la plataforma y se hace en persona |
| Resolución formal de disputas | Solo se cubren el reporte y la moderación |
| Aplicación móvil nativa | La web adaptable ya se puede usar desde el móvil |

### 2.3. Orden de recorte

Si el proyecto se retrasa y se agota la reserva de tiempo, el alcance se recorta en este orden: chat, notificaciones en tiempo real, reportes y moderación, y perfil. Las nueve historias imprescindibles (HU-01 a HU-09) no se tocan.

## 3. Análisis

### 3.1. Usuarios

El primer público son aficionados a las plantas de Murcia y alrededores, de 20 a 40 años, que ya intercambian esquejes en grupos de Facebook o Instagram y a los que les sobran plantas. El segmento amplio incluye a quienes decoran su casa con plantas y a quienes quieren empezar a cultivar.

Entre ellos hay también aficionados de mayor edad o con menos soltura tecnológica. Por eso la interfaz usa un lenguaje sencillo, pocos pasos por tarea y ninguna acción escondida tras gestos o menús ocultos.

### 3.2. Alternativas existentes

Las alternativas que identificamos son los grupos de Facebook, Wallapop o Vinted y PlantSwap.io. Según nuestro análisis en el Lean Canvas, ninguna combina las tres cosas que necesita el trueque local: intercambio, zona y reputación verificada.

RaízSocial no parte con una ventaja difícil de copiar, sino que la construye con el uso: usuarios concentrados en una zona, reputación por intercambios completados, datos sobre la demanda de especies y cultura de comunidad.

### 3.3. Hipótesis más arriesgada

El proyecto solo tiene sentido si hay suficientes usuarios cercanos y si prefieren RaízSocial a los grupos que ya usan. Sin densidad local, la aplicación queda vacía, un problema conocido como arranque en frío (*cold start*).

Para comprobarlo planteamos observar durante dos semanas 3 o 4 grupos de trueque de Murcia y entrevistar a entre 8 y 10 de sus miembros.

Esta validación no se ha realizado, porque no era necesaria para desarrollar ni probar la aplicación. La hipótesis sigue, por tanto, sin comprobar, y habría que validarla antes de un lanzamiento real.

En la demostración, los datos de ejemplo permiten probar el intercambio sin una comunidad real. Si el producto se lanzara, su métrica principal serían los intercambios completados al mes, con un objetivo de 10 en la beta.

### 3.4. Viabilidad técnica

El proyecto es viable con los conocimientos del equipo, porque cada capa usa una tecnología que alguno de los tres ya maneja.

| Capa | Elección | Alternativas descartadas | Motivo principal |
| --- | --- | --- | --- |
| Frontend | React con Vite y Tailwind | Vue 3, Blade | Permite trabajar en paralelo con el backend a partir del contrato de la API |
| Backend | Laravel (API REST) | Express, Symfony | Trae ORM, migraciones, validación y autenticación |
| Base de datos | MySQL 8 | PostgreSQL, MongoDB | El dominio es relacional y es el motor que el equipo conoce |

Hay dos riesgos técnicos. Cada área tiene un único responsable, lo que se mitiga con revisión cruzada y con la API documentada. Además, nadie del equipo había usado antes Sanctum (autenticación) ni Reverb y Echo (tiempo real), por lo que el plan incluye una prueba de concepto antes de construir las notificaciones.

### 3.5. Viabilidad económica

Las herramientas de desarrollo son gratuitas y el núcleo es software libre. Publicar la demostración costaría unos 50 €, como se detalla en el apartado 5.7, y en un portátil con Docker no tendría coste.

El Lean Canvas estima entre 460 y 700 € para un primer año con lanzamiento real, contando dominio, infraestructura y publicidad. Los ingresos vendrían de anuncios de viveros y tiendas locales de jardinería y, más adelante, de publicaciones destacadas.

### 3.6. Marco legal

| Norma | Qué implica en RaízSocial |
| --- | --- |
| RGPD y LOPDGDD (Ley Orgánica 3/2018) | La ubicación y el chat son datos personales. Hacen falta política de privacidad, consentimiento y una edad mínima de 14 años. Solo se muestra la zona aproximada |
| LSSI-CE (Ley 34/2002) | Aviso legal con los datos del titular y política de cookies |
| Real Decreto 630/2013, de especies exóticas invasoras | No se puede publicar un listing con una especie del catálogo prohibida en la Península. Las que solo se prohíben en Canarias o Baleares no se bloquean en esta versión |

Antes de un lanzamiento real habría que revisar también la normativa de especies protegidas (CITES) y de sanidad vegetal. Las obligaciones fiscales y de Seguridad Social solo surgirían al haber ingresos.

## 4. Requisitos

Los requisitos parten de 18 casos de uso (CU), que después se convirtieron en las historias de usuario (HU) del Product Backlog. Cada historia conserva su caso de uso de origen, de modo que se puede seguir un requisito desde el análisis hasta las pruebas.

### 4.1. Actores

| Actor | Papel en el sistema |
| --- | --- |
| Visitante | Persona sin sesión iniciada. Puede ver los listings públicos y registrarse, pero no proponer intercambios ni contactar con nadie |
| Usuario registrado | Actor principal. Gestiona su perfil y su jardín, publica, propone, responde, chatea, valora y reporta |
| Moderador | Revisa los reportes, retira contenido y suspende o reactiva usuarios |
| Sistema | Actor secundario. Comprueba la disponibilidad de los listings, envía notificaciones y recalcula la reputación |

### 4.2. Casos de uso

El diagrama recoge los 18 casos de uso y sus relaciones. El núcleo es la cadena de CU-08 a CU-11: proponer, responder, completar y valorar.

![Diagrama UML de casos de uso de RaízSocial con cuatro actores y 18 casos de uso](img/casos-uso.png)

Figura 1. Diagrama de casos de uso.

### 4.3. Requisitos funcionales

El backlog tiene 14 historias dentro del alcance, con 57 puntos: 34 de prioridad Must (imprescindible) y 23 de prioridad Should (importante, pero recortable).

| Historia | El sistema debe permitir | Prioridad | Puntos | Origen |
| --- | --- | --- | --- | --- |
| HU-01 | Registrarse con correo, contraseña, fecha de nacimiento, municipio y aceptación de la política de privacidad | Must | 3 | CU-01 |
| HU-02 | Iniciar y cerrar sesión, sin acceso para las cuentas suspendidas | Must | 2 | CU-02 |
| HU-03 | Publicar y retirar listings «ofrezco» o «busco» con al menos una foto | Must | 5 | CU-06 |
| HU-04 | Explorar los listings y filtrarlos por zona, tipo de planta y sentido del intercambio | Must | 5 | CU-03, CU-07 |
| HU-05 | Añadir, editar y eliminar plantas de «Mi jardín» | Must | 5 | CU-05 |
| HU-06 | Proponer un intercambio ofreciendo un listing propio o una planta del jardín | Must | 5 | CU-08, CU-18 |
| HU-07 | Aceptar o rechazar las propuestas recibidas | Must | 3 | CU-09 |
| HU-08 | Completar un intercambio con la confirmación de las dos partes, o cancelarlo antes de que ambas confirmen | Must | 3 | CU-10 |
| HU-09 | Valorar a la otra parte de 1 a 5 estrellas y actualizar su reputación | Must | 3 | CU-11, CU-17 |
| HU-10 | Recibir avisos en tiempo real y consultar los pendientes | Should | 5 | CU-16 |
| HU-11 | Editar el perfil propio y ver el de otros usuarios con su jardín y su reputación | Should | 3 | CU-04 |
| HU-12 | Reportar un listing, un mensaje o un usuario | Should | 2 | CU-13 |
| HU-13 | Resolver reportes y suspender o reactivar usuarios | Should | 5 | CU-14, CU-15 |
| HU-14 | Chatear 1:1 con la otra persona de una propuesta | Should | 8 | CU-12 |

Otras dos historias, el mapa (HU-15) y los pagos y envíos (HU-16), están marcadas como Won’t y quedan fuera de esta versión. Los criterios de aceptación completos, en formato Dado / Cuando / Entonces, están en el fichero [`BACKLOG.md`](../../BACKLOG.md) del repositorio.

### 4.4. Estados de un intercambio

La propuesta de intercambio es la pieza central del sistema, y su estado determina qué puede hacer cada parte.

| Estado | Cuándo se llega | Efecto en el listing |
| --- | --- | --- |
| Pendiente | Al enviar la propuesta | Sigue visible y admite otras propuestas |
| Aceptada | El propietario la acepta | Queda reservado y las demás propuestas pendientes se rechazan |
| Rechazada | El propietario la rechaza, acepta otra o retira el listing | No cambia por este rechazo |
| Completada | Las dos partes confirman el trueque | Se cierra y se habilita la valoración |
| Cancelada | Una de las partes cancela un intercambio aceptado antes de que ambas confirmen | Vuelve a estar activo y aparece de nuevo en las búsquedas |

La doble confirmación evita que alguien infle su reputación por su cuenta. La cancelación evita que un listing quede reservado para siempre si alguien no se presenta, y un intercambio cancelado no se puede valorar ni cuenta para la reputación. Un usuario solo puede tener una propuesta pendiente por listing.

### 4.5. Requisitos no funcionales

| ID | Requisito | Cómo se comprueba |
| --- | --- | --- |
| RNF-01 | Diseño adaptable, sin perder funciones ni provocar desplazamiento horizontal | Pruebas a 375, 768 y 1280 px |
| RNF-02 | Accesibilidad: contraste suficiente, texto base de 16 px, áreas de clic de 48 × 48 px, uso con teclado y textos alternativos | Lighthouse con 90 puntos o más, y extensión WAVE |
| RNF-03 | Rendimiento: carga en menos de 3 segundos, con imágenes WebP y carga diferida | Lighthouse y simulación de red 4G lenta |
| RNF-04 | Compatibilidad con Chrome, Firefox y Edge | Pruebas en los tres navegadores en cada versión |
| RNF-05 | Seguridad: contraseñas de al menos 8 caracteres guardadas cifradas, y errores de acceso que no revelan qué dato ha fallado | Tests automáticos con Pest |
| RNF-06 | Privacidad: nunca se muestra la dirección exacta, solo la zona aproximada | Revisión de los datos visibles antes de cada entrega |
| RNF-07 | Cumplimiento legal: aviso legal, política de privacidad y aviso de cookies | Revisión de las páginas legales |
| RNF-08 | Consistencia visual con una guía de estilo y componentes comunes | Revisión en cada entrega |

## 5. Planificación

El proyecto se planificó en 59 tareas y 229 horas, del 30/11/2026 al 30/04/2027. La demostración está prevista para el 03/03/2027, lo que deja unas tres semanas de reserva antes de Semana Santa y todo abril para cerrar la memoria y la defensa.

### 5.1. Metodología

Trabajamos con elementos de Scrum. Ian es el Product Owner, aunque las prioridades se acuerdan entre los tres, y Javier fue el Scrum Master del primer sprint. Las historias se priorizaron con el método MoSCoW y se estimaron en puntos con Planning Poker.

El seguimiento se hace en un tablero Kanban de GitHub Projects con cuatro columnas: Por hacer, En curso (con un máximo de tres tareas a la vez), Bloqueada y Hecho.

### 5.2. Desglose del trabajo

Más de la mitad de las horas (121 de 229) se dedican a las historias de usuario. El resto son tareas transversales. Ninguna tarea supera las 7 horas.

| Bloque | Tareas | Horas |
| --- | --- | --- |
| Preparación: repositorio, entorno, diseño, contrato de la API y base de datos | 11 | 38 |
| Historias Must (HU-01 a HU-09) | 18 | 76 |
| Historias Should (HU-10 a HU-14) | 10 | 45 |
| Pruebas, integración y correcciones | 9 | 33 |
| Páginas legales y cookies | 1 | 4 |
| Despliegue de la demostración | 2 | 9 |
| Memoria y manuales | 6 | 19 |
| Preparación de la defensa | 2 | 5 |
| **Total** | **59** | **229** |

El detalle de cada tarea, con su responsable, sus dependencias y sus recursos, está en la ficha de desglose ([`ficha_desglose_tareas.md`](../hito3/ficha_desglose_tareas.md)).

### 5.3. Calendario e hitos

El calendario cuenta con 8 horas por persona y semana. Descuenta los fines de semana, el 8 de diciembre, la Navidad (del 23/12 al 06/01) y la Semana Santa (del 29/03 al 05/04), y quedan 92 días laborables.

| Hito | Fecha prevista |
| --- | --- |
| Entrega del Hito 3 | 15/12/2026 |
| Entorno y modelo de datos listos | 15/12/2026 |
| Historias Must completas | 04/02/2027 |
| Historias Should completas | 11/02/2027 |
| Demostración desplegada | 03/03/2027 |
| Reserva de contingencia | Del 04/03 al 26/03/2027 |
| Entrega final | 30/04/2027, a falta de confirmar el día exacto |

El diagrama de Gantt muestra las tareas de cada persona. Las barras rojas forman el camino crítico.

![Diagrama de Gantt con las 59 tareas por persona, los hitos y la reserva de contingencia](../hito3/gantt.png)

Figura 2. Diagrama de Gantt del plan inicial, anterior a los ajustes del primer sprint.

### 5.4. Camino crítico

El camino crítico dura 51 días de trabajo. Lo marca sobre todo el backend: entorno, autenticación, listings, propuestas y estados del intercambio. Sigue con las notificaciones y el chat, y termina con la integración, las pruebas, las correcciones y el despliegue.

Por eso un retraso en el tiempo real retrasa todo el cierre, aunque sean historias Should. Si hay que recortar, el chat y las notificaciones son lo primero que sale, y eso también acorta esta cadena.

### 5.5. Reparto del trabajo y primer sprint

La carga está equilibrada: 78 horas de Zaida, 79 de Ian y 72 de Javier. El plan usa 229 de las 442 horas disponibles (52 %), así que queda margen para los exámenes y otras entregas.

El frontend y el backend avanzan en paralelo gracias a un contrato de la API acordado al principio. Así Zaida no tiene que esperar a que cada función del servidor esté terminada.

El primer sprint se planificó del 09/12 al 22/12/2026, con el objetivo de que un visitante pudiera registrarse, iniciar sesión y cerrarla. Se reservó un 20 % para imprevistos y se asignaron 8 tareas y 30 horas, por debajo de las 38,4 disponibles. Al prepararlo ajustamos el plan inicial:

- La interfaz de mis listings y la de exploración pasaron al segundo sprint.
- El inicio de sesión en el servidor se adelantó para poder cerrar la historia HU-02.
- Esta parte de la memoria pasó de Javier a Ian, para que nadie superase su disponibilidad.

### 5.6. Riesgos

| Riesgo | Probabilidad | Impacto | Respuesta |
| --- | --- | --- | --- |
| Las migraciones o los datos de referencia se retrasan y bloquean la autenticación | Media | Alto | Empezar por ellos. Si hace falta, usar una migración provisional |
| Los exámenes y otras entregas reducen la dedicación | Alta | Medio | Margen del 20 % y retirada de la última tarea no empezada |
| Lo que no esté terminado antes de Navidad queda parado dos semanas | Alta | Medio | Revisión a mitad de sprint y replanificación en el siguiente |
| Es la primera vez que usamos Sanctum | Media | Medio | Prueba previa con una ruta protegida y apoyo de la docente |
| El entorno Docker no funciona igual en los tres equipos | Media | Medio | Versiones de las imágenes fijadas y prueba en los tres el primer día |
| La interfaz y la API no encajan | Media | Medio | Contrato de la API compartido, que se actualiza antes de programar un cambio |
| Los datos del BOE o de los municipios son difíciles de importar | Media | Bajo | Cargar a mano un subconjunto y completarlo después |

El mayor riesgo del calendario es la dedicación. Si bajase de 8 a 5 horas semanales por persona, el desarrollo se alargaría hasta finales de abril y se agotaría la reserva.

### 5.7. Coste

| Concepto | Coste |
| --- | --- |
| Trabajo del equipo (229 horas) | 0 € |
| Dominio durante un año | 20 € |
| Un mes de infraestructura | 30 € |
| Licencias | 0 € |
| **Total** | **50 €** |

El trabajo no se computa como coste por ser un proyecto académico. Como referencia, a 12 €/h serían 2.748 €.

## Fuentes

**Documentos del proyecto**

- Lean Canvas (práctica 1.2, 04/10/2026).
- Ficha de requisitos y especificación de casos de uso (práctica 2.1, 07/10/2026).
- Ficha de stack tecnológico y arquitectura (práctica 2.2, 21/10/2026).
- Ficha de usabilidad, accesibilidad y pantallas (práctica 2.3, 30/10/2026).
- Product Backlog (práctica 3.1, 04/11/2026).
- Ficha de desglose de tareas y diagrama de Gantt (práctica 3.2, 04/12/2026).
- Planificación del sprint 1 (práctica 3.3, 14/12/2026).

**Fuentes externas**

- [Real Decreto 630/2013, Catálogo español de especies exóticas invasoras](https://boe.gob.es/boe/dias/2013/08/03/pdfs/BOE-A-2013-8565.pdf), BOE.
- [Orden TED/1096/2026](https://www.boe.es/boe/dias/2026/10/19/pdfs/BOE-A-2026-21770.pdf), última modificación del catálogo de especies exóticas invasoras incluida en la aplicación, BOE.
- [Catálogo Español de Especies Exóticas Invasoras](https://www.miteco.gob.es/es/biodiversidad/temas/conservacion-de-especies/especies-exoticas-invasoras/ce-eei-catalogo.aspx), tabla del 12/11/2026, Ministerio para la Transición Ecológica y el Reto Demográfico.
- [Relación de municipios y sus códigos por provincias](https://www.ine.es/dyngs/INEbase/es/operacion.htm?c=Estadistica_C&cid=1254736177031&menu=ultiDatos&idp=1254734710990), a 1 de enero de 2026. Elaboración propia con datos extraídos del sitio web del INE: www.ine.es.
- [Wikimedia Commons](https://commons.wikimedia.org), fotos de plantas de los datos de demostración, con licencias CC BY, CC BY-SA, CC0 y dominio público. Autor, enlace y licencia de cada una, en [ATRIBUCIONES.md](../../backend/database/data/ATRIBUCIONES.md).
- [Ley Orgánica 3/2018, de Protección de Datos Personales](https://www.boe.es/boe/dias/2018/12/06/pdfs/BOE-A-2018-16673.pdf), BOE.
- [Edad para consentir el tratamiento de datos](https://www.aepd.es/preguntas-frecuentes/10-menores-y-educacion/FAQ-1001-cual-es-la-edad-para-que-los-menores-puedan-prestar-consentimiento-para-tratar-sus-datos-personales), Agencia Española de Protección de Datos.
- [PlantSwap.io](https://www.plantswap.io), alternativa existente.
