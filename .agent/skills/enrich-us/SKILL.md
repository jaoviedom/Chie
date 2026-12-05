---
name: enrich-us
description: Alias directo de /story basado en lidr-specboot. Analiza y enriquece una historia de usuario o ticket con detalle técnico completo (## Original y ## Enhanced con 8 secciones, Matriz de Restricciones y las 10 categorías de escenarios QA/E2E) y la guarda en edd/stories/<slug>.md.
disable-model-invocation: true
---

# enrich-us Skill

Esta skill ejecuta el flujo completo de enriquecimiento de historias de usuario y generación del catálogo de escenarios QA/E2E definido en [`.agent/skills/story/SKILL.md`](../story/SKILL.md).

## Instrucciones

1. Lee y sigue íntegramente las instrucciones y plantilla de [`.agent/skills/story/SKILL.md`](../story/SKILL.md).
2. Verifica primero si la historia ya fue enriquecida en `edd/stories/<slug>.md` (contiene `## Original` y `## Enhanced`). Si ya existe y el usuario no pidió re-enriquecerla (`re-enrich` / `forzar`), repórtalo y detente sin sobrescribirla.
3. Si no está enriquecida, recopila el contexto de `.agent/AGENTS.md`, `.agent/tech-stack.md`, `docs/prototypes/` y el código fuente actual, genera las secciones `## Original` y `## Enhanced` (incluyendo la Matriz de Restricciones y la tabla de las 10 categorías de escenarios `HP`, `RQ`, `FMT`, `BND`, `BR`, `API`, `AUTH`, `STATE`, `REG`, `A11Y`) y **escribe obligatoriamente el archivo en `edd/stories/<slug>.md`**.
