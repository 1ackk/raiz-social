# Ficha de desglose de tareas y planificación

**Proyecto Intermodular (0616) — 2º DAW · Sesión 8 · Práctica 3.2**

**Equipo:** RaízSocial (Chumbos) — Zaida Castejón (frontend), Ian Navarro (backend) y Javier Gallego (base de datos) · **Fecha:** 04/12/2026

> Esta ficha se guarda en `docs/hito3/` del repositorio, junto con `planificacion.md`, que contiene el diagrama de Gantt.

**Supuestos de la planificación.**
- **Periodo:** del lunes 30/11/2026 al 30/04/2027, fecha prevista de entrega del proyecto. Se excluyen los fines de semana, el festivo del 08/12, las vacaciones de Navidad (23/12 al 06/01) y la Semana Santa (29/03 al 05/04). Quedan 92 días laborables.
- **Dedicación:** 8 h por persona y semana (1,6 h por día laborable), es decir, 24 h por semana para el equipo.
- **Alcance:** todo el Product Backlog del 04/11/2026: historias **Must** HU-01 a HU-09 (34 puntos) y **Should** HU-10 a HU-14 (23 puntos). Quedan fuera las historias **Won't** HU-15 (mapa) y HU-16 (pagos y envíos) y, como en el Hito 2, las publicaciones, likes, comentarios y grupos, la identificación de plantas por foto, las recomendaciones, la resolución formal de disputas y la app móvil nativa.
- **Definición de Hecho:** responsive, accesibilidad, seguridad de contraseñas y LSSI-CE (aviso legal, privacidad y cookies) se aplican a todas las historias y tienen tareas propias (T46, T49).
- **Pruebas:** Pest en el backend y Jest + React Testing Library en el frontend.

## 1. Estructura de desglose del trabajo (EDT)

Ninguna tarea supera las 8–10 horas (la mayor es de 7 h). Las tareas del camino crítico van marcadas con **(CC)**.

