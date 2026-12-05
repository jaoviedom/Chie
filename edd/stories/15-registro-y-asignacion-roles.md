# Historia: 15 - Registro de Usuarios y Asignación de Roles

## Original
Como Usuario, quiero registrarme en el sistema para que luego el Administrador me asigne el rol correspondiente (Instructor, Instructor gerente de ficha, Coordinador o Admin), para acceder según mis funciones.

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que cualquier persona se registre con nombre, correo y contraseña quedando en estado/rol `Pendiente` (sin acceso a módulos protegidos), y que el `Admin` pueda listar usuarios y asignarles su rol oficial.

- [ ] **AC-01:** Dado que no estoy autenticado, cuando envío el formulario de registro (`POST /register`) con `name`, `email` único y `password` (>= 8 caracteres + confirmación), entonces se crea el usuario con `role = 'Pendiente'` y se inicia su sesión redirigiendo a una vista de espera.
- [ ] **AC-02:** Dado que estoy autenticado como `Admin`, cuando accedo a `/usuarios` y actualizo el rol de un usuario (`PATCH /usuarios/{user}/rol`) a uno válido (`Admin`, `Coordinador`, `Instructor`, `Instructor gerente de ficha`, `Aprendiz`), entonces el rol se actualiza en MySQL y se muestra confirmación.
- [ ] **AC-03:** Dado que estoy autenticado con un rol distinto a `Admin` (incluyendo `Pendiente`), cuando intento acceder a `/usuarios` o `PATCH /usuarios/{user}/rol`, entonces el sistema deniega el acceso con HTTP `403`.

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `User` (tabla `users`).
- Valores permitidos de `role`: `Pendiente`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`, `Coordinador`, `Admin`.

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /register` — Formulario público mobile-first de registro. Retorna `200`.
- `POST /register` — Valida y crea usuario con `role = 'Pendiente'`. Retorna `302` o `422`.
- `GET /usuarios` — Listado de usuarios y selector de rol (solo `Admin`). Retorna `200` / `403`.
- `PATCH /usuarios/{user}/rol` — Actualiza el rol del usuario (solo `Admin`). Retorna `302` / `422` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `app/Http/Controllers/Auth/RegisterController.php`
- `app/Http/Controllers/Admin/UserRoleController.php`
- `app/Http/Requests/UpdateUserRoleRequest.php`
- `routes/web.php`
- `resources/views/auth/register.blade.php`
- `resources/views/admin/users.blade.php`
- `tests/Feature/UserRegistrationAndRoleTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control / Privilege Escalation):** El registro público **nunca** acepta `role` desde el request; siempre fuerza `role = 'Pendiente'`. Solo `Admin` puede ejecutar `PATCH /usuarios/{user}/rol`.
  - **A07 (Authentication):** Contraseña mínima de 8 caracteres, confirmada y hasheada.
  - **CSRF:** `@csrf` obligatorio en todos los formularios.
- **Fuera de Alcance (`Out of scope`):** Verificación de correo por email, recuperación de contraseña.

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | `email` | `AC-01` | `Ambas` | Inválido / único / duplicado | `422` |
| `CON-02` | `password` | `AC-01` | `Ambas` | 7 chars / 8 chars / sin confirmación | `422` |
| `CON-03` | `role` en registro | `OWASP A01` | `Server` | Enviar `role=Admin` en `POST /register` | Ignorado; se guarda `Pendiente` |
| `CON-04` | `role` en actualización | `AC-02` | `Server` | Rol inválido (`SuperAdmin`) / rol válido | `422` |
| `CON-05` | Acceso `/usuarios` | `AC-03` | `Server` | `Pendiente`, `Instructor`, `Coordinador` | `403 Forbidden` |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Usuario se registra y queda con rol Pendiente` | `AC-01` |
| `QA-HP-02` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Admin asigna rol Instructor a usuario Pendiente` | `AC-02` |
| `QA-RQ-01` | `RQ` | `P0` | `Unit/Integration` | `none (real stack)` | `Registro con campos vacíos retorna 422` | `CON-01` |
| `QA-FMT-01` | `FMT` | `P1` | `Unit/Integration` | `none (real stack)` | `Email inválido en registro retorna 422` | `CON-01` |
| `QA-BND-01` | `BND` | `P0` | `Unit/Integration` | `none (real stack)` | `Password de 7 chars falla (422) y de 8 chars pasa` | `CON-02` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Enviar role=Admin en POST /register no escala privilegios (queda Pendiente)` | `CON-03` |
| `QA-API-01` | `API` | `P1` | `Unit/Integration` | `none (real stack)` | `Admin enviando rol inválido en PATCH retorna 422` | `CON-04` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Usuario no Admin intentando ver o cambiar roles recibe 403` | `AC-03` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Login existente sigue funcionando` | `REG` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Formulario de registro y tabla de roles con labels accesibles` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Escribir tests en `tests/Feature/UserRegistrationAndRoleTest.php` (Rojo).
2. Implementar `RegisterController`, `UpdateUserRoleRequest`, `UserRoleController` y rutas (Verde).
3. Crear vistas mobile-first `auth/register.blade.php` y `admin/users.blade.php` (y enlace en menú de Admin y login).
4. Ejecutar Pirámide de Verificación (`pint --test`, `php artisan test`) y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
