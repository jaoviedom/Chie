# Verificación de Endpoints — 10-justificar-inasistencia-programada

- `GET /justificaciones` -> `200 OK` para `Aprendiz`, `403` para otros roles.
- `POST /justificaciones/programada` -> `302` guardando PDFs en disco privado `local`, `422` si fecha < mañana o archivo != PDF / > 2MB, `403` para otros roles.
