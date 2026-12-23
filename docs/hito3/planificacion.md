# Planificación y diagrama de Gantt — RaízSocial

Planificación del trabajo del equipo (Zaida Castejón, Ian Navarro y Javier Gallego) del **30/11/2026 al 30/04/2027**, fecha prevista de entrega del proyecto. El detalle de cada tarea (horas, responsable, predecesoras y recursos) está en [`ficha_desglose_tareas.md`](ficha_desglose_tareas.md).

**Criterios del calendario**

- Dedicación de 8 h por persona y semana (1,6 h por día laborable). Se excluyen fines de semana, el 08/12, las vacaciones de Navidad (23/12 al 06/01) y la Semana Santa (29/03 al 05/04).
- Las tareas en rojo forman el camino crítico (51 días de trabajo por dependencias).
- Cada persona hace sus tareas de forma secuencial; las barras reflejan ese orden, no solo las dependencias.
- Alcance: Product Backlog completo del 04/11 (Must HU-01 a HU-09 y Should HU-10 a HU-14); las Won't HU-15 y HU-16 quedan fuera. Las tareas de las historias Should llevan la etiqueta «Should».
- La memoria final, el guion y el ensayo de la defensa se fijan en abril a propósito: dejan una reserva de contingencia de unas 3 semanas tras el despliegue.

```mermaid
---
config:
  gantt:
    useWidth: 1900
    fontSize: 12
    sectionFontSize: 13
    leftPadding: 130
---
gantt
    title RaízSocial - Planificación del proyecto (30/11/2026 al 30/04/2027)
    dateFormat  YYYY-MM-DD
    axisFormat  %d/%m
    tickInterval 2week
    excludes    weekends, 2026-12-08, 2026-12-23, 2026-12-24, 2026-12-25, 2026-12-28, 2026-12-29, 2026-12-30, 2026-12-31, 2027-01-01, 2027-01-04, 2027-01-05, 2027-01-06, 2027-03-29, 2027-03-30, 2027-03-31, 2027-04-01, 2027-04-02, 2027-04-05
    todayMarker off
    section Zaida (frontend)
    T02 Wireframes y guía de estilo :t02, 2026-11-30, 2d
    T05 Esqueleto SPA React :t05, 2026-12-01, 4d
    T08 UI registro :t08, 2026-12-04, 3d
    T10 UI login y logout :t10, 2026-12-09, 4d
    T12 UI Mi jardín :t12, 2026-12-14, 4d
    T16 UI mis listings :t16, 2026-12-17, 3d
    T19 UI explorar con filtros :t19, 2026-12-22, 4d
    T21 UI proponer intercambio :t21, 2027-01-11, 4d
    T25 UI Mis intercambios :t25, 2027-01-14, 4d
    T28 UI notificaciones Echo Should :t28, 2027-01-19, 4d
    T31 UI chat Should :t31, 2027-01-22, 4d
    T34 UI completar intercambio :t34, 2027-01-27, 3d
    T37 UI valoraciones :t37, 2027-01-29, 3d
    T39 Tests frontend :t39, 2027-02-02, 3d
    T42 Memoria frontend :t42, 2027-02-04, 3d
    T43 UI perfil Should :t43, 2027-02-08, 4d
    T46 Páginas legales y cookies :t46, 2027-02-11, 3d
    T49 Revisión responsive y accesibilidad :t49, 2027-02-15, 3d
    T53 Correcciones frontend :crit, t53, 2027-02-24, 3d
    T59 Ensayo y vídeo de respaldo :t59, 2027-04-19, 2d
    section Ian (backend)
    T01 Repositorio GitHub y ramas :crit, t01, 2026-11-30, 2d
    T03 Planificación EDT y Gantt :t03, 2026-12-01, 2d
    T06 Contrato de la API :t06, 2026-12-02, 3d
    T09 Esqueleto API y Pest :crit, t09, 2026-12-04, 3d
    T15 API registro :crit, t15, 2026-12-17, 3d
    T18 API login y logout :crit, t18, 2026-12-22, 2d
    T22 API listings :crit, t22, 2027-01-12, 5d
    T26 API proponer intercambio :crit, t26, 2027-01-18, 4d
    T30 API responder propuesta :crit, t30, 2027-01-21, 3d
    T33 API completar intercambio :crit, t33, 2027-01-25, 3d
    T36 API notificaciones Reverb Should :crit, t36, 2027-01-27, 5d
    T40 API chat Should :crit, t40, 2027-02-03, 4d
    T44 Tests Pest HU-06 a HU-09 :t44, 2027-02-08, 4d
    T48 Tests Pest HU-01 a HU-05 :t48, 2027-02-11, 4d
    T50 Integración front-back :crit, t50, 2027-02-17, 4d
    T52 Memoria backend :t52, 2027-02-22, 4d
    T54 Correcciones backend :crit, t54, 2027-02-25, 3d
    T55 Manual de usuario :t55, 2027-03-01, 2d
    T57 Guion y diapositivas :t57, 2027-04-06, 2d
    section Javier (base de datos)
    T04 Entorno Docker Compose :crit, t04, 2026-12-01, 4d
    T07 Modelo E-R y diccionario :t07, 2026-12-04, 3d
    T11 Migraciones y modelos :crit, t11, 2026-12-09, 5d
    T13 Catálogo invasoras y municipios :t13, 2026-12-15, 3d
    T14 Seeders y datos de demo :t14, 2026-12-17, 2d
    T17 Memoria análisis y planificación :t17, 2026-12-18, 2d
    T20 API Mi jardín :crit, t20, 2027-01-07, 4d
    T23 UI reportar Should :t23, 2027-01-12, 3d
    T24 UI moderación Should :t24, 2027-01-14, 4d
    T27 API reportes Should :t27, 2027-01-19, 2d
    T29 API moderación Should :t29, 2027-01-20, 4d
    T32 API perfil Should :t32, 2027-01-25, 3d
    T35 API valoraciones :t35, 2027-01-27, 4d
    T38 Filtros y paginación :t38, 2027-02-01, 4d
    T41 Compose de demostración :t41, 2027-02-04, 4d
    T45 Tests Pest Should :crit, t45, 2027-02-09, 3d
    T47 Manual de instalación :t47, 2027-02-11, 3d
    T51 Pruebas manuales E2E :crit, t51, 2027-02-22, 3d
    T56 Despliegue de la demo :crit, t56, 2027-03-01, 3d
    T58 Memoria pruebas y conclusiones :crit, t58, 2027-04-12, 2d
    section Hitos y reserva
    Entrega del Hito 3 planificación :milestone, m1, 2026-12-15, 0d
    Entorno y modelo de datos listos :milestone, m2, 2026-12-15, 0d
    Historias Must completas :milestone, m3, 2027-02-04, 0d
    Historias Should completas :milestone, m4, 2027-02-11, 0d
    Demo desplegada :milestone, m5, 2027-03-03, 0d
    Reserva de contingencia :active, res, 2027-03-04, 17d
    Entrega final del proyecto :milestone, m6, 2027-04-30, 0d
```

