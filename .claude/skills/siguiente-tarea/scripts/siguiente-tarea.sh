#!/usr/bin/env bash
# Devuelve la siguiente tarea a desarrollar (GitHub Issues abiertos con las etiquetas
# `tarea` Y `lista-para-desarrollar`). Las tareas sin `lista-para-desarrollar` se ignoran.
# Orden: 1) las que ya están `en-progreso`, 2) prioridad Alta > Media > Baja > sin prioridad,
#        3) número de issue más bajo (la más antigua).
# Salida: una línea TSV  <número>\t<en-progreso|pendiente>\t<prioridad>\t<título>
# Sale con código 1 si no hay tareas abiertas listas para desarrollar.
set -euo pipefail

resultado=$(gh issue list --label tarea --label lista-para-desarrollar --state open --limit 200 \
  --json number,title,labels,body \
  --jq '
    map(
      . as $i
      | ($i.labels | map(.name) | index("en-progreso") != null) as $prog
      | (($i.body // "") | capture("###\\s*Prioridad\\s*\\n+\\s*(?<p>Alta|Media|Baja)"; "i").p // "Sin prioridad") as $prio
      | {
          number: $i.number,
          title: $i.title,
          estado: (if $prog then "en-progreso" else "pendiente" end),
          prio: $prio,
          k1: (if $prog then 0 else 1 end),
          k2: ({"alta":0,"media":1,"baja":2}[$prio | ascii_downcase] // 3)
        }
    )
    | sort_by(.k1, .k2, .number)
    | first
    | if . == null then empty else "\(.number)\t\(.estado)\t\(.prio)\t\(.title)" end
  ')

if [[ -z "$resultado" ]]; then
  echo "No hay tareas abiertas con las etiquetas 'tarea' y 'lista-para-desarrollar'." >&2
  exit 1
fi
echo "$resultado"
