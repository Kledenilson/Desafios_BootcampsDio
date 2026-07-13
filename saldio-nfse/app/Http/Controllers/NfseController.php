<?php

namespace App\Http\Controllers;

use App\Models\Nfse;
use App\Models\Mei;
use App\Services\NfseNationalService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NfseController extends Controller
{
    protected $nfseService;

    public function __construct(NfseNationalService $nfseService)
    {
        $this->nfseService = $nfseService;
    }

    public function index()
    {
        $mei = MeiController::getActiveMei();
        $nfses = Nfse::where('mei_id', $mei->id)->orderBy('created_at', 'desc')->get();
        return view('nfse.index', compact('nfses', 'mei'));
    }

    public function create()
    {
        $mei = MeiController::getActiveMei();
        $commonServices = NfseNationalService::getCommonMeiServices();
        return view('nfse.create', compact('mei', 'commonServices'));
    }

    public function store(Request $request)
    {
        $mei = MeiController::getActiveMei();

        $validated = $request->validate([
            'tomador_cnpj_cpf' => 'required|string|max:20',
            'tomador_razao_social' => 'required|string|max:255',
            'tomador_email' => 'nullable|email|max:255',
            'tomador_telefone' => 'nullable|string|max:20',
            'codigo_servico' => 'required|string|max:10',
            'descricao_servico' => 'required|string|min:5|max:1000',
            'valor_servico' => 'required|numeric|min:0.01',
        ]);

        // Generate JSON DPS Payload
        $dpsPayload = $this->nfseService->generateDpsPayload($mei, $validated);

        // Transmit (simulate authorization)
        $retorno = $this->nfseService->transmitDps($mei, $dpsPayload);

        // Save NFS-e to database
        $nfse = Nfse::create([
            'mei_id' => $mei->id,
            'numero' => $retorno['numero'],
            'codigo_verificacao' => $retorno['codigo_verificacao'],
            'status' => 'emitida',
            'data_emissao' => Carbon::parse($retorno['dhAutorizacao']),
            'valor_servico' => $validated['valor_servico'],
            'codigo_servico' => $validated['codigo_servico'],
            'descricao_servico' => $validated['descricao_servico'],
            'tomador_cnpj_cpf' => $validated['tomador_cnpj_cpf'],
            'tomador_razao_social' => $validated['tomador_razao_social'],
            'tomador_email' => $validated['tomador_email'],
            'tomador_telefone' => $validated['tomador_telefone'],
            'dps_payload' => $dpsPayload,
            'retorno_payload' => $retorno,
        ]);

        return redirect()->route('nfse.show', $nfse)->with('success', 'NFS-e Nacional emitida com sucesso!');
    }

    public function show(Nfse $nfse)
    {
        $mei = MeiController::getActiveMei();
        return view('nfse.show', compact('nfse', 'mei'));
    }

    public function downloadXml(Nfse $nfse)
    {
        $mei = MeiController::getActiveMei();

        // Ensure payload exists or reconstruct
        $payload = $nfse->dps_payload ?? $this->nfseService->generateDpsPayload($mei, [
            'tomador_cnpj_cpf' => $nfse->tomador_cnpj_cpf,
            'tomador_razao_social' => $nfse->tomador_razao_social,
            'tomador_email' => $nfse->tomador_email,
            'tomador_telefone' => $nfse->tomador_telefone,
            'codigo_servico' => $nfse->codigo_servico,
            'descricao_servico' => $nfse->descricao_servico,
            'valor_servico' => $nfse->valor_servico,
        ]);

        $xml = $this->nfseService->generateDpsXml($mei, $payload);
        $filename = 'NFSe_' . str_pad($nfse->numero ?? 1, 8, '0', STR_PAD_LEFT) . '.xml';

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function downloadJson(Nfse $nfse)
    {
        $filename = 'NFSe_' . str_pad($nfse->numero ?? 1, 8, '0', STR_PAD_LEFT) . '.json';
        $json = json_encode($nfse->dps_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return response($json, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function cancel(Nfse $nfse)
    {
        if ($nfse->status === 'cancelada') {
            return redirect()->route('nfse.show', $nfse)->with('error', 'Esta nota já está cancelada.');
        }

        $nfse->update([
            'status' => 'cancelada'
        ]);

        return redirect()->route('nfse.show', $nfse)->with('success', 'NFS-e Nacional cancelada com sucesso!');
    }
}
