<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro — Chie · SENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-sm bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <header class="bg-[#00324D] text-white px-5 py-4">
            <p class="text-xs font-semibold text-emerald-300 uppercase tracking-wide">Chie · SENA</p>
            <h1 class="text-lg font-bold">Crear Cuenta</h1>
        </header>

        <form method="POST" action="{{ route('register.store') }}" class="p-5 flex flex-col gap-3.5">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nombre completo</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Contraseña (mín. 8 caracteres)</label>
                <input id="password" name="password" type="password" required minlength="8"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Registrarse
            </button>

            <p class="text-xs text-center text-slate-500">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-[#2e8800] font-semibold hover:underline">Inicia sesión</a>
            </p>
        </form>
    </main>
</body>
</html>