| ID | Tarea | Historia | Horas | Resp. | Pred. | Recursos y logística |
|---|---|---|---|---|---|---|
| T01 | Repositorio en GitHub: estructura backend/frontend/docs, ramas (main/develop/feature), protección de main, .gitignore y plantilla de PR **(CC)** | Transversal | 2 | Ian | — | Cuenta de GitHub de los 3; Git |
| T02 | Wireframes de las pantallas y guía de estilo accesible (paleta con contraste, texto de 16 px, áreas de clic de 48 px) | Transversal | 3 | Zaida | — | Figma (plan gratuito) o papel; verificador de contraste |
| T03 | Planificación: EDT, Gantt y reparto de tareas (esta ficha) | Transversal | 2 | Ian | — | Plantilla de la práctica; reunión de equipo de 1 h |
| T04 | Entorno de desarrollo con Docker Compose (MySQL, Laravel, Node/Vite) y .env.example **(CC)** | Transversal | 5 | Javier | T01 | Docker Desktop en los 3 equipos; imágenes oficiales |
| T05 | Esqueleto de la SPA: React + Vite + Tailwind + React Router y cliente HTTP | Transversal | 4 | Zaida | T01 | Contenedor Node; npm |
| T06 | Contrato de la API: endpoints, métodos y JSON de ejemplo (docs/api.md) | Transversal | 3 | Ian | T02 | Markdown; Postman o Bruno |
| T07 | Modelo E-R y diccionario de datos (usuarios, plantas, listings, propuestas, confirmaciones, valoraciones, reportes, notificaciones, mensajes) | Transversal | 4 | Javier | T01 | draw.io; MySQL Workbench |
| T08 | UI de registro con validación de edad, municipio y consentimiento, conservando los datos al fallar | HU-01 | 4 | Zaida | T02, T05, T06 | React Router; contrato de API |
| T09 | Esqueleto de la API Laravel: instalación, conexión a MySQL, Sanctum, CORS, ruta /api/health y configuración de Pest **(CC)** | Transversal | 4 | Ian | T04 | Contenedor PHP/Composer; Pest |
| T10 | UI de inicio y cierre de sesión, guardado de sesión y rutas privadas | HU-02 | 4 | Zaida | T08 | React Router; contrato de API |
| T11 | Migraciones y modelos Eloquent con sus relaciones **(CC)** | Transversal | 6 | Javier | T07, T09 | Contenedor MySQL; Laravel |
| T12 | UI de «Mi jardín»: colección, alta, edición, borrado con confirmación y estado vacío | HU-05 | 5 | Zaida | T10 | Tailwind; contrato de API |
| T13 | Datos de referencia: catálogo de especies invasoras (RD 630/2013), municipios y tipos de planta | Transversal | 3 | Javier | T07 | BOE (catálogo de especies exóticas invasoras); listado de municipios |
| T14 | Seeders y factories con datos de demostración (usuarios, plantas, listings) | Transversal | 2 | Javier | T11, T13 | Fotos con licencia libre (Wikimedia Commons) |
| T15 | API de registro: edad mínima de 14 años, municipio, aceptación de privacidad, correo único y contraseña ≥ 8 caracteres cifrada **(CC)** | HU-01 | 4 | Ian | T11, T13 | Laravel Sanctum; Postman o Bruno |
| T16 | UI para publicar, ver y retirar mis listings, con barra de progreso de subida | HU-03 | 5 | Zaida | T12 | Tailwind; contrato de API |
| T17 | Memoria: introducción, alcance, análisis, requisitos y planificación | Transversal | 3 | Javier | T07 | Plantilla de la memoria; documentos de los hitos 1 y 2 |
| T18 | API de inicio y cierre de sesión: error genérico y bloqueo de cuentas suspendidas **(CC)** | HU-02 | 3 | Ian | T15 | Laravel Sanctum; Postman o Bruno |
| T19 | UI de exploración pública con filtros que se conservan, estado sin resultados y aviso de inicio de sesión al proponer | HU-04 | 5 | Zaida | T16 | React Query; contrato de API |
| T20 | API de «Mi jardín»: alta, edición y borrado de plantas con foto **(CC)** | HU-05 | 4 | Javier | T18 | Almacenamiento local de imágenes (volumen Docker) |
| T21 | UI para proponer un intercambio con resumen previo (ofreces/pides), mensaje opcional y avisos de no disponible | HU-06 | 4 | Zaida | T19 | Tailwind; contrato de API |
| T22 | API de listings «ofrezco/busco»: alta con foto (máx. 5 MB), bloqueo de especies invasoras y retirada que rechaza las propuestas pendientes **(CC)** | HU-03 | 6 | Ian | T13, T20 | Laravel; catálogo de invasoras |
| T23 | UI del botón «Reportar» con motivo y aviso de reporte ya en revisión | HU-12 | 3 | Javier | T19 | Tailwind; contrato de API |
| T24 | UI del panel de moderación: reportes filtrables, historial, acciones y nota de resolución | HU-13 | 5 | Javier | T23 | Tailwind; contrato de API |
| T25 | UI de «Mis intercambios»: propuestas enviadas y recibidas con estado en texto e icono, y aceptar o rechazar | HU-07 | 5 | Zaida | T21 | React Query; contrato de API |
| T26 | API de propuestas: verificación de disponibilidad del listing, propuesta pendiente única por listing y creación **(CC)** | HU-06 | 5 | Ian | T22 | Laravel (Policies); diagrama de estados |
| T27 | API de reportes de listings, perfiles y mensajes, sin duplicados del mismo usuario | HU-12 | 2 | Javier | T22 | Laravel; MySQL |
| T28 | UI de avisos en vivo con Echo: contador de no leídos y centro de notificaciones | HU-10 | 5 | Zaida | T25 | Laravel Echo; contrato de API |
| T29 | API de moderación: rol de moderador, resolver reportes (retirar, avisar, suspender), reactivar usuarios y notificar al denunciante | HU-13 | 5 | Javier | T18, T27 | Laravel (middleware de rol); MySQL |
| T30 | API para aceptar o rechazar propuestas: el listing queda reservado y las demás pendientes se rechazan **(CC)** | HU-07 | 4 | Ian | T26 | Laravel; transacciones MySQL |
| T31 | UI de conversación vinculada a una propuesta, con mensajes en vivo y reporte de mensajes | HU-14 | 5 | Zaida | T28 | Laravel Echo; contrato de API |
| T32 | API de perfil: editar nombre, foto, descripción y municipio, y ver perfiles públicos con jardín y reputación | HU-11 | 3 | Javier | T20 | Laravel; Postman o Bruno |
| T33 | API de completar intercambio con doble confirmación; al confirmar ambas partes se cierran los listings **(CC)** | HU-08 | 3 | Ian | T30 | Laravel; transacciones MySQL |
| T34 | UI de «Marcar como completado» con estado de confirmación parcial | HU-08 | 3 | Zaida | T25 | Tailwind; contrato de API |
| T35 | API de valoraciones (1–5 estrellas y comentario opcional) y recálculo de reputación (media y nº de intercambios) | HU-09 | 4 | Javier | T33 | MySQL (agregados); Laravel |
| T36 | API de notificaciones en tiempo real con Reverb (prueba de concepto incluida), centro de avisos y recordatorio a los 3 días **(CC)** | HU-10 | 7 | Ian | T33 | Laravel Reverb; documentación oficial; tarea programada de Laravel |
| T37 | UI para valorar desde «Mis intercambios», con opción de hacerlo más tarde | HU-09 | 3 | Zaida | T34 | Tailwind; contrato de API |
| T38 | Consulta pública de listings con filtros (zona, tipo de planta, ofrezco/busco), orden por fecha, paginación e índices | HU-04 | 5 | Javier | T14, T22 | MySQL (EXPLAIN); datos de demo |
| T39 | Tests del frontend: formularios clave y «Mis intercambios» | Transversal | 3 | Zaida | T25 | Jest + React Testing Library |
| T40 | API de chat 1:1 por propuesta: mensajes en tiempo real, historial y no leídos, reutilizando la conexión de HU-10 **(CC)** | HU-14 | 6 | Ian | T36 | Laravel Reverb; MySQL |
| T41 | Compose de demostración: build de producción, Nginx, servicio de Reverb, volúmenes y variables de entorno | Transversal | 5 | Javier | T05, T18 | Docker Compose; Nginx |
| T42 | Memoria: frontend, interfaz y decisiones técnicas justificadas | Transversal | 4 | Zaida | T39 | Plantilla de la memoria; capturas de pantalla |
| T43 | UI del perfil propio y público, con reputación y etiqueta «Nuevo en RaízSocial» | HU-11 | 4 | Zaida | T12 | Tailwind; contrato de API |
| T44 | Tests con Pest: propuestas, respuesta, completar y valoraciones (HU-06 a HU-09) | Transversal | 5 | Ian | T35 | Pest; BD de pruebas |
| T45 | Tests con Pest: perfil, reportes, moderación, notificaciones y chat (Should) **(CC)** | Transversal | 4 | Javier | T29, T32, T40 | Pest; BD de pruebas |
| T46 | Páginas legales y banner de cookies (aviso legal, política de privacidad, cookies) según LSSI-CE y RGPD, y página de créditos de las fotos y los datos (ver el detalle bajo la tabla) | Transversal (DoD) | 4 | Zaida | T05 | Textos legales redactados por el equipo; plantilla de la AEPD; `backend/database/data/ATRIBUCIONES.md` |
| T47 | Manual de instalación y despliegue, y actualización del README | Transversal | 2 | Javier | T41 | README.md; prueba en un equipo limpio |
| T48 | Tests con Pest: registro, sesión, jardín y listings (HU-01 a HU-05) | Transversal | 4 | Ian | T22 | Pest; BD de pruebas |
| T49 | Revisión de calidad de la DoD: responsive (375/768/1280 px), accesibilidad (Lighthouse ≥ 90 y WAVE) y navegadores (Chrome, Firefox, Edge) | Transversal (DoD) | 3 | Zaida | T24, T28, T31, T37, T43, T46 | Lighthouse; extensión WAVE; 3 navegadores |
| T50 | Integración front-back del flujo completo (registro → listing → propuesta → completar → valoración) y de las funciones Should **(CC)** | Transversal | 5 | Ian | T44, T45, T48, T49 | Entorno Docker completo; datos de demo |
| T51 | Pruebas manuales de extremo a extremo con checklist y registro de errores **(CC)** | Transversal | 3 | Javier | T50 | Checklist en docs/; 2 compañeros como probadores |
| T52 | Memoria: backend, API y decisiones técnicas justificadas | Transversal | 4 | Ian | T44, T50 | Plantilla de la memoria; capturas y diagramas |
| T53 | Corrección de errores del frontend y ajustes finales de UI **(CC)** | Transversal | 3 | Zaida | T39, T51 | Issues de GitHub |
| T54 | Corrección de errores del backend y congelación de versión **(CC)** | Transversal | 3 | Ian | T51 | Issues de GitHub |
| T55 | Manual de usuario con capturas de pantalla | Transversal | 3 | Ian | T51 | Demo desplegada para las capturas |
| T56 | Despliegue de la demostración con datos de ejemplo y ensayo del flujo **(CC)** | Transversal | 4 | Javier | T41, T53, T54 | Portátil de demo del equipo (o hosting del Lean Canvas); copia de seguridad de la BD |
| T57 | Defensa: guion y diapositivas | Transversal | 3 | Ian | T17, T44 | Herramienta de presentaciones; memoria terminada |
| T58 | Memoria: pruebas, despliegue, conclusiones y revisión final **(CC)** | Transversal | 3 | Javier | T17, T42, T52, T56 | Plantilla de la memoria; revisión cruzada del equipo |
| T59 | Defensa: ensayo y vídeo de respaldo de la demostración | Transversal | 2 | Zaida | T56, T57 | Proyector/aula; grabadora de pantalla |
| | **Total** | | **229** | | | |

