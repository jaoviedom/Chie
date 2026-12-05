# Historia: 17 - Gestión de Trimestres Académicos SENA

## Original
Como Administrador, quiero registrar los trimestres académicos del calendario SENA (nombre, fecha de inicio y fecha de fin), para que el sistema aplique correctamente los límites trimestrales.

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un usuario con rol `Admin` registre y liste los trimestres académicos del calendario SENA (`nombre`, `fecha_inicio`, `fecha_fin`), validando que `fecha_fin > fecha_inicio` y que no se traslapen con otro trimestre existente.

- [ ] **AC-01:** Dado que estoy autenticado como `Admin`, cuando envío el formulario en `/trimestres` con `nombre`, `fecha_inicio` y `fecha_fin > fecha_inicio` sin traslape con otros trimestres, entonces se guarda en MySQL y aparece en el listado.
- [ ] **AC-02:** Dado que `fecha_fin <= fecha_inicio` o el rango se traslapa con un trimestre ya registrado, cuando envío el formulario, entonces el sistema rechaza con `422`.
- [ ] **AC-03:** Dado que estoy autenticado con un rol distinto a `Admin`, cuando intento acceder a `/trimestres` o `POST /trimestres`, entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Trimestre` (tabla `trimestres`).
- Campos de `trimestres`:
  - `id`: `bigint unsigned` (PK)
  - `nombre`: `string(80)`, `required` (ej. `2026 - Trimestre 1`)
  - `fecha_inicio`: `date`, `required`
  - `fecha_fin`: `date`, `required`, `after:fecha_inicio`
  - `timestamps`

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /trimestres` — Lista los trimestres y muestra el formulario de creación (solo `Admin`). Retorna `200` / `403`.
- `POST /trimestres` — Valida y crea un trimestre. Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_create_trimestres_table.php`
- `app/Models/Trimestre.php`
- `app/Http/Requests/StoreTrimestreRequest.php`
- `app/Http/Controllers/Admin/TrimestreController.php`
- `routes/web.php`
- `resources/views/admin/trimestres.blade.php` y enlace en `resources/views/layouts/app.blade.php`
- `tests/Feature/TrimestreManagementTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:** Solo `Admin` puede acceder a `/trimestres`.
- **Fuera de Alcance (`Out of scope`):** Edición/eliminación de trimestres.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Admin registra trimestre válido sin traslape` | `AC-01` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Trimestre con fechas traslapadas o fecha_fin <= fecha_inicio retorna 422` | `AC-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Roles distintos a Admin reciben 403` | `AC-03` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Crear migración `trimestres` y modelo `Trimestre`.
2. Escribir tests en `tests/Feature/TrimestreManagementTest.php` (Rojo).
3. Implementar `StoreTrimestreRequest`, `TrimestreController`, rutas y vista `admin/trimestres.blade.php` (Verde).
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
