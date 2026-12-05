# Historia: 05 - Desactivar Instructores de un Curso / Ficha

## Original
Como Instructor gerente de ficha, quiero desactivar instructores de un curso/ficha, para revocar su acceso a la toma de asistencia en esa ficha. Requires: #4

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que el `Instructor` gerente asignado a una ficha (o `Admin`) desactive (y opcionalmente reactive) a un instructor vinculado en la tabla pivote `ficha_instructor` (`activo = false`), revocando su acceso a la toma de asistencia en esa ficha sin borrar el historial.

- [ ] **AC-01:** Dado que estoy autenticado como el `Instructor` gerente de la ficha `X` (o `Admin`) y el instructor `Y` está vinculado con `activo = true`, cuando envío `PATCH /fichas/{ficha}/instructores/{instructor}/desactivar`, entonces `ficha_instructor.activo` pasa a `false` y la vista muestra su estado como `Inactivo`.
- [ ] **AC-02:** Dado que intento desactivar un instructor que no está vinculado a la ficha `X`, cuando envío la petición, entonces el sistema responde `404` sin alterar otros registros.
- [ ] **AC-03:** Dado que estoy autenticado como un `Instructor` que **no** es gerente de esa ficha, o como `Coordinador`, `Aprendiz` o `Pendiente`, cuando intento desactivar un instructor, entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: tabla pivote `ficha_instructor` (columna `activo` ya creada en HU4).

### 3. Estructura de Endpoints / Rutas / Comandos
- `PATCH /fichas/{ficha}/instructores/{instructor}/desactivar` — Cambia `activo = false` en `ficha_instructor` (acceso: gerente de la ficha o `Admin`). Retorna `302` / `403` / `404`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Controllers/FichaInstructorController.php` (método `deactivate`)
- `routes/web.php`
- `resources/views/fichas/instructores.blade.php` (botón `Desactivar` junto a instructores activos)
- `tests/Feature/FichaInstructorTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control / IDOR):** `Gate::authorize('manageInstructores', $ficha)` obligatorio.
  - **CSRF:** `@csrf` + `@method('PATCH')`.
- **Fuera de Alcance (`Out of scope`):** Eliminación física de registros pivote.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | Vínculo `(ficha_id, instructor_id)` | `AC-01`, `AC-02` | `Server` | Vinculado / No vinculado | `302` vs `404` |
| `CON-02` | Propiedad de ficha (IDOR) | `AC-03` | `Server` | Gerente dueño / Otro `Instructor` / Otros roles | `302` vs `403` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Gerente asignado o Admin desactiva instructor vinculado (activo=0)` | `AC-01` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `Desactivar instructor no vinculado a la ficha retorna 404` | `AC-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Otro Instructor, Coordinador, Aprendiz o Pendiente recibe 403` | `AC-03` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Vinculación y listado de instructores siguen funcionando` | `REG` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Agregar tests de desactivación en `tests/Feature/FichaInstructorTest.php` (Rojo).
2. Implementar `FichaInstructorController::deactivate`, ruta `PATCH` y botón en `fichas/instructores.blade.php` (Verde).
3. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
