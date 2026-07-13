<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Mei;
use App\Models\Nfse;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NfseIssueTest extends TestCase
{
    use RefreshDatabase;

    protected $mei;

    protected function setUp(): void
    {
        parent::setUp();

        // Create default active MEI
        $this->mei = Mei::create([
            'cnpj' => '12.345.678/0001-90',
            'razao_social' => 'SALDIO TECNOLOGIA DA INFORMACAO MEI',
            'nome_fantasia' => 'Saldio Solucoes MEI',
            'email' => 'contato@saldio.com.br',
            'telefone' => '11999999999',
            'endereco' => 'Av. Paulista, 1000',
            'municipio' => 'São Paulo',
            'codigo_municipio' => '3550308',
            'uf' => 'SP',
            'limite_faturamento' => 81000.00,
        ]);
    }

    public function test_can_access_dashboard_and_pages(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Saldio');

        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Painel do MEI');

        $response = $this->get(route('nfse.create'));
        $response->assertStatus(200);
        $response->assertSee('Emitir NFS-e Simplificada');
    }

    public function test_can_issue_simplified_nfse(): void
    {
        $input = [
            'tomador_cnpj_cpf' => '99.999.999/0001-99',
            'tomador_razao_social' => 'Tomador de Teste Ltda',
            'tomador_email' => 'financeiro@tomador.com',
            'tomador_telefone' => '11977775555',
            'codigo_servico' => '01.05',
            'descricao_servico' => 'Desenvolvimento de software customizado para faturamento e gestão de clientes.',
            'valor_servico' => 2500.00,
        ];

        $response = $this->post(route('nfse.store'), $input);

        // Verify redirect to show page
        $nfse = Nfse::first();
        $this->assertNotNull($nfse);
        $response->assertRedirect(route('nfse.show', $nfse));

        // Verify NFS-e data was stored correctly
        $this->assertEquals(1, $nfse->numero);
        $this->assertNotNull($nfse->codigo_verificacao);
        $this->assertEquals('emitida', $nfse->status);
        $this->assertEquals(2500.00, $nfse->valor_servico);
        $this->assertEquals('01.05', $nfse->codigo_servico);
        $this->assertEquals('Tomador de Teste Ltda', $nfse->tomador_razao_social);

        // Verify payload JSON formats
        $this->assertIsArray($nfse->dps_payload);
        $this->assertIsArray($nfse->retorno_payload);
        $this->assertEquals('1.00', $nfse->dps_payload['DPS']['versao']);
    }

    public function test_can_cancel_nfse(): void
    {
        $nfse = Nfse::create([
            'mei_id' => $this->mei->id,
            'numero' => 10,
            'status' => 'emitida',
            'valor_servico' => 1500.00,
            'codigo_servico' => '01.05',
            'descricao_servico' => 'Servicos Gerais',
            'tomador_cnpj_cpf' => '00000000000',
            'tomador_razao_social' => 'Cliente Qualificado',
        ]);

        $response = $this->post(route('nfse.cancel', $nfse));
        $response->assertRedirect(route('nfse.show', $nfse));

        $nfse->refresh();
        $this->assertEquals('cancelada', $nfse->status);
    }

    public function test_can_download_xml_and_json(): void
    {
        $nfse = Nfse::create([
            'mei_id' => $this->mei->id,
            'numero' => 42,
            'status' => 'emitida',
            'valor_servico' => 1250.00,
            'codigo_servico' => '01.05',
            'descricao_servico' => 'Servico de hospedagem e deployment cloud',
            'tomador_cnpj_cpf' => '00000000000',
            'tomador_razao_social' => 'Cliente Host Ltda',
            'dps_payload' => [
                'DPS' => [
                    'versao' => '1.00',
                    'infDPS' => [
                        'id' => 'DPS123',
                        'tpAmb' => 2,
                        'dhEmi' => '2026-07-13T12:00:00',
                        'verAplic' => 'SaldioNfse_v1.0',
                        'prestador' => [
                            'CNPJ' => '12345678000190',
                            'cMun' => '3550308',
                            'UF' => 'SP',
                        ],
                        'tomador' => [
                            'doc' => ['CPF' => '00000000000'],
                            'xNome' => 'Cliente Host Ltda',
                        ],
                        'serv' => [
                            'cServ' => '01.05',
                            'xDesc' => 'Servico de hospedagem e deployment cloud',
                            'cMunPrestar' => '3550308',
                        ],
                        'valores' => [
                            'vServ' => 1250.00,
                        ],
                    ]
                ]
            ],
        ]);

        // Download XML
        $response = $this->get(route('nfse.downloadXml', $nfse));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('DPS');
        $response->assertSee('prestador');
        $response->assertSee('tomador');

        // Download JSON
        $response = $this->get(route('nfse.downloadJson', $nfse));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json');
        $response->assertSee('DPS');
    }
}
