# Historia: 02 - Carga Masiva de Aprendices

## Original
Como Administrador, quiero cargar aprendices masivamente mediante un archivo plano, para registrarlos rápidamente en el sistema.

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un usuario con rol `Admin` suba un archivo plano (CSV/TXT) con el listado de aprendices para registrarlos en el sistema de forma masiva, asignándoles el rol `Aprendiz` y reportando cuántos registros fueron creados, omitidos (duplicados) o inválidos.

- [ ] **AC-01:** Dado que estoy autenticado como `Admin`, cuando subo un archivo plano válido (`.csv` o `.txt` con `nombre`, `documento`, `email`), entonces el sistema crea los usuarios con rol `Aprendiz` en la base de datos y muestra un resumen con el total de aprendices importados.
- [ ] **AC-02:** Dado que el archivo contiene filas con datos incompletos, correo inválido o `documento`/`email` ya existente en el sistema, cuando proceso la carga, entonces el sistema no falla silenciosamente ni duplica registros: reporta las filas con error u omitidas manteniendo la integridad de los registros válidos.
- [ ] **AC-03:** Dado que estoy autenticado con un rol no autorizado (`Coordinador`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`), cuando intento acceder a la vista o endpoint de carga masiva, entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `User` (tabla `users`).
- Campos a agregar en `users`:
  - `documento`: `string(30)`, `nullable` (para Admin/Instructores) / `required` y `unique` para `Aprendiz`.
- Campos existentes usados: `name`, `email` (`unique`), `password`, `role` (`Aprendiz`).

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /aprendices/importar` — Muestra el formulario mobile-first para subir el archivo plano (acceso `Admin`). Retorna `200` / `403`.
- `POST /aprendices/importar` — Recibe el archivo (`multipart/form-data`, campo `archivo`), valida formato/tamaño, procesa filas y redirige con resumen de importación (`302`), `422` si el archivo es inválido, `403` si no autorizado.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_add_documento_to_users_table.php`
- `app/Models/User.php`
- `app/Http/Requests/ImportAprendicesRequest.php`
- `app/Policies/AprendizPolicy.php` (o `UserPolicy.php`)
- `app/Http/Controllers/AprendizImportController.php`
- `routes/web.php`
- `resources/views/aprendices/import.blade.php`
- `tests/Feature/AprendizImportTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control):** Solo `Admin` puede acceder a `/aprendices/importar`.
  - **A04 (Insecure Design / File Upload):** Validar extensión y MIME (`csv`, `txt`, `text/plain`, `text/csv`) y tamaño máximo (ej. `2MB`). Procesar en memoria/stream sin ejecutar ni exponer el archivo en `public/`.
  - **A03 (Injection / CSV Injection):** Sanitizar o validar campos y usar Eloquent parametrizado.
  - **CSRF:** `@csrf` obligatorio en el formulario.
- **Rendimiento y Consistencia:** Procesar dentro de transacción o por lotes evitando N+1 queries de verificación.
- **Fuera de Alcance (`Out of scope`):** Vincular aprendices a una ficha específica (#3), generación de QR (#6).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `archivo` (MIME/Ext) | `AC-01` | `Ambas` | `.exe`/`.pdf` / `.csv`, `.txt` / > 2MB | `422` ("Formato o tamaño inválido") |
| `CON-02` | Fila (`nombre`, `documento`, `email`) | `AC-02` | `Server` | Campos vacíos / válidos / email inválido | Fila reportada como error, no insertada |
| `CON-03` | `email` / `documento` duplicado | `AC-02` | `Server` | Existente en BD o repetido en archivo | Fila omitida/reportada sin duplicar |
| `CON-04` | Rol de usuario | `AC-03` | `Server` | `Coordinador`, `Aprendiz`, `Instructor` | `403 Forbidden` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Admin sube CSV válido y se crean los aprendices con rol Aprendiz` | `AC-01` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Enviar formulario sin archivo retorna 422` | `CON-01` |
| `QA-FMT-01` | `FMT` | `P0` | `Unit/Integration` | `none (real stack)` | `Subir archivo no plano (.pdf/.jpg) retorna 422` | `CON-01` |
| `QA-BND-01` | `BND` | `P1` | `Unit/Integration` | `none (real stack)` | `Archivo vacío (0 filas de datos) es manejado sin error 500` | `CON-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Filas con email o documento duplicado se omiten y se reportan` | `AC-02` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `Filas con email mal formado se omiten y reportan en resumen` | `CON-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Usuario sin sesión (302) o rol distinto a Admin recibe 403` | `AC-03` |
| `QA-STATE-01` | `STATE` | `P1` | `E2E` | `none (real stack)` | `Resubir archivo corregido tras error 422 importa correctamente` | `AC-01` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Rutas de fichas (/fichas) siguen operando normalmente` | `REG` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Input file con label accesible y resumen de resultado con role="status"` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Agregar migración `documento` a `users` y actualizar `User::$fillable`.
2. Escribir tests en `tests/Feature/AprendizImportTest.php` (Rojo).
3. Implementar `ImportAprendicesRequest`, `AprendizImportController` y rutas (Verde).
4. Crear vista mobile-first `resources/views/aprendices/import.blade.php` con colores SENA.
5. Ejecutar Pirámide de Verificación (`pint --test`, `php artisan test`) y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna (Confirmado: columnas `nombre`, `documento`, `email`, separador `,` o `;` auto-detectado, y contraseña inicial igual al `documento`).
