# Verificación de Endpoints — 16-editar-ficha

- `GET /fichas/{ficha}/edit` -> `200 OK` para `Admin`, `403 Forbidden` para otros roles.
- `PUT /fichas/{ficha}` -> `302 /fichas` con datos válidos, `422` si `numero_ficha` pertenece a otra ficha, `403 Forbidden` para otros roles.
