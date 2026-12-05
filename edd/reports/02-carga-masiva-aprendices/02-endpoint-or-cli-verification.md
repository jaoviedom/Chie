# Verificación de Endpoints — 02-carga-masiva-aprendices

- `GET /aprendices/importar` -> `200 OK` para `Admin`, `302 /login` sin sesión, `403 Forbidden` para otros roles.
- `POST /aprendices/importar` -> `302 Redirect` con `import_summary`, `422` si falta archivo o MIME inválido, `403 Forbidden` para otros roles.
