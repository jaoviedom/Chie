# Verificación Unitaria, Estilo y BD — 03-vincular-aprendices-ficha

- **Fecha:** 2026-12-04
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (18 tests, 95 assertions, 0 failures)
  - `FichaAprendizTest`: 4 tests pasando (vincular por gerente/admin, idempotencia sin duplicados, 422 para no-aprendiz/inválido, 403 IDOR y roles no autorizados).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
