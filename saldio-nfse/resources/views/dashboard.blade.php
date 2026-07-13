@extends('layouts.app')

@section('title', 'Painel Saldio NFS-e — Gestão de Limite e Emissões')

@section('content')
<div class="mx-auto max-w-6xl px-6 py-10">
    <!-- Dashboard Welcome/Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-verde-nevoa/40 pb-6 mb-8">
        <div>
            <h1 class="font-display text-3xl font-extrabold text-grafite">
                Painel do MEI
            </h1>
            <p class="text-sm text-grafite/60 mt-1">
                Acompanhando faturamento de <strong>{{ $mei->razao_social }}</strong> (CNPJ: {{ $mei->cnpj }})
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('mei.edit') }}"
               class="rounded-xl border border-verde-nevoa bg-white px-4 py-2.5 text-sm font-semibold text-grafite transition hover:bg-nevoa">
                Configurar MEI
            </a>
            <a href="{{ route('nfse.create') }}"
               class="rounded-xl bg-saldio-verde px-5 py-2.5 text-sm font-display font-extrabold text-white transition hover:bg-saldio-verde/90 shadow-sm">
                Nova Emissão
            </a>
        </div>
    </div>

    <!-- Limite MEI Progress Box -->
    <div class="rounded-2xl border border-verde-nevoa bg-white p-6 md:p-8 shadow-sm mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-grafite/45">Faturamento sob o Limite Anual</h2>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-3xl font-extrabold text-grafite">R$ {{ number_format($faturamentoAcumulado, 2, ',', '.') }}</span>
                    <span class="text-sm text-grafite/50">de R$ {{ number_format($mei->limite_faturamento, 2, ',', '.') }}</span>
                </div>
            </div>
            <div class="text-left md:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-grafite/45">Espaço Utilizado</span>
                <span class="block text-2xl font-extrabold text-saldio-verde mt-1">{{ number_format($percentualUsado, 1, ',', '.') }}%</span>
            </div>
        </div>

        <div class="w-full bg-nevoa h-4 rounded-full overflow-hidden">
            <div class="bg-saldio-verde h-full rounded-full transition-all duration-500" style="width: {{ $percentualUsado }}%"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-8 pt-6 border-t border-verde-nevoa/40">
            <!-- Metric 1 -->
            <div>
                <span class="block text-xs font-bold uppercase tracking-wider text-grafite/45">Limite Restante</span>
                <span class="block text-xl font-extrabold text-grafite mt-1">R$ {{ number_format($limiteRestante, 2, ',', '.') }}</span>
            </div>
            <!-- Metric 2 -->
            <div>
                <span class="block text-xs font-bold uppercase tracking-wider text-grafite/45">Média Mensal</span>
                <span class="block text-xl font-extrabold text-grafite mt-1">R$ {{ number_format($mediaMensal, 2, ',', '.') }}</span>
            </div>
            <!-- Metric 3 -->
            <div class="col-span-2">
                <span class="block text-xs font-bold uppercase tracking-wider text-grafite/45">Mês Estimado do Estouro</span>
                @if ($faturamentoAcumulado >= $mei->limite_faturamento)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-extrabold text-red-800 mt-1.5">
                        <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                        Estourado! Regularize seu MEI
                    </span>
                @else
                    <span class="block text-xl font-extrabold text-saldio-verde mt-1">
                        {{ $estimativaEstouro }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid gap-8">
        <!-- Recent Invoices List -->
        <div class="rounded-2xl border border-verde-nevoa bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-verde-nevoa/40 pb-4 mb-6">
                <h3 class="font-display text-xl font-extrabold text-grafite">Últimas NFS-e Emitidas</h3>
                <a href="{{ route('nfse.index') }}" class="text-sm font-semibold text-saldio-verde hover:underline">Ver todas</a>
            </div>

            @if ($recentInvoices->isEmpty())
                <div class="text-center py-10">
                    <div class="h-12 w-12 rounded-xl bg-nevoa flex items-center justify-center text-grafite/40 mx-auto mb-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <p class="text-sm text-grafite/50">Nenhuma nota fiscal emitida ainda.</p>
                    <a href="{{ route('nfse.create') }}" class="inline-flex items-center gap-1 text-sm font-bold text-saldio-verde hover:underline mt-2">
                        Comece emitindo sua primeira nota fiscal &rarr;
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-verde-nevoa/30 text-xs font-bold uppercase tracking-wider text-grafite/40">
                                <th class="py-3 px-4">Número</th>
                                <th class="py-3 px-4">Tomador</th>
                                <th class="py-3 px-4">Data</th>
                                <th class="py-3 px-4">Valor</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-verde-nevoa/20 text-sm">
                            @foreach ($recentInvoices as $invoice)
                                <tr>
                                    <td class="py-3.5 px-4 font-mono font-bold text-grafite">
                                        #{{ str_pad($invoice->numero, 6, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold">
                                        {{ Str::limit($invoice->tomador_razao_social, 30) }}
                                    </td>
                                    <td class="py-3.5 px-4 text-grafite/70">
                                        {{ $invoice->data_emissao ? $invoice->data_emissao->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 font-extrabold text-grafite">
                                        R$ {{ number_format($invoice->valor_servico, 2, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if ($invoice->status === 'emitida')
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">
                                                <span class="h-1 w-1 rounded-full bg-emerald-500"></span>
                                                Emitida
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-800">
                                                <span class="h-1 w-1 rounded-full bg-red-500"></span>
                                                Cancelada
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('nfse.show', $invoice) }}"
                                               class="rounded bg-nevoa px-2 py-1 text-xs font-bold text-grafite transition hover:bg-verde-nevoa hover:text-saldio-verde"
                                               title="Visualizar">
                                                Visualizar
                                            </a>
                                            <a href="{{ route('nfse.downloadXml', $invoice) }}"
                                               class="rounded bg-saldio-verde/10 px-2 py-1 text-xs font-bold text-saldio-verde transition hover:bg-saldio-verde hover:text-white"
                                               title="XML">
                                                XML
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
