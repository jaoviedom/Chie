# EDD Starter Template (Multi-Stack)

Plantilla base **agnóstica de tecnología (Multi-Stack)** para proyectos de software guiados por **Evidence-Driven Development (EDD)**: desarrollo asistido por IA en pareja, en pequeños pasos verticales, con TDD estricto y sin perder el control de las decisiones arquitectónicas.

Inspirado en los principios de Extreme Programming (XP).

> 📖 **Para estudiantes y docentes:** Consulta el [Manual de Usuario y Guía Didáctica (EDD & Antigravity)](docs/MANUAL_DIDACTICO.md) con dinámicas de clase, arquitectura agéntica y ejercicios prácticos.

---

## 1. El Flujo de Trabajo EDD (Evidence-Driven Development)

```text
/init  →  Prototipo / Contrato  →  /backlog  →  /story (/enrich-us)  →  (/pair  ↔  /factory)  →  /adversarial-review
por qué      experiencia             qué         spec enriquecida          cómo construir         revisión Red-Team +
y stack                                          + matriz QA/E2E       (TDD 1 a 1 interactivo    mutation-testing en
                                                (edd/stories/*.md)     ó factoría en worktrees)   subagente limpio
```

| Habilidad / Comando | Propósito | Reglas de Oro |
|---|---|---|
| [`/init`](.agent/skills/init/SKILL.md) | **Auto-detecta el stack** del repositorio (o lo pregunta/sugiere si está vacío), calibra el contexto del negocio, roles y decisiones costosas en `AGENTS.md`, y genera `.agent/tech-stack.md` con la Pirámide de Verificación Determinista (Fase 0). | Inspecciona primero el repo, hace una sola pregunta a la vez, no inventa requerimientos y sugiere respuestas. |
| [`/backlog`](.agent/skills/backlog/SKILL.md) | Convierte una idea o funcionalidad en un backlog de historias de usuario verticales (de una línea). | No inventa requerimientos, no crea tareas técnicas ni estimaciones. |
| [`/story`](.agent/skills/story/SKILL.md) / [`/enrich-us`](.agent/skills/enrich-us/SKILL.md) | Toma **una** historia del backlog y la enriquece (`## Original` y `## Enhanced`) con las 8 secciones técnicas de `lidr-specboot`, la **Matriz de Restricciones** y las **10 categorías de escenarios QA/E2E** (`HP`, `RQ`, `FMT`, `BND`, `BR`, `API`, `AUTH`, `STATE`, `REG`, `A11Y`), guardándola en `edd/stories/<slug>.md`. | No escribe código productivo. Si faltan reglas de negocio, las anota como preguntas abiertas sin inventar. |
| [`/pair`](.agent/skills/pair/SKILL.md) | **Pair programming interactivo:** la IA conduce (driver) y tú navegas paso a paso. Un test → rojo → código mínimo (~50 líneas) → verde → esperar aprobación. Ideal para la primera historia (*Walking Skeleton*) o decisiones de diseño abiertas. Permite hacer *handoff* del resto de la lista a `/factory`. | No hace commits, no edita tests para forzar el pase, no agrega extras no solicitados. |
| [`/factory`](.agent/skills/factory/SKILL.md) | **Factoría Autónoma GDD (1 historia o N en paralelo en worktrees):** toma historias de `BACKLOG.md`, `edd/stories/<slug>.md`, `edd/tasks/parallel-tasks.md` o Jira (`jira-tasks` / `jira-bugs`), ejecuta TDD con pruebas reales (`AGENT MUST EXECUTE` + reportes en `edd/reports/<slug>/`), hace *Coordinator Handshake* con `/adversarial-review` e itera en bucle hasta `0 Blocker` y `0 Major` (salvo flag `no-loop` / `no bucle`). | Nunca delega pruebas al humano, nunca se revisa a sí mismo y nunca hace commits autónomos. |
| [`/adversarial-review`](.agent/skills/adversarial-review/SKILL.md) / [`/code-review`](.agent/skills/code-review/SKILL.md) | **Revisión Red-Team en contexto limpio:** lanza un subagente distinto (`Adversarial Reviewer`) que re-ejecuta él mismo todos los comandos de test/lint, pasa un **checklist OWASP Top 10**, corre [`/mutation-testing`](.agent/skills/mutation-testing/SKILL.md) sobre los archivos modificados y guarda el veredicto en `edd/reports/<slug>/04-adversarial-review.md`. | El agente implementador nunca se revisa a sí mismo; cualquier vulnerabilidad OWASP explotable es `Blocker`. |
| [`/mutation-testing`](.agent/skills/mutation-testing/SKILL.md) | **Efectividad real de tests:** aplica operadores universales de mutación (aritméticos, fronteras `<` vs `<=`, booleanos, eliminación de `early return` o side-effects) para detectar mutantes sobrevivientes y tests tautológicos. | Prioriza el Top 5–10 de sobrevivientes en lógica de negocio, auth, dinero y rutas de error. |
| [`/security-audit`](.agent/skills/security-audit/SKILL.md) | **Auditoría Integral OWASP Top 10 (Pre-Despliegue):** ejecuta escáneres SAST/dependencias del stack (`pip-audit`, `bandit`, `npm audit`, `check --deploy`, escaneo de secretos) y audita las 10 categorías OWASP generando `edd/reports/security-audit-YYYY-MM-DD.md`. | Bloquea el despliegue ante hallazgos `Critical` o `High`. |

