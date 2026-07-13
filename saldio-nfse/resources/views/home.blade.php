@extends('layouts.app')

@section('title', 'Saldio NFS-e — Descubra quando seu MEI estoura o teto')

@section('content')
<section id="hero" class="px-6 py-14 md:py-20">
    <div class="mx-auto grid max-w-5xl items-center gap-12 md:grid-cols-2">
        <!-- Text Column -->
        <div class="order-2 md:order-1">
            <span class="inline-flex items-center gap-2 rounded-full border border-verde-nevoa bg-white px-3 py-1 text-xs font-semibold text-saldio-verde">
                <span class="h-2 w-2 rounded-full bg-saldio-verde"></span>
                Emissor MEI Oficial
            </span>

            <h1 class="mt-4 font-display text-4xl font-extrabold leading-tight tracking-tight text-grafite md:text-5xl">
                Descubra hoje em que mês seu MEI <span class="text-saldio-verde">estoura o teto</span>
            </h1>

            <p class="mt-4 text-lg text-grafite/75 leading-relaxed">
                E emita suas Notas Fiscais de Serviço Eletrônicas (NFS-e) no padrão nacional em segundos.
                O Saldio acompanha o limite de R$ 81 mil por você e prevê, com precisão, o mês do estouro.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex justify-center items-center rounded-xl bg-saldio-verde px-6 py-3.5 text-base font-display font-extrabold text-white transition hover:bg-saldio-verde/90 shadow-sm">
                    Acessar Meu Painel
                </a>
                <a href="{{ route('nfse.create') }}"
                   class="inline-flex justify-center items-center rounded-xl border border-verde-nevoa bg-white px-6 py-3.5 text-base font-display font-extrabold text-grafite transition hover:bg-nevoa">
                    Emitir NFS-e Simplificada
                </a>
            </div>

            <!-- MEI Stat highlight -->
            <div class="mt-10 border-t border-verde-nevoa/60 pt-6 grid grid-cols-2 gap-4">
                <div>
                    <span class="block text-2xl font-extrabold text-grafite">R$ 81.000</span>
                    <span class="text-xs text-grafite/60">Limite anual do faturamento MEI</span>
                </div>
                <div>
                    <span class="block text-2xl font-extrabold text-saldio-verde">100% Grátis</span>
                    <span class="text-xs text-grafite/60">Para microempreendedores individuais</span>
                </div>
            </div>
        </div>

        <!-- Visual / Graphic Column -->
        <div class="order-1 md:order-2 flex justify-center">
            <div class="relative w-full max-w-md rounded-2xl border border-verde-nevoa bg-white p-6 shadow-xl">
                <!-- Decorative Circle -->
                <div class="absolute -right-3 -top-3 h-12 w-12 rounded-full bg-verde-nevoa/40 -z-10"></div>

                <div class="flex items-center justify-between border-b border-verde-nevoa/40 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-saldio-verde/10 flex items-center justify-center">
                            <svg class="h-6 w-6 text-saldio-verde" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-grafite text-sm">NFS-e Nacional</h3>
                            <p class="text-xs text-grafite/50">Padrão MEI Simplificado</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-verde-nevoa px-2 py-0.5 text-xs font-bold text-saldio-verde">Ativo</span>
                </div>

                <div class="mt-6 space-y-4">
                    <!-- Progress bar simulation -->
                    <div>
                        <div class="flex justify-between text-xs font-semibold text-grafite/70 mb-1">
                            <span>Faturamento Acumulado</span>
                            <span>R$ {{ number_format($mei->faturamento_acumulado, 2, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-nevoa h-3 rounded-full overflow-hidden">
                            <div class="bg-saldio-verde h-full rounded-full transition-all duration-500" style="width: {{ min(100, max(15, ($mei->faturamento_acumulado / $mei->limite_faturamento) * 100)) }}%"></div>
                        </div>
                    </div>

                    <!-- Risk notification simulation -->
                    <div class="rounded-xl bg-nevoa p-4 border border-verde-nevoa/30">
                        <span class="text-xs font-bold text-grafite/50 uppercase tracking-wider">Estimativa de Estouro</span>
                        <div class="mt-1 flex items-center justify-between">
                            <span class="font-display font-extrabold text-base text-grafite">
                                {{ $mei->estimativa_mes_excesso }}
                            </span>
                            <span class="rounded-lg bg-saldio-verde/10 px-2.5 py-1 text-xs font-bold text-saldio-verde">
                                Monitorado
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features section -->
<section class="bg-white border-t border-b border-verde-nevoa/50 px-6 py-16">
    <div class="mx-auto max-w-5xl">
        <h2 class="font-display text-2xl font-extrabold text-grafite text-center md:text-3xl">
            Tudo o que o MEI precisa em um único lugar
        </h2>
        <p class="mt-2 text-grafite/60 text-center max-w-xl mx-auto">
            Sem burocracia, telas complexas ou termos contábeis difíceis. Praticidade absoluta no seu ritmo.
        </p>

        <div class="mt-12 grid gap-8 md:grid-cols-3">
            <!-- Feature 1 -->
            <div class="rounded-2xl border border-verde-nevoa/50 bg-nevoa/30 p-6">
                <div class="h-12 w-12 rounded-xl bg-saldio-verde/10 flex items-center justify-center text-saldio-verde mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-display font-extrabold text-lg text-grafite">Emissão Simplificada</h3>
                <p class="mt-2 text-sm text-grafite/70 leading-relaxed">
                    Emita suas notas fiscais com apenas 3 informações básicas: CNPJ/CPF do cliente, descrição rápida e valor.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="rounded-2xl border border-verde-nevoa/50 bg-nevoa/30 p-6">
                <div class="h-12 w-12 rounded-xl bg-saldio-verde/10 flex items-center justify-center text-saldio-verde mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="font-display font-extrabold text-lg text-grafite">Previsão Inteligente</h3>
                <p class="mt-2 text-sm text-grafite/70 leading-relaxed">
                    Sua média de faturamento é analisada e você descobre exatamente quando corre risco de estourar o limite anual de R$ 81 mil.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="rounded-2xl border border-verde-nevoa/50 bg-nevoa/30 p-6">
                <div class="h-12 w-12 rounded-xl bg-saldio-verde/10 flex items-center justify-center text-saldio-verde mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </div>
                <h3 class="font-display font-extrabold text-lg text-grafite">XML e JSON no Padrão</h3>
                <p class="mt-2 text-sm text-grafite/70 leading-relaxed">
                    Acesso imediato para baixar o XML assinado da DPS e a resposta autorizada oficial para enviar para sua contabilidade.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
