## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/04-vincular-instructores-ficha.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `php artisan test tests/Feature/FichaInstructorTest.php` → `4 passed (23 assertions)`
- `php artisan test` → `30 passed (167 assertions)`

### 1. Alineación entre Especificación (`edd/stories/04-vincular-instructores-ficha.md`) e Implementación
- **AC-01 (Vincular instructor activo):** Cumplido. `FichaInstructorController::store` usa `syncWithoutDetaching` con `['activo' => true]`, y `index` lista los instructores vinculados y disponibles.
- **AC-02 (Validación e idempotencia):** Cumplido. `AttachInstructorRequest` valida `required`, `integer` y `Rule::exists('users', 'id')->where('role', 'Instructor')`.
- **AC-03 (Protección IDOR / Roles):** Cumplido. `FichaPolicy::manageInstructores` restringe acceso a `Admin` o al `Instructor` gerente de la ficha, aplicado en `index` (`Gate::authorize`) y `store` (`AttachInstructorRequest::authorize`).
- **OWASP Top 10:** Sin hallazgos. CSRF (`@csrf`), XSS (escape Blade), validación estricta y control de acceso verificados.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| — | — | Sin hallazgos Blocker, Major ni Minor. | — | — |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `FichaInstructorController.php`, `AttachInstructorRequest.php`, `FichaPolicy.php`.
- **Top mutantes sobrevivientes / brechas de cobertura:** Ninguno crítico; mutaciones en `manageInstructores`, `Rule::exists(...)->where('role', 'Instructor')`, `activo => true` y `syncWithoutDetaching` son detectadas por `FichaInstructorTest.php`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`PASS (adversarial)`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- `feat: vincular instructores a ficha con estado activo y control IDOR`
