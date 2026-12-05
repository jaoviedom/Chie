# Historia: 03 - Vincular Aprendices a un Curso / Ficha

## Original
Como Instructor gerente de ficha, quiero agregar aprendices a un curso/ficha, para vincularlos al control de asistencia. Requires: #1, #2

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que el `Instructor gerente de ficha` asignado a una ficha (o `Admin`) vincule aprendices registrados en el sistema a esa ficha mediante una tabla pivote `ficha_aprendiz`.

- [ ] **AC-01:** Dado que estoy autenticado como el `Instructor gerente de ficha` asignado a la ficha `X` (o `Admin`), cuando selecciono uno o más aprendices válidos y envío el formulario, entonces quedan vinculados a la ficha `X` y se muestran en su listado de aprendices.
- [ ] **AC-02:** Dado que intento vincular un aprendiz que ya está vinculado a esa ficha, o un usuario cuyo rol no es `Aprendiz`, cuando envío la petición, entonces el sistema evita duplicados en la tabla pivote (idempotente) o rechaza usuarios que no sean `Aprendiz` (`422`).
- [ ] **AC-03:** Dado que estoy autenticado como un `Instructor gerente de ficha` que **no** es gerente de esa ficha, o como `Coordinador`, `Instructor` o `Aprendiz`, cuando intento ver o agregar aprendices a esa ficha, entonces el sistema deniega el acceso con HTTP `403` (protección IDOR).

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: tabla pivote `ficha_aprendiz`, modelos `Ficha` y `User`.
- Campos de `ficha_aprendiz`:
  - `id`: `bigint unsigned` (PK)
  - `ficha_id`: `foreignId` -> `fichas.id` (`onDelete('cascade')`)
  - `aprendiz_id`: `foreignId` -> `users.id` (`onDelete('cascade')`)
  - `timestamps`
  - Índice único compuesto: `unique(['ficha_id', 'aprendiz_id'])`

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /fichas/{ficha}/aprendices` — Muestra los aprendices vinculados a la ficha y el selector/formulario para agregar nuevos (acceso: gerente de esa ficha o `Admin`). Retorna `200` / `403`.
- `POST /fichas/{ficha}/aprendices` — Vincula el `aprendiz_id` recibido a la ficha sin duplicar. Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_create_ficha_aprendiz_table.php`
- `app/Models/Ficha.php` (relación `aprendices()`)
- `app/Policies/FichaPolicy.php` (método `manageAprendices(User $user, Ficha $ficha)`)
- `app/Http/Requests/AttachAprendizRequest.php`
- `app/Http/Controllers/FichaAprendizController.php`
- `routes/web.php`
- `resources/views/fichas/aprendices.blade.php`
- `tests/Feature/FichaAprendizTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control / IDOR):** `FichaPolicy::manageAprendices` verifica `$user->role === 'Admin' || ($user->role === 'Instructor gerente de ficha' && $ficha->instructor_gerente_id === $user->id)`.
  - **A04 (Insecure Design):** Validar que `aprendiz_id` exista en `users` y tenga `role === 'Aprendiz'`.
  - **CSRF:** `@csrf` obligatorio.
- **Fuera de Alcance (`Out of scope`):** Desvincular aprendices, agregar instructores (#4), generación de QR (#6).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `aprendiz_id` | `AC-01`, `AC-02` | `Server` | `null` / ID de `Aprendiz` / ID de `Instructor` o inexistente | `422` |
| `CON-02` | Unicidad `(ficha_id, aprendiz_id)` | `AC-02` | `Server` | 1ra vez / 2da vez mismo aprendiz | `syncWithoutDetaching` evita duplicado |
| `CON-03` | Propiedad de ficha (IDOR) | `AC-03` | `Server` | Gerente dueño / Gerente de otra ficha / Otros roles | `200` vs `403` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Gerente asignado o Admin vincula aprendiz válido a su ficha` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Enviar aprendiz_id vacío retorna 422` | `CON-01` |
| `QA-FMT-01` | `FMT` | `P1` | `Unit/Integration` | `none (real stack)` | `aprendiz_id no numérico retorna 422` | `CON-01` |
| `QA-BND-01` | `BND` | `P1` | `Unit/Integration` | `none (real stack)` | `Vincular el mismo aprendiz dos veces no duplica fila en ficha_aprendiz` | `CON-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Vincular usuario con rol distinto a Aprendiz retorna 422` | `AC-02` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `aprendiz_id inexistente retorna 422` | `CON-01` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Gerente de otra ficha, Instructor, Coordinador o Aprendiz recibe 403` | `AC-03` |
| `QA-STATE-01` | `STATE` | `P1` | `E2E` | `none (real stack)` | `Tras vincular aprendiz, aparece inmediatamente en el listado de la ficha` | `AC-01` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Rutas de /fichas y /aprendices/importar siguen funcionando` | `REG` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Select de aprendiz con label accesible y feedback con role="status"` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Crear migración `ficha_aprendiz` y relación `aprendices()` en `Ficha`.
2. Escribir tests en `tests/Feature/FichaAprendizTest.php` (Rojo).
3. Implementar `FichaPolicy::manageAprendices`, `AttachAprendizRequest`, `FichaAprendizController` y rutas (Verde).
4. Crear vista mobile-first `resources/views/fichas/aprendices.blade.php`.
5. Ejecutar Pirámide de Verificación (`pint --test`, `php artisan test`) y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
