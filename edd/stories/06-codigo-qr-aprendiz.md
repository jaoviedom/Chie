# Historia: 06 - Código QR Personal del Aprendiz

## Original
Como Aprendiz, quiero ver mi código QR personal en el sistema, para presentarlo al momento de registrar mi asistencia. Requires: #3

---

## Enhanced

### 1. Descripción Funcional y Criterios de Aceptación (Given / When / Then)
Permitir que un usuario autenticado con rol `Aprendiz` visualice su código QR personal (junto con su nombre, documento y fichas vinculadas) en una vista mobile-first para presentarlo al instructor al momento de tomar asistencia.

- [ ] **AC-01:** Dado que estoy autenticado como `Aprendiz`, cuando accedo a `/mi-qr`, entonces el sistema muestra mi información personal (`name`, `documento`), las fichas a las que estoy vinculado y mi código QR único generado a partir de mi `qr_token` (o `documento` + token).
- [ ] **AC-02:** Dado que un `Aprendiz` aún no tiene `qr_token` generado en la base de datos, cuando accede a `/mi-qr`, entonces el sistema genera y persiste automáticamente un `qr_token` único (UUID) para ese aprendiz.
- [ ] **AC-03:** Dado que estoy autenticado con un rol distinto a `Aprendiz` (`Admin`, `Instructor`, `Coordinador`, `Pendiente`), cuando intento acceder a `/mi-qr`, entonces el sistema deniega el acceso con HTTP `403` (y usuarios sin sesión son redirigidos a `/login`).

### 2. Campos y Modelo de Datos a Actualizar
- Entidades / Tablas / Modelos afectados: `User` (tabla `users`).
- Campo a agregar en `users`:
  - `qr_token`: `string(64)`, `nullable`, `unique` (se genera automáticamente como UUID para aprendices).

### 3. Estructura de Endpoints / Rutas / Comandos
- `GET /mi-qr` — Muestra la tarjeta mobile-first con el código QR del aprendiz autenticado (solo `Aprendiz`). Retorna `200` / `403`.

### 4. Archivos y Módulos a Modificar (Frontera de la Historia)
- `database/migrations/xxxx_xx_xx_add_qr_token_to_users_table.php`
- `app/Models/User.php` (relación `fichasComoAprendiz()` y `qr_token` en `$fillable`)
- `app/Http/Controllers/AprendizQrController.php`
- `routes/web.php`
- `resources/views/aprendices/mi-qr.blade.php`
- `tests/Feature/AprendizQrTest.php`

### 5. Requisitos No Funcionales (Seguridad OWASP) y Fuera de Alcance (`Out of scope`)
- **Seguridad y Controles OWASP aplicables:**
  - **A01 (Broken Access Control / IDOR):** La ruta `/mi-qr` usa siempre `$request->user()` (no recibe ID por URL) y está restringida al rol `Aprendiz`.
  - **A02 (Cryptographic Failures):** El `qr_token` es un UUIDv4 impredecible (`Str::uuid()`), evitando que alguien falsifique un QR adivinando un ID secuencial.
- **Offline / PWA:** El QR se renderiza en cliente (JS/SVG) sin llamar a APIs externas de imágenes QR.
- **Fuera de Alcance (`Out of scope`):** Escáner QR del instructor (HU7).

### 6. Matriz de Restricciones y Catálogo de Escenarios QA / E2E

#### 6.1. Matriz de Restricciones (Constraint Matrix)
| ID Restricción | Campo / Acción | Fuente (AC / Archivo) | Capa (UI / Server / Ambas) | Valores Límite (Below / At / Above) | Señal de Error / Resultado |
|---|---|---|---|---|---|
| `CON-01` | Rol de usuario | `AC-03` | `Server` | `Aprendiz` / `Admin`, `Instructor`, `Coordinador`, `Pendiente` | `200` vs `403` |
| `CON-02` | `qr_token` | `AC-02` | `Server` | `null` (1ra visita) / existente (2da visita) | Se genera UUID y se reutiliza sin sobreescribir |

#### 6.2. Catálogo Exhaustivo de Escenarios de Prueba (10 Categorías)
| ID Escenario | Categoría | Prioridad | Test Layer | Mock Policy | Título del Escenario (Comportamiento Observable) | Trazabilidad |
|---|---|---|---|---|---|---|
| `QA-HP-01` | `HP` | `P0` | `Unit/Integration` | `none (real stack)` | `Aprendiz autenticado ve /mi-qr con su nombre, documento y qr_token` | `AC-01` |
| `QA-BR-01` | `BR` | `P0` | `Unit/Integration` | `none (real stack)` | `Si qr_token es null, se genera UUID único y se mantiene en visitas siguientes` | `AC-02` |
| `QA-AUTH-01` | `AUTH` | `P0` | `Unit/Integration` | `none (real stack)` | `Sin sesión redirige a /login; otros roles reciben 403` | `AC-03` |
| `QA-REG-01` | `REG` | `P2` | `Unit/Integration` | `none (real stack)` | `Rutas de fichas e instructores siguen funcionando` | `REG` |
| `QA-A11Y-01` | `A11Y` | `P1` | `E2E` | `none (real stack)` | `Contenedor QR con aria-label descriptivo y datos legibles` | `UI Rules` |

### 7. Plan de Implementación y Definition of Done (Máximo 5 Pasos)
1. Crear migración `qr_token` en `users` y relación `fichasComoAprendiz()` en `User`.
2. Escribir tests en `tests/Feature/AprendizQrTest.php` (Rojo).
3. Implementar `AprendizQrController`, ruta `/mi-qr` y vista `aprendices/mi-qr.blade.php` (Verde).
4. Ejecutar `pint --test`, `php artisan test` y `/adversarial-review`.

### 8. Preguntas Abiertas / Sugerencias (Tu Decisión)
- Ninguna.
