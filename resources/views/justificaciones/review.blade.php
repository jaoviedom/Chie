@extends('layouts.app')

@section('title', 'Valorar Justificaciones · Ficha ' . $ficha->numero_ficha . ' — Chie')
@section('header_title', 'Justificaciones · Ficha ' . $ficha->numero_ficha)

@section('content')
    <div class="max-w-3xl w-full mx-auto flex flex-col gap-4">
        @forelse ($justificaciones as $item)
            <article class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $item->aprendiz?->name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $item->tipo === 'programada' ? 'Programada' : 'No programada' }} ·
                            {{ $item->fecha_inicio->format('Y-m-d') }} al {{ $item->fecha_fin->format('Y-m-d') }}
                        </p>
                        <p class="text-xs font-medium text-slate-700 mt-1">{{ $item->causa }}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $item->estado === 'aprobada' ? 'bg-emerald-50 text-[#246b00] border border-emerald-200' : ($item->estado === 'rechazada' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                        {{ $item->estado }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-2 text-xs">
                    <a href="{{ route('justificaciones.archivo', [$item, 'soporte']) }}" target="_blank"
                       class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-medium">
                        Ver soporte (PDF)
                    </a>
                    <a href="{{ route('justificaciones.archivo', [$item, 'soporte', 'download' => 1]) }}"
                       class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600">
                        Descargar
                    </a>
                    @if ($item->formato_permiso_path)
                        <a href="{{ route('justificaciones.archivo', [$item, 'permiso']) }}" target="_blank"
                           class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-medium">
                            Ver permiso (PDF)
                        </a>
                    @endif
                </div>

                @if ($item->estado === 'pendiente')
                    <form method="POST" action="{{ route('justificaciones.valorar', $item) }}" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-100">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="comentario_instructor" placeholder="Comentario opcional..."
                               class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-xs">
                        <div class="flex gap-2">
                            <button type="submit" name="estado" value="aprobada"
                                    class="px-3.5 py-2 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-xs font-semibold">
                                Aprobar
                            </button>
                            <button type="submit" name="estado" value="rechazada"
                                    class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                Rechazar
                            </button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-xs text-slate-500">
                No hay justificaciones radicadas en esta ficha.
            </div>
        @endforelse
    </div>
@endsection
