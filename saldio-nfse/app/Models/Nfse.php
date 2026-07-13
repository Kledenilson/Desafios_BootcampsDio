<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nfse extends Model
{
    use HasFactory;

    protected $table = 'nfses';

    protected $fillable = [
        'mei_id',
        'numero',
        'codigo_verificacao',
        'status',
        'data_emissao',
        'valor_servico',
        'codigo_servico',
        'descricao_servico',
        'tomador_cnpj_cpf',
        'tomador_razao_social',
        'tomador_email',
        'tomador_telefone',
        'dps_payload',
        'retorno_payload',
    ];

    protected $casts = [
        'data_emissao' => 'datetime',
        'valor_servico' => 'float',
        'dps_payload' => 'array',
        'retorno_payload' => 'array',
    ];

    public function mei(): BelongsTo
    {
        return $this->belongsTo(Mei::class, 'mei_id');
    }
}
