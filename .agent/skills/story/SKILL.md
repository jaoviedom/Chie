---
name: story
description: Analiza y enriquece UNA historia de usuario (estilo enrich-us + playwright-qa-scenarios de lidr-specboot) generando una especificación completa lista para implementación (## Original y ## Enhanced con 8 secciones técnicas, Matriz de Restricciones y las 10 categorías de escenarios QA/E2E), y la guarda en disco en edd/stories/<slug>.md. No escribe código productivo.
disable-model-invocation: true
---

# Story / Enrich-US (Especificación Enriquecida y Catálogo QA/E2E)

Tomamos **una** historia del backlog (o ticket/idea del usuario) y la enriquecemos con todo el contexto técnico del proyecto (`.agent/AGENTS.md`, `.agent/tech-stack.md`, prototipos en `docs/prototypes/` y código existente) para que pueda implementarse sin ambigüedades tanto en modo interactivo (`/pair`) como en bucle autónomo (`/gdd`).

## 1. Flujo de Trabajo

1. **Verificación de historia ya enriquecida:**
   - Si el archivo `edd/stories/<slug>.md` ya existe y contiene las secciones `## Original` y `## Enhanced`, informa al usuario y pregunta si desea re-enriquecerla o usarla directamente.
2. **Recopilación obligatoria de contexto técnico:**
   - Lee `.agent/AGENTS.md`, `.agent/tech-stack.md` y el prototipo o contrato relacionado en `docs/prototypes/`.
   - Si ya existe código en el repositorio para esa rebanada vertical, inspecciona modelos/esquemas, validadores, rutas/endpoints, controladores/vistas y permisos actuales para extraer todas las restricciones reales.
3. **Regla de Atomicidad y No Invención:**
   - **No inventes reglas de negocio:** Si falta una definición de producto, agrégala en `### 8. Preguntas Abiertas / Decisiones` y pregúntale al usuario antes de cerrar la historia.
   - Si la historia es demasiado grande (abarca múltiples flujos independientes), propón dividirla en historias más pequeñas para `BACKLOG.md` y continúa enriqueciendo la primera.
4. **Entregable obligatorio en disco:**
   - Además de mostrar la especificación en el chat para aprobación del usuario, **escribe siempre el resultado en `edd/stories/<slug>.md`** (creando el directorio si no existe).

---

## 2. Estructura Obligatoria de la Historia Enriquecida (`edd/stories/<slug>.md`)

Toda historia enriquecida debe contener **`## Original`** y **`## Enhanced`** con los siguientes 8 bloques:

```markdown
# Historia: <Título corto o ID>

## Original
Como <rol>, quiero <acción>, para <beneficio>.

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Descripción clara y sin ambigüedades del problema y del comportamiento esperado:
- [ ] **AC-01:** Dado <contexto>, cuando <acción>, entonces <resultado observable>.
- [ ] **AC-02:** Dado <contexto>, cuando <acción>, entonces <resultado observable>.
- [ ] **AC-03:** Dado <contexto>, cuando <acción>, entonces <resultado observable>.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `<Modelo o "N/A">`
- Campos, tipos, restricciones (`required`, `min/max`, `unique`, `default`, claves foráneas):
  - `<campo>`: `<tipo y reglas de validación>`

### 3. Estructura de Endpoints / Rutas / Comandos
- `<MÉTODO> <URL o Comando CLI>` — Propósito, parámetros/payload esperado, códigos de respuesta (`200`, `201`, `400`, `403`, `404`, `422`) y formato de salida.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `[ruta/a/modelo_o_esquema]`
- `[ruta/a/vista_controlador_o_servicio]`
- `[ruta/a/plantilla_o_componente]`
- `[ruta/a/tests]`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:** Roles permitidos (`<roles de AGENTS.md>`), verificación de propiedad del recurso (`IDOR` / A01), protección CSRF/XSS/SQLi (A03), *allowlist* de campos contra *mass assignment* (A04), ausencia de secretos o PII en logs (A02/A09).
- **Rendimiento y Consistencia:** Prevención de consultas N+1, atomicidad transaccional (`@transaction.atomic` o equivalente).
- **Fuera de Alcance (`Out of scope`):** Lo que explícitamente NO se implementará en esta historia.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
Cada restricción detectada en los criterios de aceptación, prototipo o código genera escenarios de prueba obligatorios (incluyendo valores límite: *por debajo / en el límite / por encima*):

| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `<campo o acción>` | `<AC-01 o archivo:línea>` | `Ambas` | `<debajo> / <exacto> / <encima>` | `<mensaje o código HTTP>` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
Expande los escenarios cubriendo las 10 categorías estándar (si una categoría no aplica, justificar como `N/A: <motivo>`):
- **`HP`** (Happy Path), **`RQ`** (Required / Empty / Whitespace), **`FMT`** (Format / Type), **`BND`** (Boundaries: below/at/above), **`BR`** (Business Rules), **`API`** (Server 4xx/5xx / Transport), **`AUTH/SEC`** (Rol / Permisos / IDOR / OWASP: XSS, SQLi, CSRF, Mass Assignment), **`STATE`** (Stateful UX: doble clic/submit, reintento tras error, navegación atrás), **`REG`** (Regresión / No romper), **`A11Y`** (Accesibilidad: labels, teclado, foco).
- **Test Layer:** `Unit/Integration` (test runner de backend/lógica), `API` (test de endpoint/contrato) o `E2E` (Playwright / Browser real cuando hay cambios de UI).
- **Mock Policy:** `none (real stack)` (por defecto contra la propia app; prohibido mockear el propio backend en el happy path), `route third-party` (servicios externos), `route UI-error` (para simular fallo 5xx en UI), `clock` (fechas/tiempo determinista).

| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `E2E` / `Unit` | `none (real stack)` | `<Usuario realiza flujo principal y obtiene resultado esperado>` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit` | `none (real stack)` | `<Campo obligatorio vacío o solo espacios es rechazado>` | `CON-01` |
| `QA-BND-01` | `BND` | `P0` | `Unit` | `none (real stack)` | `<Valor exacto en la frontera y valor 1 unidad fuera de frontera>` | `CON-01` |
| `QA-BR-01` | `BR` | `P0` | `Unit` | `none (real stack)` | `<Regla de negocio crítica se cumple o bloquea operación inválida>` | `AC-02` |
| `QA-AUTH-01`| `AUTH` | `P1` | `API` / `Unit` | `none (real stack)` | `<Rol no autorizado o sin sesión recibe 401/403>` | `AC-03` |
| `QA-STATE-01`| `STATE`| `P1` | `E2E` | `none (real stack)` | `<Corregir tras error o doble submit no duplica registros>` | `CON-01` |
| `QA-A11Y-01`| `A11Y` | `P1` | `E2E` | `none (real stack)` | `<Controles con nombre accesible y envío/foco por teclado>` | `UI Rules` |

*(Si la historia no modifica comportamiento de Frontend/UI, indicar `E2E test cases: N/A (sin cambios de frontend)` y asignar `Unit/Integration` o `API` en `Test Layer`).*

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. `[Paso 1 TDD]`
2. `[Paso 2 TDD]`
3. `[Paso 3 TDD]`
4. `[Paso 4: Actualización de tests unitarios/E2E y documentación técnica si aplica]`
5. `[Paso 5: Ejecución de la Pirámide de Verificación Determinista y /adversarial-review]`

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- `<Preguntas pendientes para el usuario o "Ninguna">`
```

## 3. Aprobación y Siguiente Paso

- No escribas código productivo durante `/story`.
- Guarda el archivo en `edd/stories/<slug>.md`, preséntalo al usuario y espera su aprobación para pasar a **`/pair`** (paso a paso interactivo) o **`/factory`** (bucle autónomo en serie o en worktrees paralelos).
