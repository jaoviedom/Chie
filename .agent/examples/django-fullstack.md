# Django Fullstack - Guía Técnica para Evidence-Driven Development (EDD)

Este documento define las directrices y estándares de desarrollo para trabajar en este proyecto (**Django 5/6 + Python 3.12+ + Pytest-Django / Django Templates**), en estricta coherencia con los principios de **Evidence-Driven Development (EDD)** y el flujo de trabajo `/backlog` → `/story` → `/pair`.

---

## 1. Principios EDD Aplicados a Django

1. **No inventar requerimientos:** No crear modelos, campos, vistas, formularios ni endpoints que no estén en los criterios de aceptación acordados de la historia activa.
2. **Lo más simple que funcione (Simple Design / YAGNI):** Empezar con el mecanismo estándar más directo de Django (modelos simples, vistas estándar, Django Forms). No introducir capas adicionales (`services/`, `actions/`, middleware personalizado) "por si acaso"; sugerir refactorizaciones solo cuando una señal concreta en el código lo justifique.
3. **Corte vertical y pequeño:** Cada historia atraviesa todas las capas necesarias (modelo/migración, vista/formulario, plantilla) para entregar valor real de punta a punta.
4. **Sugerir, no decidir:** Los patrones arquitectónicos, optimizaciones prematuras o refactorizaciones complejas se sugieren al usuario; la decisión final es siempre del usuario (Navigator).
5. **Checkpoints explícitos (Paso a paso en Pair):** Un test a la vez → mostrar que falla (rojo) → código mínimo (~50 líneas o máx. 3 archivos) → mostrar que pasa (verde) → parar y pedir confirmación.

---

## 2. Convenciones de Backend (Django & Python)

### Modelos y ORM
- Definir siempre `__str__()` descriptivo.
- Establecer `on_delete` explícito en claves foráneas (`CASCADE`, `PROTECT`, `SET_NULL`, etc.).
- Definir `related_name` semántico en relaciones inversas.
- Prevenir activamente consultas N+1: usar `select_related(...)` para ForeignKey/OneToOne y `prefetch_related(...)` para ManyToMany/Reverse relations en vistas y consultas complejas.
- Mutaciones críticas que involucren múltiples modelos relacionados o consistencia financiera deben encapsularse con `@transaction.atomic`.

### Vistas y Enrutamiento
- Rutas organizadas y modularizadas por aplicación (`<app>/urls.py`) con `app_name = '<app>'` y nombres explícitos de ruta (`path('...', view, name='nombre')`).
- Mantener las vistas enfocadas en el flujo HTTP (autenticación, orquestación de formulario/datos y renderizado/redirección).
- Validación de entradas mediante formularios estándar de Django (`forms.Form` o `forms.ModelForm`).

---

## 3. Convenciones de Frontend (Django Templates + Tailwind CSS Local + Impeccable + Modern Web Guidance)

