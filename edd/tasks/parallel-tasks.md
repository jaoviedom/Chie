# Cola de Tareas Paralelas para `/factory` (`parallel-tasks.md`)

> **Propósito:** Este archivo funciona como cola de entrada por defecto cuando invocas `/factory` sin argumentos, sin IDs de Jira y sin keywords de cola (`jira-tasks` / `jira-bugs`).  
> Cada fila activa se ejecutará en su propio worktree aislado (`Workspace: 'share'` o `.worktrees/<slug>` en la rama `feature/<slug>`) a través del pipeline completo de `/factory` (`/enrich-us` → TDD + `AGENT MUST EXECUTE` → `/adversarial-review` + `/mutation-testing` → Loop hasta 0 Blockers/Majors).

---

## Reglas antes de Encolar Tareas en Paralelo

1. **Sin solapamiento de archivos críticos:** Verifica que dos tareas en estado `Ready` no modifiquen exactamente el mismo archivo productivo ni generen migraciones conflictivas sobre la misma tabla.
2. **Rama base:** Por defecto, cada worktree se ramifica desde la rama actual (`git branch --show-current`), a menos que especifiques otra en la columna `Base Branch`.

---

## Cola Activa (`Ready`)

| Slug / Change Name | Origen (`BACKLOG.md` / `edd/stories/` / Jira) | Base Branch | Modo (`loop` / `no-loop`) | Descripción o Historia |
|---|---|---|---|---|
| `ejemplo-historia-1` | `edd/stories/ejemplo-historia-1.md` | `(current)` | `loop` | *(Reemplaza esta fila con las historias que deseas ejecutar en paralelo con `/factory`)* |
