# Verificación de Endpoints — 13-valorar-justificaciones

- `GET /fichas/{ficha}/justificaciones` -> `200 OK` para instructor activo/gerente, `403` para otros roles.
- `PATCH /justificaciones/{justificacion}/valorar` -> `302` actualizando estado y marcando `asistencias` como `justificada` si es `aprobada`.
- `GET /justificaciones/{justificacion}/archivo/{tipo}` -> `200` (`inline` o `?download=1`) para instructor de ficha o aprendiz dueño, `403` para terceros.
