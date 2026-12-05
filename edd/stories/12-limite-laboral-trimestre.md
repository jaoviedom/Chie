# Historia: 12 - Límite de 3 Días por Trimestre para Requerimientos Laborales (Art. 28º)

## Original
Como Sistema/Instructor, quiero validar que los requerimientos laborales excepcionales no superen 3 días en el trimestre (continuos o por intervalos), para hacer cumplir el límite del Artículo 28º. Requires: #10

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Validar automáticamente en el backend que un `Aprendiz` no acumule más de **3 días** en el mismo trimestre calendario (ya sea en una sola solicitud continua o en varias solicitudes por intervalos) bajo la causa `'Requerimientos excepcionales de tipo laboral'`.

- [ ] **AC-01:** Dado que un aprendiz solicita una justificación laboral de 3 días continuos (o 2 + 1 días en intervalos) dentro del mismo trimestre sin solicitudes previas, cuando la envía, entonces el sistema la acepta (`302`).
- [ ] **AC-02:** Dado que un aprendiz solicita 4 días continuos, o ya tiene 2 días aprobados/pendientes en el trimestre y solicita 2 días más (total 4 > 3), cuando la envía, entonces el sistema rechaza con `422` ("Los requerimientos excepcionales de tipo laboral no pueden superar los 3 días en el trimestre.").
- [ ] **AC-03:** Dado que las solicitudes previas fueron `rechazadas` o pertenecen a **otro trimestre**, entonces no se suman al límite del trimestre actual.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Justificacion` (sin cambios de esquema).

### 3. Estructura de Endpoints / Rutas / Comandos
- `POST /justificaciones/programada` — Regla adicional en `StoreJustificacionProgramadaRequest::after()`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Requests/StoreJustificacionProgramadaRequest.php`
- `tests/Feature/JustificacionProgramadaTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Consistencia:** Excluir del conteo las justificaciones con `estado = 'rechazada'`.
- **Fuera de Alcance (`Out of scope`):** Aprobación/rechazo por instructor (HU13).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | Días laborales en trimestre | `AC-01`, `AC-02` | `Server` | `2 + 1 = 3` (At) / `2 + 2 = 4` (Above) / `4` continuos | `302` vs `422` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `clock` | `2 días + 1 día en el mismo trimestre pasa; +1 día adicional (4 total) falla con 422` | `AC-01`, `AC-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `clock` | `Solicitud de 4 días continuos falla con 422` | `AC-02` |
| `QA-BR-02` | `BR` | `P1` | `Unit/Integration` | `clock` | `Solicitudes rechazadas o de otro trimestre no bloquean el límite` | `AC-03` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Agregar tests de límite trimestral en `tests/Feature/JustificacionProgramadaTest.php` (Rojo).
2. Implementar validación en `StoreJustificacionProgramadaRequest::after()` (Verde).
3. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
