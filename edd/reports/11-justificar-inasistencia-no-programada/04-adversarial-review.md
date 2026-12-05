## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/11-justificar-inasistencia-no-programada.md`
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `php artisan test --filter=JustificacionNoProgramadaTest` → `passed` (3 tests, 11 assertions, 234ms)
- `php artisan test` → `passed` (50 tests, 258 assertions, 646ms)

### 1. Alineación entre Especificación (`edd/stories/11-justificar-inasistencia-no-programada.md`) e Implementación
- **AC-01 / AC-02 (`CON-01`):** `StoreJustificacionNoProgramadaRequest` valida `fecha_inicio <= hoy` (`America/Bogota`) y mediante `Justificacion::diasHabilesEntre($desde, $hoy) > 5` rechaza con `422` cuando se superan los 5 días hábiles (excluyendo sábados y domingos). `JustificacionController::storeNoProgramada` persiste `tipo = 'no_programada'`, `estado = 'pendiente'` y el soporte en disco privado `local`.
- **AC-03 (`CON-02`):** `StoreJustificacionNoProgramadaRequest` valida `archivo_soporte` con `['required', 'file', 'mimes:pdf', 'max:2048']`.
- **AC-04 (`CON-03`):** `authorize()` restringe el acceso exclusivamente a `role === 'Aprendiz'` (retorna `403` para otros roles) y `ficha_id` valida pertenencia en `ficha_aprendiz` (prevención IDOR).

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Minor` | `tests/mutation` | El escenario `QA-FMT-01` (`P0`: soporte faltante, no PDF o > 2 MB retorna 422) está implementado en el FormRequest pero no tiene un caso de prueba dedicado en `JustificacionNoProgramadaTest.php` (un mutante que elimine `mimes:pdf` o `max:2048` en `StoreJustificacionNoProgramadaRequest` sobreviviría a este archivo de test). | `tests/Feature/JustificacionNoProgramadaTest.php:14-95` | `tests`: Agregar test en `JustificacionNoProgramadaTest.php` verificando rechazo 422/errores de sesión para archivo no PDF y > 2048 KB. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `Justificacion::diasHabilesEntre`, `StoreJustificacionNoProgramadaRequest`, `JustificacionController::storeNoProgramada`.
- **Top mutantes sobrevivientes / brechas de cobertura:** Mutación de reglas `mimes:pdf` / `max:2048` en `StoreJustificacionNoProgramadaRequest.php:33` no cubierta directamente por `JustificacionNoProgramadaTest.php`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`PASS WITH GAPS`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- Opcionalmente agregar el test de `QA-FMT-01` en `JustificacionNoProgramadaTest.php` para cerrar el mutante sobreviviente.
- Commit sugerido: `feat: implementar justificación de inasistencia no programada (Art. 28)`
