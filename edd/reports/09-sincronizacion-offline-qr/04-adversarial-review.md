## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/09-sincronizacion-offline-qr.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `php artisan test tests/Feature/AsistenciaSyncTest.php` → `passed` (2 tests, 12 assertions)
- `php artisan test` → `passed` (44 tests, 230 assertions)

### 1. Alineación entre Especificación (`edd/stories/09-sincronizacion-offline-qr.md`) e Implementación
- `AC-01`: Cumplido en `AsistenciaController::sync` y `SyncAsistenciaRequest`. Evalúa `a_tiempo` / `tarde` usando `scanned_at` convertido a `America/Bogota` y retorna `{ created, duplicates, errors }`.
- `AC-02`: Cumplido. Idempotencia por `client_uuid` y por `(ficha_id, aprendiz_id, fecha)`.
- `AC-03`: Cumplido en `resources/views/asistencia/escaner.blade.php` (`localStorage`, `#offline-status`, `#offline-count`, `window.addEventListener('online', syncOfflineQueue)`).
- `AC-04`: Cumplido. `SyncAsistenciaRequest::authorize()` delega en `FichaPolicy::takeAttendance`.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Minor` | `validation` | `SyncAsistenciaRequest` permite `max:200` en `registros`, mientras `CON-01` especifica `1..100` | `app/Http/Requests/SyncAsistenciaRequest.php:19` | `code` o `spec`: alinear `max:100` o actualizar `CON-01` |
| `Minor` | `tests/mutation` | No se prueba en `AsistenciaSyncTest` un `qr_token` de aprendiz válido pero no matriculado en la ficha | `app/Http/Controllers/AsistenciaController.php:121` | `tests`: agregar caso con aprendiz de otra ficha |
| `Minor` | `tests/mutation` | No se prueba en `AsistenciaSyncTest` un `client_uuid` distinto para el mismo aprendiz y fecha | `app/Http/Controllers/AsistenciaController.php:130` | `tests`: agregar caso con distinto `client_uuid` mismo día |
| `Minor` | `tests/mutation` | No se prueba la frontera exacta `scanned_at == limiteGracia` en `AsistenciaSyncTest` | `app/Http/Controllers/AsistenciaController.php:140` | `tests`: agregar caso en el minuto límite exacto |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `SyncAsistenciaRequest.php`, `AsistenciaController::sync`, `escaner.blade.php`.
- **Top mutantes sobrevivientes / brechas de cobertura:**
  - Segunda condición de pertenencia a ficha (`AsistenciaController.php:121`), verificación de duplicado por fecha con distinto `client_uuid` (`AsistenciaController.php:130`) y frontera `greaterThan` (`AsistenciaController.php:140`). Todos clasificados como `Minor`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`PASS WITH GAPS`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- Opcional: cubrir los 3 casos borde menores en `tests/Feature/AsistenciaSyncTest.php` y alinear `max:100` en `SyncAsistenciaRequest.php`.
- Commit sugerido: `feat(asistencia): implementar sincronización offline de lecturas QR`
