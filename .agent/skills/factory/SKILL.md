---
name: factory
description: Ejecuta una o varias historias de usuario en bucle autónomo Goal-Driven Development (en serie o en paralelo con worktrees aislados). Acepta historias de BACKLOG.md, edd/stories/<slug>.md, edd/tasks/parallel-tasks.md o tickets/colas de Jira (jira-tasks / jira-bugs). Ejecuta enriquecimiento (/story / /enrich-us), TDD con evidencia obligatoria (AGENT MUST EXECUTE: tests + DB check, curl, E2E), Coordinator Handshake con /adversarial-review (+ /mutation-testing) y bucle de auto-corrección hasta 0 Blockers/Majors (salvo flag no-loop / no bucle). Nunca hace commits.
author: LIDR.co (adaptado a EDD Multi-Stack)
version: 1.5.0
disable-model-invocation: true
---

# Factory (Factoría Autónoma GDD y Paralelización en Worktrees)

**Anuncia al iniciar:** `"Activando la skill /factory para ejecutar el pipeline autónomo EDD (Evidence-Driven Development)."`

## 1. Propósito y Relación con `/pair`

`/factory` ejecuta **una o múltiples historias independientes** de forma autónoma desde su especificación hasta pasar la revisión adversarial:
- **Para 1 sola historia (o Handoff desde `/pair`):** Ejecuta el bucle autónomo Goal-Driven Development (GDD) hasta dejar la historia con 0 problemas críticos (`Blocker`/`Major`).
- **Para N historias en paralelo:** Crea un worktree aislado por historia (`.worktrees/<slug>` o subagente con `Workspace: 'share'` en rama `feature/<slug>`) y coordina un subagente `Task Worker` por historia junto con subagentes independientes `Adversarial Reviewer`.
- **Puentes con `/pair`:**
  1. *Handoff `/pair` → `/factory`:* Si el usuario inició una historia en `/pair` (escribió los primeros tests nucleares) y pide `"termina el resto con /factory"`, `/factory` toma los escenarios restantes de `edd/stories/<slug>.md` y completa el pipeline autónomo.
  2. *Escalado `/factory` → `/pair`:* Si el bucle de `/factory` se detiene por un bloqueo repetido o una decisión arquitectónica abierta, reporta el estado y el worktree para que el usuario pueda destrabarlo interactivamente con `/pair`.

---

## 2. Fuentes de Tareas (Orden de Prioridad)

Resuelve qué historias ejecutar siguiendo estrictamente esta prioridad:

1. **Keywords de cola en Jira (si Jira MCP está disponible):**
   - `jira-tasks` / `tareas de jira` / `ready-to-do tasks`: busca con JQL tickets en estado `"Ready to do"` (`Story, Task, Feature, Bug`).
   - `jira-bugs` / `bugs de jira` / `ready-to-do bugs`: busca con JQL tickets en estado `"Ready to do"` (`Bug`).
   - *(Nunca trates `jira-tasks` o `jira-bugs` como el nombre de una historia ni abras `parallel-tasks.md` cuando se use una keyword de cola).*
2. **Ticket de Jira explícito** (ej. `ABC-123` o URL de issue): modo *Jira Greenfield* para ese ticket.
3. **Argumentos explícitos del usuario:**
   - Referencia a historias de `BACKLOG.md` (ej. `/factory #2` o `/factory #2, #3`).
   - Ruta a una o varias historias enriquecidas en `edd/stories/<slug>.md` o tareas en `edd/tasks/<slug>.md`.
   - Texto de la historia pasado directamente en el prompt (o continuación de la sesión actual de `/pair`).
4. **Archivo de cola [`edd/tasks/parallel-tasks.md`](../../../edd/tasks/parallel-tasks.md):**
   - Fallback **únicamente** cuando el usuario invoca `/factory` sin argumentos, sin tickets y sin keywords de cola.

---

## 3. Pipeline Estandarizado por Tarea (Orden Estricto)

Para **cada** historia o tarea seleccionada:

