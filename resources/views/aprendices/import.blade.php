@extends('layouts.app')

@section('title', 'Importar Aprendices — SENA')
@section('header_title', 'Carga Masiva de Aprendices')

@section('content')
    <div class="max-w-lg w-full mx-auto flex flex-col gap-4">
        @if (session('import_summary'))
            @php $s = session('import_summary'); @endphp
            <div role="status" data-auto-dismiss="5000"
                 class="fixed bottom-4 right-4 z-50 max-w-sm w-[calc(100%-2rem)] rounded-2xl bg-[#00324D] text-white p-4 text-sm shadow-xl ring-1 ring-white/10 flex items-start justify-between gap-3 transition-all duration-300 ease-out translate-y-4 opacity-0">
                <div>
                    <p class="font-bold text-emerald-300">Resultado de la importación</p>
                    <ul class="mt-1.5 text-xs space-y-1 text-slate-200">
                        <li>Creados: <strong class="text-white">{{ $s['created'] }}</strong></li>
                        <li>Omitidos (duplicados): <strong class="text-white">{{ $s['skipped'] }}</strong></li>
                        <li>Con errores de formato: <strong class="text-white">{{ $s['errors'] }}</strong></li>
                    </ul>
                </div>
                <button type="button" onclick="dismissAlert(this.parentElement)" aria-label="Cerrar mensaje"
                        class="text-slate-300 hover:text-white font-bold text-xs px-1.5 py-0.5 rounded-lg hover:bg-white/10">
                    ✕
                </button>
            </div>
        @endif

        <form method="POST" action="{{ route('aprendices.import.store') }}" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-4">
            @csrf
            <div>
                <label for="archivo" class="block text-xs font-semibold text-slate-700 mb-1">Archivo plano (.csv o .txt)</label>
                <p class="text-xs text-slate-500 mb-2.5">Columnas: <code class="bg-slate-100 px-1.5 py-0.5 rounded">nombre,documento,email</code> (separado por <code class="bg-slate-100 px-1 rounded">,</code> o <code class="bg-slate-100 px-1 rounded">;</code>).</p>
                <input id="archivo" name="archivo" type="file" accept=".csv,.txt" required
                       class="w-full text-sm text-slate-700 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                @error('archivo')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold shadow-sm transition min-h-[44px]">
                Importar Aprendices
            </button>
        </form>
    </div>
@endsection
