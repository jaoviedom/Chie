---
name: code-review
description: Alias de /adversarial-review. Lanza un subagente independiente con contexto limpio (Adversarial Reviewer) que ejecuta la revisión Red-Team, re-ejecuta los comandos de la Pirámide Determinista y aplica mutation-testing sobre los cambios antes del commit.
disable-model-invocation: true
---

# Code Review (`/code-review` → `/adversarial-review`)

Cuando el usuario invoca `/code-review` (al finalizar `/pair` o `/factory`), ejecuta el protocolo completo de revisión adversarial en contexto limpio definido en [`.agent/skills/adversarial-review/SKILL.md`](../adversarial-review/SKILL.md):

1. **Lee y sigue [`.agent/skills/adversarial-review/SKILL.md`](../adversarial-review/SKILL.md).**
2. Como agente implementador, **nunca te revises a ti mismo**: lanza `invoke_subagent` (`TypeName: 'self'`, `Role: 'Adversarial Reviewer'`, `Workspace: 'inherit'`) indicando la historia enriquecida `edd/stories/<slug>.md` para que el subagente re-ejecute los tests/linters por su cuenta, aplique [`.agent/skills/mutation-testing/SKILL.md`](../mutation-testing/SKILL.md) y devuelva la tabla de hallazgos con el veredicto (`PASS (adversarial)`, `PASS WITH GAPS` o `FAIL`).
