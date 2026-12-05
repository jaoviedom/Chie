<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Chie · SENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-sm bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <header class="bg-[#00324D] text-white px-5 py-4">
            <p class="text-xs font-semibold text-emerald-300 uppercase tracking-wide">Chie · SENA</p>
            <h1 class="text-lg font-bold">Iniciar Sesión</h1>
        </header>

        <form method="POST" action="/login" class="p-5 flex flex-col gap-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email', 'admin@sena.edu.co') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Contraseña</label>
                <input id="password" name="password" type="password" value="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Entrar
            </button>

            <p class="text-xs text-center text-slate-500">
                ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-[#2e8800] font-semibold hover:underline">Regístrate aquí</a>
            </p>
        </form>
    </main>
</body>
</html>