### Principios Fundamentales
- **No inventar requerimientos:** Lo que falte se pregunta; nunca se asume.
- **Lo más simple que funcione (Simple Design / YAGNI):** Cero abstracciones o capas anticipadas "para el futuro".
- **Corte vertical y pasos pequeños:** Cada historia corta todas las capas necesarias; cada paso es un test y ~50 líneas.
- **Sugerir, no decidir:** Las decisiones arquitectónicas, patrones de diseño y refactorizaciones son potestad del usuario (Navigator).
- **Checkpoints explícitos:** Cada iteración termina esperando confirmación del usuario antes de avanzar.

---

## 2. Soporte Multi-Stack (Cómo se adapta a tu proyecto)

Esta plantilla sirve para **cualquier stack tecnológico** (Django, FastAPI, Next.js/React, Astro, Node/TypeScript, Flutter, Go, Rust, etc.):

1. **Detección Automática o Selección Guiada (`/init`):**
   - Si copias o inicializas esta plantilla en un proyecto existente (`package.json`, `pyproject.toml`, `manage.py`, `pubspec.yaml`, `go.mod`, `Cargo.toml`, etc.), `/init` detecta el stack automáticamente y te pide confirmarlo.
   - Si partes de un repositorio en blanco, `/init` te pregunta por el propósito de tu proyecto y te sugiere el stack más simple y adecuado (o usa el que tú elijas).
2. **Generación Dinámica de Reglas Técnicas ([`.agent/tech-stack.md`](.agent/tech-stack.md)):**
   - Durante `/init`, el agente genera o adapta `.agent/tech-stack.md` con las convenciones idiomáticas de tu framework, comandos de test runner, linter/typecheck y reglas de interfaz.
   - Incluye un ejemplo completo de referencia para Django Fullstack en [`.agent/examples/django-fullstack.md`](.agent/examples/django-fullstack.md).
3. **Interfaz y Prototipado Adaptativo:**
   - **Proyectos con Web UI:** Flujo Front-First con prototipos HTML interactivos + barra de playground en `docs/prototypes/`, apoyado en la skill **Impeccable** (`DESIGN.md`) y **Modern Web Guidance** (primitivas web nativas y accesibilidad WCAG).
   - **Proyectos Mobile / Desktop / API / CLI:** La Fase 1 se adapta al artefacto nativo del stack (previews/prototipos móviles, contratos OpenAPI/JSON o diseño de comandos/flags CLI en `docs/prototypes/`).

---

## 3. Estructura del Proyecto

