# Contrato de Tarea `/factory`: 01-registrar-cursos-fichas

> **Historia enriquecida relacionada:** `edd/stories/01-registrar-cursos-fichas.md`  
> **Ticket Jira (opcional):** `none`  
> **Modo de Ejecución:** `/factory` Loop  
> **Rama y Worktree:** `feature/01-registrar-cursos-fichas`  
> **Estado:** `En Progreso`  
> **Responsable:** Agente Principal  
> **Revisor Adversarial (`/adversarial-review`):** Subagente independiente `self` (Role: `Adversarial Reviewer`, contexto limpio)

---

## 0. Setup: Rama y Aislamiento (MANDATORY — PASO 0)

- [x] **0.1** Verificar entorno (PHP 8.4.7, Composer 2.7.1) y rama actual.
- [x] **0.2** Confirmar que `edd/stories/01-registrar-cursos-fichas.md` existe en disco con `## Original` y `## Enhanced`.

---

## 1. Implementación TDD por Escenarios (`Red → Green → Refactor`)

- [x] **1.1** Implementar tests y código mínimo para escenarios `P0` (`HP`, `RQ`, `BND`, `BR`).
- [x] **1.2** Implementar tests y código mínimo para escenarios de seguridad y estado (`AUTH`, `API`, `FMT`, `REG`).
- [x] **1.3** Crear vistas mobile-first (`fichas/index.blade.php` y `fichas/create.blade.php`) con Tailwind CSS.

---

## 2. Frontera de Archivos (Guardrails para Paralelización)

- `database/migrations/*_create_fichas_table.php`
- `app/Models/Ficha.php`
- `app/Http/Requests/StoreFichaRequest.php`
- `app/Policies/FichaPolicy.php`
- `app/Http/Controllers/FichaController.php`
- `routes/web.php`
- `resources/views/fichas/index.blade.php`
- `resources/views/fichas/create.blade.php`
- `tests/Feature/FichaManagementTest.php`

---

## 3. Pasos Obligatorios de Verificación — `AGENT MUST EXECUTE` (Nunca delegar al usuario)

- [x] **3.1 Linter, Typecheck, Suite Unitaria y Estado de BD (MANDATORY — AGENT MUST EXECUTE):**
  - Ejecutar `./vendor/bin/pint --test`, `./vendor/bin/phpstan analyse`, `php artisan test`.
  - Crear reporte: `edd/reports/01-registrar-cursos-fichas/01-unit-and-db-verification.md`.
- [x] **3.2 Prueba Manual de Endpoints con `curl` o CLI (MANDATORY — AGENT MUST EXECUTE):**
  - Probar `GET /fichas`, `GET /fichas/create`, `POST /fichas` y `403`/`422`.
  - Crear reporte: `edd/reports/01-registrar-cursos-fichas/02-endpoint-or-cli-verification.md`.
- [x] **3.3 Suite E2E / Browser (MANDATORY si toca UI — AGENT MUST EXECUTE):**
  - Crear reporte: `edd/reports/01-registrar-cursos-fichas/03-e2e-verification.md`.
- [x] **3.4 Actualización de Documentación Técnica (MANDATORY si aplica):**
  - Actualizar si aplica.

---

## 4. Revisión Adversarial (`/adversarial-review` + `/mutation-testing`)

- [x] **4.1** Todos los comandos de test y lint fueron re-ejecutados independientemente por el revisor.
- [x] **4.2** Veredicto final: `PASS (adversarial)` o `PASS WITH GAPS`.
