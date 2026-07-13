<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mei;
use App\Models\Nfse;
use App\Services\NfseNationalService;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create default MEI
        $mei = Mei::create([
            'cnpj' => '12.345.678/0001-90',
            'razao_social' => 'SALDIO TECNOLOGIA DA INFORMACAO MEI',
            'nome_fantasia' => 'Saldio Soluções MEI',
            'email' => 'contato@saldio.com.br',
            'telefone' => '11999999999',
            'endereco' => 'Av. Paulista, 1000, Bela Vista',
            'municipio' => 'São Paulo',
            'codigo_municipio' => '3550308',
            'uf' => 'SP',
            'limite_faturamento' => 81000.00,
        ]);

        $service = new NfseNationalService();

        // 2. Create some past invoices to populate the dashboard nicely
        $invoicesData = [
            [
                'tomador_cnpj_cpf' => '20.400.600/0001-22',
                'tomador_razao_social' => 'Parceiro Tech Ltda',
                'tomador_email' => 'parceiro@tech.com',
                'tomador_telefone' => '11988887777',
                'codigo_servico' => '01.05',
                'descricao_servico' => 'Desenvolvimento de portal corporativo e integração de APIs de pagamento.',
                'valor_servico' => 12500.00,
                'months_ago' => 3,
            ],
            [
                'tomador_cnpj_cpf' => '44.555.666/0001-77',
                'tomador_razao_social' => 'Agência Publicidade Criativa',
                'tomador_email' => 'financeiro@criativa.com',
                'tomador_telefone' => '21977776666',
                'codigo_servico' => '17.06',
                'descricao_servico' => 'Criação de campanhas de tráfego pago e monitoramento mensal de conversões.',
                'valor_servico' => 8400.00,
                'months_ago' => 2,
            ],
            [
                'tomador_cnpj_cpf' => '99.888.777/0001-00',
                'tomador_razao_social' => 'Escola de Programação CodeJoy',
                'tomador_email' => 'contato@codejoy.edu.br',
                'tomador_telefone' => '31966665555',
                'codigo_servico' => '08.02',
                'descricao_servico' => 'Treinamento presencial de metodologias ágeis e programação estruturada para novos colaboradores.',
                'valor_servico' => 6200.00,
                'months_ago' => 1,
            ],
        ];

        foreach ($invoicesData as $index => $data) {
            $dataEmi = Carbon::now()->subMonths($data['months_ago']);
            $dpsPayload = $service->generateDpsPayload($mei, $data);

            Nfse::create([
                'mei_id' => $mei->id,
                'numero' => $index + 1,
                'codigo_verificacao' => strtoupper(Str::random(4) . '-' . Str::random(4)),
                'status' => 'emitida',
                'data_emissao' => $dataEmi,
                'valor_servico' => $data['valor_servico'],
                'codigo_servico' => $data['codigo_servico'],
                'descricao_servico' => $data['descricao_servico'],
                'tomador_cnpj_cpf' => $data['tomador_cnpj_cpf'],
                'tomador_razao_social' => $data['tomador_razao_social'],
                'tomador_email' => $data['tomador_email'],
                'tomador_telefone' => $data['tomador_telefone'],
                'dps_payload' => $dpsPayload,
                'retorno_payload' => [
                    'status' => 'sucesso',
                    'codigo_retorno' => '100',
                    'numero' => $index + 1,
                    'codigo_verificacao' => strtoupper(Str::random(4) . '-' . Str::random(4)),
                    'chave_acesso' => $dataEmi->format('Ymd') . preg_replace('/\D/', '', $mei->cnpj) . str_pad($index + 1, 9, '0', STR_PAD_LEFT) . rand(100, 999),
                    'dhAutorizacao' => $dataEmi->format('Y-m-d\TH:i:s'),
                ],
            ]);
        }
    }
}
