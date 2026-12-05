## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `edd/stories/01-registrar-cursos-fichas.md` (`edd/tasks/01-registrar-cursos-fichas.md`)
**Comandos Re-ejecutados Independientemente:**
- `./vendor/bin/pint --test` → `passed` (exit 0)
- `./vendor/bin/phpstan analyse` → `no such file or directory: ./vendor/bin/phpstan` (exit 127 — herramienta no instalada)
- `php artisan test` → `passed` (9 tests, 39 assertions, 198ms)

### 1. Alineación entre Especificación (`edd/stories/01-registrar-cursos-fichas.md`) e Implementación
- **AC-01, AC-02, AC-03:** Implementados en `FichaController`, `StoreFichaRequest`, `FichaPolicy`, `Ficha` y vistas `fichas/index.blade.php` y `fichas/create.blade.php`.
- **OWASP Top 10:**
  - **A01 (Access Control):** `FichaPolicy` restringe `viewAny` y `create` a `Admin`; `StoreFichaRequest::authorize()` valida `can('create', Ficha::class)`; rutas bajo `middleware('auth')`; `@csrf` presente en `create.blade.php`.
  - **A03 (Injection / XSS):** Eloquent parametrizado y escape `{{ ... }}` en Blade.
  - **A04 (Mass Assignment):** `$fillable` explícito en `Ficha` y `$request->validated()` en `FichaController::store`.

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Major` | `tests/mutation` | Mutante sobreviviente en autorización de listado: si se elimina `Gate::authorize('viewAny', Ficha::class)` en `FichaController::index`, ningún test falla porque no se prueba `GET /fichas` con roles no autorizados (`403`). | `app/Http/Controllers/FichaController.php:16`, `tests/Feature/FichaManagementTest.php:154-163` | `tests`: Agregar `$this->actingAs($user)->get('/fichas')->assertForbidden();` dentro del loop de `test_unauthorized_roles_cannot_access_ficha_creation`. |
| `Minor` | `tooling` | `./vendor/bin/phpstan` no está instalado en el proyecto, aunque está listado en la Pirámide de Verificación de `.agent/AGENTS.md`. | `edd/stories/01-registrar-cursos-fichas.md:82` | `docs`/`tooling`: Instalar `larastan/larastan` si se requiere Capa 1 completa, o documentar su ausencia. |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** `app/Http/Controllers/FichaController.php`, `app/Http/Requests/StoreFichaRequest.php`, `app/Policies/FichaPolicy.php`, `app/Models/Ficha.php`.
- **Top mutantes sobrevivientes / brechas de cobertura:**
  - `FichaController.php:16` (`Gate::authorize('viewAny', Ficha::class)`): **Survived** — falta test de `403` en `GET /fichas`.
- **Mutantes muertos verificados:**
  - `StoreFichaRequest.php:22` (`min:0`, `max:120`): **Killed** por `test_periodo_gracia_boundaries_and_format` (`0`, `120`, `-1`, `121`, `'quince'`).
  - `StoreFichaRequest.php:19` (`unique:fichas,numero_ficha`): **Killed** por `test_duplicate_numero_ficha_is_rejected`.
  - `FichaPolicy.php:16` (`$user->role === 'Admin'`): **Killed** por `test_unauthorized_roles_cannot_access_ficha_creation`.

### 4. Veredicto
**`FAIL`**

### 5. Siguientes Pasos Recomendados
- Corregir el hallazgo `Major` agregando la aserción `GET /fichas` → `403` para roles no autorizados en `tests/Feature/FichaManagementTest.php` y re-ejecutar `php artisan test`.
