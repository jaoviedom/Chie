# Guía Técnica del Stack: Laravel + MySQL + Tailwind CSS

## 1. Principios EDD (Evidence-Driven Development) Aplicados al Stack
- **YAGNI y Corte Vertical:** Implementar cada historia usando las primitivas estándar de Laravel (Eloquent, Form Requests, Policies, Controllers, Blade/Livewire o Inertia) sin introducir repositorios, DTOs ni capas de servicio prematuras.
- **Modos de Ejecución:**
  - `/pair`: Paso a paso en la primera historia (*Walking Skeleton*) o cuando haya decisiones abiertas de UX.
  - `/factory`: Ejecución autónoma en bucle sobre historias enriquecidas (`edd/stories/<slug>.md`).

## 2. Convenciones de Backend / Core / Datos
- **Estructura Laravel estándar:** `app/Models`, `app/Http/Controllers`, `app/Http/Requests`, `app/Policies`, `database/migrations`.
- **Base de datos:** MySQL 8+. Usar migraciones explícitas con claves foráneas e índices en campos de búsqueda frecuente (`numero_ficha`, `documento`, `fecha`).
- **Zona horaria y días hábiles:** Configurar `timezone => 'America/Bogota'` en `config/app.php`. El cálculo de días hábiles (plazo de 5 días hábiles para inasistencias no programadas) debe encapsularse en un helper/servicio de calendario colombiano.
- **Sincronización Offline:** Exponer endpoints idempotentes en Laravel para recibir lotes de registros QR capturados offline (usando `uuid` / `client_timestamp` generado en el cliente para evitar duplicados al sincronizar).

## 3. Convenciones de Interfaz (Web UI Responsiva / PWA)
- **Diseño y Consistencia:** Usar `impeccable` y `DESIGN.md` para mantener jerarquía visual, paleta y tipografía.
- **Estándares Web Modernos:** Consultar `modern-web-guidance` antes de construir modales (`<dialog>`), popovers, formularios accesibles o tablas responsivas.
- **Estilos:** Tailwind CSS compilado localmente con Vite.
- **Offline / QR:** Service Worker + IndexedDB en el navegador para encolar lecturas QR cuando no haya red y sincronizarlas automáticamente al recuperar conectividad.

## 4. Seguridad por Diseño (OWASP Top 10)
- **Control de Acceso (IDOR / Roles):** Usar Laravel Policies (`Gate` / `Policy`) para restringir acciones por rol (`Admin`, `Coordinador`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`).
- **Mass Assignment:** Definir siempre `$fillable` explícito en modelos Eloquent y validar entradas mediante `FormRequest` antes de persistir.
- **CSRF y XSS:** Mantener el middleware `VerifyCsrfToken` activo y escapar salidas en Blade (`{{ ... }}`).
- **Subida de Soportes:** Validar tipo MIME, tamaño máximo y almacenar los soportes de inasistencias fuera de `public/` (en disco privado `local`/`s3`) sirviéndolos solo tras verificar autorización.
- **Auditoría:** Ejecutar `composer audit` periódicamente.

## 5. Testing, Ciclo TDD y Reglas Anti-Tautología
- **Framework:** Pest / PHPUnit (`tests/Feature`, `tests/Unit`).
- **Ciclo TDD:** Escribir primero el test que falla (Rojo), implementar lo mínimo para pasarlo (Verde) y refactorizar.
- **Regla Anti-Tautología:** Probar comportamiento observable a través de peticiones HTTP (`$this->post(...)`, `$this->actingAs(...)`) y aserciones sobre base de datos (`assertDatabaseHas`). Nunca calcular valores esperados replicando la lógica productiva en el test.

## 6. Pirámide de Verificación Determinista
- **Capa 1 (Estática, Linter, Tipos y Seguridad):**
  - `./vendor/bin/pint --test` (estilo de código)
  - `./vendor/bin/phpstan analyse` (análisis estático)
  - `composer audit` (vulnerabilidades en dependencias)
- **Capa 2 (Suite TDD Unitaria e Integración):**
  - `php artisan test`
- **Capa 3 (Calidad de Pruebas / Mutation Testing):**
  - `/mutation-testing` (triaje de mutantes o `./vendor/bin/infection` sobre archivos modificados)
- **Capa 4 (E2E / Visual / Accesibilidad):**
  - Pruebas E2E con Playwright / Dusk y verificación visual contra `DESIGN.md`.

## 7. Prohibiciones Explícitas
- No escribir código productivo sin una lista de tests aprobada en `/pair` o historia enriquecida en `/factory`.
- No crear abstracciones anticipadas ni capas innecesarias.
- No relajar aserciones ni saltar tests para forzar verde.
- No realizar commits autónomos sin confirmación del usuario.
