@extends('layouts.app')

@section('title', 'Mi Código QR — Chie · SENA')
@section('header_title', 'Mi Código QR')

@section('content')
    <div class="max-w-sm w-full mx-auto bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col items-center text-center gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-[#246b00] border border-emerald-200">
                Aprendiz SENA
            </span>
            <h2 class="text-lg font-bold text-slate-900 mt-2">{{ $user->name }}</h2>
            <p class="text-xs text-slate-500">Doc: {{ $user->documento ?? 'Sin documento' }}</p>
        </div>

        <div id="qr-container" aria-label="Código QR personal de {{ $user->name }}"
             class="p-4 bg-white rounded-2xl border-2 border-slate-100 shadow-inner flex items-center justify-center min-h-[200px] min-w-[200px]">
        </div>

        <p class="text-[11px] font-mono text-slate-400 break-all">{{ $user->qr_token }}</p>

        @if ($fichas->isNotEmpty())
            <div class="w-full border-t border-slate-100 pt-3 text-left">
                <p class="text-xs font-semibold text-slate-700 mb-1.5">Fichas vinculadas:</p>
                <ul class="space-y-1">
                    @foreach ($fichas as $ficha)
                        <li class="text-xs text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg">
                            <strong>{{ $ficha->numero_ficha }}</strong> · {{ $ficha->nombre }} ({{ $ficha->jornada }})
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById('qr-container'), {
            text: @json($user->qr_token),
            width: 180,
            height: 180,
            colorDark: '#00324D',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>
@endsection
