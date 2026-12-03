# Git Flow (modelo de Atlassian) — instrucciones para agentes

Este documento es la **fuente de verdad** sobre ramas, merges y versiones. Lo deben seguir
todas las personas y **todos los agentes**, sea cual sea su rol. Si una instrucción de un rol
contradice este documento, prevalece este documento.

Referencia: <https://www.atlassian.com/git/tutorials/comparing-workflows/gitflow-workflow>

---

## 1. Ramas

| Rama | Se crea desde | Se fusiona en | Quién trabaja en ella |
|------|---------------|---------------|-----------------------|
| `main` | — | — | Nadie directamente. Solo recibe merges de `release/*` y `hotfix/*`. Cada merge es una versión etiquetada. |
| `develop` | `main` (una vez) | — | Nadie directamente. Rama de integración; recibe las tareas vía PR. |
| `tarea/<número>-<slug>` | `develop` | `develop` (vía PR) | **Los agentes**: una rama por tarea (GitHub Issue). |
| `release/<versión>` | `develop` | `main` **y** `develop` | Preparación de una versión: solo correcciones, versión y changelog. |
| `hotfix/<versión>` | `main` | `main` **y** `develop` (o la `release/*` abierta) | Correcciones urgentes de producción. |

En Git Flow de Atlassian las ramas de trabajo se llaman *feature branches*. En este proyecto
el prefijo de feature es **`tarea/`** (configurado con `scripts/gitflow-init.sh`).

### Nombre de la rama de una tarea

```
tarea/<número-del-issue>-<slug-del-título>
```

- `<número>`: número del GitHub Issue (etiqueta `tarea`).
- `<slug>`: título del issue **sin** el prefijo `[Tarea] `, en minúsculas, sin tildes ni `ñ`
  (`ñ`→`n`), sin signos de puntuación, palabras unidas con `-`, máximo ~6 palabras.

Ejemplos:

| Issue | Rama |
|-------|------|
| #3 `[Tarea] Mensaje de bienvenida en la home` | `tarea/3-mensaje-de-bienvenida-en-la-home` |
| #12 `[Tarea] Añadir página de contacto` | `tarea/12-anadir-pagina-de-contacto` |

Generar el slug desde la terminal:

```bash
gh issue view <número> --json title --jq .title \
  | sed 's/^\[Tarea\] *//' \
  | tr '[:upper:]' '[:lower:]' \
  | sed 'y/áéíóúüñÁÉÍÓÚÜÑ/aeiouunaeiouun/' \
  | sed -E 's/[^a-z0-9]+/-/g; s/^-+|-+$//g' \
  | cut -d- -f1-6
```

---

## 2. Preparación del repositorio (una vez por clon)

La configuración de git-flow vive en `.git/config` y **no se versiona**. Tras clonar:

```bash
scripts/gitflow-init.sh
```

El script es idempotente: comprueba que `git-flow` está instalado (`brew install git-flow-avh`),
crea `develop` si no existe y fija los prefijos (`tarea/`, `release/`, `hotfix/`, `support/`).

Comprobación: `git config --get gitflow.prefix.feature` debe devolver `tarea/`.

---

## 3. Protocolo obligatorio para cualquier agente con rol

Cada vez que se lance un agente (implementador, revisor, tester, documentador… los roles
están por definir), antes de tocar ningún archivo debe seguir este protocolo.

### 3.1 Antes de empezar

1. **Identificar la tarea.** Siempre hay un issue con la etiqueta `tarea`. Si el agente no
   sabe en qué issue trabaja, debe preguntarlo (o usar la skill `siguiente-tarea`). Sin issue,
   no hay rama y no hay trabajo.
2. **Comprobar el árbol de trabajo.** `git status --porcelain` debe estar vacío. Si no lo
   está, parar y preguntar; nunca descartar cambios ajenos.
3. **Situarse en la rama de la tarea:**

   ```bash
   git fetch origin --prune
   git branch -a --list "*tarea/<número>-*"
   ```

   - **Ya existe** (local o en `origin`): `git switch tarea/<número>-<slug>` (si solo existe
     en remoto, `git switch` crea la rama local con seguimiento). Es una tarea que se retoma:
     **no** crear otra rama ni renombrarla. Traer lo último:
     `git pull --ff-only`.
   - **No existe**: crearla desde `develop` actualizado:

     ```bash
     git switch develop
     git pull --ff-only origin develop
     git flow feature start <número>-<slug>      # crea tarea/<número>-<slug>
     git push -u origin tarea/<número>-<slug>
     gh issue edit <número> --add-label en-progreso
     ```

     Sin git-flow: `git switch -c tarea/<número>-<slug> develop`.
