# Historia: 11 - Justificar Inasistencia No Programada (Art. 28º)

## Original
Como Aprendiz, quiero reportar una inasistencia no programada dentro de los 5 días hábiles siguientes adjuntando los soportes de fuerza mayor o caso fortuito, para justificar mi ausencia. Requires: #3

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un `Aprendiz` vinculado a una ficha reporte una inasistencia no programada (caso fortuito o fuerza mayor) seleccionando una causa del Artículo 28º (incluyendo "Otro caso fortuito o de fuerza mayor"), indicando `fecha_inicio` (de ocurrencia, <= hoy) y `fecha_fin`, y adjuntando el soporte en PDF (máx. 2 MB) dentro de los **5 días hábiles siguientes**.

- [ ] **AC-01:** Dado que estoy autenticado como `Aprendiz` vinculado a la ficha `X`, cuando envío una justificación no programada con `fecha_inicio <= hoy` y dentro de los 5 días hábiles siguientes (lunes a viernes, `America/Bogota`), causa válida y `archivo_soporte` PDF (<= 2 MB), entonces se guarda con `tipo = 'no_programada'`, `estado = 'pendiente'` en disco privado.
- [ ] **AC-02:** Dado que han transcurrido **más de 5 días hábiles** desde `fecha_inicio` hasta hoy, o `fecha_inicio` es futura (`> hoy`), cuando envío el formulario, entonces el sistema rechaza con `422` ("El plazo máximo es de 5 días hábiles siguientes a la ocurrencia").
- [ ] **AC-03:** Dado que falta `archivo_soporte` o no es PDF <= 2 MB, entonces el sistema rechaza con `422`.
- [ ] **AC-04:** Dado que estoy autenticado con un rol distinto a `Aprendiz`, entonces el sistema deniega con `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `Justificacion` (tabla `justificaciones` ya creada en HU10).
- `Justificacion::CAUSAS_NO_PROGRAMADAS`: lista de causas de fuerza mayor/caso fortuito del Art. 28º.

### 3. Estructura de Endpoints / Rutas / Comandos
- `POST /justificaciones/no-programada` — Valida plazo de 5 días hábiles, causa y PDF soporte; guarda con `tipo = 'no_programada'`. Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Models/Justificacion.php` (`CAUSAS_NO_PROGRAMADAS` + helper `diasHabilesEntre`)
- `app/Http/Requests/StoreJustificacionNoProgramadaRequest.php`
- `app/Http/Controllers/JustificacionController.php` (método `storeNoProgramada` + pasar `causasNoProgramadas` en `index`)
- `routes/web.php`
- `resources/views/justificaciones/index.blade.php` (pestaña o sección para reportar inasistencia no programada)
- `tests/Feature/JustificacionNoProgramadaTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:** Mismos controles de HU10 (`mimes:pdf`, `max:2048`, disco privado `local`, validación de pertenencia a ficha).
- **Fuera de Alcance (`Out of scope`):** Calendario de festivos nacionales (se excluyen sábados y domingos como días no hábiles base).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | Plazo días hábiles | `AC-01`, `AC-02` | `Server` | 5 días hábiles (At) / 6 días hábiles (Above) / Fecha futura | `302` vs `422` |
| `CON-02` | `archivo_soporte` | `AC-03` | `Server` | Faltante / PDF <= 2MB / > 2MB o JPG | `422` |
| `CON-03` | Rol | `AC-04` | `Server` | No `Aprendiz` | `403 Forbidden` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `clock` | `Aprendiz reporta inasistencia no programada dentro de los 5 días hábiles con PDF válido` | `AC-01` |
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `clock` | `Exactamente 5 días hábiles pasa; 6 días hábiles o fecha futura falla con 422` | `CON-01` |
| `QA-FMT-01` | `FMT` | `P0` | `Unit/Integration` | `none (real stack)` | `Soporte no PDF o > 2MB retorna 422` | `CON-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Roles distintos a Aprendiz reciben 403` | `AC-04` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Agregar `CAUSAS_NO_PROGRAMADAS` y cálculo de días hábiles en `Justificacion.php`.
2. Escribir tests en `tests/Feature/JustificacionNoProgramadaTest.php` (Rojo).
3. Implementar `StoreJustificacionNoProgramadaRequest`, `JustificacionController::storeNoProgramada`, ruta y formulario en `justificaciones/index.blade.php` (Verde).
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
