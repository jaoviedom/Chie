# ADR 0001: Stack Base y Decisiones Arquitectónicas Iniciales

- **Fecha:** 2026-12-04
- **Estado:** Aceptado
- **Decisores:** Desarrollador (Navigator) & Antigravity (Driver)

---

## 1. Contexto

Se requiere un sistema web responsivo para el control de asistencia de aprendices del SENA mediante lectura de código QR, gestión de cursos/fichas, periodo de gracia con penitencia aleatoria por llegada tarde y gestión/justificación de inasistencias conforme al Artículo 28º, desarrollado bajo **Evidence-Driven Development (EDD)** evitando sobrediseño (YAGNI).

## 2. Decisiones Tecnológicas (Stack)

1. **Lenguaje y Framework Principal:** **PHP 8.3+ con Laravel 11+**. Se prioriza el uso de las primitivas estándar del framework (Eloquent, Form Requests, Policies, Controllers) sin capas prematuras.
2. **Tipo de Interfaz y Frontend:** **Web UI responsiva (PWA)** con **Tailwind CSS** (compilado vía Vite).
   - **Impeccable:** Regula la coherencia visual, jerarquía, paleta y tipografía (`DESIGN.md`).
   - **Modern Web Guidance:** Regula el uso de estándares web modernos y primitivas nativas (`<dialog>`, popovers, formularios accesibles, WCAG).
3. **Persistencia y Testing:** **MySQL** + **Pest / PHPUnit** (`php artisan test`) con ciclo TDD estricto (Rojo → Verde → Refactor).

## 3. Decisiones Costosas (Límites de Alcance)

- **Topología / Organización:** Un solo Centro de Formación SENA (sin arquitectura multi-centro/multi-tenant).
- **Moneda, Idioma y Localización:** Solo español, zona horaria `America/Bogota` y cálculo de días hábiles según calendario colombiano.
- **Seguridad y Roles:** `Admin`, `Coordinador`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`.
- **Operación / Integraciones:** Operación con **sincronización offline** permitida (cola local en navegador mediante Service Worker / IndexedDB para lecturas QR y envío idempotente al recuperar conexión).
