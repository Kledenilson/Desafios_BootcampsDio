@extends('layouts.app')

@section('title', 'Configurações do MEI — Saldio')

@section('content')
<div class="mx-auto max-w-3xl px-6 py-10">
    <!-- Header -->
    <div class="border-b border-verde-nevoa/40 pb-5 mb-8">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-saldio-verde uppercase tracking-wider hover:underline mb-2">
            &larr; Voltar para o Painel
        </a>
        <h1 class="font-display text-3xl font-extrabold text-grafite">
            Configurações do MEI
        </h1>
        <p class="text-sm text-grafite/60 mt-1">
            Configure as informações cadastrais que constarão nas suas NFS-e Nacional
        </p>
    </div>

    <!-- Main Card Settings Form -->
    <div class="rounded-2xl border border-verde-nevoa bg-white p-6 md:p-8 shadow-sm">
        <form action="{{ route('mei.update') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <!-- CNPJ -->
                <div>
                    <label for="cnpj" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        CNPJ do MEI <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="cnpj" name="cnpj" required
                           value="{{ old('cnpj', $mei->cnpj) }}"
                           placeholder="Ex: 12.345.678/0001-90"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    @error('cnpj')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Razão Social -->
                <div>
                    <label for="razao_social" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        Razão Social <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="razao_social" name="razao_social" required
                           value="{{ old('razao_social', $mei->razao_social) }}"
                           placeholder="Ex: SEU NOME COMPLETO MEI"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    @error('razao_social')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nome Fantasia -->
                <div>
                    <label for="nome_fantasia" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        Nome Fantasia <span class="text-xs font-normal text-grafite/40">(Opcional)</span>
                    </label>
                    <input type="text" id="nome_fantasia" name="nome_fantasia"
                           value="{{ old('nome_fantasia', $mei->nome_fantasia) }}"
                           placeholder="Ex: Saldio Serviços"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    @error('nome_fantasia')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- E-mail -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        E-mail do MEI <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" required
                           value="{{ old('email', $mei->email) }}"
                           placeholder="Ex: contato@saldio.com.br"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    @error('email')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Telefone -->
                <div>
                    <label for="telefone" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        Telefone / WhatsApp
                    </label>
                    <input type="text" id="telefone" name="telefone"
                           value="{{ old('telefone', $mei->telefone) }}"
                           placeholder="Ex: 11999999999"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    @error('telefone')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Endereço -->
                <div>
                    <label for="endereco" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        Endereço Completo
                    </label>
                    <input type="text" id="endereco" name="endereco"
                           value="{{ old('endereco', $mei->endereco) }}"
                           placeholder="Ex: Av. Paulista, 1000, Bela Vista"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    @error('endereco')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <!-- Município -->
                    <div class="col-span-1">
                        <label for="municipio" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Município <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="municipio" name="municipio" required
                               value="{{ old('municipio', $mei->municipio) }}"
                               placeholder="Ex: São Paulo"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('municipio')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Código Município IBGE -->
                    <div class="col-span-1">
                        <label for="codigo_municipio" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Cód. IBGE Município <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="codigo_municipio" name="codigo_municipio" required
                               value="{{ old('codigo_municipio', $mei->codigo_municipio) }}"
                               placeholder="Ex: 3550308"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('codigo_municipio')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- UF -->
                    <div class="col-span-1">
                        <label for="uf" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                            Estado (UF) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="uf" name="uf" required maxlength="2"
                               value="{{ old('uf', $mei->uf) }}"
                               placeholder="Ex: SP"
                               class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                        @error('uf')
                            <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Limite Faturamento -->
                <div>
                    <label for="limite_faturamento" class="block text-xs font-bold uppercase tracking-wider text-grafite/70 mb-1">
                        Limite de Faturamento Anual (R$) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" step="0.01" id="limite_faturamento" name="limite_faturamento" required
                           value="{{ old('limite_faturamento', $mei->limite_faturamento) }}"
                           placeholder="Ex: 81000,00"
                           class="w-full rounded-xl border border-verde-nevoa bg-white px-4 py-3 text-sm font-bold text-grafite placeholder:text-grafite/30 focus:border-saldio-verde focus:outline-none focus:ring-2 focus:ring-saldio-verde/30">
                    <span class="text-xs text-grafite/40">O padrão oficial estabelecido por lei para o MEI é de R$ 81.000,00.</span>
                    @error('limite_faturamento')
                        <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submission Area -->
            <div class="border-t border-verde-nevoa/40 pt-6 mt-8 flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-saldio-verde px-8 py-3.5 text-sm font-display font-extrabold text-white transition hover:bg-saldio-verde/90 shadow-sm focus:outline-none focus:ring-2 focus:ring-saldio-verde/40">
                    Salvar Configurações
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
