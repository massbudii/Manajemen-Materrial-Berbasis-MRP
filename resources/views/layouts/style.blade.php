{{-- Kunci Light Mode --}}
<script>
    document.documentElement.classList.remove('dark');
    document.documentElement.classList.add('light');
</script>

{{-- Google Fonts (Medina Aqsa Arthatama Design System — Stitch) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

{{-- Tailwind CDN + konfigurasi token desain referensi_stich --}}
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    'royal': '#0B4DA2',
                    'maroon': '#9B1B20',
                    'royal-blue': '#0B4DA2',
                    'maroon-red': '#9B1B20',
                    'success': '#15803D',
                    'on-success': '#FFFFFF',
                    'success-container': '#DCFCE7',
                    'on-success-container': '#14532D',
                    'warning': '#B45309',
                    'on-warning': '#FFFFFF',
                    'warning-container': '#FEF3C7',
                    'on-warning-container': '#78350F',
                    'light-primary': '#0B4DA2',
                    'light-on-primary': '#FFFFFF',
                    'light-primary-container': '#D8E2FF',
                    'light-on-primary-container': '#001A41',
                    'light-secondary': '#9B1B20',
                    'light-on-secondary': '#FFFFFF',
                    'light-secondary-container': '#FFDAD7',
                    'light-on-secondary-container': '#410004',
                    'light-tertiary': '#255CB1',
                    'light-on-tertiary': '#FFFFFF',
                    'light-tertiary-container': '#EDF0FF',
                    'light-on-tertiary-container': '#002E69',
                    'light-error': '#9B1B20',
                    'light-on-error': '#FFFFFF',
                    'light-error-container': '#FFDAD7',
                    'light-on-error-container': '#410004',
                    'light-background': '#F8FAFC',
                    'light-on-background': '#0F172A',
                    'light-surface': '#F8FAFC',
                    'light-surface-dim': '#E2E8F0',
                    'light-surface-bright': '#FFFFFF',
                    'light-surface-container-lowest': '#FFFFFF',
                    'light-surface-container-low': '#F1F5F9',
                    'light-surface-container': '#E2E8F0',
                    'light-surface-container-high': '#CBD5E1',
                    'light-surface-container-highest': '#94A3B8',
                    'light-on-surface': '#0F172A',
                    'light-surface-variant': '#E2E8F0',
                    'light-on-surface-variant': '#475569',
                    'light-outline': '#64748B',
                    'light-outline-variant': '#CBD5E1',
                    'light-inverse-surface': '#1E293B',
                    'light-inverse-on-surface': '#F8FAFC',
                },
                borderRadius: {
                    'sm': '6px',
                    'DEFAULT': '8px',
                    'md': '12px',
                    'lg': '16px',
                    'xl': '20px',
                    'full': '9999px',
                },
                spacing: {
                    'gutter-xs': '4px',
                    'gutter-sm': '8px',
                    'gutter-md': '16px',
                    'gutter-lg': '24px',
                    'gutter-xl': '32px',
                    'section': '40px',
                    'page-margin': '24px',
                },
                fontFamily: {
                    'display': ['"Wix Madefor Display"', 'sans-serif'],
                    'headline': ['"Wix Madefor Display"', 'sans-serif'],
                    'title': ['"Instrument Sans"', 'sans-serif'],
                    'body': ['"Instrument Sans"', 'sans-serif'],
                    'label': ['"Instrument Sans"', 'sans-serif'],
                    'mono': ['"Red Hat Mono"', 'monospace'],
                },
                fontSize: {
                    'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
                    'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
                    'headline-md': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
                    'headline-sm': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                    'title-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                    'title-md': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
                    'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                    'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                    'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
                    'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
                    'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
                    'label-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '600' }],
                    'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
                },
                transitionDuration: {
                    'state-change': '120ms',
                    'surface-enter': '200ms',
                    'surface-exit': '150ms',
                },
                transitionTimingFunction: {
                    'state-change': 'ease-out',
                    'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                    'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                },
            },
        },
    };
</script>

<style>
    .material-symbols-outlined {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        box-sizing: content-box;
        overflow: hidden;
        white-space: nowrap;
        direction: ltr;
        vertical-align: middle;
    }

    /* Pastikan latar terang tetap terkunci */
    html.light body {
        background-color: #F8FAFC;
        color: #1E293B;
    }

    /* Animasi Toast Notifikasi Terpusat */
    @keyframes toastCheckDraw {
        0% { stroke-dasharray: 28; stroke-dashoffset: 28; }
        100% { stroke-dasharray: 28; stroke-dashoffset: 0; }
    }
    @keyframes toastBounceIn {
        0% { transform: scale(0.6); opacity: 0; }
        60% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    @keyframes toastShakeX {
        0%, 100% { transform: translateX(0); }
        20% { transform: translateX(-5px); }
        40% { transform: translateX(5px); }
        60% { transform: translateX(-4px); }
        80% { transform: translateX(4px); }
    }
    .toast-bounce-in {
        animation: toastBounceIn 360ms cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }
    .toast-check-path {
        stroke-dasharray: 28;
        stroke-dashoffset: 28;
        animation: toastCheckDraw 380ms ease-out 100ms forwards;
    }
    .toast-shake-x {
        animation: toastShakeX 420ms ease-in-out;
    }
</style>

{{-- Alpine.js untuk komponen toast & interaksi ringan --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
