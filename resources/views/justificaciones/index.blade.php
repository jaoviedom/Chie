@extends('layouts.app')

@section('title', 'Mis Justificaciones — Chie · SENA')
@section('header_title', 'Justificaciones (Art. 28º)')

@section('content')
    <div class="max-w-2xl w-full mx-auto flex flex-col gap-5">
        <form method="POST" action="{{ route('justificaciones.programada.store') }}" enctype="multipart/form-data"
              class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-4">
            @csrf
            <h2 class="text-sm font-bold text-slate-900">Reportar Inasistencia Programada (mín. 1 día antes)</h2>

            <div>
                <label for="ficha_id" class="block text-xs font-semibold text-slate-700 mb-1">Ficha</label>
                <select id="ficha_id" name="ficha_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
                    @foreach ($fichas as $ficha)
                        <option value="{{ $ficha->id }}" @selected((string) old('ficha_id') === (string) $ficha->id)>
                            {{ $ficha->numero_ficha }} · {{ $ficha->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('ficha_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="causa" class="block text-xs font-semibold text-slate-700 mb-1">Causa válida (Artículo 28º)</label>
                <select id="causa" name="causa" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
                    @foreach ($causasProgramadas as $causa)
                        <option value="{{ $causa }}" @selected(old('causa') === $causa)>{{ $causa }}</option>
                    @endforeach
                </select>
                @error('causa')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="fecha_inicio" class="block text-xs font-semibold text-slate-700 mb-1">Fecha inicio</label>
                    <input id="fecha_inicio" name="fecha_inicio" type="date" value="{{ old('fecha_inicio') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('fecha_inicio')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="fecha_fin" class="block text-xs font-semibold text-slate-700 mb-1">Fecha fin</label>
                    <input id="fecha_fin" name="fecha_fin" type="date" value="{{ old('fecha_fin') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('fecha_fin')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="archivo_soporte" class="block text-xs font-semibold text-slate-700 mb-1">Soporte (PDF, máx. 2 MB)</label>
                <input id="archivo_soporte" name="archivo_soporte" type="file" accept="application/pdf,.pdf" required class="w-full text-xs text-slate-700">
                @error('archivo_soporte')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="formato_permiso" class="block text-xs font-semibold text-slate-700 mb-1">Formato de permiso firmado (PDF, máx. 2 MB)</label>
                <input id="formato_permiso" name="formato_permiso" type="file" accept="application/pdf,.pdf" required class="w-full text-xs text-slate-700">
                @error('formato_permiso')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Radicar Justificación Programada
            </button>
        </form>

        <form method="POST" action="{{ route('justificaciones.no-programada.store') }}" enctype="multipart/form-data"
              class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-4">
            @csrf
            <h2 class="text-sm font-bold text-slate-900">Reportar Inasistencia No Programada (máx. 5 días hábiles después)</h2>

            <div>
                <label for="np_ficha_id" class="block text-xs font-semibold text-slate-700 mb-1">Ficha</label>
                <select id="np_ficha_id" name="ficha_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
                    @foreach ($fichas as $ficha)
                        <option value="{{ $ficha->id }}">{{ $ficha->numero_ficha }} · {{ $ficha->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="np_causa" class="block text-xs font-semibold text-slate-700 mb-1">Causa válida (Fuerza mayor / Caso fortuito)</label>
                <select id="np_causa" name="causa" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
                    @foreach ($causasNoProgramadas as $causa)
                        <option value="{{ $causa }}">{{ $causa }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="np_fecha_inicio" class="block text-xs font-semibold text-slate-700 mb-1">Fecha ocurrencia</label>
                    <input id="np_fecha_inicio" name="fecha_inicio" type="date" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="np_fecha_fin" class="block text-xs font-semibold text-slate-700 mb-1">Fecha fin</label>
                    <input id="np_fecha_fin" name="fecha_fin" type="date" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="np_archivo_soporte" class="block text-xs font-semibold text-slate-700 mb-1">Soporte demostrativo (PDF, máx. 2 MB)</label>
                <input id="np_archivo_soporte" name="archivo_soporte" type="file" accept="application/pdf,.pdf" required class="w-full text-xs text-slate-700">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#00324D] hover:bg-[#002235] text-white text-sm font-semibold min-h-[44px]">
                Radicar No Programada
            </button>
        </form>

        <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Historial de Justificaciones</h2>
            <ul class="divide-y divide-slate-100">
                @forelse ($justificaciones as $item)
                    <li class="py-3 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $item->causa }}</p>
                            <p class="text-slate-500">Ficha {{ $item->ficha?->numero_ficha }} · {{ $item->fecha_inicio->format('Y-m-d') }} al {{ $item->fecha_fin->format('Y-m-d') }}</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full font-semibold bg-amber-50 text-amber-800 border border-amber-200 capitalize">
                            {{ $item->estado }}
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-xs text-slate-500 text-center">No has radicado justificaciones aún.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
