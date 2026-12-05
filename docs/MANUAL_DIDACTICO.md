# Manual de Usuario y Guía Didáctica: Desarrollo Agéntico Multi-Stack con Antigravity & EDD

Bienvenido a la guía paso a paso para comprender, utilizar y enseñar el desarrollo de software asistido por **sistemas agénticos** en **cualquier stack tecnológico**. Este documento está diseñado para estudiantes, docentes y desarrolladores que dan el salto del "chat con IA" tradicional al trabajo con **agentes autónomos de software** bajo la filosofía **Evidence-Driven Development (EDD)**.

---

## Tabla de Contenido

1. ¿Qué es un Sistema Agéntico?
2. Arquitectura del Sistema en este Repositorio
   - El Contrato y Reglas (`AGENTS.md`)
   - La Guía Técnica Adaptable (`tech-stack.md`)
   - Habilidades Especializadas (`skills/`)
   - Subagentes (`invoke_subagent`)
3. El Flujo de Trabajo EDD (Evidence-Driven Development) (De la Calibración y Experiencia al Código)
   - Fase 0: Detección/Selección de Stack y Calibración (`/init`)
   - Fase 1: Prototipado Interactivo o Contrato de Interfaz (`docs/prototypes/`)
   - Fase 2: Mapeo de Journey y Desglose con `/backlog`
   - Fase 3: Especificación Fina con `/story`
   - Fase 4: Implementación TDD: `/pair` (Paso a Paso) ↔ `/factory` (Factoría Autónoma en Worktrees)
   - Fase 5: Revisión Adversarial (`/adversarial-review` + `/mutation-testing`) y Consolidación en `DESIGN.md`
4. Guía de Co-Creación de Prototipos Interactivos
   - Estructura del Prototipo Web con Barra de Playground
   - Adaptación para Proyectos Mobile, API o CLI
   - De la Maqueta/Contrato a las Historias Atómicas
   - Maduración y Consolidación en `DESIGN.md`
5. Roles, Paralelización en Worktrees y Pirámide Determinista
6. Ejercicios y Dinámicas Prácticas para Clases
   - 🎯 Taller 1: De la Idea al Prototipo Interactivo con Playground en 5 Minutos
   - 🎯 Taller 2: "El Inspector de Reglas" y Gobernanza
   - 🎯 Taller 3: Ciclo Rojo-Verde Asistido (TDD Vertical en tu Stack)
7. Buenas Prácticas y Errores Frecuentes

---

## 1. ¿Qué es un Sistema Agéntico?

### Diferencia clave: Chatbot vs. Agente Autónomo

| Característica | Chatbot Tradicional (ChatGPT, etc.) | Sistema Agéntico (Antigravity) |
| :--- | :--- | :--- |
| **Rol** | Generador reactivo de texto o respuestas sueltas. | Compañero de equipo activo (Pair Programmer autónomo). |
| **Acceso a Entorno** | Ninguno (solo lee lo que pegas en la ventana). | Ejecuta comandos en terminal, lee archivos, corre tests. |
| **Manejo de Contexto** | Memoria limitada que se satura rápidamente. | Delega trabajo en subagentes con contextos limpios. |
| **Iteración y Corrección**| Requiere copiar el error de la terminal y repastearlo. | Inspecciona la terminal, lee el traceback y se auto-corrige. |
| **Gobernanza** | Respuestas impredecibles sin reglas estrictas. | Regulado por contratos de reglas y metodologías (`AGENTS.md`, `tech-stack.md`, `SKILL.md`). |

---

## 2. Arquitectura del Sistema en este Repositorio

El proyecto utiliza una estructura agéntica multi-stack bajo la carpeta `.agent/` complementada con documentación viva:

