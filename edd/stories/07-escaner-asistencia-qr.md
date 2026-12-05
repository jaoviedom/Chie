# Historia: 07 - Escáner QR de Asistencia (A Tiempo)

## Original
Como Instructor, quiero escanear el código QR del aprendiz para registrar su asistencia a tiempo dentro del periodo de gracia, para llevar el control diario de la ficha. Requires: #3, #4, #6

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un `Instructor` activo en una ficha (o su gerente / `Admin`) abra la vista del escáner QR para esa ficha y registre la asistencia de un aprendiz vinculado escaneando su `qr_token` dentro del periodo de gracia, evitando registros duplicados en el mismo día.

- [ ] **AC-01:** Dado que soy un `Instructor` activo en la ficha `X` (o su gerente / `Admin`), cuando envío el `qr_token` de un aprendiz vinculado a la ficha `X` dentro del periodo de gracia (`hora_actual <= hora_inicio + periodo_gracia_minutos`), entonces el sistema registra la asistencia del día con `estado = 'a_tiempo'` y responde `201`/`200` con los datos del aprendiz.
- [ ] **AC-02:** Dado que el aprendiz ya registró asistencia hoy en la ficha `X`, cuando se vuelve a escanear su `qr_token`, entonces el sistema no duplica el registro e informa que la asistencia ya fue registrada (`200` idempotente o mensaje informativo).
- [ ] **AC-03:** Dado que el `qr_token` no existe o pertenece a un aprendiz **no vinculado** a la ficha `X`, cuando se envía al endpoint de escaneo, entonces el sistema rechaza con `422` ("El aprendiz no pertenece a esta ficha" / "QR inválido").
- [ ] **AC-04:** Dado que soy un `Instructor` **inactivo** o **no asignado** a la ficha `X`, o tengo rol `Aprendiz`, `Coordinador` o `Pendiente`, cuando intento acceder al escáner o registrar asistencia en la ficha `X`, entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Asistencia` (tabla `asistencias`), `Ficha`.
- Campos de `asistencias`:
  - `id`: `bigint unsigned` (PK)
  - `ficha_id`: `foreignId` -> `fichas.id` (`onDelete('cascade')`)
  - `aprendiz_id`: `foreignId` -> `users.id` (`onDelete('cascade')`)
  - `instructor_id`: `foreignId` -> `users.id`
  - `fecha`: `date`
  - `hora_registro`: `datetime`
  - `estado`: `string(20)` (`a_tiempo`, `tarde`)
  - `penitencia`: `string(255)`, `nullable` (para HU8)
  - `client_uuid`: `string(64)`, `nullable`, `unique` (soporte idempotencia offline HU9)
  - `timestamps`
  - Índice único: `unique(['ficha_id', 'aprendiz_id', 'fecha'])`

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /fichas/{ficha}/asistencia` — Vista mobile-first del escáner QR para la ficha (acceso: instructor activo, gerente o `Admin`). Retorna `200` / `403`.
- `POST /fichas/{ficha}/asistencia/escanear` — Recibe `qr_token` (y opcionalmente `hora_inicio` de sesión). Registra asistencia en JSON (`201`/`200`/`422`/`403`).

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_create_asistencias_table.php`
- `app/Models/Asistencia.php`
- `app/Policies/FichaPolicy.php` (método `takeAttendance(User $user, Ficha $ficha)`)
- `app/Http/Requests/ScanAsistenciaRequest.php`
- `app/Http/Controllers/AsistenciaController.php`
- `routes/web.php`
- `resources/views/asistencia/escaner.blade.php`
- `tests/Feature/AsistenciaScanTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control / IDOR):** `FichaPolicy::takeAttendance` verifica `Admin`, `instructor_gerente_id === $user->id`, o vínculo en `ficha_instructor` con `activo = true`.
  - **CSRF:** Header `X-CSRF-TOKEN` en `fetch()` desde el escáner.
- **Fuera de Alcance (`Out of scope`):** Asignación de penitencia aleatoria por llegada tarde (HU8) y cola offline en IndexedDB (HU9).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `qr_token` | `AC-01`, `AC-03` | `Server` | Vacío / Token de aprendiz vinculado / Token inexistente o de otra ficha | `422` |
| `CON-02` | Unicidad `(ficha_id, aprendiz_id, fecha)` | `AC-02` | `Server` | 1er escaneo / 2do escaneo mismo día | `201` vs `200` (sin duplicar) |
| `CON-03` | Acceso a ficha | `AC-04` | `Server` | Instructor activo / Instructor inactivo / Otro rol | `200` vs `403` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Instructor activo registra asistencia a_tiempo con qr_token válido` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Enviar qr_token vacío retorna 422` | `CON-01` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Escanear mismo aprendiz dos veces el mismo día no duplica registro` | `AC-02` |
| `QA-BR-02` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Escanear aprendiz no vinculado a la ficha retorna 422` | `AC-03` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Instructor inactivo, no asignado, Aprendiz o Coordinador recibe 403` | `AC-04` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Rutas de fichas y mi-qr siguen funcionando` | `REG` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Crear migración `asistencias` y modelo `Asistencia`.
2. Escribir tests en `tests/Feature/AsistenciaScanTest.php` (Rojo).
3. Implementar `FichaPolicy::takeAttendance`, `ScanAsistenciaRequest`, `AsistenciaController` y rutas (Verde).
4. Crear vista mobile-first `resources/views/asistencia/escaner.blade.php`.
5. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
