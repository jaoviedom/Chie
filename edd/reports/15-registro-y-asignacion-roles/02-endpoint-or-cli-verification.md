# Verificación de Endpoints — 15-registro-y-asignacion-roles

- `GET /register` -> `200 OK`, `POST /register` -> `302 /pendiente` con `role=Pendiente` (anti-escalamiento).
- `GET /usuarios` -> `200 OK` para `Admin`, `403 Forbidden` para otros roles.
- `PATCH /usuarios/{user}/rol` -> `302 /usuarios` para `Admin`, `422` rol inválido, `403 Forbidden` para otros roles.
