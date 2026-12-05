# Historia: 16 - Editar Datos de una Ficha

## Original
Como Administrador, quiero editar los datos de una ficha (nombre, número de ficha, jornada, ambiente de formación, periodo de gracia e instructor gerente), para mantener actualizada la información del curso. Requires: #1

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un usuario con rol `Admin` edite los campos de una ficha existente (`nombre`, `numero_ficha`, `jornada`, `ambiente`, `periodo_gracia_minutos`, `instructor_gerente_id`).

- [ ] **AC-01:** Dado que estoy autenticado como `Admin`, cuando accedo a `/fichas/{ficha}/edit` y actualizo los datos con valores válidos (manteniendo su propio `numero_ficha` o cambiando a uno no usado), entonces el sistema actualiza la ficha en MySQL y redirige a `/fichas` con confirmación.
- [ ] **AC-02:** Dado que intento cambiar `numero_ficha` al de **otra** ficha ya existente, o envío campos inválidos (`periodo_gracia_minutos` < 0 o > 120, `jornada` inválida), entonces el sistema rechaza con `422` y mantiene los datos anteriores.
- [ ] **AC-03:** Dado que estoy autenticado con un rol distinto a `Admin`, cuando intento acceder a `/fichas/{ficha}/edit` o `PUT /fichas/{ficha}`, entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Ficha` (tabla `fichas`).
- Validación diferencial: `numero_ficha` debe ser `unique:fichas,numero_ficha,{ficha_id}` (ignorando el registro actual).

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /fichas/{ficha}/edit` — Formulario de edición prellenado (solo `Admin`). Retorna `200` / `403`.
- `PUT /fichas/{ficha}` — Actualiza la ficha (solo `Admin`). Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Policies/FichaPolicy.php` (método `update`)
- `app/Http/Requests/UpdateFichaRequest.php`
- `app/Http/Controllers/FichaController.php` (métodos `edit` y `update`)
- `routes/web.php`
- `resources/views/fichas/edit.blade.php` y enlace en `resources/views/fichas/index.blade.php`
- `tests/Feature/FichaManagementTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control):** `FichaPolicy::update` restringido a `Admin`.
  - **A04 (Mass Assignment):** `UpdateFichaRequest::validated()`.
  - **CSRF:** `@csrf` + `@method('PUT')`.
- **Fuera de Alcance (`Out of scope`):** Eliminación de fichas.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `numero_ficha` | `AC-01`, `AC-02` | `Server` | Mismo número propio / número de otra ficha | Pasa vs `422` |
| `CON-02` | `periodo_gracia_minutos` | `AC-02` | `Ambas` | `-1` / `0`, `120` / `121` | `422` |
| `CON-03` | Rol | `AC-03` | `Server` | `Instructor`, `Coordinador`, `Aprendiz` | `403 Forbidden` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Admin edita ficha manteniendo su numero_ficha y actualiza datos` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Campos vacíos en PUT /fichas/{ficha} retornan 422` | `AC-02` |
| `QA-FMT-01` | `FMT` | `P1` | `Unit/Integration` | `none (real stack)` | `Jornada inválida en edición retorna 422` | `AC-02` |
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `none (real stack)` | `periodo_gracia_minutos -1 y 121 fallan con 422` | `CON-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Cambiar numero_ficha al de otra ficha existente retorna 422` | `CON-01` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `instructor_gerente_id inexistente retorna 422` | `AC-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Rol distinto a Admin recibe 403 en GET edit y PUT update` | `AC-03` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Creación y listado de fichas siguen funcionando` | `REG` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Formulario edit.blade.php con labels asociados` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Agregar tests de edición en `tests/Feature/FichaManagementTest.php` (Rojo).
2. Implementar `FichaPolicy::update`, `UpdateFichaRequest`, `FichaController::edit/update` y rutas (Verde).
3. Crear `resources/views/fichas/edit.blade.php` y enlace `Editar` en `fichas/index.blade.php`.
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
