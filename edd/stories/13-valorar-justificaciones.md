# Historia: 13 - Revisar y Valorar Justificaciones de Inasistencia

## Original
Como Instructor o Instructor gerente de ficha, quiero revisar, valorar (incluyendo casos no contemplados taxativamente con soporte) y aprobar o rechazar las justificaciones de inasistencia, para mantener el registro oficial actualizado. Requires: #10, #11

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un `Instructor` activo en la ficha (o su gerente) revise las justificaciones radicadas por los aprendices de esa ficha, descargue de forma segura los soportes PDF desde el disco privado y las apruebe o rechace dejando un comentario opcional.

- [ ] **AC-01:** Dado que soy `Instructor` activo o gerente de la ficha `X`, cuando accedo a `/fichas/{ficha}/justificaciones`, entonces veo las justificaciones de esa ficha con enlaces para **visualizar online** (`inline` en el navegador) y opcionalmente **descargar** el soporte (y permiso si es programada).
- [ ] **AC-02:** Dado que valoro una justificación (`PATCH /justificaciones/{justificacion}/valorar`) con `estado = 'aprobada'` o `'rechazada'`, entonces se actualiza `estado`, `valorado_por_id` y `comentario_instructor` en MySQL. Si es `aprobada`, además se registra o actualiza cada día del rango `[fecha_inicio .. fecha_fin]` en `asistencias` con `estado = 'justificada'`.
- [ ] **AC-03:** Dado que un `Instructor` **no** asignado o **inactivo** en la ficha `X`, o un `Admin`, `Coordinador`, `Aprendiz` o `Pendiente`, intenta listar, descargar o valorar justificaciones de esa ficha, entonces recibe HTTP `403`. *(El aprendiz dueño sí puede descargar su propio soporte).*

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Justificacion` (campos `estado`, `valorado_por_id`, `comentario_instructor` ya existen en `justificaciones`).

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /fichas/{ficha}/justificaciones` — Lista las justificaciones de la ficha (instructor activo o gerente). Retorna `200` / `403`.
- `PATCH /justificaciones/{justificacion}/valorar` — Aprueba o rechaza la justificación. Retorna `302` / `422` / `403`.
- `GET /justificaciones/{justificacion}/archivo/{tipo}` — Sirve `soporte` o `permiso` desde disco `local` (`inline` para visualizar online, o `download` con `?download=1`). Autorizado: instructor de la ficha o aprendiz dueño. Retorna `200` / `403` / `404`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Requests/ValorarJustificacionRequest.php`
- `app/Http/Controllers/JustificacionReviewController.php`
- `routes/web.php`
- `resources/views/justificaciones/review.blade.php` y enlace en `resources/views/fichas/index.blade.php`
- `tests/Feature/JustificacionReviewTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (IDOR):** Verificar `takeAttendance` sobre `$justificacion->ficha` para valorar, y propiedad o `takeAttendance` para descargar PDFs.
- **Fuera de Alcance (`Out of scope`):** Reportes consolidados para Coordinador (HU14).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Instructor activo aprueba o rechaza justificación y guarda valorado_por_id` | `AC-01`, `AC-02` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `Estado inválido en valoración retorna 422` | `AC-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Instructor inactivo, de otra ficha, Admin, Coordinador o Aprendiz recibe 403 al valorar` | `AC-03` |
| `QA-SEC-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Descarga de PDF privado permitida a instructor de ficha y aprendiz dueño; 403 a terceros` | `AC-03` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Escribir tests en `tests/Feature/JustificacionReviewTest.php` (Rojo).
2. Implementar `ValorarJustificacionRequest`, `JustificacionReviewController`, rutas y vista `justificaciones/review.blade.php` (Verde).
3. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
