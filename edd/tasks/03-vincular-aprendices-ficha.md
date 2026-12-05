# Contrato de Tarea `/factory`: 03-vincular-aprendices-ficha

> **Historia enriquecida relacionada:** `edd/stories/03-vincular-aprendices-ficha.md`  
> **Ticket Jira (opcional):** `none`  
> **Modo de Ejecución:** `/factory` Loop  
> **Estado:** `En Progreso`  
> **Responsable:** Agente Principal  
> **Revisor Adversarial (`/adversarial-review`):** Subagente independiente `self` (Role: `Adversarial Reviewer`, contexto limpio)

---

## 0. Setup: Rama y Aislamiento (MANDATORY — PASO 0)
- [x] **0.1** Verificar entorno y `edd/stories/03-vincular-aprendices-ficha.md`.

## 1. Implementación TDD por Escenarios (`Red → Green → Refactor`)
- [x] **1.1** Crear migración `ficha_aprendiz`, relación en `Ficha` y tests en `tests/Feature/FichaAprendizTest.php`.
- [x] **1.2** Implementar `FichaPolicy::manageAprendices`, `AttachAprendizRequest`, `FichaAprendizController`, rutas y vista `fichas/aprendices.blade.php`.

## 3. Pasos Obligatorios de Verificación — `AGENT MUST EXECUTE`
- [x] **3.1 Linter, Suite Unitaria y Estado de BD:** `edd/reports/03-vincular-aprendices-ficha/01-unit-and-db-verification.md`.
- [x] **3.2 Prueba de Endpoints:** `edd/reports/03-vincular-aprendices-ficha/02-endpoint-or-cli-verification.md`.
- [x] **3.3 Suite E2E / UI:** `edd/reports/03-vincular-aprendices-ficha/03-e2e-verification.md`.

## 4. Revisión Adversarial (`/adversarial-review` + `/mutation-testing`)
- [x] **4.1** Re-ejecución independiente y veredicto `PASS (adversarial)` o `PASS WITH GAPS`.