*Resp.: persona responsable. Pred.: tareas predecesoras (las que deben terminar antes).*

**Detalle de la T46: página de créditos.** Los datos de demostración (T14) usan fotos de Wikimedia Commons cuyas licencias CC BY y CC BY-SA obligan a citar al autor donde se muestran, así que no basta con citarlo en el repositorio. Todos los autores, enlaces y licencias están en [ATRIBUCIONES.md](../../backend/database/data/ATRIBUCIONES.md). La página tiene que:

- Ser pública, sin iniciar sesión, y estar enlazada junto a las demás páginas legales.
- Mostrar de cada foto el título con enlace al original, el autor (escrito igual que en `ATRIBUCIONES.md`) y la licencia con su enlace.
- Indicar los cambios hechos en las fotos y citar al INE por los datos de municipios, como en `ATRIBUCIONES.md`.
- Estar lista antes de enseñar la aplicación con esas fotos: despliegue de la demostración (T56) y vídeo de la defensa (T59).

**Historias del Product Backlog (04/11/2026):**
- **Must:** HU-01 Registrarse · HU-02 Iniciar y cerrar sesión · HU-03 Publicar y gestionar listings · HU-04 Explorar y filtrar listings · HU-05 Gestionar «Mi jardín» · HU-06 Proponer un intercambio · HU-07 Responder a una propuesta · HU-08 Completar un intercambio · HU-09 Valorar y actualizar la reputación.
- **Should:** HU-10 Notificaciones en tiempo real · HU-11 Perfil propio y público · HU-12 Reportar · HU-13 Moderar · HU-14 Chat 1:1.

