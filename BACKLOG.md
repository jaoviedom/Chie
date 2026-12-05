# Backlog

## Context
Sistema web responsivo (PWA) para el control de asistencia de aprendices del SENA mediante lectura de código QR, gestión de cursos/fichas, periodo de gracia con penitencia aleatoria por llegada tarde y justificación de inasistencias según el Artículo 28º.
Stack: PHP 8.3+ + Laravel 11+ + MySQL + Tailwind CSS + Pest/PHPUnit.
Expensive decisions: Un solo Centro de Formación SENA; idioma español y zona horaria `America/Bogota` (días hábiles Colombia); roles (`Admin`, `Coordinador`, `Aprendiz`, `Instructor`, `Instructor gerente de ficha`); sincronización offline para captura QR.

## Backlog
1. Como Administrador, quiero registrar cursos/fichas (nombre, número de ficha, jornada, ambiente de formación, periodo de gracia e instructor gerente de ficha), para habilitar el control de asistencia.
2. Como Administrador, quiero cargar aprendices masivamente mediante un archivo plano, para registrarlos rápidamente en el sistema.
3. Como Instructor gerente de ficha, quiero agregar aprendices a un curso/ficha, para vincularlos al control de asistencia. Requires: #1, #2
4. Como Instructor gerente de ficha, quiero agregar instructores a un curso/ficha, para habilitarlos a tomar asistencia y valorar justificaciones en esa ficha. Requires: #1
5. Como Instructor gerente de ficha, quiero desactivar instructores de un curso/ficha, para revocar su acceso a la toma de asistencia en esa ficha. Requires: #4
6. Como Aprendiz, quiero ver mi código QR personal en el sistema, para presentarlo al momento de registrar mi asistencia. Requires: #3
7. Como Instructor, quiero escanear el código QR del aprendiz para registrar su asistencia a tiempo dentro del periodo de gracia, para llevar el control diario de la ficha. Requires: #3, #4, #6
8. Como Instructor, quiero que al escanear un QR pasado el periodo de gracia se marque la llegada como tarde y se asigne una penitencia aleatoria al aprendiz, para aplicar la regla de puntualidad. Requires: #7
9. Como Instructor, quiero poder escanear códigos QR sin conexión a internet y sincronizarlos automáticamente al recuperar la red, para no detener la toma de asistencia en ambientes sin cobertura. Requires: #7
10. Como Aprendiz, quiero reportar una inasistencia programada con al menos 1 día de anterioridad adjuntando el soporte y el formato de permiso firmado según las causas válidas del Artículo 28º, para justificar mi ausencia. Requires: #3
11. Como Aprendiz, quiero reportar una inasistencia no programada dentro de los 5 días hábiles siguientes adjuntando los soportes de fuerza mayor o caso fortuito, para justificar mi ausencia. Requires: #3
12. Como Sistema/Instructor, quiero validar que los requerimientos laborales excepcionales no superen 3 días en el trimestre (continuos o por intervalos), para hacer cumplir el límite del Artículo 28º. Requires: #10, #17
13. Como Instructor o Instructor gerente de ficha, quiero revisar, valorar (incluyendo casos no contemplados taxativamente con soporte) y aprobar o rechazar las justificaciones de inasistencia, para mantener el registro oficial actualizado. Requires: #10, #11
14. Como Coordinador o Instructor gerente de ficha, quiero consultar el historial y reporte de asistencias, llegadas tarde y justificaciones por ficha y aprendiz, para hacer seguimiento académico. Requires: #7, #13
15. Como Usuario, quiero registrarme en el sistema para que luego el Administrador me asigne el rol correspondiente (Instructor, Instructor gerente de ficha, Coordinador o Admin), para acceder según mis funciones.
16. Como Administrador, quiero editar los datos de una ficha (nombre, número de ficha, jornada, ambiente de formación, periodo de gracia e instructor gerente), para mantener actualizada la información del curso. Requires: #1
17. Como Administrador, quiero registrar los trimestres académicos del calendario SENA (nombre, fecha de inicio y fecha de fin), para que el sistema aplique correctamente los límites trimestrales.