```plaintext
edd-template/
├── .agent/
│   ├── AGENTS.md                  # Contrato global del agente, gobernanza y reglas de interfaz
│   ├── tech-stack.md              # Estándares técnicos, convenciones y comandos del stack activo
│   ├── examples/
│   │   └── django-fullstack.md    # Ejemplo completo de referencia (Django Fullstack)
│   └── skills/                    # Habilidades que instruyen al agente
│       ├── init/SKILL.md          # Fase 0: Auto-detección/pregunta de stack y calibración
│       ├── backlog/SKILL.md       # Descomposición de ideas en historias verticales
│       ├── story/SKILL.md              # Enriquecimiento de historia y catálogo QA/E2E
│       ├── enrich-us/SKILL.md          # Alias /enrich-us (compatible con lidr-specboot)
│       ├── pair/SKILL.md               # Metodología TDD / Pair programming paso a paso
│       ├── factory/SKILL.md            # Factoría autónoma en worktrees + bucle adversarial
│       ├── adversarial-review/SKILL.md # Revisión Red-Team + OWASP con subagente limpio
│       ├── mutation-testing/SKILL.md   # Análisis de mutación y caza de sobrevivientes
│       ├── security-audit/SKILL.md     # Auditoría integral OWASP Top 10 pre-despliegue
│       ├── code-review/SKILL.md        # Alias /code-review → /adversarial-review
│       └── impeccable/SKILL.md         # Diseño, refinamiento y auditoría de UI/UX
├── docs/
│   ├── MANUAL_DIDACTICO.md        # Este manual didáctico y formativo
│   ├── decisions/                 # Architecture Decision Records (ADRs)
│   └── prototypes/                # Prototipos visuales HTML con Playground o contratos de API/CLI
└── edd/tasks/                     # Plantilla y documentos de tareas para subagentes (Task Worker)
```

### El Contrato y Reglas (`AGENTS.md`)
Es la "constitución" del agente. Define:
- **Contexto y Stack del proyecto:** Qué problema resuelve, con qué tecnologías y qué tipo de interfaz utiliza (`Web UI`, `Mobile`, `API`, `CLI`).
- **Límites de lectura/escritura y delegación:** Cuándo operar directo y cuándo lanzar un subagente para no saturar la memoria.
- **Reglas de Prototyping:** Cómo se prototipa la interfaz según el tipo de proyecto (barra de playground en HTML para Web UI, o artefactos equivalentes para Mobile/API/CLI).
- **Decisiones costosas del negocio:** Restricciones clave (ej. moneda única, instancia única vs. multi-tenant, roles fijos).

### La Guía Técnica Adaptable (`tech-stack.md`)
A diferencia de las plantillas atadas a un solo lenguaje, `.agent/tech-stack.md` se genera o adapta durante `/init` para el stack de tu proyecto (Django, Next.js, FastAPI, Astro, Flutter, Go, etc.), fijando las reglas idiomáticas del framework, cómo correr los tests y qué chequeos estáticos ejecutar antes de cerrar cada paso.

### Habilidades Especializadas (`skills/`) y Plugins
Un **Skill** es un manual de procedimiento empaquetado. Cuando se activa un skill:
1. El agente adopta una metodología rigurosa (ej. "no inventes requerimientos", "corta verticalmente").
2. No salta fases de calidad ni se adelanta sin validación del usuario.
3. Cuando el proyecto incluye **Web UI**, se complementa con **`impeccable`** (para craft visual, estética y tokens de diseño) y **`modern-web-guidance`** (para garantizar el uso de las mejores prácticas y primitivas nativas de la plataforma web moderna: `<dialog>`, popovers, accesibilidad WCAG y rendimiento).

---

## 3. El Flujo de Trabajo EDD (De la Calibración y Experiencia al Código)

En lugar de programar modelos o bases de datos a ciegas, **el desarrollo comienza detectando o definiendo el stack, clarificando el contexto y visualizando la experiencia o contrato de usuario**:

