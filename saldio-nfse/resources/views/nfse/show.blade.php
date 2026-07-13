@extends('layouts.app')

@section('title', 'NFS-e #' . str_pad($nfse->numero, 6, '0', STR_PAD_LEFT) . ' — Saldio')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-10">
    <!-- Top Action Bar (Don't Print) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-verde-nevoa/40 pb-5 mb-8 no-print">
        <div>
            <a href="{{ route('nfse.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-saldio-verde uppercase tracking-wider hover:underline mb-1">
                &larr; Voltar para a lista
            </a>
            <h1 class="font-display text-2xl font-extrabold text-grafite">
                NFS-e Número #{{ str_pad($nfse->numero, 6, '0', STR_PAD_LEFT) }}
            </h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <button onclick="window.print()"
                    class="rounded-xl border border-verde-nevoa bg-white px-4 py-2 text-sm font-semibold text-grafite transition hover:bg-nevoa flex items-center gap-1">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Imprimir
            </button>
            <a href="{{ route('nfse.downloadXml', $nfse) }}"
               class="rounded-xl bg-saldio-verde/10 px-4 py-2 text-sm font-bold text-saldio-verde transition hover:bg-saldio-verde hover:text-white">
                Baixar XML
            </a>
            <a href="{{ route('nfse.downloadJson', $nfse) }}"
               class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 transition hover:bg-gray-100">
                Baixar JSON
            </a>

            @if ($nfse->status === 'emitida')
                <form action="{{ route('nfse.cancel', $nfse) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja cancelar esta NFS-e?');">
                    @csrf
                    <button type="submit"
                            class="rounded-xl bg-red-50 px-4 py-2 text-sm font-bold text-red-700 border border-red-200 transition hover:bg-red-700 hover:text-white">
                        Cancelar Nota
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Canceled Notification -->
    @if ($nfse->status === 'cancelada')
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 mb-6 flex items-center gap-3 text-red-800 shadow-sm no-print">
            <svg class="h-6 w-6 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <p class="font-extrabold text-sm">ATENÇÃO: ESTA NOTA FISCAL FOI CANCELADA</p>
                <p class="text-xs text-red-700 mt-0.5">O faturamento desta nota foi desconsiderado e ela não possui mais validade tributária.</p>
            </div>
        </div>
    @endif

    <!-- Printable DANFSE Layout -->
    <div id="danfse" class="relative bg-white border-2 border-grafite text-grafite p-6 rounded-md shadow-md font-sans text-xs select-text">

        <!-- Watermark for Canceled -->
        @if ($nfse->status === 'cancelada')
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-10 select-none overflow-hidden">
                <div class="border-8 border-red-600 text-red-600 font-extrabold text-7xl uppercase px-10 py-4 rounded-3xl transform -rotate-45">
                    CANCELADA
                </div>
            </div>
        @endif

        <!-- Row 1: Headings -->
        <div class="grid grid-cols-4 border-b border-grafite pb-4 gap-4 items-center">
            <!-- Emissor Nacional Logo -->
            <div class="col-span-1 flex flex-col items-center border-r border-grafite pr-4">
                <svg viewBox="30 30 140 138" class="h-14 w-14 mb-1" fill="none" stroke-linecap="round" aria-hidden="true">
                    <path d="M70 151.96 A60 60 0 1 1 130 151.96" stroke="#11241D" stroke-width="16"/>
                    <path d="M70 151.96 A60 60 0 0 1 70 48.04" stroke="#0FA06B" stroke-width="16"/>
                </svg>
                <span class="font-display text-xs font-black uppercase text-center tracking-wider leading-none">
                    Portal Nacional<br>NFS-e
                </span>
            </div>
            <!-- Title -->
            <div class="col-span-2 text-center flex flex-col justify-center border-r border-grafite pr-4 h-full">
                <h2 class="text-base font-extrabold uppercase">DANFSE</h2>
                <p class="text-xs font-bold mt-1 text-grafite/70 uppercase">Documento Auxiliar da Nota Fiscal de Serviço Eletrônica Nacional</p>
                <span class="rounded bg-gray-100 px-2 py-0.5 text-2xs font-extrabold text-grafite/60 mt-1 self-center uppercase">
                    Foco MEI — Regime Simplificado
                </span>
            </div>
            <!-- Invoice Info -->
            <div class="col-span-1 pl-2 text-center">
                <div class="mb-2">
                    <span class="block text-2xs font-bold uppercase text-grafite/55">Número da Nota</span>
                    <span class="text-sm font-black text-grafite">{{ str_pad($nfse->numero, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div>
                    <span class="block text-2xs font-bold uppercase text-grafite/55">Código de Verificação</span>
                    <span class="text-xs font-mono font-bold text-saldio-verde bg-verde-nevoa/30 px-1.5 py-0.5 rounded">{{ $nfse->codigo_verificacao }}</span>
                </div>
            </div>
        </div>

        <!-- Row 2: Emitente / Prestador -->
        <div class="border-b border-grafite py-3">
            <h3 class="text-2xs font-black uppercase text-grafite/50 mb-1.5">PRESTADOR DO SERVIÇO (EMITENTE MEI)</h3>
            <div class="grid grid-cols-3 gap-y-1 gap-x-4">
                <div class="col-span-2">
                    <span class="font-bold">Razão Social:</span> {{ $mei->razao_social }}
                </div>
                <div>
                    <span class="font-bold">CNPJ:</span> <span class="font-mono">{{ $mei->cnpj }}</span>
                </div>
                @if ($mei->nome_fantasia)
                <div class="col-span-2">
                    <span class="font-bold">Nome Fantasia:</span> {{ $mei->nome_fantasia }}
                </div>
                @endif
                <div>
                    <span class="font-bold">E-mail:</span> {{ $mei->email }}
                </div>
                <div class="col-span-2">
                    <span class="font-bold">Endereço:</span> {{ $mei->endereco ?? '-' }}
                </div>
                <div>
                    <span class="font-bold">Município / UF:</span> {{ $mei->municipio }} — {{ $mei->uf }}
                </div>
            </div>
        </div>

        <!-- Row 3: Tomador / Cliente -->
        <div class="border-b border-grafite py-3">
            <h3 class="text-2xs font-black uppercase text-grafite/50 mb-1.5">TOMADOR DO SERVIÇO (CLIENTE)</h3>
            <div class="grid grid-cols-3 gap-y-1 gap-x-4">
                <div class="col-span-2">
                    <span class="font-bold">Nome/Razão Social:</span> {{ $nfse->tomador_razao_social }}
                </div>
                <div>
                    <span class="font-bold">CPF/CNPJ:</span> <span class="font-mono">{{ $nfse->tomador_cnpj_cpf }}</span>
                </div>
                <div class="col-span-2">
                    <span class="font-bold">E-mail:</span> {{ $nfse->tomador_email ?? '-' }}
                </div>
                <div>
                    <span class="font-bold">Telefone:</span> {{ $nfse->tomador_telefone ?? '-' }}
                </div>
            </div>
        </div>

        <!-- Row 4: Serviço -->
        <div class="border-b border-grafite py-3">
            <h3 class="text-2xs font-black uppercase text-grafite/50 mb-1.5">DESCRIÇÃO DOS SERVIÇOS</h3>
            <div class="mb-4 text-xs leading-relaxed bg-gray-50/50 p-3 rounded border border-gray-100 whitespace-pre-wrap">
                {{ $nfse->descricao_servico }}
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="font-bold">Código do Serviço (Nacional / LC 116):</span>
                    <span class="font-mono bg-nevoa px-1.5 py-0.5 rounded text-2xs font-bold">{{ $nfse->codigo_servico }}</span>
                </div>
                <div class="text-right">
                    <span class="font-bold">Município de Prestação:</span> {{ $mei->municipio }} — {{ $mei->uf }}
                </div>
            </div>
        </div>

        <!-- Row 5: Tributação e Valores -->
        <div class="border-b border-grafite py-3">
            <h3 class="text-2xs font-black uppercase text-grafite/50 mb-2">TRIBUTAÇÃO E VALORES</h3>

            <div class="grid grid-cols-4 gap-4 text-center">
                <div class="border border-gray-200 rounded p-2">
                    <span class="block text-3xs font-bold uppercase text-grafite/50">Valor Bruto</span>
                    <span class="text-sm font-extrabold">R$ {{ number_format($nfse->valor_servico, 2, ',', '.') }}</span>
                </div>
                <div class="border border-gray-200 rounded p-2">
                    <span class="block text-3xs font-bold uppercase text-grafite/50">Deduções / Descontos</span>
                    <span class="text-sm font-extrabold text-grafite/50">R$ 0,00</span>
                </div>
                <div class="border border-gray-200 rounded p-2">
                    <span class="block text-3xs font-bold uppercase text-grafite/50">Alíquota ISS</span>
                    <span class="text-sm font-extrabold text-saldio-verde">Isento/MEI</span>
                </div>
                <div class="border border-gray-200 rounded p-2 bg-nevoa/40">
                    <span class="block text-3xs font-bold uppercase text-saldio-verde">Valor Líquido</span>
                    <span class="text-sm font-black text-saldio-verde">R$ {{ number_format($nfse->valor_servico, 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- MEI Legal info message -->
            <div class="mt-3 bg-nevoa/40 border border-verde-nevoa p-2.5 rounded text-3xs text-grafite/70 leading-relaxed text-center">
                <strong>Optante pelo Simples Nacional / Microempreendedor Individual (MEI)</strong>.
                Recolhimento unificado de ISS através do DAS-MEI (art. 18-A da LC 123/2006).
                Não gera direito a crédito de ICMS, de IPI e de ISS. Isento de retenção de tributos federais (Lei Complementar nº 123/2006).
            </div>
        </div>

        <!-- Row 6: Assinatura e Autenticidade -->
        <div class="pt-4 grid grid-cols-3 gap-6 items-center">
            <!-- Mock Barcode & QR Code representation -->
            <div class="col-span-2 flex items-center gap-4">
                <!-- Barcode visual representation -->
                <div class="flex flex-col gap-1 w-full border border-gray-200 p-2 rounded">
                    <span class="text-3xs uppercase font-bold text-gray-400">Chave de Acesso Nacional</span>
                    <span class="font-mono text-2xs tracking-wider break-all text-gray-700">
                        {{ $nfse->retorno_payload['chave_acesso'] ?? '35260712345678000190550010000000011000000010' }}
                    </span>
                    <div class="h-5 flex gap-px items-stretch mt-1">
                        @for ($i = 0; $i < 65; $i++)
                            <div class="bg-black {{ rand(0, 3) == 0 ? 'w-0.5' : 'w-px' }} {{ rand(0, 5) == 0 ? 'opacity-0' : '' }}"></div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Mock QR Code dynamic SVG representation -->
            <div class="col-span-1 flex flex-col items-center">
                <div class="border border-gray-300 p-1.5 bg-white rounded shadow-2xs">
                    <svg class="h-16 w-16" viewBox="0 0 100 100">
                        <!-- Simulated QR Code blocks -->
                        <rect x="0" y="0" width="25" height="25" fill="black"/>
                        <rect x="5" y="5" width="15" height="15" fill="white"/>
                        <rect x="8" y="8" width="9" height="9" fill="black"/>

                        <rect x="75" y="0" width="25" height="25" fill="black"/>
                        <rect x="80" y="5" width="15" height="15" fill="white"/>
                        <rect x="83" y="8" width="9" height="9" fill="black"/>

                        <rect x="0" y="75" width="25" height="25" fill="black"/>
                        <rect x="5" y="80" width="15" height="15" fill="white"/>
                        <rect x="8" y="83" width="9" height="9" fill="black"/>

                        <!-- Random noise pixels -->
                        @for ($x = 30; $x < 70; $x += 5)
                            @for ($y = 0; $y < 100; $y += 5)
                                @if (rand(0, 1))
                                    <rect x="{{ $x }}" y="{{ $y }}" width="5" height="5" fill="black"/>
                                @endif
                            @endfor
                        @endfor
                        @for ($x = 0; $x < 30; $x += 5)
                            @for ($y = 30; $y < 70; $y += 5)
                                @if (rand(0, 1))
                                    <rect x="{{ $x }}" y="{{ $y }}" width="5" height="5" fill="black"/>
                                @endif
                            @endfor
                        @endfor
                        @for ($x = 70; $x < 100; $x += 5)
                            @for ($y = 30; $y < 100; $y += 5)
                                @if (rand(0, 1))
                                    <rect x="{{ $x }}" y="{{ $y }}" width="5" height="5" fill="black"/>
                                @endif
                            @endfor
                        @endfor
                    </svg>
                </div>
                <span class="text-3xs text-gray-400 mt-1 uppercase font-bold text-center">Consulte a Validade</span>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    /* Hide header, footer, action bar and canceled alert when printing */
    header, footer, .no-print {
        display: none !important;
    }
    body {
        background-color: white !important;
        color: black !important;
    }
    #danfse {
        border-color: black !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
}
</style>
@endsection
