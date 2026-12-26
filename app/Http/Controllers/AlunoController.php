<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlunoController extends Controller
{
    public function index(Request $request)
    {
        $alunos = $this->aplicarFiltros($request)
            ->orderBy($this->colunaOrdem($request))
            ->paginate(10)
            ->withQueryString();

        $cursos = Curso::orderBy('nome')->get();

        return view('alunos.index', compact('alunos', 'cursos'));
    }

    public function create()
    {
        return view('alunos.create', [
            'aluno' => new Aluno(),
            'cursos' => Curso::orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Aluno::create($request->validate($this->regras()));

        return redirect()->route('alunos.index')->with('sucesso', 'Aluno registado com sucesso.');
    }

    public function edit(Aluno $aluno)
    {
        return view('alunos.edit', [
            'aluno' => $aluno,
            'cursos' => Curso::orderBy('nome')->get(),
        ]);
    }

    public function update(Request $request, Aluno $aluno)
    {
        $aluno->update($request->validate($this->regras($aluno)));

        return redirect()->route('alunos.index')->with('sucesso', 'Aluno atualizado com sucesso.');
    }

    public function destroy(Aluno $aluno)
    {
        $aluno->delete();

        return redirect()->route('alunos.index')->with('sucesso', 'Aluno eliminado com sucesso.');
    }

    public function exportar(Request $request)
    {
        $alunos = $this->aplicarFiltros($request)
            ->orderBy($this->colunaOrdem($request))
            ->get();

        return response()->streamDownload(function () use ($alunos) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM, para o Excel mostrar bem os acentos

            fputcsv($f, ['Matrícula', 'Nome', 'Curso', 'E-mail', 'Telefone', 'Data de nascimento'], ';', '"', '\\');

            foreach ($alunos as $a) {
                fputcsv($f, [
                    $a->numero_matricula,
                    $a->nome_completo,
                    $a->curso->nome,
                    $a->email,
                    $a->telefone,
                    $a->data_nascimento->format('d/m/Y'),
                ], ';', '"', '\\');
            }

            fclose($f);
        }, 'alunos.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function aplicarFiltros(Request $request)
    {
        $query = Aluno::with('curso');

        if ($request->filled('busca')) {
            $query->where('nome_completo', 'like', '%' . $request->busca . '%');
        }

        if ($request->filled('curso_id')) {
            $query->where('curso_id', $request->curso_id);
        }

        // Idade mínima: nascido até hoje menos N anos
        if ($request->filled('idade_min')) {
            $query->where('data_nascimento', '<=', now()->subYears((int) $request->idade_min)->toDateString());
        }

        // Idade máxima: nascido depois de hoje menos (N + 1) anos
        if ($request->filled('idade_max')) {
            $query->where('data_nascimento', '>', now()->subYears((int) $request->idade_max + 1)->toDateString());
        }

        return $query;
    }

    private function colunaOrdem(Request $request): string
    {
        return in_array($request->ordem, ['nome_completo', 'data_nascimento', 'numero_matricula'])
            ? $request->ordem
            : 'nome_completo';
    }

    private function regras(?Aluno $aluno = null): array
    {
        return [
            'nome_completo' => 'required|string|max:255',
            'data_nascimento' => 'required|date|before:today',
            'email' => ['required', 'email', 'max:255', Rule::unique('alunos', 'email')->ignore($aluno)],
            'telefone' => 'required|string|max:20',
            'numero_matricula' => ['required', 'string', 'max:20', Rule::unique('alunos', 'numero_matricula')->ignore($aluno)],
            'curso_id' => 'required|exists:cursos,id',
        ];
    }
}