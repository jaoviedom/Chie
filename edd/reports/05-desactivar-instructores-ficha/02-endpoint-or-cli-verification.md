# Verificación de Endpoints — 05-desactivar-instructores-ficha

- `PATCH /fichas/{ficha}/instructores/{instructor}/desactivar` -> `302` con `activo=0` para gerente/Admin, `404` si no vinculado, `403` para no autorizados.
