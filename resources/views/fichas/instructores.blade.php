@extends('layouts.app')

@section('title', 'Instructores de Ficha ' . $ficha->numero_ficha . ' — SENA')
@section('header_title', 'Instructores · Ficha ' . $ficha->numero_ficha)

@section('content')
    <div class="max-w-lg w-full mx-auto flex flex-col gap-4">
        <form method="POST" action="{{ route('fichas.instructores.store', $ficha) }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col gap-3">
            @csrf
            <div>
                <label for="instructor_id" class="block text-xs font-semibold text-slate-700 mb-1">Agregar instructor a la ficha</label>
                <select id="instructor_id" name="instructor_id" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                    <option value="">Seleccione un instructor...</option>
                    @foreach ($instructoresDisponibles as $instructor)
                        <option value="{{ $instructor->id }}">{{ $instructor->name }} ({{ $instructor->email }})</option>
                    @endforeach
                </select>
                @error('instructor_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold shadow-sm transition min-h-[44px]">
                Vincular Instructor
            </button>
        </form>

        <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900 mb-2">Instructores vinculados ({{ $instructoresVinculados->count() }})</h2>
            <ul class="divide-y divide-slate-100">
                @forelse ($instructoresVinculados as $instructor)
                    <li class="py-2.5 text-sm flex items-center justify-between">
                        <div>
                            <p class="font-medium text-slate-800">{{ $instructor->name }}</p>
                            <p class="text-xs text-slate-500">{{ $instructor->email }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-medium {{ $instructor->pivot->activo ? 'text-[#246b00]' : 'text-slate-400' }}">
                                {{ $instructor->pivot->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                            <form method="POST" action="{{ route('fichas.instructores.toggle', [$ficha, $instructor]) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" role="switch" aria-checked="{{ $instructor->pivot->activo ? 'true' : 'false' }}"
                                        aria-label="{{ $instructor->pivot->activo ? 'Desactivar' : 'Activar' }} a {{ $instructor->name }}"
                                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-[#39A900] focus:ring-offset-2 {{ $instructor->pivot->activo ? 'bg-[#39A900]' : 'bg-slate-200' }}">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $instructor->pivot->activo ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="py-4 text-xs text-slate-500 text-center">No hay instructores vinculados todavía.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
