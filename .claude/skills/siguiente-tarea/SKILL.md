---
name: siguiente-tarea
description: Obtiene la siguiente tarea a desarrollar de los GitHub Issues del proyecto (solo los que tienen las etiquetas `tarea` y `lista-para-desarrollar`; si no hay ninguno, no desarrolla nada), priorizando las que ya están en progreso y después por prioridad Alta > Media > Baja, la marca como `en-progreso`, prepara la rama Git Flow `tarea/<número>-<slug>` (desde `develop`) y la desarrolla con el flujo OpenSpec (propuesta → Puerta 1 de revisión humana → tasks + implementación → Puerta 2 de revisión humana → archivo + PR a `develop`), retomándola en la fase en que quedó. Úsala cuando pidan "empezar/continuar con la siguiente tarea", "qué tarea toca", "coge la tarea más prioritaria" o similar.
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

## 4. Desarrollar la tarea con el flujo OpenSpec

Toda tarea se desarrolla como **un change de OpenSpec** que vive en la rama de la tarea. El flujo tiene **dos puertas de revisión humana** que el agente **nunca** puede saltarse ni aprobar por su cuenta:

```
Fase A  Propuesta     proposal.md → specs/ → design.md
        ── PUERTA 1 ── revisión humana de la propuesta (antes de generar tasks.md)
Fase B  Implementación tasks.md → openspec-apply-change → openspec-verify-change
        ── PUERTA 2 ── revisión humana de la implementación (antes de archivar)
Fase C  Cierre         openspec-archive-change → PR contra develop (Closes #<número>)
```

- Nombre del change: **`<número>-<slug>`** (el mismo sufijo que la rama). Ej.: rama `tarea/12-anadir-pagina-de-contacto` → change `12-anadir-pagina-de-contacto`.
- Todas las operaciones de OpenSpec se hacen siguiendo las skills `openspec-*` correspondientes (sus instrucciones y guardarraíles siguen vigentes), **en la rama `tarea/…`**. Comprueba `git branch --show-current` antes de cada commit.
- Los artefactos se escriben en español (ver `openspec/config.yaml`).

### 4.1 Detectar la fase (para retomar)

El estado se deduce de los artefactos, así que al retomar una tarea se continúa donde se quedó:

```bash
C=<número>-<slug>
ls -d openspec/changes/archive/*-"$C" 2>/dev/null   # ¿ya archivado?
openspec status --change "$C" --json 2>/dev/null     # artefactos del change
openspec instructions apply --change "$C" --json     # progreso de tasks.md
```

| Situación | Fase en la que se continúa |
|-----------|----------------------------|
| No existe `openspec/changes/$C` ni está archivado | **A** (crear el change) |
| Existe, pero falta alguno de `proposal`, `specs`, `design` | **A** (completar artefactos) |
| `proposal`, `specs` y `design` hechos, **sin `tasks.md`** | **PUERTA 1** (volver a presentarla) |
| `tasks.md` existe y quedan tareas `- [ ]` | **B** (seguir implementando) |
| Todas las tareas `- [x]` y el change sin archivar | **verificar + PUERTA 2** |
| Change en `openspec/changes/archive/` | **C** (abrir o actualizar el PR) |

Muestra al usuario el resumen inicial:

```
Tarea #<número> — <título>   [<prioridad>, <nueva|retomada>]
Rama:   tarea/<número>-<slug>  (base: develop)
Change: openspec/changes/<número>-<slug>   Fase: <A|Puerta 1|B|Puerta 2|C>
Criterios de aceptación:
- [ ] ...
```

### 4.2 Fase A — Propuesta (sin escribir código)

1. Si el change no existe: `openspec new change "<número>-<slug>"` (como en `openspec-new-change`).
2. Genera, en orden, **`proposal` → `specs` → `design`** siguiendo `openspec-continue-change` para cada artefacto (`openspec instructions <artefacto> --change "<C>" --json`). Aquí **no** te detengas entre artefactos, pero **no generes `tasks`**.
   - La fuente es el issue: la **Descripción** y las **Notas técnicas** alimentan `proposal.md`/`design.md`; cada **criterio de aceptación** debe quedar cubierto por al menos un requisito/escenario en `specs/`.
   - Si el issue es ambiguo, pregunta al usuario (o usa `openspec-explore`) antes de inventar alcance.
