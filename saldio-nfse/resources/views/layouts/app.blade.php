<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Saldio NFS-e — Emissão Simplificada de NFS-e Nacional para MEIs')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <!-- Styles and Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-nevoa font-sans text-grafite flex flex-col">
    <!-- Header -->
    <header class="sticky top-0 z-20 border-b border-verde-nevoa/70 bg-nevoa/90 backdrop-blur shrink-0">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <svg viewBox="30 30 140 138" class="h-8 w-8" fill="none" stroke-linecap="round" aria-hidden="true">
                    <path d="M70 151.96 A60 60 0 1 1 130 151.96" stroke="#11241D" stroke-width="16"/>
                    <path d="M70 151.96 A60 60 0 0 1 70 48.04" stroke="#0FA06B" stroke-width="16"/>
                    <line x1="100" y1="100" x2="63.63" y2="79" stroke="#11241D" stroke-width="7"/>
                    <circle cx="100" cy="100" r="6.7" fill="#11241D" stroke="none"/>
                    <circle cx="100" cy="100" r="2.9" fill="#0FA06B" stroke="none"/>
                </svg>
                <span class="font-display text-xl font-extrabold text-grafite">
                    Saldi<span class="text-saldio-verde">o</span>
                    <span class="ml-1 rounded bg-saldio-verde/10 px-2 py-0.5 text-xs font-bold text-saldio-verde tracking-wide uppercase">NFS-e</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-grafite/80 hover:text-saldio-verde transition">Painel</a>
                <a href="{{ route('nfse.create') }}" class="text-sm font-semibold text-grafite/80 hover:text-saldio-verde transition">Emitir Nota</a>
                <a href="{{ route('nfse.index') }}" class="text-sm font-semibold text-grafite/80 hover:text-saldio-verde transition">Histórico</a>
                <a href="{{ route('mei.edit') }}" class="text-sm font-semibold text-grafite/80 hover:text-saldio-verde transition">Configurações MEI</a>
            </nav>

            <div class="flex items-center gap-4">
                <a href="{{ route('nfse.create') }}"
                   class="rounded-xl bg-saldio-verde px-4 py-2 text-sm font-display font-extrabold text-white transition hover:bg-saldio-verde/90">
                    Nova Emissão
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @if (session('success'))
            <div class="mx-auto max-w-6xl px-6 mt-6">
                <div class="flex items-start gap-2 rounded-xl border border-saldio-verde/30 bg-verde-nevoa px-4 py-3 text-grafite shadow-sm">
                    <svg class="h-5 w-5 text-saldio-verde mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-semibold text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto max-w-6xl px-6 mt-6">
                <div class="flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-sm">
                    <svg class="h-5 w-5 text-red-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-semibold text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-verde-nevoa/50 bg-white/50 py-8 mt-12 shrink-0">
        <div class="mx-auto max-w-6xl px-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <svg viewBox="30 30 140 138" class="h-6 w-6" fill="none" stroke-linecap="round" aria-hidden="true">
                    <path d="M70 151.96 A60 60 0 1 1 130 151.96" stroke="#11241D" stroke-width="16"/>
                    <path d="M70 151.96 A60 60 0 0 1 70 48.04" stroke="#0FA06B" stroke-width="16"/>
                </svg>
                <span class="font-display text-sm font-extrabold text-grafite">Saldio <span class="text-saldio-verde">NFS-e</span></span>
            </div>
            <p class="text-xs text-grafite/60">
                &copy; {{ date('Y') }} Saldio NFS-e. Projetado para monitorar e simplificar a faturamento e emissão do MEI brasileiro.
            </p>
        </div>
    </footer>
</body>
</html>
