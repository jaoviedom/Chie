## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/12-limite-laboral-trimestre.md` (`StoreJustificacionProgramadaRequest.php`, `JustificacionProgramadaTest.php`)
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed`
- `php artisan test --filter=JustificacionProgramadaTest` → `4 passed (23 assertions, 185ms)`

### 1. Alineación entre Especificación (`edd/stories/12-limite-laboral-trimestre.md`) e Implementación
- **AC-01 / AC-02 (`CON-01`):** Implementado en `StoreJustificacionProgramadaRequest::after()` (`($diasAcumulados + $diasSolicitados) > 3`). Cubierto por `test_labor_requirement_cannot_exceed_three_days_per_trimestre` (2 + 1 pasa, +1 falla).
- **AC-03 (`QA-BR-02`):** Implementado en código (`->where('estado', '!=', 'rechazada')` y `->whereBetween('fecha_inicio', [$rangoInicio, $rangoFin])`), pero **sin cobertura de tests** en `JustificacionProgramadaTest.php`.
- **Seguridad OWASP:** `authorize()` restringe a rol `Aprendiz` y `ficha_id` valida pertenencia en `ficha_aprendiz` (sin IDOR).

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Major` | `tests/mutation` | Mutante sobreviviente (`AC-03`): eliminar `->where('estado', '!=', 'rechazada')` no rompe ningún test. | `app/Http/Requests/StoreJustificacionProgramadaRequest.php:65` | `tests`: Agregar caso en `JustificacionProgramadaTest` donde existan 3 días previos con `estado = 'rechazada'` y la nueva solicitud de 3 días sea aceptada (`302`). |
| `Major` | `tests/mutation` | Mutante sobreviviente (`AC-03`): eliminar `->whereBetween('fecha_inicio', [$rangoInicio, $rangoFin])` no rompe ningún test. | `app/Http/Requests/StoreJustificacionProgramadaRequest.php:66` | `tests`: Agregar caso en `JustificacionProgramadaTest` con 3 días previos en otro trimestre y verificar que la nueva solicitud en el trimestre actual sea aceptada (`302`). |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Http/Requests/StoreJustificacionProgramadaRequest.php` (`after()`)
- **Top mutantes sobrevivientes / brechas de cobertura:**
  1. Eliminar filtro `estado != 'rechazada'` (`StoreJustificacionProgramadaRequest.php:65`) → **Survived (`Major`)**.
  2. Eliminar filtro `whereBetween('fecha_inicio', ...)` (`StoreJustificacionProgramadaRequest.php:66`) → **Survived (`Major`)**.
- **Mutantes muertos verificados:**
  - Cambiar `> 3` por `>= 3` (`StoreJustificacionProgramadaRequest.php:73`) → Killed por `2 + 1 = 3` en `JustificacionProgramadaTest.php:116-123`.
  - Cambiar `+ 1` por `+ 0` en cálculo de días (`StoreJustificacionProgramadaRequest.php:53`) → Killed por `JustificacionProgramadaTest.php:126-133`.
- **Mutantes equivalentes aceptados:** Ninguno.

### 4. Veredicto
**`FAIL`**

### 5. Siguientes Pasos Recomendados
- Corregir los 2 hallazgos `Major` en `tests/Feature/JustificacionProgramadaTest.php` cubriendo `AC-03` (solicitudes `rechazadas` y de otro trimestre).