## Hitos

| Hito | Fecha | Qué significa |
|---|---|---|
| Entrega del Hito 3 | 15/12/2026 | Ficha de desglose y Gantt (cierre de la práctica 3.2) |
| Entorno y modelo de datos listos | 15/12/2026 | Docker Compose operativo, migraciones y modelos creados (T04–T11) |
| Historias Must completas | 04/02/2027 | API y pantallas de HU-01 a HU-09 terminadas, pendientes de integrar |
| Historias Should completas | 11/02/2027 | HU-10 a HU-14 terminadas, pendientes de integrar |
| Demo desplegada | 03/03/2027 | Demostración funcionando con datos de ejemplo (T56) |
| Reserva de contingencia | 04/03/2027 a 26/03/2027 | Sin tareas asignadas: absorbe retrasos, correcciones y nuevas peticiones |
| Entrega final del proyecto | 30/04/2027 | Memoria, manuales, demo y defensa (a falta de confirmar el día exacto) |

## Si hay retrasos

Primero se consume la reserva de contingencia. Solo si se agota se recorta el alcance, por el orden del Product Backlog de menor a mayor prioridad y respetando las dependencias (HU-14 reutiliza la conexión de HU-10 y HU-13 necesita HU-12):

| Orden | Se recorta | Horas que libera | Efecto |
|---|---|---|---|
| 1 | HU-14 Chat (T40, T31) | 11 h | La coordinación del trueque se haría fuera de la app |
| 2 | HU-10 Notificaciones (T36, T28) | 12 h | Los avisos se verían al entrar en «Mis intercambios» |
| 3 | HU-13 y HU-12 Reportes y moderación | 15 h | Sin moderación en la demo; se explica como trabajo futuro |
| 4 | HU-11 Perfil | 7 h | Se mantiene solo la reputación visible en el listing |

En cada recorte se ajustan también los tests de T45 y la integración de T50. El Must (HU-01 a HU-09) no se toca.
