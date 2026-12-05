# Historia: 08 - Llegada Tarde y Penitencia Aleatoria

## Original
Como Instructor, quiero que al escanear un QR pasado el periodo de gracia se marque la llegada como tarde y se asigne una penitencia aleatoria al aprendiz, para aplicar la regla de puntualidad. Requires: #7

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Extender el escáner QR de asistencia (HU7) para evaluar la hora actual (`America/Bogota`) frente a la hora de inicio de la sesión más `periodo_gracia_minutos` de la ficha: si está dentro del periodo de gracia se registra `a_tiempo`; si lo supera, se registra `tarde` y se asigna una penitencia aleatoria.

- [ ] **AC-01:** Dado que el instructor escanea el QR de un aprendiz vinculado cuando `hora_actual <= hora_inicio + periodo_gracia_minutos`, entonces se registra `estado = 'a_tiempo'` y `penitencia = null`.
- [ ] **AC-02:** Dado que el instructor escanea el QR cuando `hora_actual > hora_inicio + periodo_gracia_minutos`, entonces se registra `estado = 'tarde'` y se asigna una `penitencia` aleatoria no vacía, devolviéndola en la respuesta JSON para mostrarla en la UI (modal/alerta).
- [ ] **AC-03:** Dado que `hora_inicio` no se envía explícitamente, el sistema usa la hora de inicio por defecto de la jornada de la ficha (`Mañana: 07:00`, `Tarde: 13:00`, `Noche: 18:00`, `Fin de semana: 08:00`).

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Asistencia` (campos `estado` y `penitencia` ya creados en HU7).

### 3. Estructura de Endpoints / Rutas / Comandos
- `POST /fichas/{ficha}/asistencia/escanear` — Acepta `qr_token` y opcionalmente `hora_inicio` (`H:i`). Retorna `201` con `estado` (`a_tiempo` | `tarde`) y `penitencia` (`string|null`).

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Requests/ScanAsistenciaRequest.php` (validar `hora_inicio` opcional `date_format:H:i`)
- `app/Http/Controllers/AsistenciaController.php` (lógica de periodo de gracia + selección aleatoria de penitencia)
- `resources/views/asistencia/escaner.blade.php` (selector de `hora_inicio` y `<dialog>` nativo para mostrar la penitencia cuando `estado === 'tarde'`)
- `tests/Feature/AsistenciaScanTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:** Validación estricta de `hora_inicio` (`date_format:H:i`), manteniendo `FichaPolicy::takeAttendance`.
- **Fuera de Alcance (`Out of scope`):** CRUD de administración de penitencias, sincronización offline (HU9).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `hora_registro` vs `hora_inicio + gracia` | `AC-01`, `AC-02` | `Server` | Exacto en límite (`+15m`) / 1 min después (`+16m`) | `a_tiempo` vs `tarde` + `penitencia` |
| `CON-02` | `hora_inicio` | `AC-03` | `Server` | Formato inválido (`"25:99"`) / `"07:00"` | `422` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `clock` (`Carbon::setTestNow`) | `Escaneo exacto en el último minuto de gracia registra a_tiempo sin penitencia` | `AC-01` |
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `clock` (`Carbon::setTestNow`) | `Escaneo 1 minuto después del periodo de gracia registra tarde con penitencia aleatoria` | `AC-02` |
| `QA-FMT-01` | `FMT` | `P1` | `Unit/Integration` | `none (real stack)` | `hora_inicio con formato inválido retorna 422` | `CON-02` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Tests existentes de AsistenciaScanTest siguen pasando` | `REG` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Agregar tests de frontera temporal (`Carbon::setTestNow`) en `tests/Feature/AsistenciaScanTest.php` (Rojo).
2. Implementar cálculo de periodo de gracia y penitencia aleatoria en `AsistenciaController` y `ScanAsistenciaRequest` (Verde).
3. Actualizar `escaner.blade.php` con `<dialog>` nativo para mostrar la penitencia.
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
