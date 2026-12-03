---
name: siguiente-tarea
description: Obtiene la siguiente tarea a desarrollar de los GitHub Issues del proyecto (solo los que tienen las etiquetas `tarea` y `lista-para-desarrollar`; si no hay ninguno, no desarrolla nada), priorizando las que ya están en progreso y después por prioridad Alta > Media > Baja, la marca como `en-progreso`, prepara la rama Git Flow `tarea/<número>-<slug>` (desde `develop`) y deja al agente listo para implementarla. Úsala cuando pidan "empezar/continuar con la siguiente tarea", "qué tarea toca", "coge la tarea más prioritaria" o similar.
---

# Siguiente tarea

Selecciona la tarea que toca desarrollar y prepara el entorno para empezar.

> **Regla obligatoria:** solo se pueden desarrollar issues abiertos que tengan **a la vez** las etiquetas `tarea` y `lista-para-desarrollar`. Cualquier otro issue (aunque esté `en-progreso` o el usuario lo pida por número) **no se desarrolla**.

## 1. Seleccionar la tarea

Ejecuta el script (desde la raíz del repo):

```bash
.claude/skills/siguiente-tarea/scripts/siguiente-tarea.sh
```

Devuelve una línea TSV: `<número>  <en-progreso|pendiente>  <prioridad>  <título>`.

El script solo considera issues abiertos con las etiquetas `tarea` **y** `lista-para-desarrollar`.

Criterio de orden (ya aplicado por el script):
1. Tareas con etiqueta `en-progreso` primero (se retoma lo empezado antes de abrir algo nuevo).
2. Prioridad leída de la sección `### Prioridad` del issue: Alta > Media > Baja > sin prioridad.
3. Número de issue más bajo (la más antigua).

Si sale con código 1 no hay tareas listas para desarrollar: díselo al usuario y **termina sin desarrollar nada** (no elijas otra tarea, no crees ramas ni cambies etiquetas).

Si el usuario pasa un número de issue como argumento, usa ese issue en lugar del script, pero antes comprueba que está abierto y tiene ambas etiquetas:

```bash
gh issue view <número> --json state,labels --jq '[.state] + (.labels | map(.name))'
```

Si no está `OPEN` o le falta `tarea` o `lista-para-desarrollar`, informa al usuario de que la tarea no está lista para desarrollar y **termina sin desarrollar nada**.

## 2. Leer la tarea completa

```bash
gh issue view <número> --comments
```

Extrae: **Descripción**, **Criterios de aceptación** (checklist), **Notas técnicas** y los comentarios (pueden cambiar el alcance).

## 3. Marcarla y preparar la rama (Git Flow)

Sigue el protocolo de [`docs/gitflow.md`](../../../docs/gitflow.md) (sección 3). Si `git config --get gitflow.prefix.feature` no devuelve `tarea/`, ejecuta antes `scripts/gitflow-init.sh`.

El proyecto usa **Git Flow** (configuración en `git config --get-regexp ^gitflow`):

| Rama | Uso |
|------|-----|
| `main` | Producción. Solo recibe merges de `release/*` y `hotfix/*`. **Nunca** se trabaja ni se abren PRs de tareas contra ella. |
| `develop` | Integración. Base de todas las tareas y destino de sus PRs. |
| `tarea/<número>-<slug>` | Una rama por tarea. |

Pasos:

- Si hay cambios sin commitear en el árbol de trabajo, para y pregunta al usuario antes de cambiar de rama.
- Si estaba `pendiente`: `gh issue edit <número> --add-label en-progreso`
- Genera el slug a partir del título sin el prefijo `[Tarea] `: minúsculas, sin tildes, palabras unidas por `-`, máx. ~6 palabras. Ej.: `[Tarea] Setup inicial del proyecto` → `setup-inicial-del-proyecto`.
- Rama `tarea/<número>-<slug>`:
  - Busca si ya existe una rama para la tarea (local o en `origin`), también con el formato antiguo `feature/<número>-*`:
    ```bash
    git fetch origin
    git branch -a --list "*tarea/<número>-*" "*feature/<número>-*"
    ```
    Si existe, haz checkout de ella — es una tarea que se está retomando (no la renombres).
  - Si no, actualiza `develop` y crea la feature con git-flow:
    ```bash
    git switch develop
    git pull --ff-only origin develop
    git flow feature start <número>-<slug>
    ```
    (Si `git flow` no está disponible: `git switch -c tarea/<número>-<slug> develop`.)
  - Publica la rama al hacer el primer push: `git push -u origin tarea/<número>-<slug>`.

## 4. Presentar el resumen y empezar

Muestra al usuario un resumen breve:

```
Tarea #<número> — <título>   [<prioridad>, <nueva|retomada>]
Rama: tarea/<número>-<slug>  (base: develop)
Criterios de aceptación:
- [ ] ...
```

Después empieza a desarrollarla siguiendo `CLAUDE.md`:
- Usa los criterios de aceptación como lista de comprobación; la tarea solo está terminada cuando se cumplen todos.
- Al terminar, abre un PR **contra `develop`** cuyo cuerpo incluya `Closes #<número>`:
  ```bash
  gh pr create --base develop --head tarea/<número>-<slug> ...
  ```
- **No** uses `git flow feature finish` (haría el merge en local saltándose el PR) ni abras el PR contra `main`.
