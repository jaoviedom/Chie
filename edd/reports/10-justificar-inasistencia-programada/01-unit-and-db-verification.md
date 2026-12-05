# Verificación Unitaria, Estilo y BD — 10-justificar-inasistencia-programada

- **Fecha:** 2026-12-05
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (47 tests, 246 assertions, 0 failures)
  - `JustificacionProgramadaTest`: 3 tests pasando (radicación con >=1 día de antelación y ambos PDF <=2MB, rechazo por fecha hoy o no-PDF/tamaño, `403` para roles no Aprendiz).
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