```text
├── .agent/                                 # Contratos, estándares y habilidades EDD (Evidence-Driven Development)
│   ├── AGENTS.md                           # Contrato, modos (/pair y /factory) y reglas de worktrees paralelos
│   ├── tech-stack.md                       # Guía técnica y Pirámide de Verificación Determinista (generada en /init)
│   ├── examples/
│   │   └── django-fullstack.md             # Ejemplo de referencia de guía técnica (Django Fullstack)
│   └── skills/                             # Skills para desarrollo asistido y autónomo
│       ├── init/SKILL.md                   # Protocolo /init (Auto-detección de stack + Fase 0)
│       ├── backlog/SKILL.md                # Protocolo /backlog
│       ├── story/SKILL.md                  # Protocolo /story (Enriquecimiento de historia + Matriz QA/E2E)
│       ├── enrich-us/SKILL.md              # Alias /enrich-us (compatible con lidr-specboot)
│       ├── pair/SKILL.md                   # Protocolo /pair (TDD paso a paso interactivo + puentes con /factory)
│       ├── factory/SKILL.md                # Protocolo /factory (Factoría GDD autónoma y paralela en worktrees)
│       ├── adversarial-review/SKILL.md     # Protocolo /adversarial-review (Red-Team + OWASP en subagente limpio)
│       ├── mutation-testing/SKILL.md       # Protocolo /mutation-testing (Operadores universales y sobrevivientes)
│       ├── security-audit/SKILL.md         # Protocolo /security-audit (Auditoría OWASP Top 10 pre-despliegue)
│       ├── code-review/SKILL.md            # Alias /code-review → /adversarial-review
│       └── impeccable/                     # Skill de diseño y UI craft
├── docs/                                   # Documentación, decisiones y prototipos
│   ├── MANUAL_DIDACTICO.md                 # Guía didáctica y arquitectura agéntica
│   ├── decisions/                          # Registro de Decisiones de Arquitectura (ADRs)
│   └── prototypes/                         # Prototipos interactivos (con barra de playground) o contratos
├── edd/
│   ├── stories/                            # Historias enriquecidas (## Original + ## Enhanced) generadas por /story
│   ├── tasks/                              # Contratos de tareas (_template.md) y cola paralela (parallel-tasks.md)
│   └── reports/                            # Reportes de evidencia real generados por el agente (unit, curl, E2E)
└── README.md                               # Documentación del starter template
```

---

## 4. Cómo Iniciar un Nuevo Proyecto con esta Plantilla

1. **Detectar o Definir el Stack y Calibrar el Contexto (Fase 0 — `/init`):**
   - Ejecuta `/init` (o pídele al agente *"Iniciemos el proyecto con `/init`"*).
   - El agente verificará si ya hay archivos de algún lenguaje/framework en el repositorio; si no los hay, te preguntará el propósito del proyecto y el stack que deseas usar, junto con los roles y decisiones costosas (una pregunta a la vez).
   - Como resultado, dejará configurados [`.agent/AGENTS.md`](.agent/AGENTS.md), [`.agent/tech-stack.md`](.agent/tech-stack.md) y el ADR inicial en [`docs/decisions/0001-stack-base-y-decisiones-costosas.md`](docs/decisions/0001-stack-base-y-decisiones-costosas.md).
2. **Prototipar la Experiencia o Contrato Clave (Fase 1):**
   - **Si es Web UI:** Co-crea un prototipo visual interactivo con barra de playground en `docs/prototypes/<pantalla>.html` apoyado en Tailwind CSS, Modern Web Guidance e Impeccable.
   - **Si es Mobile / API / CLI:** Co-crea el prototipo de pantalla o el contrato de entrada/salida (OpenAPI, payloads JSON o especificación CLI) en `docs/prototypes/`.