**Tareas transversales incluidas:** configuración del repositorio y del entorno (T01, T04, T09, T05), pruebas (T48, T44, T45, T39, T51), integración (T50), despliegue para la demostración (T41, T56), memoria y manuales (T17, T52, T42, T58, T55, T47) y preparación de la defensa (T57, T59).

## 2. Camino crítico

**Secuencia de tareas del camino crítico:** T01 → T04 → T09 → T11 → T15 → T18 → T20 → T22 → T26 → T30 → T33 → T36 → T40 → T45 → T50 → T51 → (T54 y T53 en paralelo) → T56 → T58.

**Duración total estimada del camino crítico:** 51 días de trabajo (unas 10 semanas de dedicación por dependencias puras; con la carga real de cada persona y las pausas de Navidad, el producto queda terminado y desplegado el 03/03/2027).

El camino lo marca la cadena del backend de Ian (autenticación → listings → propuestas y estados), que continúa con el tiempo real (HU-10 y HU-14, historias Should), los tests de T45, la integración, las pruebas manuales, las correcciones y el despliegue. Por eso un retraso en HU-10 o HU-14 retrasa el cierre del desarrollo. La memoria final (T58) y la defensa (T57, T59) no se han puesto a continuación del despliegue, sino en abril, a propósito, para dejar una reserva de contingencia de unas 3 semanas entre ambos bloques.

## 3. Tareas que dependen de terceros

| Tarea | De quién depende (servicio, cuenta, permiso…) | Margen de espera previsto |
|---|---|---|
| T01 Repositorio en GitHub | Cuenta de GitHub de cada miembro y creación del repositorio con permisos de escritura para los 3 | Se hace el primer día; margen de 1 día |
| T13 Datos de referencia | BOE: catálogo de especies exóticas invasoras (RD 630/2013) y listado oficial de municipios | Descargar antes del 10/12; margen de 3 días laborables |
| T14 Seeders y datos de demo | Fotos de plantas con licencia libre (Wikimedia Commons) o propias | Margen de 1 semana; si no hay, imágenes de relleno |
| T46 Páginas legales y cookies | Decisión del equipo sobre el titular del sitio y sus datos de contacto (aviso legal), y plantillas de la AEPD | Decidir antes del 04/02; una semana de antelación |
| T51 Pruebas manuales E2E | Disponibilidad de 2 compañeros ajenos al equipo como probadores | Pedirlo antes del 08/02; dos semanas de antelación |
| T42 Memoria (borrador) | Revisión de la profesora del módulo sobre el borrador de la memoria | Borrador el 08/02; margen de 2 semanas para recibir comentarios |
| T59 Ensayo de la defensa | Aula, proyector y red del centro para ensayar la demo | Reservar antes del 26/03; dos semanas de antelación |

