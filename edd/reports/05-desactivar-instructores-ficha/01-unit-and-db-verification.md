# Verificación Unitaria, Estilo y BD — 05-desactivar-instructores-ficha

- **Fecha:** 2026-12-04
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (33 tests, 176 assertions, 0 failures)
  - `FichaInstructorTest`: 7 tests pasando (desactivar instructor vinculado a `activo=0`, `404` si no está vinculado, `403` para roles no autorizados).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
