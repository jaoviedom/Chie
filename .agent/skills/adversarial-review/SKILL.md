---
name: adversarial-review
description: Ejecuta una revisión adversarial independiente (Red-Team / Abogado del Diablo) en un subagente con contexto limpio antes de dar por buena una historia. Carga la especificación enriquecida (edd/stories/<slug>.md), re-ejecuta independientemente todos los comandos de test/lint, corre mutation-testing sobre los archivos modificados y emite un veredicto PASS, PASS WITH GAPS o FAIL.
author: LIDR.co (adaptado a EDD Multi-Stack)
version: 1.0.0
---

# adversarial-review Skill (Red-Team Code Review en Contexto Limpio)

Actúa como un **revisor adversarial independiente**: asume que existen brechas, bugs ocultos, problemas de permisos o tests débiles hasta que hayas demostrado lo contrario con evidencia reproducible.

## 1. Regla de Oro: El Implementador NUNCA se Revisa a Sí Mismo

- Esta skill se ejecuta en la ventana de verificación (después de implementar en `/pair` o `/factory`, y antes del commit).
- **Si eres el agente principal (o coordinador) que implementó el cambio:** **NO** hagas la revisión tú mismo. Invoca inmediatamente un subagente independiente con contexto limpio usando `invoke_subagent`:
  - `TypeName: 'self'`
  - `Role: 'Adversarial Reviewer'`
  - `Workspace: 'inherit'` (o la ruta del worktree correspondiente)
  - Pásale en el `Prompt` únicamente: el nombre de la skill `adversarial-review` y la ruta a la historia enriquecida `edd/stories/<slug>.md` (o `edd/tasks/<slug>.md`). **No le resumas tu implementación ni le pegues tu diff comentado** para no sesgarlo.
- **Si ya eres el subagente `Adversarial Reviewer`:** Ejecuta directamente los Pasos 1 a 5 de abajo sin invocar otro subagente.

---

## 2. Mentalidad Red-Team (Adversarial Mindset)

- **Intenta romper el sistema**, no solo confirmar el *happy path*.
- **Caza supuestos falsos** sobre forma de datos, valores nulos/vacíos, concurrencia, doble envío (`double-submit`), autorización por rol (`IDOR` / escalada de privilegios), idempotencia y manejo de errores.
- **Rastrea riesgos de composición:** piezas que parecen correctas aisladas pero fallan juntas (API + UI, formulario + transacción de BD).
- **Trata el diff como contexto incompleto:** busca qué falta (rutas negativas omitidas, restricciones de la Matriz de Restricciones no probadas o deriva respecto a `edd/stories/<slug>.md` y `.agent/AGENTS.md`).
- **Cobertura de líneas ≠ Detección:** un test puede ejecutar el código y no detectar nada; el análisis de mutación (`mutation-testing`) es obligatorio cuando cambió lógica productiva.

---

## 3. Flujo de Trabajo Adversarial (5 Pasos)

### Paso 1 — Cargar primero el lado de la Especificación
1. Lee `.agent/AGENTS.md`, `.agent/tech-stack.md` y la historia enriquecida en `edd/stories/<slug>.md` (junto con `edd/tasks/<slug>.md` si existe).
2. Extrae los **Criterios de Aceptación (`AC-*`)**, la **Matriz de Restricciones (`CON-*`)**, el **Catálogo de Escenarios QA/E2E (`QA-*`)** y lo que está **Fuera de Alcance (`Out of scope`)**.
3. Anota cualquier punto sub-especificado o restricción de seguridad omitida.

### Paso 2 — Cargar el lado de la Implementación
1. Inspecciona el estado real del repositorio mediante `git status` y `git diff` (o `git diff main...HEAD` si está en una rama/worktree).
2. Mapea cada archivo modificado contra las secciones de la historia enriquecida.

### Paso 3 — Pase Adversarial (Refutar, no dar sello de goma)
Para cada criterio de aceptación y fila de la Matriz de Restricciones:
1. **¿Cómo podría seguir fallando esta implementación aunque el autor crea que pasa?** (input malformado, fallo parcial de BD, doble clic, rol equivocado, estado vacío, frontera exacta `<` vs `<=`).
2. **Pase de Seguridad OWASP Top 10 (Obligatorio):**
   - Audita el diff contra los controles de `.agent/tech-stack.md` (§5 Seguridad OWASP):
     - **A01 (Broken Access Control / IDOR):** ¿Cada endpoint/acción valida rol y pertenencia del recurso? ¿Falta protección CSRF?
     - **A02/A09 (Secretos y Logs):** ¿Hay credenciales/tokens hardcodeados o PII/secretos escritos en logs?
     - **A03 (Inyección SQLi/XSS/Command):** ¿Existen consultas concatenadas, HTML sin escapar (`|safe`, `dangerouslySetInnerHTML`, `innerHTML`) o `shell=True`/`eval` con datos de usuario?
     - **A04/A08 (Mass Assignment e Integridad):** ¿Se aceptan campos no permitidos del request o deserialización insegura?
     - **A05/A06/A10 (Configuración, Dependencias y SSRF):** ¿Se exponen *stack traces*, se agregaron dependencias vulnerables o se hacen peticiones a URLs controladas por el usuario sin validar?
   - Cualquier vulnerabilidad OWASP explotable encontrada es automáticamente **`Blocker`**.
