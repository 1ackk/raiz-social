# Ficha de planificación del sprint 1

**Proyecto Intermodular (0616) — 2º DAW · Sesión 9 · Práctica 3.3**

**Equipo:** RaízSocial (Chumbos) — Zaida Castejón (frontend), Ian Navarro (backend, Product Owner) y Javier Gallego (base de datos) · **Fecha:** 14/12/2026

> Esta ficha se guarda como `docs/hito3/sprint1.md` en el repositorio, junto con la ficha de desglose de tareas y el Gantt de la Práctica 3.2 (`ficha_desglose_tareas.md` y `planificacion.md`). Las tareas (T01…T59) y sus horas son las de esa ficha.
>
> ⚠️ **Antes de entregar:** confirmad si el sprint 0 terminó a tiempo (punto marcado con ⚠️ en los supuestos) y borrad esta nota.

**Supuestos del sprint.**
- **Duración:** 2 semanas, del miércoles 09/12/2026 (tras el festivo del 08/12) al martes 22/12/2026, último día laborable antes de las vacaciones de Navidad. Son 10 días laborables.
- **Sprint 0 (30/11 al 08/12):** las tareas de preparación del Gantt (T01 a T07, T08 y T09) terminan el 09/12 como tarde y no forman parte de este sprint. ⚠️ Si alguna no está terminada el 09/12, entra en este sprint en primer lugar y sale la última tarea de quien la tenga asignada.
- **Dedicación:** 8 h por persona y semana, igual que en la planificación (1,6 h por día laborable).

---

## 1. Datos del sprint

| Campo | Respuesta |
|---|---|
| Fechas del sprint (inicio – fin) | 09/12/2026 – 22/12/2026 (2 semanas, 10 días laborables) |
| Plataforma y enlace al tablero Kanban | GitHub Projects, tablero «Kanban RaizSocial» enlazado al repositorio `1ackk/raiz-social`: https://github.com/users/1ackk/projects/5 |
| Scrum Master durante este sprint | Javier Gallego (Ian es el Product Owner y no combina los dos roles) |
| Objetivo del sprint (una frase) | Tener la base de datos y la autenticación funcionando, de modo que un visitante pueda registrarse, iniciar sesión y cerrarla en RaízSocial con los municipios y el catálogo de especies invasoras cargados. |

---

## 2. Capacidad del equipo

10 días laborables × 1,6 h = 16 h por persona.

| Persona | Horas disponibles en el sprint | Observaciones (exámenes, entregas, ausencias) |
|---|---|---|
| Zaida Castejón | 16 h | Examen del módulo de Despliegue y varias entregas de trabajos de otros módulos antes de Navidad |
| Ian Navarro | 16 h | Además de sus tareas, actúa como Product Owner (revisión de historias y del incremento). Examen de Despliegue, entregas de trabajos y más carga de trabajo por su preparación para RMSkills; por eso tiene asignadas 10 h y no más |
| Javier Gallego | 16 h | Examen de Despliegue y varias entregas de trabajos. Además es el Scrum Master del sprint |
| **Total** | **48 h** | |
| **Margen de imprevistos (20 %)** | **9,6 h** | 3,2 h por persona |
| **Capacidad real del sprint** | **38,4 h** | 12,8 h por persona |

---

## 3. Historias seleccionadas para el sprint

El sprint toma del Gantt las tareas previstas entre el 09/12 y el 22/12. Se ha ajustado para que nadie pase de sus 12,8 h reales (ver la respuesta debajo de la tabla).