## 4. Carga de trabajo por persona y semana (horas)

Se muestran las 4 primeras semanas del desarrollo: S1 = 30/11, S2 = 07/12 (festivo el 08/12), S3 = 14/12 y S4 = 21/12 (solo 2 días laborables antes de Navidad). Capacidad de cada persona: 8, 6,4, 8, 3,2 h.

| Persona | Semana 1 | Semana 2 | Semana 3 | Semana 4 | Total (4 semanas) |
|---|---|---|---|---|---|
| Zaida | 8 | 6,4 | 8 | 3,2 | 25,6 |
| Ian | 8 | 3 | 2,4 | 3,2 | 16,6 |
| Javier | 6 | 6,4 | 8 | 2,6 | 23 |
| **Total del equipo** | 22 | 15,8 | 18,4 | 9 | 65,2 |

Carga total del proyecto: Zaida 78 h, Ian 76 h y Javier 75 h (229 h).

**¿Hay alguna persona sobrecargada alguna semana? ¿Qué se ha cambiado para evitarlo?**

No. Nadie supera sus 8 h semanales. Zaida trabaja al 100 % de su capacidad en las semanas 1 a 3 porque el frontend arranca pronto contra el contrato de la API; Ian (3 y 2,4 h en las semanas 2 y 3) y Javier tienen huecos porque la API espera al entorno y al modelo de datos, y esos huecos quedan como margen. En el conjunto del proyecto el equipo usa 229 h de las 442 h disponibles hasta el 30/04/2027 (52 %): el desarrollo termina el 03/03/2027 y quedan unas 3 semanas de reserva sin tareas, además del margen de abril antes de la entrega.

Para repartir bien el trabajo, el reparto inicial (Zaida 86 h, Ian 76 h, Javier 68 h) se equilibró así: Zaida 78 h, Ian 76 h y Javier 75 h.

- Javier asume, además de la base de datos y Docker, parte del backend (Mi jardín, filtros, valoraciones, perfil, reportes y moderación) y la UI de reportes y del panel de moderación.
- Ian asume el backend de autenticación, listings y estados del intercambio, el tiempo real (Reverb), los tests con Pest de HU-01 a HU-09 y los manuales de usuario.
- El frontend trabaja en paralelo con el backend contra un contrato de API (T06), sin esperar a cada endpoint.
- Las semanas de Navidad (23/12 al 06/01) y de Semana Santa (29/03 al 05/04) se han dejado sin trabajo planificado.

**Riesgo:** el plan solo se sostiene si se cumplen las 8 h/semana. Si la dedicación media baja a 5 h/semana, el calendario se estiraría hasta finales de abril y se agotaría toda la reserva de contingencia.

## 5. Estimación del coste del proyecto

| Concepto | Cantidad | Coste unitario | Total |
|---|---|---|---|
| Horas de trabajo del equipo | 229 h | 0 €/h | 0 € |
| Servicios en la nube, dominios, cuentas de desarrollador | 1 dominio (1 año) + 1 mes de infraestructura | 20 € + 30 € | 50 € |
| Licencias o recursos de pago | Ninguna: stack de código abierto, Figma en plan gratuito | 0 € | 0 € |
| **Total estimado** | | | **50 €** |

- **Horas:** a 0 €/h porque, como en el Lean Canvas, el trabajo del equipo no se computa como coste monetario al ser un proyecto académico. A título informativo, a 12 €/h serían 2.748 €.
- **Servicios:** cifras del Lean Canvas (dominio 20 €/año; infraestructura 20–40 €/mes, tomando 30 € como valor central). Solo se pagan si la demostración se publica en un servidor; en un portátil con Docker serían 0 €.
- **Fuera de este plan:** el marketing de lanzamiento (~150 €) y los carteles (~50 €) del Lean Canvas corresponden al lanzamiento posterior; el total del primer año allí es de unos 580 €.

## 6. Diagrama de Gantt

Enlace al fichero: [`docs/hito3/planificacion.md`](planificacion.md) (Mermaid).
