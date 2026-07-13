@extends('layouts.app')

@section('title', 'Histórico de NFS-e Emitidas — Saldio')

@section('content')
<div class="mx-auto max-w-6xl px-6 py-10">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-verde-nevoa/40 pb-5 mb-8">
        <div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-saldio-verde uppercase tracking-wider hover:underline mb-2">
                &larr; Voltar para o Painel
            </a>
            <h1 class="font-display text-3xl font-extrabold text-grafite">
                Histórico de NFS-e
            </h1>
            <p class="text-sm text-grafite/60 mt-1">
                Todas as notas fiscais emitidas por <strong>{{ $mei->razao_social }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ route('nfse.create') }}"
               class="rounded-xl bg-saldio-verde px-5 py-2.5 text-sm font-display font-extrabold text-white transition hover:bg-saldio-verde/90 shadow-sm">
                Emitir Nova NFS-e
            </a>
        </div>
    </div>

    <!-- Filter and Summary block -->
    <div class="grid gap-6 md:grid-cols-3 mb-8">
        <div class="rounded-xl border border-verde-nevoa bg-white p-5">
            <span class="block text-xs font-bold uppercase tracking-wider text-grafite/55">Total Emitido</span>
            <span class="block text-2xl font-extrabold text-grafite mt-1">R$ {{ number_format($mei->faturamento_acumulado, 2, ',', '.') }}</span>
        </div>
        <div class="rounded-xl border border-verde-nevoa bg-white p-5">
            <span class="block text-xs font-bold uppercase tracking-wider text-grafite/55">Notas Ativas</span>
            <span class="block text-2xl font-extrabold text-grafite mt-1">{{ $nfses->where('status', 'emitida')->count() }}</span>
        </div>
        <div class="rounded-xl border border-verde-nevoa bg-white p-5">
            <span class="block text-xs font-bold uppercase tracking-wider text-grafite/55">Notas Canceladas</span>
            <span class="block text-2xl font-extrabold text-red-700 mt-1">{{ $nfses->where('status', 'cancelada')->count() }}</span>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="rounded-2xl border border-verde-nevoa bg-white p-6 shadow-sm">
        @if ($nfses->isEmpty())
            <div class="text-center py-12">
                <div class="h-12 w-12 rounded-xl bg-nevoa flex items-center justify-center text-grafite/40 mx-auto mb-3">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <p class="text-sm text-grafite/50">Nenhuma nota fiscal emitida até o momento.</p>
                <a href="{{ route('nfse.create') }}" class="inline-flex items-center gap-1 text-sm font-bold text-saldio-verde hover:underline mt-2">
                    Emitir nova nota fiscal agora &rarr;
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-verde-nevoa/30 text-xs font-bold uppercase tracking-wider text-grafite/40">
                            <th class="py-3 px-4">Número</th>
                            <th class="py-3 px-4">Data Emissão</th>
                            <th class="py-3 px-4">Tomador</th>
                            <th class="py-3 px-4">Código Serviço</th>
                            <th class="py-3 px-4">Valor</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-verde-nevoa/20 text-sm">
                        @foreach ($nfses as $invoice)
                            <tr>
                                <td class="py-3.5 px-4 font-mono font-bold text-grafite">
                                    #{{ str_pad($invoice->numero, 6, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="py-3.5 px-4 text-grafite/70">
                                    {{ $invoice->data_emissao ? $invoice->data_emissao->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold">
                                    {{ $invoice->tomador_razao_social }}
                                    <div class="text-xs text-grafite/45 font-mono mt-0.5">{{ $invoice->tomador_cnpj_cpf }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs">
                                    {{ $invoice->codigo_servico }}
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
                                           class="rounded bg-nevoa px-2.5 py-1 text-xs font-bold text-grafite transition hover:bg-verde-nevoa hover:text-saldio-verde">
                                            Ver Nota
                                        </a>
                                        <a href="{{ route('nfse.downloadXml', $invoice) }}"
                                           class="rounded bg-saldio-verde/10 px-2.5 py-1 text-xs font-bold text-saldio-verde transition hover:bg-saldio-verde hover:text-white"
                                           title="XML">
                                            XML
                                        </a>
                                        <a href="{{ route('nfse.downloadJson', $invoice) }}"
                                           class="rounded bg-gray-100 px-2.5 py-1 text-xs font-bold text-gray-700 transition hover:bg-gray-200"
                                           title="JSON">
                                            JSON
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
@endsection
