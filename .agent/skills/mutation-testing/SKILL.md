---
name: mutation-testing
description: Verifica la efectividad real de los tests mediante análisis de mutación (¿fallarían nuestros tests si introducimos un bug deliberado en el código?). Se usa siempre desde /adversarial-review o después de TDD Green para detectar tests débiles o tautológicos más allá de la cobertura de líneas.
author: LIDR.co (adaptado a EDD Multi-Stack)
version: 1.0.0
---

# mutation-testing Skill

Responde a la pregunta crítica: **"¿Nuestros tests detectarían un pequeño bug deliberado en este cambio?"**

La cobertura de líneas (`line coverage`) solo muestra qué código se ejecutó, no qué comportamiento se verificó. Los agentes de IA suelen escribir tests que ejecutan el código pero tienen aserciones débiles o tautológicas. El análisis de mutación verifica si la suite de pruebas **realmente mata mutantes**.

## 1. Concepto Central

1. Introduce (mentalmente o con la herramienta del stack configurada en `.agent/tech-stack.md`) un pequeño cambio deliberado (**mutante**) en el código productivo recién modificado.
2. Evalúa si los tests existentes **fallarían**.
3. Clasifica cada mutante:

| Estado | Significado | Acción |
|---|---|---|
| **Killed (Muerto)** | Al menos un test falla al introducir el mutante | Test efectivo — ninguna acción requerida |
| **Survived (Sobreviviente)** | Todos los tests siguen pasando en verde con el bug | **Brecha real:** fortalecer aserción o agregar test |
| **No coverage (Sin cobertura)** | Ningún test ejercita esa rama o ruta | Agregar test de comportamiento |
| **Equivalent (Equivalente)** | El cambio no altera el comportamiento observable | Documentar y aceptar (no inflar por puntaje) |

Un **mutante sobreviviente** es un bug que la suite de pruebas dejaría pasar a producción.

---

## 2. Proceso de Análisis por Rama / Diff

### Paso 1: Identificar archivos productivos modificados
Obtén los archivos modificados excluyendo tests, fixtures, migraciones autogeneradas y documentación:

```bash
git diff --name-only
```
*(O `git diff main...HEAD --name-only` si se trabaja en una rama/worktree).*

### Paso 2: Priorizar sujetos de alto ROI
Enfoca el análisis profundo en el **Top 5–10 de posibles sobrevivientes críticos** (triaje inteligente, no fuerza bruta sobre código trivial):
- **Prioridad Alta:** Lógica de negocio, cálculos monetarios/fechas, transiciones de estado, validadores, permisos/autorización (`AUTH`), modelos con reglas de dominio.
- **Prioridad Media:** Controladores/vistas con bifurcaciones condicionales, serializadores o formularios.
- **Prioridad Baja (Omitir):** Animaciones puramente visuales, CSS estático, textos fijos sin impacto contractual.

### Paso 3: Aplicar Operadores Universales de Mutación

Para cada método o función modificada de prioridad Alta/Media, evalúa estos 5 operadores:

#### A. Aritméticos
| Original | Mutante | Prueba débil vs. Prueba fuerte |
|---|---|---|
| `a + b` | `a - b` | Débil: probar con `b = 0`. Fuerte: operandos donde suma ≠ resta. |
| `a * b` | `a / b` | Débil: probar con `b = 1`. Fuerte: factores donde producto ≠ cociente. |

#### B. Fronteras de Comparación (`Boundaries`)
| Original | Mutante | Qué debe golpear el test |
|---|---|---|
| `a < b` | `a <= b` | El valor exacto en la frontera (`a == b`). |
| `a >= b` | `a > b` | El valor exacto en el límite (`a == b`) y 1 unidad por debajo. |

#### C. Booleanos y Lógicos
| Original | Mutante | Qué debe golpear el test |
|---|---|---|
| `a && b` (`and`) | `a \|\| b` (`or`) | Caso donde uno es `true` y el otro `false`. |
| `!a` (`not a`) | `a` | Resultado que dependa directamente de la negación. |

#### D. Retornos Tempranos (`Early Returns`) y Efectos Secundarios
| Original | Mutante | Qué debe verificar el test |
|---|---|---|
| `return x` | `return null / None / otro` | Valor de retorno exacto o estado persistido en BD. |
| Guard clause (`if (!auth) return`) | Eliminada | Que el camino prohibido siga bloqueado (`403`/`401`). |
| Línea con side-effect (guardar en BD, descontar stock, encolar job) | Eliminada | El efecto secundario observable en BD o salida. |

#### E. Literales y Colecciones
| Original | Mutante | Qué debe verificar el test |
|---|---|---|
| `"mensaje"` | `""` | Contenido específico cuando forma parte del contrato. |
| `[a, b]` | `[]` | Comportamiento con colección no vacía vs. vacía. |

---

## 3. Señales de Alerta (Red Flags de Tests Débiles)

Marca inmediatamente como **Sobreviviente** cuando veas en los tests:
- Aserciones que solo comprueban "no lanzó excepción" (`toBeDefined()`, `assert res.status_code != 500`) sin verificar el valor exacto ni el estado en base de datos.
- Tests que **copian la misma fórmula del código productivo** para calcular el `expected` (test tautológico).
- Mocks que se prueban a sí mismos (mockear el servicio que se está probando en vez de probar el comportamiento real).
- Condiciones `>=` o `<=` donde solo se probó un valor muy lejos del borde, nunca el valor límite exacto.

---

## 4. Clasificación de Severidad para `/adversarial-review`

| Categoría del Sobreviviente | Descripción | Severidad en Revisión Adversarial |
|---|---|---|
| **Survived — Lógica de negocio / Auth / Dinero / Error crítico** | Los tests no detectarían una inversión de regla de negocio o permiso | **Major** (o **Blocker** si compromete seguridad/datos) |
| **Survived — Aserción débil** | El test pasa por la línea pero la aserción es demasiado laxa | **Major** si es criterio de aceptación; si no, **Minor** |
| **No coverage** | Ruta productiva nueva sin ningún test que la ejecute | **Major** |
| **Survived — Solo logging o copy cosmético** | Mutante en mensaje de log interno | **Minor** |
| **Equivalent** | Sin diferencia observable | Documentar y aceptar |

---

## 5. Formato de Salida

Entrega una tabla lista para integrarse en `/adversarial-review` (y opcionalmente guárdala en `edd/reports/YYYY-MM-DD-mutation-<slug>.md`):

```markdown
### 🧬 Análisis de Mutación (`mutation-testing`)
- **Archivos productivos analizados:** `<lista de archivos>`
- **Herramienta / Modo:** `<Triaje IA de operadores universales | mutmut | Stryker | cargo-mutants>`

| Severidad | Área | Mutante Sobreviviente / Brecha | Evidencia (`archivo:línea`) | Corrección Sugerida en Tests |
|---|---|---|---|---|
| `Blocker / Major / Minor` | `tests/mutation` | `<Ej. Cambiar >= por > en validación de pago no rompe ningún test>` | `<views.py:42>` | `<Agregar test con monto exacto igual al total>` |

- **Mutantes equivalentes aceptados:** `<lista breve o Ninguno>`
```
