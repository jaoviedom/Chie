## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/05-desactivar-instructores-ficha.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed` (exit code 0)
- `./vendor/bin/phpstan analyse` → `no such file or directory` (herramienta no instalada en el proyecto)
- `php artisan test --filter=FichaInstructorTest` → `passed` (7 tests, 33 assertions, 239ms)

### 1. Alineación entre Especificación (`edd/stories/05-desactivar-instructores-ficha.md`) e Implementación
- **AC-01:** `FichaInstructorController::deactivate` autoriza con `Gate::authorize('manageInstructores', $ficha)`, actualiza `activo => false` en `ficha_instructor` vía `updateExistingPivot`, y redirige a `fichas.instructores.index`. La vista `resources/views/fichas/instructores.blade.php` muestra `Inactivo` cuando `!$instructor->pivot->activo` y oculta el botón `Desactivar`.
- **AC-02:** `abort_if($updated === 0, 404)` responde `404` si el instructor no está vinculado a la ficha.
- **AC-03:** `Gate::authorize('manageInstructores', $ficha)` bloquea con `403` a cualquier `Instructor` no gerente, `Coordinador`, `Aprendiz` o `Pendiente`.
- **Seguridad OWASP:** Protegido contra IDOR (`A01`) mediante `Gate::authorize` y contra CSRF mediante `@csrf` + `@method('PATCH')`. Sin eliminación física de registros.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Minor` | `tests` | `test_gerente_and_admin_can_deactivate_linked_instructor` solo prueba con `$gerente` y no ejercita `$admin`, ni verifica en la vista el texto `Inactivo`. | `tests/Feature/FichaInstructorTest.php:111-126` | Añadir llamada con `$admin` y `GET` posterior con `assertSee('Inactivo')`. |
| `Minor` | `tests` | `test_deactivating_unlinked_instructor_returns_404_and_unauthorized_returns_403` no incluye el rol `Pendiente` en el bucle. | `tests/Feature/FichaInstructorTest.php:137-141` | Incluir `User::factory()->create(['role' => 'Pendiente'])` en el bucle. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Http/Controllers/FichaInstructorController.php` (`deactivate`).
- **Mutantes evaluados (análisis manual):**
  1. Eliminar `Gate::authorize('manageInstructores', $ficha)` → **Killed** por `test_deactivating_unlinked_instructor_returns_404_and_unauthorized_returns_403`.
  2. Cambiar `['activo' => false]` por `['activo' => true]` → **Killed** por `test_gerente_and_admin_can_deactivate_linked_instructor`.
  3. Eliminar `abort_if($updated === 0, 404)` → **Killed** por `test_deactivating_unlinked_instructor_returns_404_and_unauthorized_returns_403`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`PASS WITH GAPS`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- Cero `Blocker` y cero `Major`. Los `Minor` documentados pueden atenderse opcionalmente antes o después del commit.
- Commit sugerido: `feat: permitir desactivar instructores vinculados a una ficha`
