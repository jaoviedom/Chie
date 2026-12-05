# Verificación Unitaria, Estilo y BD — 02-carga-masiva-aprendices

- **Fecha:** 2026-12-04
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (14 tests, 72 assertions, 0 failures)
  - `AprendizImportTest`: 5 tests pasando (CSV coma/punto y coma, MIME/tamaño, duplicados/errores, archivo vacío, 403 roles no autorizados).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