```mermaid
flowchart LR
    Z["0. /init (Stack & AGENTS.md)"] --> A["1. Prototipo / Contrato (docs/prototypes/)"]
    A --> B["2. User Journey & /backlog"]
    B --> C["3. /story ó /enrich-us (edd/stories/)"]
    C --> D["4. /pair ↔ /factory (TDD)"]
    D --> E["5. /adversarial-review & DESIGN.md"]
```

### Fase 0: Detección/Selección de Stack y Calibración (Comando `/init`)
* **Objetivo:** Detectar o acordar el stack tecnológico y definir la "constitución" y fronteras del sistema antes de diseñar interfaces o redactar requerimientos.
* **Qué ocurre en esta fase:**
  1. **Auto-detección de stack:** El agente inspecciona si el repositorio ya tiene archivos manifiesto (`package.json`, `pyproject.toml`, `manage.py`, `pubspec.yaml`, `go.mod`, etc.). Si existen, los detecta y pide confirmación; si el repositorio está vacío, pregunta o sugiere el stack más simple para el caso de uso.
  2. **Propósito y Roles:** Qué problema resuelve el software y quiénes interactúan con él.
  3. **Decisiones costosas y restricciones:** Límites deliberados para prevenir sobrediseño arquitectónico (ej. tienda única vs. multi-tenant, moneda única, monolito vs. API desacoplada, online vs. offline).
* **Resultado:** Se actualizan [`.agent/AGENTS.md`](../.agent/AGENTS.md), [`.agent/tech-stack.md`](../.agent/tech-stack.md) y el ADR inicial en [`docs/decisions/0001-stack-base-y-decisiones-costosas.md`](../docs/decisions/0001-stack-base-y-decisiones-costosas.md).
* **Instrucción al agente (Prompt arquetípico):**
  > *"Activa la skill `/init` para detectar o definir el stack y calibrar el contexto del proyecto haciéndome las preguntas clave paso a paso."*
* **Regla de oro:** Sin stack, contexto ni roles definidos en `AGENTS.md` y `tech-stack.md`, no se debe avanzar a prototipado ni a generación de historias.

### Fase 1: Prototipado Interactivo o Contrato de Interfaz (`docs/prototypes/`)
* **Objetivo:** Materializar la idea en una interfaz o contrato verificable antes de crear lógica productiva o esquemas de base de datos.
* **Según el tipo de interfaz del proyecto:**
  - **Proyectos con Web UI:** Se genera un prototipo visual completo en HTML + Tailwind CSS con una **barra superior de Playground** para alternar entre estados (`normal`, `loading`, `error`, `empty`) mediante JavaScript autocontenido, y se guarda en `docs/prototypes/<pantalla>.html` (ver [`docs/prototypes/ejemplo-playground.html`](../docs/prototypes/ejemplo-playground.html)). Al diseñar elementos interactivos, el agente consulta **`modern-web-guidance`** para usar primitivas nativas (`<dialog>`, popover API, validación accesible).
  - **Proyectos Mobile / Desktop / API / CLI:** Se guarda en `docs/prototypes/` el prototipo o preview de pantalla móvil, o el contrato interactivo/ejemplos de entrada y salida (OpenAPI, esquemas JSON, llamadas CLI con flags y códigos de salida).
* **Instrucción al agente (Prompt arquetípico para Web UI):**
  > *"Quiero co-crear el prototipo interactivo para [nombre_de_funcionalidad]. Genera una interfaz completa en HTML con Tailwind CSS, añade la barra superior de playground para alternar entre estados (`normal`, `loading`, `error`, `empty`) mediante JavaScript y guárdala en `docs/prototypes/<nombre_de_funcionalidad>.html`."*

### Fase 2: Mapeo de Journey y Desglose con `/backlog`
* **Objetivo:** Con el prototipo o contrato validado, identificar a los actores involucrados, mapear su viaje paso a paso y extraer historias atómicas verticales de una sola línea (`Como <rol>, quiero <acción>, para <beneficio>`).
* **Instrucción al agente (Prompt arquetípico):**
  > *"Con base en el prototipo en `docs/prototypes/<archivo>` y los roles definidos en `AGENTS.md`, activa la skill `/backlog` para desglosar la funcionalidad en historias de usuario verticales. Guarda el backlog resultante en `BACKLOG.md`."*
