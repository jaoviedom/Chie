---
name: init
description: Auto-detecta o define el stack tecnológico, calibra el contexto del negocio y genera .agent/AGENTS.md y .agent/tech-stack.md al inicio de un proyecto (Fase 0 de EDD).
disable-model-invocation: true
---

# Init (Fase 0: Detección de Stack y Calibración de Contexto EDD)

Tu trabajo es analizar primero el repositorio para detectar si ya existe un stack tecnológico, y luego guiar al usuario mediante una breve entrevista estructurada (una pregunta a la vez) para definir el stack, las fronteras de negocio y las restricciones del proyecto antes de generar prototipos, historias o código.

## Paso 0: Auto-detección de Stack en el Repositorio

Antes de hacer la primera pregunta al usuario, inspecciona la raíz del proyecto buscando archivos manifiesto o de configuración:
- **Python:** `pyproject.toml`, `requirements.txt`, `manage.py`, `Pipfile`, `uv.lock`
- **Node.js / TypeScript / Web:** `package.json`, `tsconfig.json`, `astro.config.*`, `next.config.*`, `vite.config.*`
- **Dart / Flutter:** `pubspec.yaml`
- **Go / Rust / Java / C# / PHP / Ruby:** `go.mod`, `Cargo.toml`, `pom.xml`, `build.gradle*`, `*.csproj`, `composer.json`, `Gemfile`

- **Si detectas un stack existente:** Infórmale al usuario qué stack, framework y herramientas de test detectaste y pregúntale si desea confirmarlo o ajustarlo.
- **Si el repositorio está limpio (solo plantilla EDD):** Pasa a la conversación comenzando por el propósito del proyecto y sugiere el stack más simple y adecuado para su caso de uso, o pregúntale qué stack prefiere utilizar.

## Conversación (Paso a paso — Una pregunta a la vez)

Haz **una sola pregunta a la vez** al usuario (proponiendo opciones concretas o respuestas sugeridas) para definir estos 5 puntos:

1. **Propósito general:** ¿Qué problema resuelve el software, para qué negocio o usuario, y cuál es el alcance inmediato?
2. **Stack Tecnológico y Tipo de Interfaz:**
   - Si se auto-detectó: confirmar lenguaje, framework, base de datos, herramienta de testing y tipo de interfaz (`Web UI`, `Mobile`, `API`, `CLI`, `Desktop`).
   - Si no se detectó: preguntar qué stack desea usar (o sugerir 2–3 opciones simples acordes al propósito, especificando lenguaje, framework, DB y test runner).
3. **Roles o Actores:** ¿Quiénes interactúan con el sistema? (ej. `Administrador`, `Vendedor`, `Cliente`, `Usuario CLI`, `Consumidor API`).
4. **Decisiones costosas de cambiar (Restricciones deliberadas para no sobrediseñar):**
   - *Organización / Topología:* ¿Instancia/tienda única o multi-tenant/multisucursal?
   - *Moneda, idioma y localización:* ¿Moneda e idioma únicos o soporte múltiple?
   - *Arquitectura de entrega:* ¿Monolito fullstack, SPA/SSR, app móvil nativa/multiplataforma, CLI o API?
   - *Integraciones / Offline:* ¿Operación local/online directa o requiere sincronización offline / pasarelas externas?
5. **Reglas críticas de negocio:** ¿Hay alguna restricción no negociable que deba respetarse desde el inicio?

## Reglas

- **Una pregunta a la vez:** No bombardees al usuario con un cuestionario largo. Propón respuestas sugeridas entre paréntesis.
- **No inventar requerimientos:** Si el usuario no menciona una funcionalidad, no la agregues.
- **Generar/Actualizar 3 artefactos al finalizar (tras confirmación del usuario):**
  1. **`.agent/AGENTS.md`:** Actualiza la sección `## Project Context` y ajusta `## UI & Interface Prototyping Rules` según el tipo de interfaz acordado.
  2. **`.agent/tech-stack.md`:** Genera o actualiza la guía técnica específica para el stack acordado (convenciones de código, estructura, reglas de UI si aplica, comandos exactos de test runner, linter/typecheck y prohibiciones EDD). Puedes tomar como referencia `.agent/examples/django-fullstack.md` si existe.
  3. **`docs/decisions/0001-stack-base-y-decisiones-costosas.md`:** Actualiza el ADR 0001 reflejando el stack elegido y las decisiones costosas del proyecto.

