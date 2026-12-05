# Verificación de Endpoints — 08-llegada-tarde-penitencia

- `POST /fichas/{ficha}/asistencia/escanear` -> `201` con `estado: a_tiempo` o `estado: tarde` + `penitencia` aleatoria; `422` si `hora_inicio` tiene formato inválido.
