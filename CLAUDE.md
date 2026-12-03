# CLAUDE.md

## Tareas

Las tareas de este proyecto se escriben como **GitHub Issues** con la etiqueta `tarea`.

- Listar tareas pendientes: `gh issue list --label tarea --state open`
- Leer una tarea: `gh issue view <número> --comments`
- Al empezar una tarea: `gh issue edit <número> --add-label en-progreso`
- Trabajar en una rama `feature/<número>-<slug>` creada desde `develop` (`git flow feature start <número>-<slug>`) y abrir un PR **contra `develop`** que incluya `Closes #<número>`.
- Considerar la tarea terminada solo cuando se cumplan todos sus criterios de aceptación.

## Flujo de ramas (Git Flow)

El proyecto usa Git Flow (`git flow init` ya configurado):

- `main`: producción. Solo recibe merges desde `release/*` y `hotfix/*`. No se trabaja directamente en ella ni se abren PRs de tareas contra ella.
- `develop`: rama de integración. Base de todas las features y destino de sus PRs.
- `feature/<número>-<slug>`: una rama por tarea, creada desde `develop`.
- `release/<versión>`: preparación de una versión, desde `develop`; se fusiona en `main` y `develop` y se etiqueta.
- `hotfix/<versión>`: correcciones urgentes desde `main`; se fusionan en `main` y `develop`.
- Las features se integran mediante PR a `develop`; no usar `git flow feature finish` (fusionaría en local sin revisión).
