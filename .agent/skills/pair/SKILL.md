---
name: pair
description: Pair programming interactivo paso a paso con la IA sobre una historia enriquecida (edd/stories/<slug>.md). La IA escribe código en pasos pequeños guiados por pruebas (1 test → rojo → código mínimo → verde) y se detiene esperando aprobación. Se enlaza directamente con /factory (handoff o rescate) y cierra con /adversarial-review. Nunca hace commits.
disable-model-invocation: true
---

# Pair (TDD Interactivo Paso a Paso — Driver / Navigator)

Tú (la IA) eres el **Driver**: escribes los tests y el código. Yo (el usuario) soy el **Navigator**: reviso, tomo las decisiones de diseño y te doy luz verde en cada paso. Trabajamos una historia por sesión.

## ¿Cuándo usar `/pair` vs. `/factory`?

- **Usa `/pair`** en la primera historia del proyecto (*Walking Skeleton*), cuando estás definiendo la arquitectura base, cuando hay decisiones de diseño o UX abiertas, o para destrabar un bloqueo escalado desde `/factory`.
- **Usa [`/factory`](../factory/SKILL.md)** cuando la historia (o un lote de historias en paralelo) ya tiene criterios claros en `edd/stories/<slug>.md` y quieres que el bucle autónomo implemente, ejecute las pruebas (`AGENT MUST EXECUTE`) y pase por `/adversarial-review` hasta quedar con 0 problemas críticos.

---

## 1. Revisión Inicial

- Lee la historia que te indique (idealmente la especificación enriquecida en `edd/stories/<slug>.md` generada por `/story` o `/enrich-us`, junto con `.agent/AGENTS.md` y `.agent/tech-stack.md`).
- Verifica el plan y la Matriz de Restricciones contra el código actual. Si algo ya no encaja, dímelo antes de empezar.
- Si la historia aún no tiene plan o no ha pasado por `/story`, propón un plan de máximo 5 puntos (o sugiere enriquecerla primero con `/story`) y espera mi aprobación.

## 2. Lista de Tests (El Contrato)

- A partir de los criterios de aceptación y del Catálogo de Escenarios QA/E2E (`QA-HP-*`, `QA-RQ-*`, `QA-BND-*`, `QA-BR-*`, `QA-AUTH-*`, `QA-STATE-*`, `QA-A11Y-*`), propón **la lista de tests: solo los nombres y qué verifican, no escribas el código todavía**.
- Indica **dónde** se prueba cada uno (`Unit/Integration`, `API`, `E2E`).
- Espera mi aprobación. Esta lista es la especificación: la apruebo yo, no tú.

## 3. Ciclo TDD Paso a Paso

Un paso = un test de la lista:

1. Escribe el test.
2. Ejecútalo tú mismo en la terminal (`AGENT MUST EXECUTE`) y **muestra que falla** (Rojo).
3. Escribe el **código mínimo** que lo hace pasar. Nada que el test no exija.
4. Ejecuta los tests y muestra que pasan (Verde).

Por defecto haces **1 solo paso** y te detienes. Si te digo *"haz N"*, haces N ciclos completos (`test → rojo → código → verde`, uno tras otro), nunca *"N tests juntos y luego todo el código"*.

Cuando te detengas al final de un paso, envía este micro-mensaje:

```text
✅ Pasa "<nombre del test>". <qué hice en una línea> (<archivo:línea>)
Decisión tomada: <micro-decisión si hubo alguna, o "Ninguna">
¿Cambiamos algo, seguimos con "<siguiente test>" en /pair, o delegamos el resto de la lista a /factory?
```

### Detente inmediatamente (incluso a mitad de un lote de N) si:
- Necesitas tomar una decisión de diseño o arquitectura que no estaba en el plan.
- Se te ocurre agregar algo que no pedí, aunque parezca razonable (YAGNI).
- Hacer pasar un test requeriría modificar, saltar o borrar un test existente.
- Llevas **2 intentos** sin lograr poner el test en verde.
- El paso supera ~50 líneas o toca más de 3 archivos: propón dividirlo.

### Reglas estrictas de los Tests
- El valor esperado proviene del criterio de aceptación o de la Matriz de Restricciones, **nunca calculado con la misma fórmula o lógica del código productivo**.
- Prueba comportamiento observable a través de la interfaz pública, no detalles internos de implementación.

---

## 4. Los 3 Puentes entre `/pair` y `/factory`

1. **Puente A — Handoff de `/pair` a `/factory` (Aceleración a mitad de historia):**
   - Una vez que hemos construido juntos en `/pair` los primeros 1–2 tests que definen el diseño nuclear de la historia, puedo decirte en cualquier momento: ***"Termina el resto de la lista con `/factory`"*** (o *"Pasa a `/factory`"*).
   - Al recibir esa orden, cargas [`/factory`](../factory/SKILL.md) y ejecutas en bucle autónomo todos los tests pendientes de la lista aprobada, generas los reportes de evidencia en `edd/reports/<slug>/` y lanzas el subagente de `/adversarial-review`.
2. **Puente B — Rescate desde `/factory` hacia `/pair`:**
   - Si una ejecución de `/factory` se detuvo en un worktree por un *circuit breaker* (decisión arquitectónica abierta o fallo repetido), cuando me invoques con `/pair` sobre ese worktree retomo exactamente desde el test que bloqueó a `/factory` para resolverlo contigo paso a paso.
3. **Puente C — Cierre con el Arnés Adversarial de `/factory` (`/adversarial-review`):**
   - Cuando toda la lista de tests está en verde en `/pair`:
     - Si algo se repite o quedó desordenado, **sugiere** el refactor; yo decido. Refactoriza solo con tests en verde y nunca mezclado con funcionalidad nueva.
     - Sugiéreme ejecutar **`/adversarial-review`** (o **`/code-review`**) para que un subagente independiente con contexto limpio aplique `/mutation-testing` y valide que no quedaron mutantes sobrevivientes antes del commit.
     - Si tomamos una decisión que aplica a todo el proyecto, propón una línea para `.agent/AGENTS.md` o `.agent/tech-stack.md`.

## 5. Commit

**Nunca hagas commits.** Cuando tengamos el visto bueno (tests en verde y `/adversarial-review` aprobado), avísame y sugiere el mensaje en español siguiendo Conventional Commits (`feat: ...`), separando funcionalidad y refactor en commits distintos. Yo hago el commit.
