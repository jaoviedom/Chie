@extends('layouts.app')

@section('title', 'Cursos y Fichas — SENA')
@section('header_title', 'Cursos y Fichas')

@section('header_action')
    @if (auth()->user()->role === 'Admin')
        <a href="{{ route('fichas.create') }}"
            class="px-3.5 py-2 rounded-lg bg-[#39A900] hover:bg-[#2e8800] text-white text-xs font-semibold shadow-sm transition min-h-[38px] inline-flex items-center">
            + Nueva Ficha
        </a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        @forelse ($fichas as $ficha)
            <article
                class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-3">
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#246b00] border border-emerald-200">
                            Ficha {{ $ficha->numero_ficha }}
                        </span>
                        <span
                            class="text-xs font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">{{ $ficha->jornada }}</span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 leading-snug mt-1">{{ $ficha->nombre }}</h2>
                    <p class="text-xs text-slate-600">
                        Ambiente: <strong class="text-slate-800">{{ $ficha->ambiente }}</strong> · Gracia: <strong
                            class="text-slate-800">{{ $ficha->periodo_gracia_minutos }} min</strong>
                    </p>
                    <p class="text-xs text-slate-500">
                        Gerente: <span
                            class="font-medium text-slate-700">{{ $ficha->instructorGerente?->name ?? 'Sin asignar' }}</span>
                    </p>
                </div>
                <div class="flex flex-col gap-2.5 pt-2.5 border-t border-slate-100">
                    <div class="flex flex-wrap items-center justify-end gap-3">
                        @can('update', $ficha)
                            <a href="{{ route('fichas.edit', $ficha) }}"
                                class="text-xs font-semibold text-slate-600 hover:text-slate-900 hover:underline">
                                Editar
                            </a>
                        @endcan
                        @can('manageInstructores', $ficha)
                            <a href="{{ route('fichas.instructores.index', $ficha) }}"
                                class="text-xs font-semibold text-[#00324D] hover:underline">
                                Instructores
                            </a>
                        @endcan
                        @can('manageAprendices', $ficha)
                            <a href="{{ route('fichas.aprendices.index', $ficha) }}"
                                class="text-xs font-semibold text-slate-700 hover:underline">
                                Aprendices
                            </a>
                        @endcan
                        @can('takeAttendance', $ficha)
                            <a href="{{ route('fichas.justificaciones.index', $ficha) }}"
                                class="text-xs font-semibold text-amber-700 hover:underline">
                                Justificaciones
                            </a>
                            <a href="{{ route('fichas.asistencia.index', $ficha) }}"
                                class="text-xs font-semibold text-[#2e8800] hover:text-[#246b00] hover:underline">
                                Asistencia QR →
                            </a>
                        @endcan
                    </div>
                </div>
            </article>
        @empty
            <div class="sm:col-span-2 bg-white border border-slate-200 rounded-2xl p-10 text-center shadow-sm">
                <p class="text-sm font-semibold text-slate-700">No hay fichas registradas aún.</p>
                <p class="text-xs text-slate-500 mt-1">Crea la primera ficha para habilitar el control de asistencia.</p>
            </div>
        @endforelse
    </div>
@endsection