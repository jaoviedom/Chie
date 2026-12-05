<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprendices de Ficha {{ $ficha->numero_ficha }} — SENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen">
    <header class="bg-[#00324D] text-white px-4 py-3 shadow-sm">
        <div class="max-w-md mx-auto flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-300 uppercase tracking-wide">Ficha {{ $ficha->numero_ficha }}</p>
                <h1 class="text-base font-bold">{{ $ficha->nombre }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('fichas.index') }}" class="text-xs text-slate-200 hover:text-white underline">Volver</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-2.5 py-1.5 rounded-md bg-rose-600/80 hover:bg-rose-600 text-white text-xs font-semibold">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-md mx-auto p-4 flex flex-col gap-4">
        @if (session('status'))
            <div role="status" class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('fichas.aprendices.store', $ficha) }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col gap-3">
            @csrf
            <div>
                <label for="aprendiz_id" class="block text-xs font-semibold text-slate-700 mb-1">Agregar aprendiz a la ficha</label>
                <select id="aprendiz_id" name="aprendiz_id" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                    <option value="">Seleccione un aprendiz...</option>
                    @foreach ($aprendicesDisponibles as $aprendiz)
                        <option value="{{ $aprendiz->id }}">{{ $aprendiz->name }} ({{ $aprendiz->documento }})</option>
                    @endforeach
                </select>
                @error('aprendiz_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Vincular Aprendiz
            </button>
        </form>

        <section class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900 mb-2">Aprendices vinculados ({{ $aprendicesVinculados->count() }})</h2>
            <ul class="divide-y divide-slate-100">
                @forelse ($aprendicesVinculados as $aprendiz)
                    <li class="py-2.5 text-sm flex items-center justify-between">
                        <span class="font-medium text-slate-800">{{ $aprendiz->name }}</span>
                        <span class="text-xs text-slate-500">{{ $aprendiz->documento }}</span>
                    </li>
                @empty
                    <li class="py-4 text-xs text-slate-500 text-center">No hay aprendices vinculados todavía.</li>
                @endforelse
            </ul>
        </section>
    </main>
</body>
</html>
