# Contrato de Tarea `/factory`: [Nombre de la Tarea o Slug]

> **Historia enriquecida relacionada:** `edd/stories/<slug>.md` (generada con `/story` o `/enrich-us`)  
> **Ticket Jira (opcional):** `[ABC-123 | none]`  
> **Modo de Ejecución:** [`/factory` Loop (por defecto) | `/factory` Single-Pass (`no-loop`) | Handoff desde `/pair`]  
> **Rama y Worktree:** `feature/<slug>` | `[Workspace: 'share' o .worktrees/<slug>]`  
> **Estado:** `[Pendiente | En Progreso | En Revisión Adversarial | Completado]`  
> **Responsable:** Subagente `self` (Role: `Task Worker`)  
> **Revisor Adversarial (`/adversarial-review`):** Subagente independiente `self` (Role: `Adversarial Reviewer`, contexto limpio)

---

## 0. Setup: Rama y Aislamiento (MANDATORY — PASO 0)

- [ ] **0.1** Verificar o crear la rama `feature/<slug>` (o `feature/<TICKET-KEY>-<slug>`) desde la rama base.
- [ ] **0.2** Confirmar que `edd/stories/<slug>.md` existe en disco con `## Original` y `## Enhanced` (8 secciones + Matriz de Restricciones + 10 categorías QA/E2E).

---

## 1. Implementación TDD por Escenarios (`Red → Green → Refactor`)

- [ ] **1.1** Implementar tests y código mínimo para escenarios `P0` (`HP`, `RQ`, `FMT`, `BND`, `BR`).
- [ ] **1.2** Implementar tests y código mínimo para escenarios de seguridad y estado (`AUTH`, `API`, `STATE`, `REG`, `A11Y`).
- [ ] **1.3** Si la tarea incluye Web UI: verificar cumplimiento de `DESIGN.md`, `impeccable` y primitivas nativas de `modern-web-guidance`.

---

## 2. Frontera de Archivos (Guardrails para Paralelización)

*(Para ejecutar varias tareas en paralelo en `/factory`, verificar que ninguna otra tarea activa modifique estos mismos archivos):*
- `[ruta/al/test]`
- `[ruta/a/logica_o_modelo]`
- `[ruta/a/vista_o_interfaz]`

---

## 3. Pasos Obligatorios de Verificación — `AGENT MUST EXECUTE` (Nunca delegar al usuario)

*(Ningún checkbox de esta sección puede marcarse `[x]` sin que el agente haya ejecutado los comandos reales y guardado el reporte en `edd/reports/<slug>/`):*

- [ ] **3.1 Linter, Typecheck, Suite Unitaria y Estado de BD (MANDATORY — AGENT MUST EXECUTE):**
  - Ejecutar Capa 1 (Linter/Types/Check) y Capa 2 (Unit/Integration Tests) de `.agent/tech-stack.md`.
  - Verificar estado de base de datos pre/post test y restaurar si hubo mutaciones.
  - Crear reporte: `edd/reports/<slug>/01-unit-and-db-verification.md`.
- [ ] **3.2 Prueba Manual de Endpoints con `curl` o CLI (MANDATORY — AGENT MUST EXECUTE):**
  - Probar endpoints (`GET`, `POST`, `PUT/PATCH`, `DELETE` y errores `400`/`403`/`404`) con `curl` (o comandos CLI), y restaurar el estado de la BD.
  - Crear reporte: `edd/reports/<slug>/02-endpoint-or-cli-verification.md` (o documentar `N/A` si no hay endpoints/CLI).
- [ ] **3.3 Suite E2E / Browser (MANDATORY si toca UI — AGENT MUST EXECUTE):**
  - Ejecutar la suite E2E (Playwright / Browser) para los escenarios `E2E` de `edd/stories/<slug>.md` y restaurar estado.
  - Crear reporte con salida verbatim: `edd/reports/<slug>/03-e2e-verification.md` (o documentar `N/A` si no toca UI).
- [ ] **3.4 Actualización de Documentación Técnica (MANDATORY si aplica):**
  - Actualizar contratos de API, esquema de datos o `DESIGN.md` si fueron modificados por la historia.

---

## 4. Revisión Adversarial (`/adversarial-review` + `/mutation-testing`)

*(Ejecutado obligatoriamente por un subagente `Adversarial Reviewer` distinto al implementador vía Coordinator Handshake):*

- [ ] **4.1** Todos los comandos de test y lint fueron re-ejecutados independientemente por el revisor.
- [ ] **4.2** Análisis de mutación (`/mutation-testing`) ejecutado sobre archivos productivos modificados sin mutantes sobrevivientes críticos.
- [ ] **4.3** Veredicto de `/adversarial-review` guardado en `edd/reports/<slug>/04-adversarial-review.md` con resultado `PASS (adversarial)` o `PASS WITH GAPS` (`0 Blocker`, `0 Major`).

**Veredicto Adversarial:** `[PASS (adversarial) | PASS WITH GAPS | FAIL]`  
**Iteraciones del Bucle `/factory`:** `[N]`  
**Commit Sugerido:** `feat: ...`  
**Notas del Revisor:** `[Resumen o enlace a tabla de hallazgos]`
