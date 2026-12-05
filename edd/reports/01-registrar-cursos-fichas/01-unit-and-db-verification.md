# Verificación Unitaria, Estilo y Base de Datos — 01-registrar-cursos-fichas

- **Fecha:** 2026-12-04
- **Capa 1 (`./vendor/bin/pint --test`):** `PASS`
- **Capa 2 (`php artisan test`):** `PASS` (9 tests, 39 assertions, 0 failures)
  - `FichaManagementTest::test_admin_can_create_a_valid_ficha`
  - `FichaManagementTest::test_required_fields_cannot_be_empty`
  - `FichaManagementTest::test_periodo_gracia_boundaries_and_format`
  - `FichaManagementTest::test_duplicate_numero_ficha_is_rejected`
  - `FichaManagementTest::test_nonexistent_instructor_gerente_is_rejected`
  - `FichaManagementTest::test_unauthorized_roles_cannot_access_ficha_creation`
  - `FichaManagementTest::test_admin_can_list_fichas`
- **Estado de BD:** `RefreshDatabase` en memoria limpia tras cada test.
