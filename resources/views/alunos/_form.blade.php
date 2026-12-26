@csrf

@php
    $campos = [
        'nome_completo' => ['Nome completo', 'text'],
        'data_nascimento' => ['Data de nascimento', 'date'],
        'email' => ['E-mail', 'email'],
        'telefone' => ['Telefone', 'text'],
        'numero_matricula' => ['Número de matrícula', 'text'],
    ];
@endphp

<div class="space-y-4">
    @foreach ($campos as $campo => [$etiqueta, $tipo])
        <div>
            <x-input-label :for="$campo" :value="$etiqueta" />
            <x-text-input :id="$campo" :name="$campo" :type="$tipo" class="mt-1 block w-full"
                :value="old($campo, $campo === 'data_nascimento' ? $aluno->data_nascimento?->format('Y-m-d') : $aluno->$campo)" />
            <x-input-error :messages="$errors->get($campo)" class="mt-2" />
        </div>
    @endforeach

    <div>
        <x-input-label for="curso_id" value="Curso" />
        <select id="curso_id" name="curso_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="">Escolhe um curso</option>
            @foreach ($cursos as $curso)
                <option value="{{ $curso->id }}" @selected(old('curso_id', $aluno->curso_id) == $curso->id)>{{ $curso->nome }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('curso_id')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $botao }}</x-primary-button>
        <a href="{{ route('alunos.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
    </div>
</div>