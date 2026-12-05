@extends('layouts.app')

@section('title', 'Editar Ficha — SENA')
@section('header_title', 'Editar Ficha ' . $ficha->numero_ficha)

@section('content')
    <form method="POST" action="{{ route('fichas.update', $ficha) }}" class="max-w-lg w-full mx-auto bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="block text-xs font-semibold text-slate-700 mb-1">Nombre del programa / curso</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $ficha->nombre) }}" required maxlength="150"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
            @error('nombre')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="numero_ficha" class="block text-xs font-semibold text-slate-700 mb-1">Número de ficha</label>
            <input id="numero_ficha" name="numero_ficha" type="text" value="{{ old('numero_ficha', $ficha->numero_ficha) }}" required maxlength="30"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
            @error('numero_ficha')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="jornada" class="block text-xs font-semibold text-slate-700 mb-1">Jornada</label>
                <select id="jornada" name="jornada" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                    @foreach (['Mañana', 'Tarde', 'Noche', 'Fin de semana'] as $opcion)
                        <option value="{{ $opcion }}" @selected(old('jornada', $ficha->jornada) === $opcion)>{{ $opcion }}</option>
                    @endforeach
                </select>
                @error('jornada')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="periodo_gracia_minutos" class="block text-xs font-semibold text-slate-700 mb-1">Gracia (minutos)</label>
                <input id="periodo_gracia_minutos" name="periodo_gracia_minutos" type="number" min="0" max="120" value="{{ old('periodo_gracia_minutos', $ficha->periodo_gracia_minutos) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                @error('periodo_gracia_minutos')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="ambiente" class="block text-xs font-semibold text-slate-700 mb-1">Ambiente de formación</label>
            <input id="ambiente" name="ambiente" type="text" value="{{ old('ambiente', $ficha->ambiente) }}" required maxlength="80"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
            @error('ambiente')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="instructor_gerente_id" class="block text-xs font-semibold text-slate-700 mb-1">Instructor gerente de ficha</label>
            <select id="instructor_gerente_id" name="instructor_gerente_id" required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                @foreach ($instructores as $instructor)
                    <option value="{{ $instructor->id }}" @selected((string) old('instructor_gerente_id', $ficha->instructor_gerente_id) === (string) $instructor->id)>
                        {{ $instructor->name }}
                    </option>
                @endforeach
            </select>
            @error('instructor_gerente_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold shadow-sm transition min-h-[44px]">
            Actualizar Ficha
        </button>
    </form>
@endsection
