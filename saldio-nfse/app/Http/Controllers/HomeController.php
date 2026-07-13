<?php

namespace App\Http\Controllers;

use App\Models\Nfse;
use App\Models\Mei;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $mei = MeiController::getActiveMei();
        return view('home', compact('mei'));
    }

    public function dashboard()
    {
        $mei = MeiController::getActiveMei();

        // Calculate stats
        $faturamentoAcumulado = $mei->faturamento_acumulado;
        $limiteRestante = $mei->limite_restante;
        $mediaMensal = $mei->media_faturamento_mensal;
        $estimativaEstouro = $mei->estimativa_mes_excesso;

        // Percentage of faturamento used
        $percentualUsado = min(100, ($faturamentoAcumulado / $mei->limite_faturamento) * 100);

        // Get 5 recent invoices
        $recentInvoices = $mei->nfses()->orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'mei',
            'faturamentoAcumulado',
            'limiteRestante',
            'mediaMensal',
            'estimativaEstouro',
            'percentualUsado',
            'recentInvoices'
        ));
    }
}