4. **Verificar** con `git branch --show-current` que la rama es `tarea/<número>-…`.
   Si es `main`, `develop`, `release/*` o `hotfix/*`, **parar**: un agente de tarea nunca
   hace commits ahí.

### 3.2 Durante el trabajo

- Todos los commits del agente van a `tarea/<número>-<slug>`, sea cual sea su rol. Varios
  roles sobre la misma tarea comparten la misma rama.
- Commits pequeños y descriptivos, en español, en imperativo
  (`Añadir validación del formulario de contacto`). Referenciar el issue cuando aporte:
  `Refs #<número>`.
- Mantener la rama al día con `develop` cuando haya cambios relevantes, **sin reescribir
  historia publicada**:

  ```bash
  git fetch origin
  git merge origin/develop
  ```

  (`rebase` solo si la rama todavía no se ha publicado.)
- `git push` al final de cada bloque de trabajo para que otro agente/rol pueda continuar.
- Prohibido: `git push --force` sobre ramas compartidas, `git reset --hard` sobre trabajo
  ajeno, commits en `main`/`develop`, borrar ramas de otras tareas.

### 3.3 Varios agentes en paralelo

Si se ejecutan a la vez agentes de **tareas distintas**, cada uno trabaja en su propio
*worktree* para no pisarse el checkout:

```bash
git worktree add ../ejemplo-tarea-<número> tarea/<número>-<slug>
```

Dos agentes **no** deben escribir a la vez en la misma rama. Si dos roles trabajan sobre la
misma tarea, lo hacen por turnos: el primero hace `push`, el siguiente hace `pull --ff-only`.

### 3.4 Al terminar

1. Comprobar todos los criterios de aceptación del issue y que los tests pasan
   (`php artisan test`). Con el flujo OpenSpec (ver `.claude/skills/siguiente-tarea/SKILL.md`,
   sección 4) esto ocurre **después** de la Puerta 2 de revisión humana y de archivar el
   change (`openspec/changes/<número>-<slug>` → `openspec/changes/archive/`), que se
   commitea en la propia rama `tarea/…` antes de abrir el PR.
2. Abrir (o actualizar) el PR **contra `develop`**:

   ```bash
   gh pr create --base develop --head tarea/<número>-<slug> \
     --title "<título de la tarea>" \
     --body "Closes #<número>

   <resumen de los cambios y cómo se ha verificado>"
   ```

   Si el PR ya existe, basta con hacer `push`; no abrir uno nuevo.
3. **No** usar `git flow feature finish`: fusionaría en local sin revisión. La integración en
   `develop` se hace siempre aprobando y fusionando el PR.
4. **No** fusionar el PR uno mismo salvo que el rol lo indique explícitamente y la persona
   responsable lo haya autorizado.

---

## 4. Releases (las prepara una persona o un rol autorizado)

Versionado semántico `MAJOR.MINOR.PATCH`; las etiquetas no llevan prefijo (`0.1.0`, `0.2.0`).

```bash
git switch develop && git pull --ff-only
git flow release start <versión>
# solo: subir versión, changelog y correcciones menores
git flow release finish <versión>     # merge en main y develop + etiqueta <versión>
git push origin main develop --tags
```

Mientras haya una `release/*` abierta, las nuevas tareas siguen entrando en `develop`
(irán en la siguiente versión).

## 5. Hotfixes

```bash
git switch main && git pull --ff-only
git flow hotfix start <versión>       # p. ej. 0.1.1
# corrección + test
git flow hotfix finish <versión>      # merge en main y develop + etiqueta
git push origin main develop --tags
```

Si hay una `release/*` abierta, el hotfix debe fusionarse también en ella.

---

## 6. Chuleta rápida

| Quiero… | Comando |
|---------|---------|
| Ver tareas listas | `gh issue list --label tarea --label lista-para-desarrollar --state open` |
| Empezar la tarea N | `git flow feature start N-<slug>` (desde `develop` actualizado) |
| Retomar la tarea N | `git switch tarea/N-<slug> && git pull --ff-only` |
| Actualizar con develop | `git fetch origin && git merge origin/develop` |
| Entregar | `git push && gh pr create --base develop` (con `Closes #N`) |
| Saber en qué rama estoy | `git branch --show-current` |
