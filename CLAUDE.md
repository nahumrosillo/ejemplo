# CLAUDE.md

## Tareas

Las tareas de este proyecto se escriben como **GitHub Issues** con la etiqueta `tarea`.

- Listar tareas pendientes: `gh issue list --label tarea --state open`
- Leer una tarea: `gh issue view <número> --comments`
- Al empezar una tarea: `gh issue edit <número> --add-label en-progreso`
- Trabajar en una rama `tarea/<número>-<slug>` creada desde `develop` (`git flow feature start <número>-<slug>`) y abrir un PR **contra `develop`** que incluya `Closes #<número>`.
- Considerar la tarea terminada solo cuando se cumplan todos sus criterios de aceptación.

## Flujo OpenSpec (obligatorio en cada tarea)

Cada tarea se desarrolla como un change de OpenSpec `openspec/changes/<número>-<slug>` dentro de su rama `tarea/<número>-<slug>`. La skill `siguiente-tarea` (sección 4) orquesta el flujo completo y retoma la fase en la que se quedó:

1. **Propuesta**: `proposal` → `specs` → `design` (sin código, sin `tasks.md`).
2. **Puerta 1 — revisión humana**: el usuario aprueba la propuesta, pide cambios o pausa. Sin aprobación explícita no se generan tareas.
3. **Implementación**: `tasks.md` → `openspec-apply-change` → tests + `openspec-verify-change`.
4. **Puerta 2 — revisión humana**: el usuario aprueba la implementación, pide cambios o pausa. Sin aprobación explícita no se archiva.
5. **Cierre**: `openspec-archive-change` y PR contra `develop` con `Closes #<número>`.

Ningún agente puede aprobar una puerta por su cuenta.

## Flujo de ramas (Git Flow de Atlassian)

**Obligatorio para cualquier agente, sea cual sea su rol:** antes de modificar archivos, lee y sigue [`docs/gitflow.md`](docs/gitflow.md) (sección 3, «Protocolo obligatorio»). Resumen:

- Todo trabajo pertenece a un issue `tarea` y se hace en su rama `tarea/<número>-<slug>` (slug = título sin `[Tarea] `, minúsculas, sin tildes, palabras con `-`). Si la rama ya existe, se retoma; no se crea otra.
- Comprueba con `git branch --show-current` que estás en `tarea/…` antes de hacer commits. Nunca hagas commits en `main`, `develop`, `release/*` ni `hotfix/*`.
- `main`: producción, solo recibe merges de `release/*` y `hotfix/*`. `develop`: integración, base y destino de las tareas.
- `release/<versión>` (desde `develop`) y `hotfix/<versión>` (desde `main`) se fusionan en `main` y `develop` y se etiquetan; solo las gestiona una persona o un rol autorizado.
- Las tareas se integran mediante PR a `develop`; no usar `git flow feature finish` (fusionaría en local sin revisión). Sin `push --force` sobre ramas compartidas.
- Tras clonar el repo: `scripts/gitflow-init.sh` (configura el prefijo `tarea/` en git-flow).
