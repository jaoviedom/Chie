# Verificación de Endpoints — 03-vincular-aprendices-ficha

- `GET /fichas/{ficha}/aprendices` -> `200 OK` para gerente asignado o `Admin`, `302 /login` sin sesión, `403 Forbidden` para otro gerente o roles no autorizados.
- `POST /fichas/{ficha}/aprendices` -> `302 Redirect` vinculando sin duplicar, `422` si `aprendiz_id` inválido o no es `Aprendiz`, `403 Forbidden` para no autorizados.
