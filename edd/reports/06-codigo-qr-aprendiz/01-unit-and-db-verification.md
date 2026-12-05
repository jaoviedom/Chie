# Verificación Unitaria, Estilo y BD — 06-codigo-qr-aprendiz

- **Fecha:** 2026-12-04
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (36 tests, 193 assertions, 0 failures)
  - `AprendizQrTest`: 2 tests pasando (generación única de `qr_token` UUID, visualización de datos y fichas vinculadas, `403` para roles no Aprendiz).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
