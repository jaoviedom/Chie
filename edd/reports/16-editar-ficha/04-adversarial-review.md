## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/16-editar-ficha.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `{"tool":"pint","result":"passed"}` (exit 0)
- `php artisan test tests/Feature/FichaManagementTest.php` → `{"tool":"phpunit","result":"passed","tests":9,"passed":9,"assertions":55,"duration_ms":267}` (exit 0)
- `php artisan test` → `{"tool":"phpunit","result":"passed","tests":26,"passed":26,"assertions":138,"duration_ms":372}` (exit 0)

### 1. Alineación entre Especificación (`edd/stories/16-editar-ficha.md`) e Implementación
- **AC-01 / CON-01:** Implementado correctamente en `FichaController::edit`, `FichaController::update` y `UpdateFichaRequest` (`Rule::unique('fichas', 'numero_ficha')->ignore($ficha->id)`).
- **AC-02 / CON-02:** Reglas de validación implementadas en `UpdateFichaRequest::rules()` (`min:0`, `max:120`, `in:Mañana,Tarde,Noche,Fin de semana`, `exists:users,id`).
- **AC-03 / CON-03:** Autorización implementada en `FichaPolicy::update` (`$user->role === 'Admin'`), aplicada tanto en `edit()` (`Gate::authorize('update', $ficha)`) como en `update()` (`UpdateFichaRequest::authorize()`).
- **OWASP Top 10:**
  - A01 (Broken Access Control): Protegido por `FichaPolicy::update` y middleware `auth`.
  - A04 (Mass Assignment): `FichaController::update` usa `$request->validated()`.
  - CSRF: `resources/views/fichas/edit.blade.php` incluye `@csrf` y `@method('PUT')`.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Major` | `tests/mutation` | Mutantes sobrevivientes en `UpdateFichaRequest::rules()`: los tests de límites (`periodo_gracia_minutos` `-1` / `121`), `jornada` inválida e `instructor_gerente_id` inexistente solo ejercitan `POST /fichas` (`StoreFichaRequest`), no `PUT /fichas/{ficha}`. Si se alterara `min:0`, `max:120` o `in:...` en `UpdateFichaRequest`, ningún test fallaría. | `app/Http/Requests/UpdateFichaRequest.php:24-27` / `tests/Feature/FichaManagementTest.php:223-260` | `tests`: Agregar un test en `FichaManagementTest` que envíe `PUT /fichas/{ficha}` con `periodo_gracia_minutos` fuera de rango (`-1`, `121`), `jornada` inválida e `instructor_gerente_id` inexistente verificando errores de sesión. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Archivos productivos analizados:** `app/Policies/FichaPolicy.php`, `app/Http/Requests/UpdateFichaRequest.php`, `app/Http/Controllers/FichaController.php`.
- **Mutantes muertos (Killed):**
  - `FichaPolicy::update` (`$user->role === 'Admin'` → `true`): muerto por `test_update_ficha_rejects_duplicate_numero_ficha_and_unauthorized_roles`.
  - `UpdateFichaRequest::rules` (eliminar `->ignore($ficha->id)`): muerto por `test_admin_can_update_ficha_keeping_same_numero_ficha`.
- **Top mutantes sobrevivientes:** Reglas `min:0`, `max:120`, `in:...` y `exists:users,id` en `UpdateFichaRequest.php:24-27` (sin cobertura de test sobre `PUT /fichas/{ficha}`).
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`FAIL`** (1 `Major` en `tests/mutation` por falta de cobertura de validación negativa en `PUT /fichas/{ficha}`).

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- Agregar casos negativos de validación (`periodo_gracia_minutos` `-1`/`121`, `jornada` inválida, `instructor_gerente_id` inexistente) sobre `PUT /fichas/{ficha}` en `tests/Feature/FichaManagementTest.php` y re-ejecutar `php artisan test`.
