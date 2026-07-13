<?php

namespace App\Services;

use App\Models\Mei;
use App\Models\Nfse;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NfseNationalService
{
    /**
     * Common service codes for MEI with their description
     */
    public static function getCommonMeiServices(): array
    {
        return [
            '01.05' => 'Desenvolvimento e licenciamento de programas de computador (Software)',
            '01.07' => 'Suporte técnico em informática, inclusive instalação, configuração e manutenção',
            '17.06' => 'Propaganda e publicidade, inclusive promoção de vendas, planejamento de campanhas',
            '17.09' => 'Planejamento, organização e administração de feiras, exposições e congressos',
            '14.01' => 'Lubrificação, limpeza, lustração, revisão, carga e recarga, conserto de bens móveis',
            '07.10' => 'Limpeza, manutenção e conservação de vias e logradouros públicos, imóveis, chaminés',
            '08.02' => 'Instrução, treinamento, orientação pedagógica, atividades de apoio à educação',
            '17.02' => 'Datilografia, digitação, estenografia, expediente, secretaria em geral, resposta audiotel',
        ];
    }

    /**
     * Generate the official DPS (Declaração de Prestação de Serviço) payload
     */
    public function generateDpsPayload(Mei $mei, array $data): array
    {
        $dhEmi = Carbon::now()->format('Y-m-d\TH:i:s');

        return [
            'DPS' => [
                'versao' => '1.00',
                'infDPS' => [
                    'id' => 'DPS' . $mei->cnpj . $dhEmi,
                    'tpAmb' => 2, // 1 - Produção, 2 - Homologação
                    'dhEmi' => $dhEmi,
                    'verAplic' => 'SaldioNfse_v1.0',
                    'prestador' => [
                        'CNPJ' => preg_replace('/\D/', '', $mei->cnpj),
                        'cMun' => $mei->codigo_municipio,
                        'UF' => $mei->uf,
                    ],
                    'tomador' => [
                        'doc' => [
                            'CNPJ' => strlen(preg_replace('/\D/', '', $data['tomador_cnpj_cpf'])) > 11 ? preg_replace('/\D/', '', $data['tomador_cnpj_cpf']) : null,
                            'CPF' => strlen(preg_replace('/\D/', '', $data['tomador_cnpj_cpf'])) <= 11 ? preg_replace('/\D/', '', $data['tomador_cnpj_cpf']) : null,
                        ],
                        'xNome' => $data['tomador_razao_social'],
                        'email' => $data['tomador_email'] ?? null,
                        'fone' => preg_replace('/\D/', '', $data['tomador_telefone'] ?? ''),
                    ],
                    'serv' => [
                        'cServ' => $data['codigo_servico'],
                        'xDesc' => $data['descricao_servico'],
                        'cMunPrestar' => $mei->codigo_municipio,
                    ],
                    'valores' => [
                        'vServ' => (float) $data['valor_servico'],
                        'vDeducoes' => 0.0,
                        'vDescIncond' => 0.0,
                        'vDescCond' => 0.0,
                        'vISSRetido' => 0.0,
                    ]
                ]
            ]
        ];
    }

    /**
     * Generate official structured XML representation of the DPS
     */
    public function generateDpsXml(Mei $mei, array $dpsPayload): string
    {
        $inf = $dpsPayload['DPS']['infDPS'];
        $prestador = $inf['prestador'];
        $tomador = $inf['tomador'];
        $serv = $inf['serv'];
        $valores = $inf['valores'];

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><DPS xmlns="http://www.nfse.gov.br/DPS" versao="1.00"/>');
        $infDPS = $xml->addChild('infDPS');
        $infDPS->addAttribute('Id', $inf['id']);

        $infDPS->addChild('tpAmb', (string)$inf['tpAmb']);
        $infDPS->addChild('dhEmi', $inf['dhEmi']);
        $infDPS->addChild('verAplic', $inf['verAplic']);

        $xmlPrestador = $infDPS->addChild('prestador');
        $xmlPrestador->addChild('CNPJ', $prestador['CNPJ']);
        $xmlPrestador->addChild('cMun', $prestador['cMun']);
        $xmlPrestador->addChild('UF', $prestador['UF']);

        $xmlTomador = $infDPS->addChild('tomador');
        if (!empty($tomador['doc']['CNPJ'])) {
            $xmlTomador->addChild('CNPJ', $tomador['doc']['CNPJ']);
        } elseif (!empty($tomador['doc']['CPF'])) {
            $xmlTomador->addChild('CPF', $tomador['doc']['CPF']);
        }
        $xmlTomador->addChild('xNome', htmlspecialchars($tomador['xNome']));
        if (!empty($tomador['email'])) {
            $xmlTomador->addChild('email', $tomador['email']);
        }

        $xmlServ = $infDPS->addChild('serv');
        $xmlServ->addChild('cServ', $serv['cServ']);
        $xmlServ->addChild('xDesc', htmlspecialchars($serv['xDesc']));
        $xmlServ->addChild('cMunPrestar', $serv['cMunPrestar']);

        $xmlValores = $infDPS->addChild('valores');
        $xmlValores->addChild('vServ', number_format($valores['vServ'], 2, '.', ''));
        $xmlValores->addChild('vDeducoes', '0.00');
        $xmlValores->addChild('vDescIncond', '0.00');

        // Include simple mock signature for fidelity to the schema
        $signature = $xml->addChild('Signature', '', 'http://www.w3.org/2000/09/xmldsig#');
        $signedInfo = $signature->addChild('SignedInfo');
        $signedInfo->addChild('SignatureValue', base64_encode(Str::random(32)));

        // Beautiful XML formatting
        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        return $dom->saveXML();
    }

    /**
     * Simulate NFS-e authorization on National Portal (NFS-e Nacional API)
     */
    public function transmitDps(Mei $mei, array $dpsPayload): array
    {
        // 1. Generate an official-looking random NFS-e Number
        // Normally, sequential for the MEI, we will check count and assign next number
        $nextNumber = Nfse::where('mei_id', $mei->id)->where('status', 'emitida')->max('numero') ?? 0;
        $nextNumber++;

        // 2. Generate secure unique verification code (Código de Verificação)
        // Usually 9 letters and numbers, like "A7X8-K9P2"
        $verificationCode = strtoupper(Str::random(4) . '-' . Str::random(4));

        // 3. Generate official authorization protocol
        $protocolo = 'PRNFSE' . Carbon::now()->format('Ymd') . rand(100000, 999999);

        return [
            'status' => 'sucesso',
            'codigo_retorno' => '100',
            'mensagem' => 'NFS-e Autorizada com Sucesso',
            'numero' => $nextNumber,
            'codigo_verificacao' => $verificationCode,
            'protocolo' => $protocolo,
            'chave_acesso' => Carbon::now()->format('Ymd') . preg_replace('/\D/', '', $mei->cnpj) . str_pad($nextNumber, 9, '0', STR_PAD_LEFT) . rand(100, 999),
            'dhAutorizacao' => Carbon::now()->format('Y-m-d\TH:i:s'),
        ];
    }
}
