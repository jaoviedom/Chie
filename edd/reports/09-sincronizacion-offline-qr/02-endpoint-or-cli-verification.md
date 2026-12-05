# Verificación de Endpoints — 09-sincronizacion-offline-qr

- `POST /fichas/{ficha}/asistencia/sincronizar` -> `200 OK` con `{ created, duplicates, errors }`, `422` si `registros` vacío, `403` para roles no autorizados.