3. **Definir el Sistema de Diseño (`DESIGN.md` — para proyectos con UI):**
   - Una vez validada la dirección visual (o tomando una referencia como [designeer.xyz](https://designeer.xyz)), el agente genera o consolida `DESIGN.md` en la raíz con tokens, tipografías y componentes base.
4. **Mapear el Journey y Generar Backlog (Fase 2 — `/backlog`):**
   - Con el prototipo o contrato validado, ejecuta `/backlog` para sintetizar el viaje del usuario en historias atómicas verticales y guardarlas en `BACKLOG.md`.
5. **Refinar la primera historia (Fase 3 — `/story`):**
   - Ejecuta `/story` para definir los criterios de aceptación Given/When/Then y el mini plan (≤5 pasos) de la historia prioritaria.
6. **Construir con TDD (`/pair` paso a paso ↔ `/factory` en bucle autónomo — Fase 4):**
   - **Usa `/pair`** en la primera historia (*Walking Skeleton*) o cuando quieras co-diseñar un test a la vez (test → rojo → código → verde → pausa). En cualquier momento de `/pair` puedes decir *"Termina el resto con `/factory`"*.
   - **Usa `/factory`** cuando quieras ejecutar 1 o varias historias independientes (`BACKLOG.md`, `edd/stories/<slug>.md`, `edd/tasks/parallel-tasks.md` o Jira `jira-tasks` / `jira-bugs`) en bucle autónomo con worktrees aislados (`Workspace: 'share'`), pruebas ejecutadas por el agente (`AGENT MUST EXECUTE`) y bucle automático con `/adversarial-review` hasta 0 `Blocker`/`Major`.
7. **Auditar antes del Commit (`/adversarial-review` / `/code-review` — Fase 5):**
   - Ejecutado automáticamente en el bucle de `/factory` o invocado al cerrar `/pair`: lanza un subagente `Adversarial Reviewer` con contexto limpio que re-ejecuta los comandos de la Pirámide Determinista, aplica `/mutation-testing` y te entrega el mensaje de commit en español bajo Conventional Commits.

---

## 5. Guía de Interacción y Co-Creación

### 5.1. Co-Creación de Historias de Usuario (Para no olvidar nada)

Para evitar lagunas o requerimientos olvidados antes de escribir código:

1. **Definir la Idea General y el Stack (`/init` — Paso Cero):**
   - Comparte el contexto global del negocio, el stack (o deja que `/init` te sugiera opciones), usuarios objetivos y restricciones deliberadas.
   - *Ejemplo de prompt:* `"Ejecuta /init. Quiero crear un sistema para una tienda minorista que gestionará catálogo, ventas en POS y cierre de caja."`
2. **Alineación de User Journey por Roles:**
   - Antes de generar historias sueltas, pide al agente mapear el viaje completo del usuario por rol a partir de la idea general.
   - *Ejemplo de prompt:* `"Con base en esta idea general, ayúdame a mapear paso a paso la jornada de cada rol en un día normal. Hazme preguntas si notas vacíos."`
3. **Generación con `/backlog`:**
   - Invoca `/backlog` para sintetizar el viaje en historias atómicas y verticales de una línea (`Como <rol>, quiero <acción>, para <beneficio>`).
   - **Persistencia en archivo:** Pide explícitamente al agente: `"Guarda el backlog resultante en BACKLOG.md"`.
4. **Refinamiento fino con `/story`:**
   - Toma una historia específica (`/story <historia>`) para co-crear 2–3 criterios de aceptación en formato Given/When/Then y un mini plan de máximo 5 pasos. Si la historia requiere más de 3 criterios, se divide en dos historias más pequeñas.

### 5.2. Co-Creación de la Interfaz Visual (Proyectos con UI)

No se construyen maquetas desechables ni interfaces descuidadas: el alcance funcional es incremental (rebanadas delgadas), pero la UI de esa rebanada se construye con calidad final apoyada en la skill `impeccable`, las guías de **Modern Web Guidance** (para proyectos web, usando primitivas nativas como `<dialog>`, popovers y validación accesible) y `DESIGN.md`.

Existen tres formas prácticas de co-crear la interfaz con el agente:

1. **Prototipado Interactivo con Barra de Playground (`docs/prototypes/`):**
   - Antes de tocar el código productivo, pide un prototipo rápido: `"Quiero co-crear la pantalla principal. Genera un prototipo visual interactivo con barra superior de playground (estados normal, loading, error, empty) en docs/prototypes/..."`
   - Ajusta en tiempo real (*"Mueve los totales a la derecha"*, *"Haz las tarjetas más compactas"*) hasta validar la experiencia.
2. **Taller de Diseño Guiado (`impeccable` o `/grill-me`):**
   - Solicita una sesión guiada de decisiones de diseño: `"Usa la skill impeccable para hacerme preguntas sobre la interfaz de [módulo] y decidir densidad, layout y estados vacíos."`
   - Las decisiones se plasman en `DESIGN.md`.
3. **Pair Programming Visual en Vivo (Servidor de Desarrollo + Hot-Reload):**
   - Con el servidor de desarrollo de tu stack en ejecución (`npm run dev`, `python manage.py runserver`, `flutter run`, etc.), itera directamente sobre los componentes o plantillas reales verificando contrastes, espaciados, fuentes tabulares (`tabular-nums`) y accesibilidad.

---

## Créditos y Autoría

- **Autor y Adaptación:** Jose Alonso Oviedo Monroy
- **Inspiración y Arquitectura Base:** Principalmente inspirado y basado en las ideas, arquitectura y aportes de Alan Buscaglia ([Gentleman Programming](https://www.youtube.com/@GentlemanProgramming)).
- **Ingeniería Agéntica, Enriquecimiento de Historias y Revisión Adversarial:** Basado en las prácticas de **LIDR.co** / Álvaro Moya ([`lidr-specboot`](https://github.com/LIDR-academy-temp/lidr-specboot) y *Agentic Engineer 2027*).
- **Inspiración en Desarrollo Orgánico (EDD):** Basado en la metodología y habilidades de [hola-ai](https://github.com/nschurmann/hola-ai) de Nicolás Schürmann (Hola Mundo).
