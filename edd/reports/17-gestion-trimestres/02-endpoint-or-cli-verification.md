# Verificación de Endpoints — 17-gestion-trimestres

- `GET /trimestres` -> `200 OK` para `Admin`, `403` para otros roles.
- `POST /trimestres` -> `302 /trimestres`, `422` si hay traslape o `fecha_fin <= fecha_inicio`, `403` para otros roles.
