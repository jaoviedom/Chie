@extends('layouts.app')

@section('title', 'Trimestres — Chie · SENA')
@section('header_title', 'Trimestres Académicos')

@section('content')
    <div class="max-w-2xl w-full mx-auto flex flex-col gap-5">
        <form method="POST" action="{{ route('admin.trimestres.store') }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-4">
            @csrf
            <h2 class="text-sm font-bold text-slate-900">Registrar Trimestre SENA</h2>

            <div>
                <label for="nombre" class="block text-xs font-semibold text-slate-700 mb-1">Nombre del trimestre</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" placeholder="Ej. 2026 - Trimestre 1" required maxlength="80"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('nombre')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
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

            <button type="submit" class="w-full py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Guardar Trimestre
            </button>
        </form>

        <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Trimestres registrados</h2>
            <ul class="divide-y divide-slate-100">
                @forelse ($trimestres as $trimestre)
                    <li class="py-2.5 text-sm flex items-center justify-between gap-2">
                        <div>
                            <span class="font-medium text-slate-800">{{ $trimestre->nombre }}</span>
                            <span class="block text-xs text-slate-500">{{ $trimestre->fecha_inicio->format('Y-m-d') }} al {{ $trimestre->fecha_fin->format('Y-m-d') }}</span>
                        </div>
                        <a href="{{ route('admin.trimestres.edit', $trimestre) }}" class="text-xs font-semibold text-[#00324D] hover:underline">
                            Editar
                        </a>
                    </li>
                @empty
                    <li class="py-4 text-xs text-slate-500 text-center">No hay trimestres registrados aún.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