| Paso | Acción / Skill | Regla y Entregable Obligatorio |
|---|---|---|
| **Paso 1** | **Aislamiento de Rama / Worktree** | Si son múltiples tareas paralelas (o si se solicita aislamiento), trabajar en un worktree aislado (`Workspace: 'share'` o `.worktrees/<slug>`) sobre la rama `feature/<slug>` (o `feature/<TICKET-KEY>-<slug>` si viene de Jira), partiendo de la rama actual (`git branch --show-current`). |
| **Paso 2** | **Enriquecimiento (`/story` / `/enrich-us`)** | Verificar que exista `edd/stories/<slug>.md` con `## Original` y `## Enhanced` (las 8 secciones técnicas, Matriz de Restricciones y las 10 categorías de escenarios QA/E2E: `HP`, `RQ`, `FMT`, `BND`, `BR`, `API`, `AUTH`, `STATE`, `REG`, `A11Y`). Si aún no existe, ejecutar [`/story`](../story/SKILL.md) y guardarlo en disco antes de continuar (**Gate del Paso 2**). |
| **Paso 3** | **Contrato de Tarea (`edd/tasks/<slug>.md`)** | Crear o actualizar `edd/tasks/<slug>.md` basado en [`edd/tasks/_template.md`](../../../edd/tasks/_template.md) con la lista de checkboxes TDD y los pasos obligatorios de verificación. |
| **Paso 4** | **Implementación TDD + Ejecución Real de Pruebas (`AGENT MUST EXECUTE`)** | Implementar cada escenario mediante ciclos `Red → Green → Refactor` y ejecutar obligatoriamente las verificaciones reales (ver **Sección 4: Regla AGENT MUST EXECUTE**). |
| **Paso 5** | **Revisión Adversarial (`/adversarial-review`)** | **Otro subagente distinto al implementador** (`Role: 'Adversarial Reviewer'`) ejecuta [`/adversarial-review`](../adversarial-review/SKILL.md) + [`/mutation-testing`](../mutation-testing/SKILL.md) sobre el worktree (ver **Sección 5: Coordinator Handshake**). |
| **Paso 6** | **Verificación y Salida o Bucle** | Evaluar el veredicto de `/adversarial-review` y de la Pirámide Determinista. Iterar si es `FAIL` (modo bucle por defecto) o terminar si es `PASS` / `PASS WITH GAPS`. |

**Prohibido:** Nunca ejecutes `git commit`, `git push` ni borres worktrees automáticamente al terminar.

---

## 4. Gate del Paso 4: `AGENT MUST EXECUTE` (El Agente Nunca Delega Tests al Humano)

Durante la implementación en `/factory`, el agente constructor **tiene prohibido pedirle al usuario que ejecute pruebas manualmente**. Ningún checkbox de verificación en `edd/tasks/<slug>.md` puede marcarse como `[x]` sin que el agente haya ejecutado la prueba y creado el reporte en `edd/reports/<slug>/`:

1. **Linter, Typecheck y Suite Unitaria + Estado de Base de Datos:**
   - Ejecutar los comandos de Capa 1 (Linter/Types/Check) y Capa 2 (Unit/Integration Tests) de `.agent/tech-stack.md`.
   - Verificar que la base de datos de desarrollo no quede con datos basura o mutaciones accidentales tras correr las pruebas.
   - Guardar evidencia en `edd/reports/<slug>/01-unit-and-db-verification.md`.
2. **Prueba Real de Endpoints / CLI (`curl` o ejecución CLI — si la historia toca rutas o comandos):**
   - Levantar el servidor local si es necesario y probar los endpoints (`GET`, `POST`, `PUT/PATCH`, `DELETE` y casos de error `400`/`403`/`404`) con `curl` (o invocar el binario CLI), restaurando cualquier registro creado en la base de datos.
   - Guardar comandos y respuestas reales en `edd/reports/<slug>/02-endpoint-or-cli-verification.md` (o documentar `N/A` si no hay endpoints/CLI).
3. **Suite E2E / Browser (si la historia modifica comportamiento de Frontend / Web UI):**
   - Convertir los escenarios `E2E` (`P0` y `P1`) de la sección `### 6.2` de `edd/stories/<slug>.md` en tests E2E ejecutables (ej. Playwright) o verificar el flujo completo y restaurar el estado.
   - Guardar la salida verbatim en `edd/reports/<slug>/03-e2e-verification.md` (o documentar `N/A` si no hay cambios de UI).
4. **Actualización de Documentación Viva (si aplica):**
   - Si cambiaron contratos de API, modelos de datos o tokens visuales (`DESIGN.md`), actualizarlos antes de pasar a revisión.

---

## 5. Gate del Paso 5: Revisión Adversarial y *Coordinator Handshake*

El agente o subagente que implementó el código **nunca ejecuta `/adversarial-review` por sí mismo**:

