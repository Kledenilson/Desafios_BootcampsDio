<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Mei;
use App\Models\Nfse;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MeiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mei_limit_and_stats_calculations(): void
    {
        // 1. Create a MEI with 81k limit
        $mei = Mei::create([
            'cnpj' => '12.345.678/0001-90',
            'razao_social' => 'TESTE TECNOLOGIA MEI',
            'email' => 'contato@teste.com',
            'municipio' => 'São Paulo',
            'codigo_municipio' => '3550308',
            'uf' => 'SP',
            'limite_faturamento' => 81000.00,
        ]);

        $this->assertEquals(81000.00, $mei->limite_faturamento);
        $this->assertEquals(0, $mei->faturamento_acumulado);
        $this->assertEquals(81000.00, $mei->limite_restante);
        $this->assertEquals(0, $mei->media_faturamento_mensal);

        // 2. Add some active invoices
        Nfse::create([
            'mei_id' => $mei->id,
            'numero' => 1,
            'status' => 'emitida',
            'valor_servico' => 5000.00,
            'data_emissao' => Carbon::now()->subMonths(1),
            'codigo_servico' => '01.05',
            'descricao_servico' => 'Servicos prestados',
            'tomador_cnpj_cpf' => '00000000000',
            'tomador_razao_social' => 'Cliente Teste',
        ]);

        Nfse::create([
            'mei_id' => $mei->id,
            'numero' => 2,
            'status' => 'emitida',
            'valor_servico' => 10000.00,
            'data_emissao' => Carbon::now(),
            'codigo_servico' => '01.05',
            'descricao_servico' => 'Mais servicos',
            'tomador_cnpj_cpf' => '00000000000',
            'tomador_razao_social' => 'Cliente Teste',
        ]);

        // Canceled invoices shouldn't accumulate in faturamento
        Nfse::create([
            'mei_id' => $mei->id,
            'numero' => 3,
            'status' => 'cancelada',
            'valor_servico' => 8000.00,
            'data_emissao' => Carbon::now(),
            'codigo_servico' => '01.05',
            'descricao_servico' => 'Servicos cancelados',
            'tomador_cnpj_cpf' => '00000000000',
            'tomador_razao_social' => 'Cliente Teste',
        ]);

        // Fresh model state
        $mei->refresh();

        // 15000.00 issued, 81000 - 15000 = 66000 remaining
        $this->assertEquals(15000.00, $mei->faturamento_acumulado);
        $this->assertEquals(66000.00, $mei->limite_restante);

        // Two distinct months (now, subMonths(1)) -> average 15000 / 2 = 7500
        $this->assertEquals(7500.00, $mei->media_faturamento_mensal);

        // Month of exceeding estimation:
        // Remaining is 66000, average is 7500. 66000 / 7500 = 8.8 months.
        // It will return a string indicating month and year in the future.
        $this->assertNotEmpty($mei->estimativa_mes_excesso);
        $this->assertStringContainsString('de', $mei->estimativa_mes_excesso);
    }
}
