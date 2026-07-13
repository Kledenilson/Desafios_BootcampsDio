<?php

namespace App\Http\Controllers;

use App\Models\Mei;
use Illuminate\Http\Request;

class MeiController extends Controller
{
    /**
     * Get or create the active MEI
     */
    public static function getActiveMei(): Mei
    {
        $mei = Mei::first();
        if (!$mei) {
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
        }
        return $mei;
    }

    public function edit()
    {
        $mei = self::getActiveMei();
        return view('mei.edit', compact('mei'));
    }

    public function update(Request $request)
    {
        $mei = self::getActiveMei();

        $validated = $request->validate([
            'cnpj' => 'required|string|max:20',
            'razao_social' => 'required|string|max:255',
            'nome_fantasia' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'municipio' => 'required|string|max:255',
            'codigo_municipio' => 'required|string|max:10',
            'uf' => 'required|string|size:2',
            'limite_faturamento' => 'required|numeric|min:0',
        ]);

        $mei->update($validated);

        return redirect()->route('mei.edit')->with('success', 'Configurações do MEI atualizadas com sucesso!');
    }
}
