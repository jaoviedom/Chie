# EDD (Evidence-Driven Development) Routing, Harness & Delegation Contract

## Project Context

Sistema web de control de asistencia para aprendices del SENA mediante lectura de código QR, gestión de cursos/fichas (nombre, número de ficha, jornada, ambiente), periodo de gracia con asignación aleatoria de penitencia por llegada tarde, y gestión/justificación de inasistencias (programadas y no programadas) según el Artículo 28º.
- **Stack:** PHP 8.3+ + Laravel 11+ + MySQL + Tailwind CSS + Pest/PHPUnit (ver `.agent/tech-stack.md`)
- **Tipo de Interfaz:** Web UI responsiva (PWA con soporte de sincronización offline)
- **Roles:** Admin, Coordinador, Aprendiz, Instructor, Instructor gerente de ficha
- **Decisiones costosas:** Un solo Centro de Formación SENA; idioma español y zona horaria `America/Bogota` (días hábiles Colombia); operación con sincronización offline permitida para captura QR.
- **Reglas críticas:** Plazos de justificación (programadas: >=1 día de anterioridad; no programadas: <=5 días hábiles siguientes con soportes); máximo 3 días/trimestre para requerimientos laborales excepcionales; casos no contemplados valorados por instructores del equipo ejecutor.
- **Pirámide de Verificación Determinista:** Capa 1: `./vendor/bin/pint --test` y `./vendor/bin/phpstan analyse`; Capa 2: `php artisan test`; Capa 3: `/mutation-testing` (o `infection`); Capa 4: Playwright / verificación visual contra `DESIGN.md`.

## Execution Modes (`/pair` vs `/factory`)
1. **`/pair` (Interactive TDD Driver/Navigator):** Úsalo en la primera historia del proyecto (*Walking Skeleton*), cuando haya decisiones de diseño abiertas, incertidumbre en la experiencia de usuario o cuando el desarrollador quiera validar un test a la vez. En cualquier momento de `/pair`, el desarrollador puede delegar el resto de la lista de tests diciendo *"Termina el resto con `/factory`"*.
2. **`/factory` (Autonomous GDD Pipeline & Parallel Worktree Factory):** Úsalo para ejecutar **una o varias historias independientes** en bucle autónomo desde `BACKLOG.md`, `edd/stories/<slug>.md`, `edd/tasks/parallel-tasks.md` o Jira (`jira-tasks` / `jira-bugs`). Por cada historia:
   - Asegura el enriquecimiento con `/story` (`/enrich-us` en `edd/stories/<slug>.md`).
   - Ejecuta la implementación TDD y las pruebas reales bajo la regla **`AGENT MUST EXECUTE`** (unit tests + DB check, `curl`/CLI, E2E) guardando reportes en `edd/reports/<slug>/`.
   - Realiza el **Coordinator Handshake** con un subagente independiente para `/adversarial-review` (+ `/mutation-testing`) e itera en bucle hasta que queden `0 Blocker` y `0 Major` (salvo flag `no-loop` / `no bucle`).

## Delegation & Parallel Worktree Rules
1. **Authorize & Explore:** Mantén las consultas en modo solo lectura. Si la evidencia necesaria cabe en 1 lote paralelo (máximo 3 llamadas / ~10k tokens), explora e implementa directamente (inline).
2. **Cuándo delegar con `invoke_subagent`:**
   - **Exploración amplia (`research`):** Usa el subagente nativo `research` cuando necesites mapear o inspeccionar una zona amplia del repositorio sin llenar tu ventana de contexto.
   - **Ejecución de Tareas y Paralelización en `/factory` (`self` con `Role: 'Task Worker'`):**
     - Para una tarea larga en la misma copia de trabajo: `Workspace: 'inherit'` sobre `edd/tasks/<slug>.md`.
     - **Para ejecutar varias historias independientes en paralelo (`/factory`):** Verifica que no toquen los mismos archivos, crea `edd/tasks/<slug>.md` por historia e invoca múltiples subagentes `self` (`Role: 'Task Worker'`, `Workspace: 'share'` o `.worktrees/<slug>` en rama `feature/<slug>`) para que cada agente trabaje en su propio worktree aislado.
   - **Revisión Adversarial Automatizada en Contexto Limpio (`self` con `Role: 'Adversarial Reviewer'`):**
     - Invocado automáticamente por `/adversarial-review`, `/code-review` o el Paso 5 de `/factory` (y al cierre de `/pair`). Un agente implementador **nunca se revisa a sí mismo**: este subagente con contexto limpio re-ejecuta independientemente todos los comandos de la Pirámide de Verificación Determinista, aplica `/mutation-testing` sobre los archivos productivos modificados, audita contra `edd/stories/<slug>.md` y emite un veredicto (`PASS (adversarial)`, `PASS WITH GAPS` o `FAIL`).

## UI & Interface Prototyping Rules
- **Proyectos con Web UI:**
  - **Barra de Playground en Prototipos:** Siempre que se cree un prototipo visual interactivo (`docs/prototypes/<vista>.html`), debe incluir en la parte superior una barra de controles/playground con botones para alternar entre sus diferentes vistas y estados (`normal`, `loading`, `error`, `empty`, etc.) usando JavaScript.
  - **Estándares Web Modernos y Diseño:** Al diseñar componentes web interactivos (modales, diálogos, popovers, formularios, tablas responsivas), consultar primero `modern-web-guidance` para asegurar el uso de primitivas web nativas y accesibles, y apoyarse en `impeccable` + `DESIGN.md` para coherencia visual.
- **Proyectos Mobile / Desktop / CLI / API:**
  - Adaptar la Fase 1 (Prototipado) al artefacto nativo del stack: prototipos interactivos o previews de widgets para Mobile, o contratos de entrada/salida (OpenAPI, esquemas JSON, ejemplos de comandos/flags CLI) en `docs/prototypes/` antes de pasar al `/backlog`.
