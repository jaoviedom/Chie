## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/13-valorar-justificaciones.md` (working tree)
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `php artisan test tests/Feature/JustificacionReviewTest.php` → `passed` (3 tests, 15 assertions, 231ms)

### 1. Alineación entre Especificación (`edd/stories/13-valorar-justificaciones.md`) e Implementación
- **AC-01:** `JustificacionReviewController::index` autoriza `takeAttendance` sobre `$ficha` y lista las justificaciones en `resources/views/justificaciones/review.blade.php` con enlaces `inline` y `?download=1`.
- **AC-02:** `JustificacionReviewController::valorar` actualiza `estado`, `valorado_por_id` y `comentario_instructor`, y cuando `estado === 'aprobada'` registra o actualiza cada día del rango `[fecha_inicio .. fecha_fin]` en `asistencias` con `estado = 'justificada'`.
- **AC-03:** `ValorarJustificacionRequest::authorize` y `JustificacionReviewController::archivo` restringen acceso a instructores autorizados (`takeAttendance`) y al aprendiz dueño en descarga.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Minor` | `tests/mutation` | Falta test para el escenario `QA-API-01` (enviar `estado` inválido retorna `422`), por lo que mutar `Rule::in(['aprobada', 'rechazada'])` no sería detectado por la suite. | `tests/Feature/JustificacionReviewTest.php:47-98` | `tests`: Agregar test enviando `estado => 'invalido'` y verificar `assertSessionHasErrors('estado')`. |
| `Minor` | `tests/mutation` | No hay test específico para `estado = 'rechazada'` verificando que se guarda el estado y **no** se crean registros en `asistencias`. | `app/Http/Controllers/JustificacionReviewController.php:41` | `tests`: Agregar test de rechazo verificando `assertDatabaseMissing('asistencias', ...)`. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Http/Controllers/JustificacionReviewController.php`, `app/Http/Requests/ValorarJustificacionRequest.php`.
- **Top mutantes sobrevivientes / brechas de cobertura:** `Rule::in(['aprobada', 'rechazada'])` en `ValorarJustificacionRequest.php:21` y la rama `else` de `if ($estado === 'aprobada')` en `JustificacionReviewController.php:41`.
- **Mutantes muertos:** Autorización por rol y dueño en `archivo()` (`403` a terceros) y creación de asistencias en `aprobada`.

### 4. Veredicto
**`PASS WITH GAPS`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- Commit sugerido: `feat: revisar y valorar justificaciones de inasistencia con descarga segura de PDF`
