@extends('layouts.app')

@section('title', 'Escáner QR · Ficha ' . $ficha->numero_ficha . ' — Chie')
@section('header_title', 'Escáner QR · Ficha ' . $ficha->numero_ficha)

@section('content')
    <div class="max-w-lg w-full mx-auto flex flex-col gap-4">
        <section class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col gap-3">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-700">{{ $ficha->nombre }}</span>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#246b00] font-semibold border border-emerald-200">
                    Gracia: {{ $ficha->periodo_gracia_minutos }} min
                </span>
            </div>

            <div class="flex flex-col gap-2">
                <div id="qr-reader" class="w-full rounded-xl overflow-hidden bg-slate-900 min-h-[220px] hidden"></div>
                <button type="button" id="toggle-camera-btn"
                        class="w-full py-2.5 rounded-xl bg-[#00324D] hover:bg-[#002235] text-white text-xs font-semibold min-h-[44px] transition">
                    Activar Cámara QR
                </button>
            </div>

            <div id="offline-status" class="hidden rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-xs text-amber-900 flex items-center justify-between gap-2">
                <span>Pendientes por sincronizar: <strong id="offline-count">0</strong></span>
                <button type="button" id="sync-now-btn" class="px-2.5 py-1 rounded-lg bg-amber-600 text-white font-semibold hover:bg-amber-700">
                    Sincronizar
                </button>
            </div>

            <div id="scan-feedback" role="status" aria-live="polite" class="hidden rounded-xl p-3 text-xs font-medium border"></div>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900 mb-2">Registros de hoy ({{ $asistenciasHoy->count() }})</h2>
            <ul id="attendance-list" class="divide-y divide-slate-100">
                @forelse ($asistenciasHoy as $item)
                    <li class="py-2.5 text-sm flex items-center justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-800">{{ $item->aprendiz?->name }}</p>
                            @if ($item->penitencia)
                                <p class="text-[11px] text-amber-700">{{ $item->penitencia }}</p>
                            @endif
                        </div>
                        <span class="text-xs font-semibold shrink-0 {{ $item->estado === 'tarde' ? 'text-amber-700' : 'text-[#246b00]' }}">
                            {{ $item->hora_registro->format('H:i') }} · {{ $item->estado === 'tarde' ? 'Tarde' : 'A tiempo' }}
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-xs text-slate-500 text-center">Sin asistencias registradas hoy.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <dialog id="penitencia-dialog" class="rounded-2xl p-0 max-w-sm w-[92%] shadow-xl border border-slate-200 backdrop:bg-slate-900/60">
        <div class="p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Llegada Tarde</span>
                <button type="button" onclick="document.getElementById('penitencia-dialog').close()" aria-label="Cerrar" class="text-slate-400 hover:text-slate-700 p-1">✕</button>
            </div>
            <p id="penitencia-aprendiz" class="text-base font-bold text-slate-900"></p>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5">
                <p class="text-xs font-semibold text-amber-800 uppercase tracking-wide mb-1">Penitencia asignada aleatoriamente</p>
                <p id="penitencia-texto" class="text-sm font-bold text-slate-900"></p>
            </div>
            <button type="button" onclick="document.getElementById('penitencia-dialog').close()" class="w-full py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-sm font-semibold min-h-[44px]">
                Confirmar y continuar
            </button>
        </div>
    </dialog>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        let html5QrCode = null;
        let cameraActive = false;
        let lastScanned = '';
        let lastScanTime = 0;

        const OFFLINE_KEY = @json('chie_offline_ficha_' . $ficha->id);

        function getQueue() {
            try { return JSON.parse(localStorage.getItem(OFFLINE_KEY) || '[]'); } catch { return []; }
        }

        function saveQueue(queue) {
            localStorage.setItem(OFFLINE_KEY, JSON.stringify(queue));
            const box = document.getElementById('offline-status');
            const count = document.getElementById('offline-count');
            count.textContent = queue.length;
            box.classList.toggle('hidden', queue.length === 0);
        }

        async function syncOfflineQueue() {
            const queue = getQueue();
            if (queue.length === 0 || !navigator.onLine) return;
            const feedback = document.getElementById('scan-feedback');
            try {
                const res = await fetch(@json(route('fichas.asistencia.sync', $ficha)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ registros: queue }),
                });
                const data = await res.json();
                feedback.classList.remove('hidden', 'bg-amber-50', 'border-amber-200', 'text-amber-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
                if (res.ok) {
                    saveQueue([]);
                    feedback.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
                    const detail = data.error_details && data.error_details.length ? ` (${data.error_details[0]})` : '';
                    feedback.textContent = `Sincronizado — Creados: ${data.created}, Duplicados: ${data.duplicates}, Errores: ${data.errors}${detail}`;
                    setTimeout(() => feedback.classList.add('hidden'), 6000);
                } else {
                    feedback.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
                    feedback.textContent = data.message || `Error al sincronizar (${res.status}).`;
                }
            } catch {
                feedback.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
                feedback.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
                feedback.textContent = 'No se pudo conectar para sincronizar. Pulsa "Sincronizar" nuevamente.';
            }
        }

        async function registrarQr(token) {
            const feedback = document.getElementById('scan-feedback');
            if (!navigator.onLine) {
                const queue = getQueue();
                queue.push({ client_uuid: crypto.randomUUID(), qr_token: token, scanned_at: new Date().toISOString() });
                saveQueue(queue);
                feedback.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900');
                feedback.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-900');
                feedback.textContent = 'Sin conexión: lectura guardada en cola local.';
                return;
            }
            try {
                const res = await fetch(@json(route('fichas.asistencia.scan', $ficha)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ qr_token: token }),
                });
                const data = await res.json();
                feedback.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900', 'bg-amber-50', 'border-amber-200', 'text-amber-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900');
                if (res.ok) {
                    const isTarde = data.estado === 'tarde';
                    feedback.classList.add(...(isTarde ? ['bg-amber-50', 'border-amber-200', 'text-amber-900'] : ['bg-emerald-50', 'border-emerald-200', 'text-emerald-900']));
                    feedback.textContent = `${data.message} (${data.aprendiz})`;
                    if (isTarde && data.penitencia && !data.duplicate) {
                        document.getElementById('penitencia-aprendiz').textContent = data.aprendiz;
                        document.getElementById('penitencia-texto').textContent = data.penitencia;
                        document.getElementById('penitencia-dialog').showModal();
                    }
                } else {
                    feedback.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
                    feedback.textContent = data.message || 'Error al registrar asistencia.';
                }
            } catch {
                const queue = getQueue();
                queue.push({ client_uuid: crypto.randomUUID(), qr_token: token, scanned_at: new Date().toISOString() });
                saveQueue(queue);
            }
        }

        window.addEventListener('online', () => setTimeout(syncOfflineQueue, 500));
        window.addEventListener('DOMContentLoaded', () => {
            if (navigator.onLine && getQueue().length > 0) syncOfflineQueue();
        });
        document.getElementById('sync-now-btn').addEventListener('click', syncOfflineQueue);
        saveQueue(getQueue());

        async function startCamera() {
            const readerEl = document.getElementById('qr-reader');
            const btn = document.getElementById('toggle-camera-btn');

            readerEl.classList.remove('hidden');
            html5QrCode = html5QrCode || new Html5Qrcode('qr-reader');
            try {
                await html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => {
                        const now = Date.now();
                        if (decodedText === lastScanned && now - lastScanTime < 2500) return;
                        lastScanned = decodedText;
                        lastScanTime = now;
                        registrarQr(decodedText.trim());
                    }
                );
                btn.textContent = 'Detener Cámara';
                cameraActive = true;
            } catch (err) {
                readerEl.classList.add('hidden');
                const feedback = document.getElementById('scan-feedback');
                feedback.classList.remove('hidden');
                feedback.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
                feedback.textContent = 'No se pudo acceder a la cámara. Verifica los permisos del navegador.';
            }
        }

        document.getElementById('toggle-camera-btn').addEventListener('click', async () => {
            const readerEl = document.getElementById('qr-reader');
            const btn = document.getElementById('toggle-camera-btn');

            if (cameraActive && html5QrCode) {
                await html5QrCode.stop();
                readerEl.classList.add('hidden');
                btn.textContent = 'Activar Cámara QR';
                cameraActive = false;
                return;
            }

            await startCamera();
        });

        window.addEventListener('DOMContentLoaded', startCamera);
    </script>
@endsection
