<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome_completo', 'data_nascimento', 'email',
        'telefone', 'numero_matricula', 'curso_id',
    ];
    
    protected $casts = ['data_nascimento' => 'date'];
    
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}
