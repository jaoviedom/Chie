## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/08-llegada-tarde-penitencia.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `{"tool":"pint","result":"passed"}`
- `php artisan test tests/Feature/AsistenciaScanTest.php` → `6 passed (22 assertions)`
- `php artisan test` → `42 passed (218 assertions)`

### 1. Alineación entre Especificación (`edd/stories/08-llegada-tarde-penitencia.md`) e Implementación
- **AC-01 / CON-01 (Frontera exacta):** `AsistenciaController::scan` usa `$ahora->greaterThan($limiteGracia)`, garantizando que en el minuto exacto (`07:15:00`) se registre `a_tiempo` y `penitencia = null`.
- **AC-02 (Llegada tarde + penitencia):** Al superar el límite (`07:16:00`), registra `tarde`, asigna una penitencia aleatoria de `PENITENCIAS` y la retorna en JSON; `escaner.blade.php` la muestra en `<dialog id="penitencia-dialog">`.
- **AC-03 / CON-02 (Jornada y validación):** `ScanAsistenciaRequest` valida `hora_inicio` con `nullable|date_format:H:i` (retorna `422` ante `"25:99"`). `JORNADA_HORA_INICIO` resuelve la hora por defecto según la jornada.
- **Seguridad OWASP:** Autorización vía `FichaPolicy::takeAttendance`, protección CSRF en fetch, `textContent` en JS para prevenir XSS.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Minor` | `ui` | En la lista inicial de `asistenciasHoy`, el estado se muestra fijo como `· A tiempo` aunque `$item->estado === 'tarde'`. | `resources/views/asistencia/escaner.blade.php:35` | `code`: Renderizar `Llegada tarde` cuando `$item->estado === 'tarde'`. |
| `Minor` | `tests` | No hay test explícito para el fallback de `hora_inicio` por jornada (AC-03 sin enviar `hora_inicio` en el request). | `tests/Feature/AsistenciaScanTest.php:36-84` | `tests`: Agregar un test que omita `hora_inicio` con `Carbon::setTestNow` para verificar `JORNADA_HORA_INICIO`. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Http/Controllers/AsistenciaController.php`, `app/Http/Requests/ScanAsistenciaRequest.php`
- **Mutantes críticos evaluados:**
  - `greaterThan($limiteGracia)` → `greaterThanOrEqualTo($limiteGracia)`: **KILLED** por `test_active_instructor_can_scan_linked_aprendiz_on_time`.
  - `addMinutes($ficha->periodo_gracia_minutos)` → `addMinutes(0)`: **KILLED** por `test_active_instructor_can_scan_linked_aprendiz_on_time`.
  - `$penitencia` siempre `null`: **KILLED** por `test_scan_after_grace_period_marks_tarde_and_assigns_penitencia`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`PASS WITH GAPS`** (0 Blocker, 0 Major, 2 Minor)

### 5. Siguientes Pasos Recomendados
- Commit sugerido: `feat: evaluar periodo de gracia y asignar penitencia aleatoria en escaneo QR`