* **Regla de oro:** Cada historia entrega valor funcional completo de punta a punta (interfaz + lógica + datos) sin dividirse en capas técnicas.

### Fase 3: Enriquecimiento de la Historia con `/story` (`/enrich-us`)
* **Objetivo:** Tomar **una** historia específica del backlog y transformarla en una especificación completa y verificable guardada en disco en `edd/stories/<slug>.md` (siguiendo el estándar `enrich-us` + `playwright-qa-scenarios` de `lidr-specboot`).
* **Estructura que genera `/story` (`## Original` + `## Enhanced`):**
  1. **Descripción Funcional y Criterios de Aceptación (`AC-*` en formato Given/When/Then).**
  2. **Campos y Modelo de Datos a actualizar.**
  3. **Estructura de Endpoints, Rutas o Comandos CLI.**
  4. **Archivos y Módulos a modificar (Frontera de la historia).**
  5. **Requisitos No Funcionales (Seguridad/Roles, Rendimiento) y `Out of scope`.**
  6. **Matriz de Restricciones (`below / at / above`) y Catálogo Exhaustivo de Escenarios QA/E2E (10 Categorías):**
     - `HP` (Happy Path), `RQ` (Required/Empty), `FMT` (Format/Type), `BND` (Boundaries), `BR` (Business Rules), `API` (Errores 4xx/5xx), `AUTH` (Roles/Permisos), `STATE` (Stateful UX: doble clic, reintento tras error), `REG` (Regresión) y `A11Y` (Accesibilidad/Teclado).
     - Cada escenario define su prioridad (`P0`/`P1`/`P2`), capa de prueba (`Unit/Integration`, `API`, `E2E`) y política de mocks (`none (real stack)` por defecto).
  7. **Plan de Implementación y Definition of Done (≤5 pasos).**
  8. **Preguntas Abiertas / Decisiones.**
* **Regla de oro:** No escribir código de producción todavía y nunca inventar reglas de negocio faltantes.

### Fase 4: Implementación TDD — `/pair` (Paso a Paso) ↔ `/factory` (Factoría Autónoma en Worktrees)
* **Objetivo:** Implementar la historia enriquecida `edd/stories/<slug>.md` mediante **Test-Driven Development (TDD)** combinando artesanía interactiva y ejecución autónoma:
  - **Modo `/pair` (Interactivo paso a paso):** Ideal en la primera historia del proyecto (*Walking Skeleton*) o cuando hay decisiones de diseño abiertas. El agente propone la lista de tests, escribe **un solo test que falla (rojo)**, escribe el código mínimo (~50 líneas) para ponerlo en **verde**, y se detiene esperando tu aprobación.
  - **Modo `/factory` (Factoría autónoma Goal-Driven en serie o en paralelo):** Ideal para ejecutar **1 o varias historias independientes** (desde `BACKLOG.md`, `edd/stories/<slug>.md`, `edd/tasks/parallel-tasks.md` o Jira `jira-tasks` / `jira-bugs`). Por cada historia:
    1. Crea un worktree aislado (`Workspace: 'share'` o `.worktrees/<slug>` en rama `feature/<slug>`).
    2. Implementa todos los escenarios con TDD ejecutando él mismo las pruebas reales bajo la regla **`AGENT MUST EXECUTE`** (unit tests + verificación de BD, `curl`/CLI de endpoints y suite E2E), guardando reportes en `edd/reports/<slug>/`.
    3. Realiza el **Coordinator Handshake** con un subagente independiente para `/adversarial-review` (+ `/mutation-testing`) e itera en bucle hasta lograr `0 Blocker` y `0 Major` (salvo flag `no-loop` / `no bucle`).
  - **Los 3 Puentes entre `/pair` y `/factory`:**
    1. *Handoff `/pair` → `/factory`:* Empiezas los primeros 1–2 tests difíciles en `/pair` y luego dices *"Termina el resto de la lista con `/factory`"*.
    2. *Rescate `/factory` → `/pair`:* Si un worktree de `/factory` se detiene por un bloqueo o decisión arquitectónica, entras con `/pair` en ese worktree para destrabarlo paso a paso.
    3. *Cierre compartido:* Ambos modos cierran con el mismo arnés de `/adversarial-review` + `/mutation-testing`.

