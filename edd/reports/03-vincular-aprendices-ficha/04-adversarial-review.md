## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/03-vincular-aprendices-ficha.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `{"tool":"pint","result":"passed"}` (exit code 0)
- `php artisan test` → `{"tool":"phpunit","result":"passed","tests":18,"passed":18,"assertions":95,"duration_ms":359}` (exit code 0)

### 1. Alineación entre Especificación (`edd/stories/03-vincular-aprendices-ficha.md`) e Implementación
- **AC-01 / CON-03:** `FichaPolicy::manageAprendices` permite acceso únicamente a `Admin` o al `Instructor gerente de ficha` asignado a la ficha (`$ficha->instructor_gerente_id === $user->id`).
- **AC-02 / CON-01 / CON-02:** `AttachAprendizRequest` valida `aprendiz_id` como `required|integer` y `Rule::exists('users', 'id')->where('role', 'Aprendiz')`. `FichaAprendizController::store` usa `syncWithoutDetaching` para garantizar idempotencia sin duplicados.
- **AC-03 (IDOR):** Probado para gerente de otra ficha, `Coordinador`, `Instructor`, `Aprendiz` (todos reciben `403`) y usuario no autenticado (redirige a `/login`).
- **OWASP Top 10:** Sin hallazgos. CSRF (`@csrf`), autorización en `index` y `store`, validación estricta de rol y pertenencia.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| — | — | Sin hallazgos `Blocker`, `Major` ni `Minor` | — | — |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Policies/FichaPolicy.php` (`manageAprendices`), `app/Http/Requests/AttachAprendizRequest.php` (`authorize`, `rules`), `app/Http/Controllers/FichaAprendizController.php` (`index`, `store`).
- **Top mutantes sobrevivientes / brechas de cobertura:** 0 mutantes sobrevivientes críticos. Las mutaciones sobre operadores booleanos en `manageAprendices`, eliminación de `where('role', 'Aprendiz')` en `AttachAprendizRequest`, y reemplazo de `syncWithoutDetaching` por `attach` son detectadas y matadas por `tests/Feature/FichaAprendizTest.php`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`PASS (adversarial)`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- `feat: vincular aprendices a ficha con control IDOR y validación de rol`
