# Historia: 01 - Registrar Cursos / Fichas

## Original
Como Administrador, quiero registrar cursos/fichas (nombre, número de ficha, jornada, ambiente de formación, periodo de gracia e instructor gerente de ficha), para habilitar el control de asistencia.

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un usuario con rol `Admin` cree y liste cursos/fichas de formación SENA en la aplicación web responsiva, configurando sus datos básicos, periodo de gracia (en minutos) y asignando un `Instructor gerente de ficha`.

- [ ] **AC-01:** Dado que estoy autenticado como `Admin`, cuando envío el formulario de creación de ficha con `nombre`, `numero_ficha` único, `jornada`, `ambiente`, `periodo_gracia_minutos` (>= 0) e `instructor_gerente_id` válido, entonces el sistema persiste la ficha en MySQL y la muestra en el listado.
- [ ] **AC-02:** Dado que intento registrar una ficha con un `numero_ficha` ya existente o con campos obligatorios vacíos, cuando envío el formulario, entonces el sistema rechaza la operación con error de validación (`422`) y muestra los mensajes en español sin crear registros duplicados.
- [ ] **AC-03:** Dado que estoy autenticado con un rol no autorizado (`Coordinador`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`), cuando intento acceder a la creación de fichas (`GET /fichas/create` o `POST /fichas`), entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Ficha` (tabla `fichas`), `User` (tabla `users` existente para roles e `instructor_gerente_id`).
- Campos, tipos, restricciones:
  - `id`: `bigint unsigned` (PK, auto-increment)
  - `nombre`: `string(150)`, `required`
  - `numero_ficha`: `string(30)`, `required`, `unique`
  - `jornada`: `enum('Mañana', 'Tarde', 'Noche', 'Fin de semana')` / `string(50)`, `required`, `in:Mañana,Tarde,Noche,Fin de semana`
  - `ambiente`: `string(80)`, `required`
  - `periodo_gracia_minutos`: `unsignedSmallInteger`, `required`, `min:0`, `max:120`, `default:15`
  - `instructor_gerente_id`: `foreignId` -> `users.id`, `required`, `exists:users,id`
  - `created_at` / `updated_at`: `timestamps`

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /fichas` — Lista las fichas registradas (acceso `Admin`). Retorna `200`.
- `GET /fichas/create` — Muestra el formulario mobile-first para registrar una ficha (acceso `Admin`). Retorna `200` / `403`.
- `POST /fichas` — Valida y crea una nueva ficha. Retorna `302` (redirect a `/fichas` con mensaje flash) o `201` (si JSON), `422` si falla validación, `403` si no autorizado.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_create_fichas_table.php`
- `app/Models/Ficha.php`
- `app/Http/Requests/StoreFichaRequest.php`
- `app/Policies/FichaPolicy.php`
- `app/Http/Controllers/FichaController.php`
- `routes/web.php`
- `resources/views/fichas/index.blade.php` y `resources/views/fichas/create.blade.php`
- `tests/Feature/FichaManagementTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control):** `FichaPolicy` restringe `create` y `store` exclusivamente a `Admin`.
  - **A03 (Injection / XSS):** Consultas vía Eloquent/Query Builder parametrizado; escape automático en Blade (`{{ ... }}`).
  - **A04 (Insecure Design / Mass Assignment):** `$fillable` explícito en `Ficha` y validación estricta en `StoreFichaRequest` (`validated()`).
  - **CSRF:** Token `@csrf` obligatorio en el formulario.
- **Rendimiento y Consistencia:** Eager loading (`Ficha::with('instructorGerente')`) en el listado para evitar consultas N+1.
- **Fuera de Alcance (`Out of scope`):** Edición/eliminación de fichas, carga masiva de aprendices (#2), vinculación de aprendices (#3) o instructores (#4).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `numero_ficha` | `AC-01`, `AC-02` | `Ambas` | `""` / `"2758491"` / duplicado | `422` ("El número de ficha ya existe") |
| `CON-02` | `periodo_gracia_minutos` | `AC-01` | `Ambas` | `-1` / `0`, `15`, `120` / `121` | `422` si < 0 o > 120 |
| `CON-03` | `instructor_gerente_id` | `AC-01` | `Server` | `null` / ID válido / ID inexistente | `422` ("Instructor gerente inválido") |
| `CON-04` | Rol de usuario | `AC-03` | `Server` | `Coordinador`, `Aprendiz`, `Instructor` | `403 Forbidden` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Admin registra una ficha válida y se persiste en DB` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Campos obligatorios vacíos o solo espacios retornan 422` | `CON-01` |
| `QA-FMT-01` | `FMT` | `P1` | `Unit/Integration` | `none (real stack)` | `periodo_gracia_minutos no numérico es rechazado con 422` | `CON-02` |
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `none (real stack)` | `periodo_gracia_minutos en 0 y 120 pasa; -1 y 121 falla con 422` | `CON-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `numero_ficha duplicado es rechazado con 422` | `AC-02` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `instructor_gerente_id inexistente retorna 422` | `CON-03` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Usuario sin sesión (302 login) o rol Coordinador/Aprendiz/Instructor recibe 403` | `AC-03` |
| `QA-STATE-01` | `STATE` | `P1` | `E2E` | `none (real stack)` | `Corregir formulario tras error 422 y reenviar crea la ficha sin duplicar` | `AC-02` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Listado GET /fichas carga sin errores y sin N+1` | `AC-01` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Formulario con labels asociados, foco visible y navegable por teclado` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Inicializar proyecto Laravel (si aún no existe) y configurar MySQL + Pest/PHPUnit + Pint + PHPStan.
2. Escribir tests en `tests/Feature/FichaManagementTest.php` (Rojo) cubriendo `QA-HP-01` a `QA-AUTH-01`.
3. Implementar migración `fichas`, modelo `Ficha`, `FichaPolicy`, `StoreFichaRequest`, `FichaController` y rutas (Verde).
4. Crear vistas mobile-first `fichas/index.blade.php` y `fichas/create.blade.php` con Tailwind CSS.
5. Ejecutar Pirámide de Verificación (`pint --test`, `phpstan analyse`, `php artisan test`) y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna (Jornada confirmada: `Mañana`, `Tarde`, `Noche`, `Fin de semana`).
