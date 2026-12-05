# Verificación Unitaria, Estilo y BD — 08-llegada-tarde-penitencia

- **Fecha:** 2026-12-05
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (42 tests, 218 assertions, 0 failures)
  - `AsistenciaScanTest`: frontera exacta de gracia (`07:15` -> `a_tiempo`), 1 min después (`07:16` -> `tarde` + penitencia aleatoria), formato inválido `hora_inicio` (`422`).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