3. **Casos negativos y de abuso:** ¿Están cubiertos los escenarios `RQ`, `FMT`, `BND`, `BR`, `API`, `AUTH/SEC`, `STATE` y `A11Y` definidos en `edd/stories/<slug>.md`?
4. **Análisis de Mutación obligatorio (`mutation-testing`):**
   - Carga y sigue [`.agent/skills/mutation-testing/SKILL.md`](../mutation-testing/SKILL.md) sobre los archivos productivos modificados.
   - Todo **mutante sobreviviente** en lógica de negocio, cálculos, permisos o manejo de errores se registra como hallazgo en la tabla (`Area: tests/mutation`).
5. **Re-ejecución Independiente de Evidencia (PROHIBIDO confiar a ciegas):**
   - Por cada comando de linter, typecheck, migraciones, SAST/auditoría de dependencias o suite de tests definido en `.agent/tech-stack.md` (o citado por el implementador), **ejecútalo tú mismo en la terminal**.
   - Un resultado citado que no reprodujiste por tu cuenta no es evidencia; si falla o difiere, regístralo como hallazgo bloqueante.
6. **Desajustes Spec vs. Código:** Si la especificación dice X y el código hace Y (o si se agregó código especulativo que viola YAGNI / `AGENTS.md`), regístralo como hallazgo de primer nivel.

### Paso 4 — Clasificación de Severidad y Ubicación del Fix
Clasifica cada hallazgo en:
- **Blocker:** Comportamiento incorrecto, fallo de seguridad/permisos, test que falla al re-ejecutar, violación de `AGENTS.md` o mutante sobreviviente crítico. Impide cerrar la historia.
- **Major:** Bug probable, brecha importante en criterios/fronteras o aserción débil en test clave. Requiere corrección antes de cerrar.
- **Minor:** Claridad, mantenibilidad o brecha de bajo riesgo.
- **Question / Assumption:** Duda que requiere confirmación del usuario (Navigator).

Indica para cada hallazgo si la corrección pertenece a **`code`**, **`tests`**, **`spec` (`edd/stories/<slug>.md`)** o **`docs`**.

### Paso 5 — Veredicto
Termina siempre con uno de estos tres veredictos:
- **`PASS (adversarial)`**: Cero `Blocker` y cero `Major` (pueden listarse `Minor` opcionales).
- **`PASS WITH GAPS`**: Cero `Blocker` y cero `Major`, con `Minor` o `Question` documentados.
- **`FAIL`**: Al menos un `Blocker` o `Major` que debe corregirse antes de poder hacer commit.

---

## 4. Formato de Salida Obligatorio (Chat + Archivo en Disco)

Además de devolver este reporte en el chat/mensaje al coordinador, **guarda obligatoriamente la última versión del veredicto en `edd/reports/<slug>/04-adversarial-review.md`** (creando el directorio si no existe):

```markdown
## 🛡️ Adversarial Review (Contexto Limpio)

**Alcance (Scope):** `<edd/stories/<slug>.md | rama o worktree>`
**Comandos Re-ejecutados Independientemente:**
- `<comando 1 (Linter/Types/Check)>` → `<resultado real>`
- `<comando 2 (Test Suite)>` → `<resultado real>`

### 1. Alineación entre Especificación (`edd/stories/<slug>.md`) e Implementación
- ...

### 2. Tabla de Hallazgos (Findings)

| Severity | Area | Finding | Evidence (`file:line`) | Suggested Fix (`code` / `tests` / `spec`) |
|---|---|---|---|---|
| `Blocker / Major / Minor / Question` | `<logic / auth / tests/mutation / ui>` | `<descripción concreta de cómo romperlo o qué falta>` | `<archivo:línea>` | `<qué corregir exactamente>` |

### 3. Resumen de Análisis de Mutación (`mutation-testing`)
- **Sujetos productivos analizados:** ...
- **Top mutantes sobrevivientes / brechas de cobertura:** ...
- **Mutantes equivalentes aceptados:** ...

### 4. Veredicto
**`PASS (adversarial)` | `PASS WITH GAPS` | `FAIL`**

### 5. Siguientes Pasos Recomendados (y Commit Sugerido si es PASS)
- `<Si es FAIL: lista de Blockers/Majors que el implementador debe corregir>`
- `<Si es PASS: mensaje sugerido en español bajo Conventional Commits, ej. feat: ...>`
```