| ID | Historia | Puntos | Tareas creadas en la plataforma | Horas estimadas | Responsable(s) |
|---|---|---|---|---|---|
| — | Base técnica: base de datos y datos de referencia (transversal) | — | T11 Migraciones y modelos Eloquent con sus relaciones · T13 Datos de referencia: catálogo de especies invasoras (RD 630/2013), municipios y tipos de planta · T14 Seeders y factories con datos de demostración | 6 + 3 + 2 = 11 | Javier |
| HU-01 | Registrarse con consentimiento, edad mínima y zona | 3 | T15 API de registro (edad mínima de 14 años, municipio, aceptación de privacidad, correo único, contraseña cifrada). La UI de registro (T08) se termina en el sprint 0 | 4 | Ian |
| HU-02 | Iniciar y cerrar sesión | 2 | T10 UI de inicio y cierre de sesión, guardado de sesión y rutas privadas · T18 API de inicio y cierre de sesión (error genérico y bloqueo de cuentas suspendidas) | 4 + 3 = 7 | Zaida (T10), Ian (T18) |
| HU-05 | Gestionar «Mi jardín» (**solo la interfaz**; la historia se cierra en el sprint 2 con la API, T20) | 5 | T12 UI de «Mi jardín»: colección, alta, edición, borrado con confirmación y estado vacío, contra el contrato de la API | 5 | Zaida |
| — | Memoria: introducción, alcance, análisis, requisitos y planificación (transversal) | — | T17 | 3 | Ian (reasignada, ver abajo) |
| **Total** | | **5 puntos terminados** (HU-01 y HU-02) + 5 en curso (HU-05) | **8 tareas** | **30 h** | Zaida 9 h · Ian 10 h · Javier 11 h |

**¿Cabe el total de horas en la capacidad real del sprint? Si no cabe, ¿qué se ha dejado fuera?**

Sí: 30 h de 38,4 h (78 %), y nadie supera sus 12,8 h. Para llegar ahí se ha cambiado lo siguiente respecto al Gantt:

- **Fuera del sprint (pasan al sprint 2):** T16 UI de mis listings (Zaida, 5 h), porque con ella Zaida tendría 14 h, más que sus 12,8 h reales, y su API (T22) no llega hasta enero; y T19 UI de exploración (Zaida, 5 h), que en el Gantt empieza el 22/12 y no da tiempo a terminarla.
- **Reasignada:** T17 Memoria de análisis y planificación pasa de Javier a Ian. Javier tendría 14 h (más de 12,8 h), mientras que Ian tiene huecos esperando a que estén listas las migraciones (T11) y los datos de referencia (T13), y además ha preparado la planificación (T03).
- **Adelantada:** T18 API de inicio y cierre de sesión, que el Gantt terminaba el 07/01, se hace dentro del sprint para que HU-02 quede completa antes de Navidad. Ian empieza T15 en cuanto Javier tenga las migraciones y los municipios (previsto el 16/12) y encadena T18.
- **Holgura:** quedan 8,4 h libres (Zaida 3,8 h, Ian 2,8 h, Javier 1,8 h). Si sobra tiempo al final, la primera tarea que entra es T16.

Orden de trabajo por dependencias: T11 → T13 → T14 (Javier) · T15 → T18 (Ian, cuando estén T11 y T13) · T17 (Ian, mientras espera) · T10 → T12 (Zaida, en paralelo contra el contrato de la API).

---

## 4. Captura del tablero al inicio del sprint

