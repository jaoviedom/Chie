# Historia: 10 - Justificar Inasistencia Programada (Art. 28º)

## Original
Como Aprendiz, quiero reportar una inasistencia programada con al menos 1 día de anterioridad adjuntando el soporte y el formato de permiso firmado según las causas válidas del Artículo 28º, para justificar mi ausencia. Requires: #3

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un `Aprendiz` vinculado a una ficha reporte una inasistencia programada seleccionando una causa válida del Artículo 28º, indicando `fecha_inicio` y `fecha_fin`, y adjuntando tanto el soporte documental como el formato de permiso firmado.

- [ ] **AC-01:** Dado que estoy autenticado como `Aprendiz` vinculado a la ficha `X`, cuando envío una justificación programada con `fecha_inicio >= mañana` (`America/Bogota`), `fecha_fin >= fecha_inicio`, causa válida del Art. 28º, `archivo_soporte` y `formato_permiso` válidos (`pdf`, máx 2MB), entonces se guarda con `tipo = 'programada'`, `estado = 'pendiente'` en disco privado y se muestra en su historial.
- [ ] **AC-02:** Dado que `fecha_inicio` es hoy o una fecha pasada (`< mañana`), cuando envío la justificación programada, entonces el sistema rechaza con `422` ("Las inasistencias programadas deben informarse con al menos 1 día de anterioridad").
- [ ] **AC-03:** Dado que falta `archivo_soporte` o `formato_permiso`, o la causa no es válida, entonces el sistema rechaza con `422`.
- [ ] **AC-04:** Dado que estoy autenticado con un rol distinto a `Aprendiz`, o intento reportar sobre una ficha a la que **no** estoy vinculado, entonces el sistema deniega con `403` / `422`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Justificacion` (tabla `justificaciones`).
- Campos de `justificaciones`:
  - `id`: `bigint unsigned` (PK)
  - `ficha_id`: `foreignId` -> `fichas.id` (`onDelete('cascade')`)
  - `aprendiz_id`: `foreignId` -> `users.id` (`onDelete('cascade')`)
  - `tipo`: `string(20)` (`programada`, `no_programada`)
  - `causa`: `string(120)`
  - `fecha_inicio`: `date`
  - `fecha_fin`: `date`
  - `observaciones`: `text`, `nullable`
  - `archivo_soporte_path`: `string(255)`
  - `formato_permiso_path`: `string(255)`, `nullable` (obligatorio en programadas)
  - `estado`: `string(20)` (`pendiente`, `aprobada`, `rechazada`), `default: 'pendiente'`
  - `valorado_por_id`: `foreignId` -> `users.id`, `nullable`
  - `comentario_instructor`: `text`, `nullable`
  - `timestamps`

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /justificaciones` — Lista las justificaciones del aprendiz autenticado y formulario de reporte (solo `Aprendiz`). Retorna `200` / `403`.
- `POST /justificaciones/programada` — Valida y guarda la justificación programada y sus archivos en disco privado `local`. Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_create_justificaciones_table.php`
- `app/Models/Justificacion.php`
- `app/Http/Requests/StoreJustificacionProgramadaRequest.php`
- `app/Http/Controllers/JustificacionController.php`
- `routes/web.php`
- `resources/views/justificaciones/index.blade.php` y enlace en `resources/views/layouts/app.blade.php`
- `tests/Feature/JustificacionProgramadaTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (IDOR):** Verificar que `ficha_id` pertenezca a `$request->user()->fichasComoAprendiz()`.
  - **A04 (File Upload):** Validar `mimes:pdf`, `max:2048`, guardar en disco privado (`local`, fuera de `public/`).
- **Fuera de Alcance (`Out of scope`):** Inasistencias no programadas (HU11), límite de 3 días laborales (HU12), aprobación/rechazo por instructor (HU13).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `fecha_inicio` | `AC-02` | `Ambas` | Hoy (`today`) / Mañana (`today + 1d`) | `422` vs `302` |
| `CON-02` | `archivo_soporte` & `formato_permiso` | `AC-03` | `Server` | Faltante o `.exe` / `.pdf`, `.png` <= 5MB | `422` |
| `CON-03` | Rol y vínculo a ficha | `AC-04` | `Server` | No `Aprendiz` (`403`) / `Aprendiz` de otra ficha (`422`) | `403` / `422` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Aprendiz vinculado reporta inasistencia programada con >=1 día de antelación y ambos archivos` | `AC-01` |
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `clock` | `fecha_inicio igual a hoy falla con 422; mañana pasa` | `AC-02` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Falta archivo_soporte o formato_permiso retorna 422` | `AC-03` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Roles distintos a Aprendiz reciben 403` | `AC-04` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Crear migración `justificaciones` y modelo `Justificacion`.
2. Escribir tests en `tests/Feature/JustificacionProgramadaTest.php` (Rojo).
3. Implementar `StoreJustificacionProgramadaRequest`, `JustificacionController`, rutas y vista `justificaciones/index.blade.php` (Verde).
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
