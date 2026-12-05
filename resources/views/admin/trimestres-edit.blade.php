@extends('layouts.app')

@section('title', 'Editar Trimestre — Chie · SENA')
@section('header_title', 'Editar Trimestre')

@section('content')
    <form method="POST" action="{{ route('admin.trimestres.update', $trimestre) }}" class="max-w-lg w-full mx-auto bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="block text-xs font-semibold text-slate-700 mb-1">Nombre del trimestre</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $trimestre->nombre) }}" required maxlength="80"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @error('nombre')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="fecha_inicio" class="block text-xs font-semibold text-slate-700 mb-1">Fecha inicio</label>
                <input id="fecha_inicio" name="fecha_inicio" type="date" value="{{ old('fecha_inicio', $trimestre->fecha_inicio->format('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('fecha_inicio')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="fecha_fin" class="block text-xs font-semibold text-slate-700 mb-1">Fecha fin</label>
                <input id="fecha_fin" name="fecha_fin" type="date" value="{{ old('fecha_fin', $trimestre->fecha_fin->format('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('fecha_fin')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.trimestres.index') }}" class="px-4 py-3 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">
                Cancelar
            </a>
            <button type="submit" class="flex-1 py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Actualizar Trimestre
            </button>
        </div>
    </form>
@endsection