### Fase 5: Revisión Adversarial (`/adversarial-review` + `/mutation-testing`) y Consolidación en `DESIGN.md`
* **Objetivo:** Resolver el cuello de botella del Code Review humano mediante un subagente Red-Team con contexto limpio que intenta romper la implementación antes del commit.
* **Qué hace `/adversarial-review` (o `/code-review`):**
  1. **Regla de separación:** El agente que escribió el código tiene prohibido revisarse a sí mismo. Se lanza un subagente distinto (`Role: 'Adversarial Reviewer'`) con contexto limpio.
  2. **Re-ejecución independiente y Pase OWASP Top 10:** El revisor no confía en los reportes del implementador; vuelve a ejecutar él mismo en la terminal los comandos de la Pirámide Determinista y audita el diff contra los controles **OWASP Top 10** (A01 IDOR/CSRF, A02 secretos, A03 SQLi/XSS, A04 mass assignment, A05-A10). Cualquier vulnerabilidad explotable es `Blocker`.
  3. **Análisis de Mutación (`/mutation-testing`):** Evalúa operadores universales de mutación (aritméticos, fronteras `<` vs `<=`, booleanos `&&` vs `||`, eliminación de `early return` o side-effects) sobre los archivos productivos modificados para detectar **mutantes sobrevivientes** (tests débiles o tautológicos).
  4. **Veredicto y Reporte Persistente:** Guarda el veredicto en `edd/reports/<slug>/04-adversarial-review.md` (`PASS (adversarial)`, `PASS WITH GAPS` o `FAIL`). Si es `FAIL`, el bucle de `/factory` corrige los `Blocker`/`Major` y lanza un nuevo subagente revisor antes de entregarte el código listo para commit. *(Antes de un despliegue a producción, puedes ejecutar además [`/security-audit`](../.agent/skills/security-audit/SKILL.md) sobre todo el repositorio).*

---

## 4. Guía de Co-Creación de Prototipos Interactivos

### 4.1. Estructura del Prototipo Web con Barra de Playground

Cuando el proyecto tiene interfaz web, todo prototipo generado bajo este estándar es un archivo HTML autocontenido (con Tailwind vía CDN para prototipado rápido) almacenado en `docs/prototypes/[nombre].html`.

Debe contener una barra de navegación fija superior que simule las condiciones reales de la aplicación:

```html
<!-- Barra de Playground Superior Obligatoria -->
<header class="bg-slate-900 text-white px-4 py-2 flex items-center justify-between border-b border-slate-700 text-xs">
  <div class="flex items-center gap-2">
    <span class="font-bold text-amber-400 uppercase tracking-wider">Playground</span>
    <span class="text-slate-400">| Controles de Estado:</span>
  </div>
  <div class="flex items-center gap-2">
    <button onclick="setViewState('normal')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200">Normal</button>
    <button onclick="setViewState('loading')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-200">Cargando (Skeleton)</button>
    <button onclick="setViewState('error')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-rose-300">Error Servidor</button>
    <button onclick="setViewState('empty')" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-400">Estado Vacío</button>
  </div>
</header>
```

### 4.2. Adaptación para Proyectos Mobile, API o CLI

