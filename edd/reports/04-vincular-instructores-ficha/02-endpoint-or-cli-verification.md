# Verificación de Endpoints — 04-vincular-instructores-ficha

- `GET /fichas/{ficha}/instructores` -> `200 OK` para gerente asignado o `Admin`, `302 /login` sin sesión, `403 Forbidden` para otro instructor o roles no autorizados.
- `POST /fichas/{ficha}/instructores` -> `302 Redirect` vinculando con `activo=true`, `422` si `instructor_id` inválido o no es `Instructor`, `403 Forbidden` para no autorizados.
