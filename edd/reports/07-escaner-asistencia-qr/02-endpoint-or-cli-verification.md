# Verificación de Endpoints — 07-escaner-asistencia-qr

- `GET /fichas/{ficha}/asistencia` -> `200 OK` para instructor activo/gerente/Admin, `403` para instructor inactivo o no autorizado.
- `POST /fichas/{ficha}/asistencia/escanear` -> `201` (nuevo), `200` (duplicado mismo día), `422` (QR inválido/no vinculado), `403` (no autorizado).