- **Mobile (ej. Flutter / React Native):** Puedes co-crear un prototipo visual rápido en HTML móvil dentro de `docs/prototypes/` para discutir el flujo rápidamente, o usar las herramientas de Widget Preview del SDK para validar los estados (`normal`, `loading`, `error`, `empty`).
- **API / Microservicios / CLI:** En `docs/prototypes/<recurso>.md` o `.json`, co-crea los ejemplos concretos de solicitud/respuesta o invocación por consola (incluyendo casos de éxito y errores de validación) antes de pasar a `/backlog`.

### 4.3. De la Maqueta/Contrato a las Historias Atómicas

¿Por qué empezar por la experiencia o contrato de interfaz en lugar de las tablas de base de datos?
1. **Descubrimiento de casos borde:** Al simular el estado de error o el estado vacío en el playground, se descubren validaciones de negocio antes de tocar la base de datos.
2. **Rebanadas verticales obvias:** Cada interacción del prototipo o endpoint del contrato se convierte naturalmente en una historia de usuario vertical sin inventar supuestos abstractos.

### 4.4. Maduración y Consolidación en `DESIGN.md`

> [!NOTE]
> **No crees `DESIGN.md` prematuramente:** Al inicio del proyecto, las directrices visuales se mantienen flexibles dentro de `AGENTS.md` y en las maquetas de `docs/prototypes/`.  
> Solo cuando el primer flujo visual esté implementado y aprobado, se crea formalmente `DESIGN.md` como el sistema de diseño oficial del proyecto para congelar tokens, colores y componentes reutilizables.

---

## 5. Roles, Paralelización en Worktrees y Delegación de Subagentes

Cuando las tareas son complejas o se desea avanzar en varias historias independientes a la vez, la arquitectura agéntica de **Antigravity** permite delegar y paralelizar mediante `invoke_subagent`:

```mermaid
flowchart TD
    Orquestador["Agente Principal (Orquestador)"]
    Orquestador --> Explorer["research: Explorer (Solo Lectura)"]
    Orquestador --> Worker1["self: Task Worker #1 (Workspace: share / branch)"]
    Orquestador --> Worker2["self: Task Worker #2 (Workspace: share / branch)"]
    Orquestador --> Verify["self: Integrity Verifier (/code-review Contexto Limpio)"]

    Explorer -->|Resumen de arquitectura| Orquestador
    Worker1 -->|Historia A en verde| Orquestador
    Worker2 -->|Historia B en verde| Orquestador
    Verify -->|Veredicto Pirámide Determinista| Orquestador
```

1. **`research` (Rol Explorer / Investigador):**
   - Subagente nativo en sandbox de solo lectura.
   - Mapea el repositorio, busca archivos, clases o dependencias sin saturar el historial de chat del orquestador con miles de líneas de código.
2. **`self` con `Role: 'Task Worker'` (Constructor y Paralelización en Worktrees):**
   - Encargado de implementar una historia o contrato [`edd/tasks/_template.md`](../edd/tasks/_template.md) (usando `/gdd` o `/pair`).
   - **Paralelización segura (`Workspace: 'share'` o `'branch'`):** Si tienes 2 o más historias en el backlog cuyas fronteras de archivos no se solapan, el orquestador puede lanzar un `Task Worker` por historia con `Workspace: 'share'` (similar a `git worktree`). Cada subagente construye y corre sus pruebas en una copia aislada del repositorio en paralelo.
3. **`self` con `Role: 'Integrity Verifier'` (Auditor de `/code-review`):**
   - Subagente invocado con contexto limpio al ejecutar `/code-review`.
   - Corre las 4 capas de la Pirámide de Verificación Determinista de `.agent/tech-stack.md`, audita que los tests tengan dientes reales (Mutation Check / anti-tautología) e inspecciona que no se hayan violado las decisiones costosas de `AGENTS.md`.

---

## 6. Ejercicios y Dinámicas Prácticas para Clases

