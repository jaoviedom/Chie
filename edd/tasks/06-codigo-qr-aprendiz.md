# Contrato de Tarea `/factory`: 06-codigo-qr-aprendiz

> **Historia enriquecida relacionada:** `edd/stories/06-codigo-qr-aprendiz.md`  
> **Ticket Jira (opcional):** `none`  
> **Modo de Ejecución:** `/factory` Loop  
> **Estado:** `En Progreso`  
> **Responsable:** Agente Principal  
> **Revisor Adversarial (`/adversarial-review`):** Subagente independiente `self` (Role: `Adversarial Reviewer`, contexto limpio)

---

## 0. Setup: Rama y Aislamiento (MANDATORY — PASO 0)
- [x] **0.1** Verificar entorno y `edd/stories/06-codigo-qr-aprendiz.md`.

## 1. Implementación TDD por Escenarios (`Red → Green → Refactor`)
- [x] **1.1** Crear migración `qr_token` en `users` y relación `fichasComoAprendiz()` en `User`.
- [x] **1.2** Escribir tests en `tests/Feature/AprendizQrTest.php`, implementar `AprendizQrController`, ruta `/mi-qr` y vista `aprendices/mi-qr.blade.php`.

## 3. Pasos Obligatorios de Verificación — `AGENT MUST EXECUTE`
- [x] **3.1 Linter, Suite Unitaria y Estado de BD:** `edd/reports/06-codigo-qr-aprendiz/01-unit-and-db-verification.md`.
- [x] **3.2 Prueba de Endpoints:** `edd/reports/06-codigo-qr-aprendiz/02-endpoint-or-cli-verification.md`.
- [x] **3.3 Suite E2E / UI:** `edd/reports/06-codigo-qr-aprendiz/03-e2e-verification.md`.

## 4. Revisión Adversarial (`/adversarial-review` + `/mutation-testing`)
- [x] **4.1** Re-ejecución independiente y veredicto `PASS (adversarial)` o `PASS WITH GAPS`.
