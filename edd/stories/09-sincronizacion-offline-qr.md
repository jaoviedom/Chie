# Historia: 09 - Sincronización Offline de Lecturas QR

## Original
Como Instructor, quiero poder escanear códigos QR sin conexión a internet y sincronizarlos automáticamente al recuperar la red, para no detener la toma de asistencia en ambientes sin cobertura. Requires: #7

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que el escáner QR funcione sin conexión guardando las lecturas localmente en el navegador (`client_uuid`, `qr_token`, `scanned_at`) y las envíe de forma idempotente al endpoint de sincronización en lote al recuperar la conexión.

- [ ] **AC-01:** Dado que soy un `Instructor` activo en la ficha `X`, cuando envío un lote de registros offline a `POST /fichas/{ficha}/asistencia/sincronizar` con `registros: [{ client_uuid, qr_token, scanned_at }]`, entonces el sistema persiste los registros válidos evaluando puntualidad/tarde con la hora `scanned_at` original y retorna un resumen (`created`, `duplicates`, `errors`).
- [ ] **AC-02:** Dado que reenvío un lote con un `client_uuid` ya sincronizado previamente (o un aprendiz que ya tiene asistencia ese día), entonces el sistema no duplica el registro (idempotencia) y lo contabiliza en `duplicates`.
- [ ] **AC-03:** Dado que estoy en `/fichas/{ficha}/asistencia` sin conexión (`!navigator.onLine` o error de red), cuando escaneo un QR, entonces se guarda en la cola local del navegador, se muestra el contador de pendientes y se sincroniza automáticamente al recuperar la red (`window.addEventListener('online', ...)`).
- [ ] **AC-04:** Dado que un usuario no autorizado (`Admin`, `Instructor` inactivo, `Aprendiz`, `Coordinador`, `Pendiente`) intenta llamar a `POST /fichas/{ficha}/asistencia/sincronizar`, entonces recibe HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Asistencia` (campo `client_uuid` ya existente en `asistencias`).

### 3. Estructura de Endpoints / Rutas / Comandos
- `POST /fichas/{ficha}/asistencia/sincronizar` — Recibe JSON `{ registros: [{ client_uuid, qr_token, scanned_at }] }`. Retorna `200` con `{ created, duplicates, errors }`, `422` si la estructura es inválida, `403` si no autorizado.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Requests/SyncAsistenciaRequest.php`
- `app/Http/Controllers/AsistenciaController.php` (método `sync`)
- `routes/web.php`
- `resources/views/asistencia/escaner.blade.php` (cola offline en `localStorage`, indicador de estado online/offline y botón/evento de sincronización automática)
- `tests/Feature/AsistenciaSyncTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control):** `FichaPolicy::takeAttendance` en `SyncAsistenciaRequest::authorize()`.
  - **Idempotencia:** Índice único `client_uuid` y `(ficha_id, aprendiz_id, fecha)`.
- **Fuera de Alcance (`Out of scope`):** Service Worker completo para cachear assets externos offline.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `registros` | `AC-01` | `Server` | Vacío `[]` / 1..100 items | `422` si vacío o no array |
| `CON-02` | `client_uuid` | `AC-02` | `Server` | Nuevo UUID / UUID repetido | `created` vs `duplicates` |
| `CON-03` | Autorización | `AC-04` | `Server` | Instructor activo / Otros roles | `200` vs `403` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Instructor activo sincroniza lote con registros a_tiempo y tarde según scanned_at` | `AC-01` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Reenviar mismo client_uuid es idempotente y no duplica` | `AC-02` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Enviar registros vacío o mal formado retorna 422` | `CON-01` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Admin, Instructor inactivo u otros roles reciben 403` | `AC-04` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Escribir tests en `tests/Feature/AsistenciaSyncTest.php` (Rojo).
2. Implementar `SyncAsistenciaRequest`, `AsistenciaController::sync` y ruta `POST sincronizar` (Verde).
3. Actualizar `escaner.blade.php` con cola offline en `localStorage` y sincronización automática al evento `online`.
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