- **Uso de la Skill Impeccable y Referencia Visual (Paso 0 Mandatorio de Frontend):**
  - **Paso 0 - Inspección y Creación de `DESIGN.md`:** Antes de codificar cualquier plantilla o componente visual, el agente debe inspeccionar la estructura, tipografía y paleta de colores de [https://designeer.xyz](https://designeer.xyz) utilizando la herramienta MCP disponible (o navegador/inspección). Con base en esta referencia, el agente debe generar y mantener el archivo `DESIGN.md` en la raíz del proyecto, definiendo los tokens de color, escalas, componentes base y modo de interfaz en Tailwind CSS.
  - Todo trabajo de interfaz visual (diseño, rediseño, maquetación, paleta, tipografía, microinteracciones, estados vacíos, componentes o revisión de UX) debe apoyarse en la skill **`impeccable`** (`.agent/skills/impeccable/`) y regirse estrictamente por las definiciones de `DESIGN.md`.
  - Utilizar las directrices de `impeccable` (jerarquía, legibilidad, modo de interfaz, craft floor) y auditar la accesibilidad (WCAG 2.1 AA), responsive design y calidad visual antes de dar por buena una plantilla.

- **Uso de Modern Web Guidance (Estándares Web y Primitivas Nativas):**
  - **Consulta previa obligatoria:** Antes de escribir HTML/CSS o JavaScript en cliente para componentes interactivos (modales, diálogos, popovers, tablas de datos responsivas, validación de formularios, atajos de teclado o accesibilidad), se debe consultar **Modern Web Guidance** (`npx -y modern-web-guidance@latest search "<query>"` y `retrieve "<id>"`).
  - Priorizar siempre las primitivas nativas del navegador (ej. elemento `<dialog>` con `showModal()`, popover API, validación nativa HTML5, `tabular-nums`) en lugar de librerías pesadas o scripts ad-hoc que reinventen la rueda.

- **Uso Mandatorio de Tailwind CSS Local:**
  - Tailwind CSS **siempre debe compilarse y servirse localmente** (nunca mediante CDN en producción ni entornos finales).
  - Si no está inicializado en el proyecto, el agente debe verificar e inicializar el entorno local de Tailwind:
    1. Archivo `package.json` en la raíz con el script de build y watch (usando `@tailwindcss/cli`).
    2. Archivo de entrada CSS (ej. `static/css/input.css` con `@import "tailwindcss";` para Tailwind v4 o `@tailwind base; components; utilities;` para v3).
    3. Archivo compilado de salida generado localmente (ej. `static/css/output.css`).
    4. Comando para compilar en desarrollo: `npm run dev` (o `npx @tailwindcss/cli -i static/css/input.css -o static/css/output.css --watch`).
    5. Comando para compilar en producción: `npm run build` (o `npx @tailwindcss/cli -i static/css/input.css -o static/css/output.css --minify`).
- **Seguridad en Formularios:** Todo formulario con método POST debe incluir obligatoriamente el token `{% csrf_token %}`.
- **Herencia de Plantillas:** Reutilizar el layout base común (`base.html`), enlazando el archivo CSS local compilado (`{% static 'css/output.css' %}`).
- **Mensajería:** Asegurar que los mensajes del framework de Django (`messages.success`, `messages.error`, etc.) se muestren apropiadamente en las vistas con estilos acordes.
- **Accesibilidad básica:** Inputs asociados a `<label for="...">`, y mensajes de error visibles vinculados a los campos.
- **Tipografía tabular:** Usar clases monoespaciadas/tabulares (`font-mono tabular-nums`) para precios, totales y códigos cuando aplique.

---

## 4. Testing y Ciclo TDD (Pytest-Django / Django TestCase)

- **Ubicación:** `tests/` o `<app>/tests/`.
- **Enfoque de prueba:** Probar comportamiento observable a través de la interfaz pública (endpoints, vistas, formularios, modelos), no detalles de implementación interna.
- **Valores esperados:** El valor esperado proviene del criterio de aceptación acordado, **nunca** calculado con la misma lógica que el código productivo.
- **Inmutabilidad de pruebas acordadas:** Nunca modificar o relajar las aserciones de un test para forzar un pase verde. La solución debe corregirse en el código productivo.

---

## 5. Pirámide de Verificación Determinista (Cierre de Paso y `/code-review`)

Antes de dar un paso o historia por cerrada (en `/pair`, `/gdd` o `/code-review`), verificar en la terminal integrada:
1. **Capa 1 (Estática, Configuración y Migraciones):**
   - `python manage.py check` (sin errores de configuración de sistema).
   - `python manage.py makemigrations --check --dry-run` (sin migraciones desincronizadas).
2. **Capa 2 (Suite TDD Unitaria e Integración):**
   - `pytest` o `python manage.py test` (100% de los tests en verde).
3. **Capa 3 (Calidad de Pruebas / Mutation Check):**
   - `mutmut run --paths-to-mutate <app_o_modulo>` (si `mutmut` está instalado) o verificación semántica en `/code-review` comprobando que los tests nuevos fallan al mutar la condición de negocio y no son tautológicos.
4. **Capa 4 (E2E / UI y Accesibilidad):**
   - Verificación contra `DESIGN.md`, `impeccable` y primitivas nativas de `modern-web-guidance` (Sin consultas N+1 en vistas).

---

## 6. Prohibiciones Explícitas

1. **NO** escribir código sin antes haber aprobado el listado de tests con el usuario en `/pair` o el Contrato de Oráculo en `/gdd`.
2. **NO** crear archivos o abstracciones adicionales (ej. servicios, repositorios, factories) antes de que la solución simple lo requiera.
3. **NO** editar o relajar tests aprobados para ocultar un fallo.
4. **NO** hacer commits de git de forma autónoma.