Las 8 tareas están creadas como issues del repositorio (#3 a #10, hito «Sprint 1», con etiqueta de área e historia y su responsable asignado): https://github.com/1ackk/raiz-social/milestone/1

Tablero Kanban (https://github.com/users/1ackk/projects/5) con las columnas **Por hacer**, **En curso** (límite de 3 tareas a la vez), **Bloqueada** y **Hecho**, y un campo **Horas** con la estimación de cada tarea. Al inicio del sprint, las 8 tareas (T10, T11, T12, T13, T14, T15, T17 y T18) están en «Por hacer», cada una con su responsable y su estimación en horas (30 h en total). La captura está filtrada por el hito «Sprint 1».

![Tablero Kanban del sprint 1 al inicio](img/sprint1-tablero-inicio.png)

---

## 5. Registro de riesgos (primera versión)

| Riesgo | Probabilidad (baja / media / alta) | Impacto (bajo / medio / alto) | Medida preventiva | Plan de contingencia |
|---|---|---|---|---|
| Las migraciones o los datos de referencia (T11, T13) se retrasan y bloquean la API de registro y de sesión (T15, T18), que está en el camino crítico | Media | Alto | Javier empieza por T11 y por la tabla de municipios; avisa en el daily en cuanto estén para que Ian empiece | Ian arranca T15 con una migración provisional de municipios; si el 18/12 sigue bloqueado, T18 pasa al sprint 2 y se avisa a la docente |
| Exámenes y entregas de otros módulos antes de Navidad reducen la dedicación por debajo de 8 h/semana | Alta | Medio | Margen del 20 % ya descontado; cada persona apunta sus fechas en la sección 2 | Se saca del sprint la última tarea no empezada (primero T17 y después T12) |
| Primera vez que el equipo usa Sanctum para la autenticación de la API (T15, T18) | Media | Medio | Seguir la documentación oficial de Laravel y hacer primero una prueba con `/api/health` protegida | Pedir ayuda a la docente; usar como alternativa autenticación por sesión con cookies de Sanctum, la opción más sencilla para una SPA |
| El entorno Docker no funciona igual en los 3 ordenadores | Media | Medio | `.env.example` y versiones de imágenes fijadas en el sprint 0 (T04); probar el entorno en los 3 equipos el primer día | Quien tenga problemas trabaja un día con el entorno de otro miembro mientras se corrige |
| El catálogo de especies invasoras del BOE o el listado de municipios no vienen en un formato fácil de importar (T13) | Media | Bajo | Descargar los datos el primer día del sprint | Cargar a mano un subconjunto (la provincia del equipo y las especies más comunes) y completarlo en el sprint 2 |
| La interfaz y la API no encajan porque se desarrollan en paralelo | Media | Medio | Ambos lados trabajan contra el contrato de la API (T06, `docs/api.md`) | Cualquier cambio del contrato se acuerda en el daily y se actualiza `docs/api.md` antes de programarlo |
| Las vacaciones de Navidad empiezan el 23/12: lo que no esté terminado queda parado dos semanas | Alta | Medio | Revisar el avance a mitad de sprint (16/12) | Lo que no termine vuelve al Product Backlog y se replanifica en el sprint 2 (desde el 07/01) |

---

## 6. Permisos y autorizaciones necesarios

| Permiso o autorización | Para qué tarea | Quién lo concede | Estado (pendiente / solicitado / conseguido) |
|---|---|---|---|
| Acceso de la docente al repositorio `1ackk/raiz-social` y al tablero de GitHub Projects | Seguimiento del sprint y entrega de la práctica | Ian (propietario del repositorio), con la cuenta de GitHub de la docente | Solicitado: invitación enviada, pendiente de que la acepte |
| Permiso de escritura de Zaida y Javier en el repositorio y en el tablero | Todas las tareas del sprint | Ian (propietario del repositorio) | Conseguido |
| Uso de datos públicos del BOE (RD 630/2013) y del listado oficial de municipios | T13 | No necesita autorización (datos públicos); se cita la fuente en la memoria | Conseguido (no requiere permiso) |
| Fotos de plantas con licencia libre para los datos de demostración | T14 | No necesita autorización | No aplica: los datos de demostración usan imágenes de relleno (placeholder). Si más adelante se usan fotos de Wikimedia Commons, se cita su licencia |
| Instalar Docker Desktop si se trabaja en los ordenadores del centro | T11, T13, T14, T15, T18 | Departamento de informática del centro | No aplica: el equipo trabaja con portátiles propios |

Ninguna tarea del sprint queda bloqueada por un permiso si el repositorio ya está compartido. Si alguna lo queda, se mueve a la columna «Bloqueada» del tablero.

---

## 7. Comprobación final

| Comprobación | Sí / No |
|---|---|
| Todas las tareas del sprint tienen estimación en horas y persona asignada | Sí (8 tareas, 30 h; ver sección 3) |
| Ninguna persona tiene más horas asignadas que su disponibilidad | Sí (Zaida 9 h, Ian 10 h y Javier 11 h, frente a 12,8 h reales cada uno) |
| Las tareas bloqueadas por un permiso están en la columna «Bloqueada» | No aplica: al inicio del sprint ninguna tarea está bloqueada |
| La docente tiene acceso al repositorio y al tablero | No todavía: está invitada y falta que acepte la invitación |
