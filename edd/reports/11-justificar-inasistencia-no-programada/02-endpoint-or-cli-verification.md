# Verificación de Endpoints — 11-justificar-inasistencia-no-programada

- `POST /justificaciones/no-programada` -> `302` guardando PDF soporte en disco privado `local`, `422` si >5 días hábiles o fecha futura o != PDF, `403` para roles no Aprendiz.
