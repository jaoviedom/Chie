# Historia: 14 - Reporte de Asistencias, Llegadas Tarde y Justificaciones

## Original
Como Coordinador o Instructor gerente de ficha, quiero consultar el historial y reporte de asistencias, llegadas tarde y justificaciones por ficha y aprendiz, para hacer seguimiento académico. Requires: #7, #13

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un `Coordinador` (sobre cualquier ficha) o un `Instructor` gerente (únicamente sobre sus fichas asignadas) consulte el reporte consolidado de asistencias (`a_tiempo`, `tarde`, `justificada`) y justificaciones por ficha, con filtro opcional por rango de fechas o aprendiz.

- [ ] **AC-01:** Dado que estoy autenticado como `Coordinador`, cuando accedo a `/reportes`, entonces puedo seleccionar cualquier ficha y ver el resumen por aprendiz (total `a_tiempo`, `tarde`, `justificada`) y el detalle de registros filtrable por fechas.
- [ ] **AC-02:** Dado que estoy autenticado como `Instructor` gerente de la ficha `X`, cuando accedo a `/reportes`, entonces veo únicamente las fichas donde soy gerente; si intento filtrar por una ficha `Y` donde no soy gerente, recibo HTTP `403`.
- [ ] **AC-03:** Dado que estoy autenticado como `Admin`, `Aprendiz`, `Pendiente` o un `Instructor` que no es gerente de ninguna ficha, cuando intento acceder a `/reportes`, entonces recibo HTTP `403` (o veo vacío si es instructor sin fichas gerenciadas, pero `403` para otros roles).

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Ficha`, `Asistencia`, `Justificacion` (sin cambios de esquema).

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /reportes` — Muestra el selector de fichas autorizadas, filtros (`ficha_id`, `desde`, `hasta`) y tabla resumen + detalle. Retorna `200` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Controllers/ReporteController.php`
- `routes/web.php`
- `resources/views/reportes/index.blade.php` y enlace `Reportes` en `resources/views/layouts/app.blade.php`
- `tests/Feature/ReporteAsistenciaTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (IDOR):** Verificar que `Coordinador` pueda ver todas las fichas, e `Instructor` solo aquellas donde `instructor_gerente_id === $user->id`.
- **Rendimiento:** Eager loading (`with('aprendiz')`) para evitar N+1.
- **Fuera de Alcance (`Out of scope`):** Exportación a Excel/PDF.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Coordinador consulta reporte de cualquier ficha con conteos a_tiempo, tarde y justificada` | `AC-01` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Gerente solo ve su ficha y recibe 403 al pedir otra ficha; Admin/Aprendiz/Pendiente reciben 403` | `AC-02`, `AC-03` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Escribir tests en `tests/Feature/ReporteAsistenciaTest.php` (Rojo).
2. Implementar `ReporteController`, ruta `/reportes`, vista `reportes/index.blade.php` y enlace en `layouts/app.blade.php` (Verde).
3. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