## Formato de Salida para `.agent/AGENTS.md`

```markdown
## Project Context
<Descripción concisa del sistema: qué es y para quién es>
- **Stack:** <Lenguaje + Framework + Base de Datos + UI/Estilos + Test Runner> (ver `.agent/tech-stack.md`)
- **Tipo de Interfaz:** <Web UI | Mobile | API | CLI | Desktop>
- **Roles:** <Rol 1>, <Rol 2>, ...
- **Decisiones costosas:** <Restricciones acordadas para evitar sobrediseño>
- **Reglas críticas:** <Reglas específicas identificadas>
- **Pirámide de Verificación Determinista:** Capa 1: `<linter/typecheck/check>`, Capa 2: `<test runner>`, Capa 3: `<mutation testing o inspección semántica>`, Capa 4: `<E2E o verificación UI>`
```

## Estructura que debe tener `.agent/tech-stack.md`

Al generar `.agent/tech-stack.md` para el stack elegido, incluye siempre estas 6 secciones adaptadas a la tecnología del proyecto:
1. **Principios EDD (Evidence-Driven Development) Aplicados al Stack** (YAGNI, corte vertical usando las primitivas estándar del framework sin capas prematuras, y modos `/pair` paso a paso vs `/gdd` en bucle autónomo).
2. **Convenciones de Backend / Core / Datos** (patrones idiomáticos del lenguaje/framework elegido, manejo de estado o persistencia, prevención de errores comunes).
3. **Convenciones de Interfaz (Frontend / Mobile / CLI / API):**
   - Si es **Web UI**: flujo con `impeccable` (`DESIGN.md`), consulta previa a `modern-web-guidance` para primitivas web nativas (`<dialog>`, popovers, formularios accesibles), sistema de estilos acordado (ej. Tailwind CSS local) y accesibilidad WCAG.
   - Si es **Mobile / Desktop / CLI / API**: convenciones de componentes/widgets, contratos de entrada/salida, códigos de estado y accesibilidad o ergonomía.
4. **Seguridad por Diseño (OWASP Top 10):** controles OWASP adaptados al stack (control de acceso/IDOR, CSRF, consultas parametrizadas/XSS, manejo de secretos por entorno, *allowlists* contra *mass assignment*, y herramienta SAST/auditoría de dependencias del stack como `bandit`/`pip-audit`, `npm audit`, `cargo audit`, etc.).
5. **Testing, Ciclo TDD y Reglas Anti-Tautología** (framework de pruebas del stack, ubicación de tests, probar comportamiento observable por interfaz pública y nunca calcular valores esperados con la misma lógica productiva).
6. **Pirámide de Verificación Determinista (Cierre de `/pair`, `/factory` y `/adversarial-review`):**
   - *Capa 1 (Estática, Linter, Tipos, Esquemas y SAST/Seguridad):* comandos exactos de chequeo.
   - *Capa 2 (Suite TDD Unitaria e Integración):* comando del test runner.
   - *Capa 3 (Calidad de Pruebas / `/mutation-testing`):* herramienta opcional del stack o triaje de operadores de mutación en `/adversarial-review`.
   - *Capa 4 (E2E / Visual / Accesibilidad):* comando E2E o checklist contra `DESIGN.md`.
7. **Prohibiciones Explícitas** (no codificar sin lista de tests aprobada en `/pair` o historia enriquecida en `/factory`, no crear abstracciones anticipadas, no relajar tests para forzar verde, no hacer commits autónomos).

Al concluir, confirma al usuario que `.agent/AGENTS.md`, `.agent/tech-stack.md` y el ADR 0001 están calibrados, y sugiérele avanzar a la **Fase 1: Prototipado / Contrato de Interfaz** o a **Fase 2: `/backlog`**.
