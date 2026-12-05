# Verificación de Endpoints — 01-registrar-cursos-fichas

- `GET /fichas` -> `200 OK` para `Admin`, `302 /login` sin sesión.
- `GET /fichas/create` -> `200 OK` para `Admin`, `403 Forbidden` para `Coordinador`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`.
- `POST /fichas` -> `302 Redirect` a `/fichas` con datos válidos; `422` (errores de sesión) en duplicados, límites fuera de rango (`-1`, `121`) y campos vacíos; `403 Forbidden` para roles no autorizados.
