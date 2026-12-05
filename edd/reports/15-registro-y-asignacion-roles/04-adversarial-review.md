## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/15-registro-y-asignacion-roles.md` | `edd/tasks/15-registro-y-asignacion-roles.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `./vendor/bin/phpstan analyse` → No instalado (`./vendor/bin/phpstan` no existe en el proyecto)
- `php artisan test --filter=UserRegistrationAndRoleTest` → `passed` (5 tests, 28 assertions, 222ms)
- `php artisan test` → `passed` (23 tests, 123 assertions, 326ms)

### 1. Alineación entre Especificación (`edd/stories/15-registro-y-asignacion-roles.md`) e Implementación
- **AC-01 (`POST /register`):** `RegisterController::store` valida `name`, `email` único y `password` (`min:8`, `confirmed`), crea el usuario con `role = 'Pendiente'`, inicia sesión con `Auth::login($user)` y redirige a `/pendiente`.
- **AC-02 (`GET /usuarios` y `PATCH /usuarios/{user}/rol`):** `UserRoleController::index` lista usuarios ordenando primero `Pendiente` y `UserRoleController::update` actualiza el rol validado por `UpdateUserRoleRequest`.
- **AC-03 (Control de acceso):** `UserRoleController::index` (`abort_unless($request->user()?->role === 'Admin', 403)`) y `UpdateUserRoleRequest::authorize()` deniegan con `403` a cualquier rol distinto de `Admin`.
- **Seguridad OWASP & A11Y:** `@csrf` y `<label for="...">` verificados en `resources/views/auth/register.blade.php` y `resources/views/admin/users.blade.php`.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Minor` | `tests` | `test_registration_validation_boundaries` no prueba explícitamente `email` duplicado (`CON-01`) ni `password` sin confirmación (`CON-02`), aunque las reglas `unique:users,email` y `confirmed` sí están en `RegisterController.php:24-25`. | `tests/Feature/UserRegistrationAndRoleTest.php:31-41` | `tests`: Agregar casos de `email` duplicado y `password` sin `password_confirmation` en `UserRegistrationAndRoleTest`. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `RegisterController::store`, `UserRoleController::index`, `UserRoleController::update`, `UpdateUserRoleRequest::authorize`, `UpdateUserRoleRequest::rules`.
- **Mutantes muertos (Killed):**
  - Cambiar `'role' => 'Pendiente'` a `'Admin'` en `RegisterController.php:32` → muerto por `test_user_can_register_and_gets_pendiente_role_even_if_role_is_sent`.
  - Cambiar `min:8` a `min:7` en `RegisterController.php:25` → muerto por `test_registration_validation_boundaries`.
  - Eliminar `abort_unless(..., 403)` en `UserRoleController.php:16` o devolver `true` en `UpdateUserRoleRequest.php:12` → muerto por `test_non_admin_cannot_access_user_role_management`.
  - Eliminar `Rule::in(...)` en `UpdateUserRoleRequest.php:21` → muerto por `test_admin_cannot_assign_invalid_role`.
- **Mutantes equivalentes / brechas menores:** Ningún mutante crítico sobreviviente.

### 4. Veredicto
**`PASS WITH GAPS`** (0 `Blocker`, 0 `Major`, 1 `Minor`)

### 5. Siguientes Pasos Recomendados
- Commit sugerido: `feat: implementar registro de usuarios pendiente y asignación de roles por admin`