### 🎯 Taller 1: "De la Idea al Stack y Prototipo Interactivo en 10 Minutos" (Nivel Básico)
- **Objetivo:** Experimentar la calibración multi-stack con `/init` y el diseño colaborativo Front-First.
- **Actividad:**
  1. El estudiante ejecuta `/init` y responde una a una las preguntas del agente para elegir su stack (por ejemplo: Django, Next.js, FastAPI o Flutter) y definir las restricciones del negocio.
  2. Revisa cómo el agente generó `.agent/AGENTS.md` y `.agent/tech-stack.md`.
  3. Solicita al agente:
     > *"Quiero diseñar la pantalla de Punto de Venta (POS) para cobrar en caja. Genérame un prototipo interactivo con Tailwind que incluya buscador de productos, carrito lateral y modal de cobro, con su barra superior de playground para alternar entre estado normal, cargando y error. Guárdalo en `docs/prototypes/pos.html`."*
- **Aprendizaje:** Comprender cómo calibrar el agente para cualquier tecnología y usar la interfaz como contrato visual que elimina ambigüedades.

### 🎯 Taller 2: "El Inspector de Reglas y Gobernanza" (Nivel Intermedio)
- **Actividad:** Pide a los estudiantes que soliciten al agente crear una funcionalidad que viole una decisión costosa acordada en `/init` (ej. "soporte para múltiples monedas" cuando `AGENTS.md` define moneda única).
- **Observación esperada:** El agente debe detener la solicitud o advertir que `AGENTS.md` prohíbe el multi-moneda por ser una decisión costosa restringida para este proyecto.
- **Aprendizaje:** Entender la importancia de las reglas de gobernanza agéntica.

### 🎯 Taller 3: "Ciclo Rojo-Verde Asistido" (TDD Vertical en tu Stack - Nivel Avanzado)
- **Actividad:** Tomar una historia derivada del prototipo (ej. "Calcular el vuelto/cambio de una venta en efectivo").
- **Secuencia:**
  1. Iniciar `/pair` sobre la historia refinada con `/story`.
  2. Aprobar la lista de pruebas propuesta por el agente.
  3. Verificar que el agente escriba el primer test y falle al ejecutar el test runner de `.agent/tech-stack.md`.
  4. Pedir al agente que implemente el código mínimo hasta que pase en verde.
- **Aprendizaje:** La IA no debe programar a ciegas en ningún lenguaje; debe estar anclada a pruebas automatizadas que garanticen funcionalidad sin regresiones.

---

## 7. Buenas Prácticas y Errores Frecuentes

### ✅ Lo que DEBEN hacer:
- **Empezar siempre con `/init`:** Permite que el agente detecte o configure el stack en `.agent/tech-stack.md` antes de pedir código.
- **Estar al mando:** Tú como desarrollador eres el arquitecto (Navigator); el agente es tu ejecutor y copiloto (Driver).
- **Prototipar antes de codificar:** Validar la experiencia o contrato en `docs/prototypes/` ahorra horas de refactorización en modelos y migraciones.
- **Revisar los diffs:** Siempre revisa los cambios de archivo antes de aceptar o commitear.

### ❌ Lo que NO deben hacer:
- **"Programa todo el sistema":** Los prompts gigantescos generan alucinaciones o código difícil de mantener. Divide siempre en pasos.
- **Ignorar las fallas en pruebas:** Si una prueba falla, no le pidas al agente que "borre o cambie la prueba", sino que analice el error y corrija el código fuente.
- **Saltarse `/init`, el prototipo y el backlog:** Empezar a crear tablas de bases de datos sin haber calibrado el stack ni validado el flujo del usuario genera arquitecturas sobrecargadas.

---

> **Autor y Diseño Didáctico:** Jose Alonso Oviedo Monroy  
> **Inspiración y Arquitectura Base:** Alan Buscaglia (Gentleman Programming)  
> **Metodología y Habilidades:** Nicolás Schürmann (hola-ai / Hola Mundo)  
> **Proyecto:** `edd-template` (EDD Multi-Stack Starter Template)  
> **Entorno Agéntico:** Google Antigravity.
