<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta Pendiente — SENA Asistencia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-sm bg-white border border-slate-200 rounded-2xl shadow-sm p-6 text-center flex flex-col gap-3">
        <h1 class="text-lg font-bold text-[#00324D]">Registro recibido</h1>
        <p class="text-sm text-slate-600">Tu cuenta está en estado <strong>Pendiente</strong>. Un Administrador debe asignarte tu rol antes de acceder al sistema.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold">
                Cerrar sesión
            </button>
        </form>
    </main>
</body>
</html>
