# Verificación Unitaria, Estilo y BD — 15-registro-y-asignacion-roles

- **Fecha:** 2026-12-04
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (23 tests, 123 assertions, 0 failures)
  - `UserRegistrationAndRoleTest`: 5 tests pasando (registro forzado a `Pendiente`, validación 8+ chars/email, asignación de rol por `Admin`, rechazo de rol inválido, `403` para no-Admin).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
