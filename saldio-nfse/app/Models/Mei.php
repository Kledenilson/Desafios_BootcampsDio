<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Mei extends Model
{
    use HasFactory;

    protected $table = 'meis';

    protected $fillable = [
        'cnpj',
        'razao_social',
        'nome_fantasia',
        'email',
        'telefone',
        'endereco',
        'municipio',
        'codigo_municipio',
        'uf',
        'limite_faturamento',
    ];

    public function nfses(): HasMany
    {
        return $this->hasMany(Nfse::class, 'mei_id');
    }

    /**
     * Get the total issued amount (status = emitida)
     */
    public function getFaturamentoAcumuladoAttribute(): float
    {
        return (float) $this->nfses()
            ->where('status', 'emitida')
            ->sum('valor_servico');
    }

    /**
     * Get the remaining limit before exceeding MEI ceiling (R$ 81k)
     */
    public function getLimiteRestanteAttribute(): float
    {
        return max(0, (float) $this->limite_faturamento - $this->faturamento_acumulado);
    }

    /**
     * Calculate average monthly revenue based on issued invoices
     */
    public function getMediaFaturamentoMensalAttribute(): float
    {
        // Get the months with issued invoices in the current year
        $invoiceMonths = $this->nfses()
            ->where('status', 'emitida')
            ->selectRaw("strftime('%m', data_emissao) as month")
            ->groupBy('month')
            ->get();

        $monthsCount = max(1, $invoiceMonths->count());
        return $this->faturamento_acumulado / $monthsCount;
    }

    /**
     * Estimate which month the MEI will exceed the R$ 81k limit
     * Returns a string with the month name or 'Nenhum risco'
     */
    public function getEstimativaMesExcessoAttribute(): string
    {
        $faturamento = $this->faturamento_acumulado;
        $limite = (float) $this->limite_faturamento;

        if ($faturamento >= $limite) {
            return 'Já Estourou!';
        }

        $mediaMensal = $this->media_faturamento_mensal;

        if ($mediaMensal <= 0) {
            return 'Sem dados suficientes';
        }

        $mesesRestantes = $this->limite_restante / $mediaMensal;

        if ($mesesRestantes > 12) {
            return 'Baixo risco (Mais de 12 meses)';
        }

        $dataEstouro = Carbon::now()->addMonths(ceil($mesesRestantes));

        $mesesPt = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
            5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
            9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
        ];

        return $mesesPt[$dataEstouro->month] . ' de ' . $dataEstouro->year;
    }
}