1. **Si `/factory` corre una sola tarea desde el agente principal:**
   - Una vez terminado el Paso 4, el agente principal invoca `invoke_subagent` (`TypeName: 'self'`, `Role: 'Adversarial Reviewer'`, `Workspace: 'inherit'`) pasándole **únicamente**:
     - La instrucción de ejecutar la skill `adversarial-review`.
     - La ruta a `edd/stories/<slug>.md`, `edd/tasks/<slug>.md` y `edd/reports/<slug>/`.
     - El ID del ticket de Jira (si existe, o `Jira id: none`).
     - **Prohibido** pegarle un resumen complaciente de la implementación para no sesgar al revisor.
2. **Si `/factory` corre múltiples tareas paralelas con subagentes `Task Worker` (*Coordinator Handshake*):**
   - Cuando un subagente `Task Worker` termina el Paso 4 en su worktree, se pausa y envía un mensaje al coordinador con: la ruta del worktree, el `<slug>` de la historia y el Jira ID (`none` si no aplica).
   - El coordinador lanza un nuevo subagente independiente (`Role: 'Adversarial Reviewer'`) apuntando a ese worktree y a `edd/stories/<slug>.md`.
   - El coordinador reenvía el veredicto (`PASS (adversarial)`, `PASS WITH GAPS` o `FAIL` con la tabla de hallazgos) al `Task Worker`.

---

## 6. Modo de Ejecución: Bucle Autónomo vs. Pase Único (`no-loop` / `no bucle`)

- **Por defecto es un BUCLE (`loop`):**
  - Si `/adversarial-review` devuelve **`FAIL`** (existe al menos un hallazgo `Blocker` o `Major`, un mutante sobreviviente crítico de `/mutation-testing`, o un checkbox abierto en `edd/tasks/<slug>.md`):
    1. Si la corrección requiere ajustar la especificación o las tareas, actualiza primero `edd/stories/<slug>.md` y `edd/tasks/<slug>.md`.
    2. Corrige el código y/o añade los tests faltantes en el mismo worktree.
    3. Re-ejecuta las pruebas del Paso 4 y actualiza los reportes en `edd/reports/<slug>/`.
    4. Lanza **un nuevo subagente `Adversarial Reviewer`** (nunca reutilices el veredicto anterior).
    5. Repite hasta que el veredicto sea **`PASS (adversarial)`** o **`PASS WITH GAPS`** (cero `Blocker` y cero `Major`).
  - **Condición de Parada de Emergencia (*Circuit Breaker*):** Si en dos iteraciones seguidas aparece exactamente el mismo `Blocker`/`Major` sin progreso, o si se requiere una decisión de negocio/arquitectura del usuario, detén el bucle, reporta el bloqueo y sugiere destrabarlo con **`/pair`**.
- **Modo Pase Único (`no-loop` / `no loop` / `no bucle`):**
  - Solo cuando el usuario incluye explícitamente `no-loop`, `no loop` o `no bucle` en su comando.
  - En ese caso, ejecuta los Pasos 1 a 5 **una sola vez**, reporta el veredicto (aunque sea `FAIL`) y detente sin iterar. *(Nunca trates la frase `no-loop` o `no bucle` como el nombre de una historia).*

*(Opcional — Si la tarea proviene de un ticket de Jira y el bucle termina con `PASS` / `PASS WITH GAPS` y cero `Blocker`/`Major`, mueve el ticket en Jira al estado `In review` vía MCP; nunca a `Done`).*

---

## 7. Reporte Final de `/factory`

Al finalizar todas las tareas, presenta este resumen por cada historia ejecutada:

```markdown
## 🏭 Reporte de Ejecución `/factory`

### Historia: `<slug o título>`
- **Rama / Worktree:** `<rama y ruta del worktree>` (Base: `<rama base>`)
- **Especificación Enriquecida:** `edd/stories/<slug>.md`
- **Contrato y Reportes de Evidencia:** `edd/tasks/<slug>.md` | `edd/reports/<slug>/` (`01-unit-and-db`, `02-endpoint-or-cli`, `03-e2e`, `04-adversarial-review.md`)
- **Progreso de Tareas:** `<X / X checkboxes completados>`
- **Modo e Iteraciones:** `<loop | single-pass>` (`<N>` iteraciones)
- **Veredicto de `/adversarial-review` (+ `/mutation-testing`):** `[PASS (adversarial) | PASS WITH GAPS | FAIL]`
- **Hallazgos Pendientes:** `0 Blocker, 0 Major` (`<N Minor / Question opcionales>`)
- **Estado Jira (si aplica):** `<Movido a In review | N/A>`
- **Commit Sugerido (Conventional Commits en Español):**
  - `feat: <mensaje imperativo en español>`
```
