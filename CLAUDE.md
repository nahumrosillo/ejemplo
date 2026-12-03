# CLAUDE.md

## Tareas

Las tareas de este proyecto se escriben como **GitHub Issues** con la etiqueta `tarea`.

- Listar tareas pendientes: `gh issue list --label tarea --state open`
- Leer una tarea: `gh issue view <número> --comments`
- Al empezar una tarea: `gh issue edit <número> --add-label en-progreso`
- Trabajar en una rama `tarea/<número>-<slug>` y abrir un PR que incluya `Closes #<número>`.
- Considerar la tarea terminada solo cuando se cumplan todos sus criterios de aceptación.
