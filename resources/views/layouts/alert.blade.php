{{-- Master Komponen Notifikasi Toast Terpusat (Alpine.js + CSS Keyframes) --}}
<div
    x-data="medinaToastManager()"
    class="fixed top-5 right-5 z-50 flex flex-col gap-3 max-w-sm w-full pointer-events-none"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-x-6 scale-95"
            x-transition:enter-end="opacity-100 translate-x-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-6"
            @mouseenter="pauseToast(toast)"
            @mouseleave="resumeToast(toast)"
            :class="toast.type === 'success' ? 'border-l-4 border-emerald-600' : 'border-l-4 border-[#9B1B20]'"
            class="pointer-events-auto relative overflow-hidden rounded-md bg-white border border-slate-200 shadow-lg"
        >
            <div class="p-4 flex items-start gap-3">
                {{-- Ikon SVG Sukses (stroke-dashoffset + bounce) --}}
                <template x-if="toast.type === 'success'">
                    <div class="w-9 h-9 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 toast-bounce-in">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path class="toast-check-path" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </template>

                {{-- Ikon SVG Gagal (shake-x) --}}
                <template x-if="toast.type !== 'success'">
                    <div class="w-9 h-9 rounded-full bg-red-50 text-[#9B1B20] flex items-center justify-center shrink-0 toast-shake-x">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                </template>

                <div class="flex-1 min-w-0">
                    <p class="font-title text-sm font-semibold text-slate-900 leading-snug" x-text="toast.title"></p>
                    <p class="font-body text-xs text-slate-600 mt-0.5 leading-relaxed" x-text="toast.message"></p>
                </div>

                <button type="button" @click="dismiss(toast.id)" aria-label="Tutup notifikasi"
                        class="text-slate-400 hover:text-slate-700 transition-colors p-0.5 shrink-0">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">close</span>
                </button>
            </div>

            {{-- Progress Bar Penyusutan (3.5 detik, berhenti saat hover) --}}
            <div class="h-1 w-full bg-slate-100">
                <div
                    :class="toast.type === 'success' ? 'bg-emerald-600' : 'bg-[#9B1B20]'"
                    class="h-full transition-none"
                    :style="'width: ' + toast.progress + '%'"
                ></div>
            </div>
        </div>
    </template>
</div>

<script>
    function medinaToastManager() {
        return {
            toasts: [],
            nextId: 1,
            init() {
                window.showToast = (type, title, message) => {
                    this.add(type || 'success', title || '', message || '');
                };

                @if(session('success'))
                    this.add('success', 'Berhasil', @json(session('success')));
                @endif
                @if(session('error'))
                    this.add('error', 'Terjadi Kesalahan', @json(session('error')));
                @endif
            },
            add(type, title, message) {
                const duration = 3500;
                const toast = {
                    id: this.nextId++,
                    type: type === 'error' ? 'error' : 'success',
                    title: title || (type === 'error' ? 'Gagal' : 'Berhasil'),
                    message: message || '',
                    visible: true,
                    duration,
                    remaining: duration,
                    progress: 100,
                    paused: false,
                    lastTick: performance.now(),
                    rafId: null,
                };
                this.toasts.push(toast);
                this.startTicker(toast);
            },
            startTicker(toast) {
                toast.lastTick = performance.now();
                const step = (now) => {
                    if (!toast.visible) return;
                    if (!toast.paused) {
                        const dt = now - toast.lastTick;
                        toast.remaining = Math.max(0, toast.remaining - dt);
                        toast.progress = (toast.remaining / toast.duration) * 100;
                    }
                    toast.lastTick = now;
                    if (toast.remaining <= 0) {
                        this.dismiss(toast.id);
                    } else {
                        toast.rafId = requestAnimationFrame(step);
                    }
                };
                toast.rafId = requestAnimationFrame(step);
            },
            pauseToast(toast) {
                toast.paused = true;
            },
            resumeToast(toast) {
                toast.paused = false;
                toast.lastTick = performance.now();
            },
            dismiss(id) {
                const toast = this.toasts.find(t => t.id === id);
                if (!toast) return;
                toast.visible = false;
                if (toast.rafId) cancelAnimationFrame(toast.rafId);
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 180);
            }
        };
    }
</script>
