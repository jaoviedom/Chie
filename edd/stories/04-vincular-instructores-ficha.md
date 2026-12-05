# Historia: 04 - Vincular Instructores a un Curso / Ficha

## Original
Como Instructor gerente de ficha, quiero agregar instructores a un curso/ficha, para habilitarlos a tomar asistencia y valorar justificaciones en esa ficha. Requires: #1

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que el `Instructor` asignado como gerente de una ficha (o `Admin`) vincule otros usuarios con rol `Instructor` a esa ficha mediante una tabla pivote `ficha_instructor` con estado `activo` (`boolean`, `default: true`), preparándola también para la desactivación en HU5.

- [ ] **AC-01:** Dado que estoy autenticado como el `Instructor` gerente asignado a la ficha `X` (o `Admin`), cuando selecciono un usuario con rol `Instructor` y envío el formulario, entonces queda vinculado a la ficha `X` con `activo = true` y aparece en el listado de instructores de la ficha.
- [ ] **AC-02:** Dado que intento vincular un usuario que no tiene rol `Instructor` (ej. `Aprendiz`, `Coordinador`, `Pendiente`) o un ID inexistente, entonces el sistema rechaza la petición con `422`. Si el instructor ya estaba vinculado, no se duplica (idempotente).
- [ ] **AC-03:** Dado que estoy autenticado como un `Instructor` que **no** es gerente de esa ficha, o como `Coordinador`, `Aprendiz` o `Pendiente`, cuando intento acceder a `/fichas/{ficha}/instructores`, entonces el sistema deniega el acceso con HTTP `403` (protección IDOR).

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: tabla pivote `ficha_instructor`, modelos `Ficha` y `User`.
- Campos de `ficha_instructor`:
  - `id`: `bigint unsigned` (PK)
  - `ficha_id`: `foreignId` -> `fichas.id` (`onDelete('cascade')`)
  - `instructor_id`: `foreignId` -> `users.id` (`onDelete('cascade')`)
  - `activo`: `boolean`, `default: true`
  - `timestamps`
  - Índice único compuesto: `unique(['ficha_id', 'instructor_id'])`

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /fichas/{ficha}/instructores` — Lista los instructores vinculados a la ficha y permite agregar nuevos (acceso: gerente de esa ficha o `Admin`). Retorna `200` / `403`.
- `POST /fichas/{ficha}/instructores` — Vincula el `instructor_id` recibido a la ficha con `activo = true`. Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_create_ficha_instructor_table.php`
- `app/Models/Ficha.php` (relación `instructores()`)
- `app/Policies/FichaPolicy.php` (método `manageInstructores(User $user, Ficha $ficha)`)
- `app/Http/Requests/AttachInstructorRequest.php`
- `app/Http/Controllers/FichaInstructorController.php`
- `routes/web.php`
- `resources/views/fichas/instructores.blade.php` y enlace en `resources/views/fichas/index.blade.php`
- `tests/Feature/FichaInstructorTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control / IDOR):** `FichaPolicy::manageInstructores` restringido a `Admin` o al `Instructor` cuyo `id === $ficha->instructor_gerente_id`.
  - **A04 (Insecure Design):** Validar `Rule::exists('users', 'id')->where('role', 'Instructor')`.
  - **CSRF:** `@csrf` obligatorio.
- **Fuera de Alcance (`Out of scope`):** Desactivar instructores de la ficha (HU5).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `instructor_id` | `AC-01`, `AC-02` | `Server` | `null` / ID de `Instructor` / ID de `Aprendiz` o inexistente | `422` |
| `CON-02` | Unicidad `(ficha_id, instructor_id)` | `AC-02` | `Server` | 1ra vez / 2da vez mismo instructor | `syncWithoutDetaching` evita duplicado |
| `CON-03` | Propiedad de ficha (IDOR) | `AC-03` | `Server` | Gerente dueño / Otro `Instructor` / Otros roles | `200` vs `403` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Gerente asignado o Admin vincula instructor válido a su ficha con activo=true` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Enviar instructor_id vacío retorna 422` | `CON-01` |
| `QA-BND-01` | `BND` | `P1` | `Unit/Integration` | `none (real stack)` | `Vincular el mismo instructor dos veces no duplica fila en ficha_instructor` | `CON-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Vincular usuario con rol distinto a Instructor retorna 422` | `AC-02` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `instructor_id inexistente retorna 422` | `CON-01` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Otro Instructor, Coordinador, Aprendiz o Pendiente recibe 403` | `AC-03` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Rutas de fichas y aprendices siguen funcionando` | `REG` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Select de instructor con label accesible y feedback con role="status"` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Crear migración `ficha_instructor` y relación `instructores()` en `Ficha`.
2. Escribir tests en `tests/Feature/FichaInstructorTest.php` (Rojo).
3. Implementar `FichaPolicy::manageInstructores`, `AttachInstructorRequest`, `FichaInstructorController` y rutas (Verde).
4. Crear vista `resources/views/fichas/instructores.blade.php` y enlace en `fichas/index.blade.php`.
5. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
