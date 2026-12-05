@extends('layouts.app')

@section('title', 'Reportes de Asistencia — Chie · SENA')
@section('header_title', 'Reportes de Asistencia')

@section('content')
    <div class="flex flex-col gap-5">
        <form method="GET" action="{{ route('reportes.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div class="sm:col-span-2">
                <label for="ficha_id" class="block text-xs font-semibold text-slate-700 mb-1">Ficha</label>
                <select id="ficha_id" name="ficha_id" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach ($fichas as $ficha)
                        <option value="{{ $ficha->id }}" @selected($fichaSeleccionada && $fichaSeleccionada->id === $ficha->id)>
                            {{ $ficha->numero_ficha }} · {{ $ficha->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="desde" class="block text-xs font-semibold text-slate-700 mb-1">Desde</label>
                <input id="desde" name="desde" type="date" value="{{ $desde }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label for="hasta" class="block text-xs font-semibold text-slate-700 mb-1">Hasta</label>
                    <input id="hasta" name="hasta" type="date" value="{{ $hasta }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="self-end px-4 py-2 rounded-xl bg-[#00324D] hover:bg-[#002235] text-white text-xs font-semibold min-h-[38px]">
                    Filtrar
                </button>
            </div>
        </form>

        @if ($fichaSeleccionada)
            <section class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm overflow-x-auto">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Resumen por Aprendiz · Ficha {{ $fichaSeleccionada->numero_ficha }}</h2>
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200 text-slate-500 uppercase">
                        <tr>
                            <th class="py-2 pr-3">Aprendiz</th>
                            <th class="py-2 px-2 text-center">A tiempo</th>
                            <th class="py-2 px-2 text-center">Tarde</th>
                            <th class="py-2 pl-2 text-center">Justificadas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($resumen as $fila)
                            <tr>
                                <td class="py-2.5 pr-3 font-medium text-slate-800">{{ $fila['aprendiz']->name }}</td>
                                <td class="py-2.5 px-2 text-center font-semibold text-[#246b00]">{{ $fila['a_tiempo'] }}</td>
                                <td class="py-2.5 px-2 text-center font-semibold text-amber-700">{{ $fila['tarde'] }}</td>
                                <td class="py-2.5 pl-2 text-center font-semibold text-[#00324D]">{{ $fila['justificada'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-slate-500">No hay aprendices vinculados a esta ficha.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm overflow-x-auto">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Detalle de Registros ({{ $registros->count() }})</h2>
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200 text-slate-500 uppercase">
                        <tr>
                            <th class="py-2 pr-3">Fecha</th>
                            <th class="py-2 px-2">Aprendiz</th>
                            <th class="py-2 pl-2">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($registros as $reg)
                            <tr>
                                <td class="py-2 pr-3 text-slate-600">{{ $reg->fecha->format('Y-m-d') }} {{ $reg->hora_registro->format('H:i') }}</td>
                                <td class="py-2 px-2 font-medium text-slate-800">{{ $reg->aprendiz?->name }}</td>
                                <td class="py-2 pl-2 capitalize font-semibold {{ $reg->estado === 'tarde' ? 'text-amber-700' : ($reg->estado === 'justificada' ? 'text-[#00324D]' : 'text-[#246b00]') }}">
                                    {{ str_replace('_', ' ', $reg->estado) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-slate-500">Sin registros en el rango seleccionado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @else
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-xs text-slate-500">
                No tienes fichas disponibles para consultar reportes.
            </div>
        @endif
    </div>
@endsection
