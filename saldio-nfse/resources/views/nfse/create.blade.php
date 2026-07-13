@extends('layouts.app')

@section('title', 'Emitir NFS-e Nacional Simplificada — Saldio')

@section('content')
<div class="mx-auto max-w-3xl px-6 py-10">
    <!-- Header -->
    <div class="border-b border-verde-nevoa/40 pb-5 mb-8">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-saldio-verde uppercase tracking-wider hover:underline mb-2">
            &larr; Voltar para o Painel
        </a>
        <h1 class="font-display text-3xl font-extrabold text-grafite">
            Emitir NFS-e Simplificada
        </h1>
        <p class="text-sm text-grafite/60 mt-1">
            Emitente: <strong class="text-grafite">{{ $mei->razao_social }}</strong> (CNPJ: {{ $mei->cnpj }})
        </p>
    </div>

    <!-- Main Card Form -->
    <div class="rounded-2xl border border-verde-nevoa bg-white p-6 md:p-8 shadow-sm">
        <form action="{{ route('nfse.store') }}" method="POST">
            @csrf

            <!-- Section 1: Dados do Tomador (Cliente) -->
            <div class="mb-8">
                <h2 class="text-sm font-bold uppercase tracking-wider text-saldio-verde border-b border-verde-nevoa/30 pb-2 mb-4">
                    1. Dados do Tomador (Cliente)
                </h2>

                <div class="grid gap-5 md:grid-cols-2">
                    <!-- CPF/CNPJ -->
                    <div>
                        <label for="tomador_cnpj_cpf" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            CPF ou CNPJ do Cliente <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="tomador_cnpj_cpf" name="tomador_cnpj_cpf" required
                               value="{{ old('tomador_cnpj_cpf') }}"
                               placeholder="Ex: 00.000.000/0001-00"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('tomador_cnpj_cpf')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nome / Razão Social -->
                    <div>
                        <label for="tomador_razao_social" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Nome Completo ou Razão Social <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="tomador_razao_social" name="tomador_razao_social" required
                               value="{{ old('tomador_razao_social') }}"
                               placeholder="Ex: João da Silva ou Empresa XYZ"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('tomador_razao_social')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- E-mail -->
                    <div>
                        <label for="tomador_email" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            E-mail de Contato <span class="text-xs font-normal text-grafite/40">(Opcional)</span>
                        </label>
                        <input type="email" id="tomador_email" name="tomador_email"
                               value="{{ old('tomador_email') }}"
                               placeholder="Ex: cliente@email.com"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('tomador_email')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Telefone -->
                    <div>
                        <label for="tomador_telefone" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Telefone / WhatsApp <span class="text-xs font-normal text-grafite/40">(Opcional)</span>
                        </label>
                        <input type="text" id="tomador_telefone" name="tomador_telefone"
                               value="{{ old('tomador_telefone') }}"
                               placeholder="Ex: (11) 98888-7777"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('tomador_telefone')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Detalhes do Serviço Prestado -->
            <div class="mb-8">
                <h2 class="text-sm font-bold uppercase tracking-wider text-saldio-verde border-b border-verde-nevoa/30 pb-2 mb-4">
                    2. Detalhes do Serviço
                </h2>

                <div class="space-y-5">
                    <!-- Código de Serviço -->
                    <div>
                        <label for="codigo_servico" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Tipo de Serviço (Código LC 116) <span class="text-red-500">*</span>
                        </label>
                        <select id="codigo_servico" name="codigo_servico" required
                                class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                            <option value="">Selecione um serviço...</option>
                            @foreach ($commonServices as $code => $description)
                                <option value="{{ $code }}" {{ old('codigo_servico') == $code ? 'selected' : '' }}>
                                    {{ $code }} — {{ $description }}
                                </option>
                            @endforeach
                        </select>
                        @error('codigo_servico')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descrição do Serviço -->
                    <div>
                        <label for="descricao_servico" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Descrição Detalhada do Serviço <span class="text-red-500">*</span>
                        </label>
                        <textarea id="descricao_servico" name="descricao_servico" required rows="4"
                                  placeholder="Descreva com detalhes o serviço prestado (mínimo de 5 caracteres)..."
                                  class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">{{ old('descricao_servico') }}</textarea>
                        <span class="text-xs text-grafite/40">Essa descrição constará no corpo da nota fiscal emitida nacionalmente.</span>
                        @error('descricao_servico')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Valor do Serviço -->
                    <div class="max-w-xs">
                        <label for="valor_servico" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Valor Bruto do Serviço (R$) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-sm font-bold text-grafite/40">R$</span>
                            </div>
                            <input type="number" step="0.01" min="0.01" id="valor_servico" name="valor_servico" required
                                   value="{{ old('valor_servico') }}"
                                   placeholder="1500,00"
                                   class="w-full rounded-xl border border-verde-nevoa bg-white pl-10 pr-4 py-3 text-sm font-bold text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        </div>
                        @error('valor_servico')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submission Area -->
            <div class="border-t border-verde-nevoa/40 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs text-grafite/50 flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-saldio-verde shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Conexão segura com o Portal NFS-e Nacional
                </span>

                <button type="submit"
                        class="w-full sm:w-auto rounded-xl bg-saldio-verde px-8 py-3.5 text-sm font-display font-extrabold text-white transition hover:bg-saldio-verde/90 shadow-sm focus:outline-none focus:ring-2 focus:ring-saldio-verde/40">
                    Transmitir e Emitir Nota
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
