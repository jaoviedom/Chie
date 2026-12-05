## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/14-reporte-asistencias.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `php artisan test tests/Feature/ReporteAsistenciaTest.php` → `passed` (2 tests, 7 assertions)
- `php artisan test` → `passed` (60 tests, 303 assertions)

### 1. Alineación entre Especificación (`edd/stories/14-reporte-asistencias.md`) e Implementación
- **AC-01 (Parcialmente cumplido — Major):** El controlador calcula `$resumen` y `$registros` (filtrados por `desde`/`hasta`), pero `resources/views/reportes/index.blade.php` solo renderiza la tabla de resumen por aprendiz y omite por completo la tabla de **detalle de registros** exigida en AC-01.
- **AC-02 y AC-03 (Cumplidos):** `ReporteController::index` restringe el acceso a `Coordinador` e `Instructor` (403 para `Admin`, `Aprendiz`, `Pendiente`) y filtra las fichas por `instructor_gerente_id === $user->id` para `Instructor`, devolviendo `403` si solicita una `ficha_id` que no le pertenece.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Major` | `ui` | AC-01 exige mostrar el resumen por aprendiz **y el detalle de registros filtrable por fechas**, pero la vista solo renderiza `$resumen` y nunca muestra `$registros`. | `resources/views/reportes/index.blade.php:34-61` | `code`: Agregar la sección/tabla de detalle de registros (`fecha`, `hora_registro`, `aprendiz->name`, `estado`) iterando `$registros` en `reportes/index.blade.php`. |
| `Major` | `tests/mutation` | `test_coordinador_can_view_report_with_counts_for_any_ficha` solo hace `assertSee('Aprendiz Reporte')`: no verifica los conteos (`a_tiempo`, `tarde`, `justificada`) ni el filtrado por `desde`/`hasta`. | `tests/Feature/ReporteAsistenciaTest.php:56-59` | `tests`: Agregar aserciones sobre los conteos en el resumen, el detalle de registros y un caso de prueba con filtro `desde`/`hasta` excluyendo registros fuera de rango. |
| `Minor` | `logic` | `$request->integer('ficha_id')` convierte valores no numéricos o `0` en `0`, haciendo que `if ($fichaId)` sea falso y muestre la primera ficha en vez de validar. | `app/Http/Controllers/ReporteController.php:23-28` | `code`: Verificar `$request->filled('ficha_id')` antes de buscar la ficha para que cualquier `ficha_id` inválido/no autorizado retorne `403`. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Http/Controllers/ReporteController.php`
- **Top mutantes sobrevivientes / brechas de cobertura:**
  1. Cambiar los conteos `'a_tiempo'`, `'tarde'`, `'justificada'` en `ReporteController.php:52-54` a `0` **sobrevive** porque el test solo comprueba `assertSee('Aprendiz Reporte')`.
  2. Eliminar `->when($desde, ...)` y `->when($hasta, ...)` en `ReporteController.php:41-42` **sobrevive** porque no hay test que envíe `desde` o `hasta`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`FAIL`**

### 5. Siguientes Pasos Recomendados
- Corregir los 2 hallazgos `Major`:
  1. Renderizar la tabla de detalle de registros (`$registros`) en `resources/views/reportes/index.blade.php`.
  2. Fortalecer `tests/Feature/ReporteAsistenciaTest.php` para verificar conteos exactos, detalle de registros y filtrado por fechas (`desde`/`hasta`).
