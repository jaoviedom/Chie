# Verificación Unitaria, Estilo y BD — 07-escaner-asistencia-qr

- **Fecha:** 2026-12-05
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (40 tests, 211 assertions, 0 failures)
  - `AsistenciaScanTest`: 4 tests pasando (escaneo a_tiempo por instructor activo, idempotencia mismo día, 422 QR inválido/no vinculado, 403 instructor inactivo y otros roles).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