3. `openspec validate "<C>"` y corrige los errores.
4. Commit y push: `Proponer change OpenSpec <C>` + `Refs #<número>`.
5. Pasa a la Puerta 1.

### 4.3 PUERTA 1 — Revisión humana de la propuesta

**Para aquí.** No generes `tasks.md` ni toques código hasta tener aprobación explícita del usuario.

1. Presenta: ruta del change, resumen de `proposal.md` (por qué / qué cambia / fuera de alcance), requisitos y escenarios de `specs/`, decisiones de `design.md`, y la tabla *criterio de aceptación → requisito* que lo cubre.
2. Pregunta con `AskUserQuestion` (pregunta autocontenida):
   - **Aprobar propuesta** → continuar con la Fase B.
   - **Pedir cambios** → aplicar los cambios con `openspec-update-change`, validar, commit + push y **volver a presentar la Puerta 1**.
   - **Pausar** → terminar la sesión. La próxima ejecución de `siguiente-tarea` retomará en esta puerta.
3. Solo una respuesta afirmativa del usuario aprueba la puerta. Silencio, ambigüedad o un modo no interactivo **no** cuentan: en ese caso termina en la puerta.
4. Al aprobar, deja constancia en el issue:
   `gh issue comment <número> --body "Puerta 1 (propuesta OpenSpec) aprobada. Change: openspec/changes/<C>"`.

### 4.4 Fase B — Tareas e implementación

1. Genera `tasks.md` con `openspec-continue-change` (el último artefacto). Las tareas deben derivarse de specs y design, ser pequeñas, verificables e incluir los tests. Commit + push: `Generar tareas del change <C>`.
2. Implementa con `openspec-apply-change`: tarea a tarea, marcando `- [ ]` → `- [x]` en `tasks.md` al completarla. Commits pequeños en español con `Refs #<número>` y `git push` al final de cada bloque (docs/gitflow.md §3.2).
   - Si durante la implementación aparece algo que cambia el alcance o el diseño, **para**, actualiza los artefactos con `openspec-update-change` y pide confirmación al usuario antes de seguir.
3. Al terminar todas las tareas:
   - `php artisan test` en verde.
   - `openspec-verify-change` (completitud, corrección y coherencia con specs/design).
   - Repasa los criterios de aceptación del issue uno a uno.
   - Corrige lo que salga; commit + push.
4. Pasa a la Puerta 2.

### 4.5 PUERTA 2 — Revisión humana de la implementación

**Para aquí.** No archives el change ni abras el PR sin aprobación explícita.

1. Presenta: tareas completadas, archivos cambiados (`git diff --stat origin/develop...HEAD`), resultado de los tests, informe de `openspec-verify-change` (incluidos avisos) y el estado de cada criterio de aceptación. Indica cómo probarlo a mano si aplica.
2. Pregunta con `AskUserQuestion`:
   - **Aprobar implementación** → continuar con la Fase C.
   - **Pedir cambios** → aplicarlos (si cambian el comportamiento, primero `openspec-update-change` y añadir las tareas nuevas a `tasks.md`), repetir tests + verify, commit + push y **volver a presentar la Puerta 2**.
   - **Pausar** → terminar; la próxima ejecución retomará en esta puerta.
3. Mismas reglas que la Puerta 1: solo cuenta una aprobación explícita del usuario.
4. Al aprobar: `gh issue comment <número> --body "Puerta 2 (implementación) aprobada."`.

### 4.6 Fase C — Archivo y PR

1. Archiva con `openspec-archive-change` (sincroniza las delta specs en `openspec/specs/` y mueve el change a `openspec/changes/archive/`). Commit + push: `Archivar change OpenSpec <C>` + `Refs #<número>`.
2. Abre el PR **contra `develop`** (si ya existe, basta con el push):
   ```bash
   gh pr create --base develop --head tarea/<número>-<slug> \
     --title "<título de la tarea>" \
     --body "Closes #<número>

   Change OpenSpec: openspec/changes/archive/<fecha>-<C>
   <resumen de los cambios, specs actualizadas y cómo se ha verificado>
   Puertas de revisión humana 1 y 2 aprobadas."
   ```
3. **No** uses `git flow feature finish` (haría el merge en local saltándose el PR) ni abras el PR contra `main`. **No** fusiones el PR: la revisión del PR la hace una persona.
4. Termina mostrando el enlace del PR.
