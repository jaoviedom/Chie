# Verificación Unitaria, Estilo y BD — 11-justificar-inasistencia-no-programada

- **Fecha:** 2026-12-05
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (50 tests, 258 assertions, 0 failures)
  - `JustificacionNoProgramadaTest`: 3 tests pasando (5 días hábiles exactos pasa, 6 días hábiles o fecha futura falla con 422, 403 para roles no Aprendiz).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
