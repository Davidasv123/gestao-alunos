<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Alunos</h2>
            @if (auth()->user()->is_admin)
                <a href="{{ route('alunos.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md text-xs font-semibold text-white uppercase tracking-widest hover:bg-gray-700">
                    Novo aluno
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('sucesso'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('sucesso') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="GET" action="{{ route('alunos.index') }}" class="flex flex-wrap gap-3 mb-6">
                    <input type="text" name="busca" value="{{ request('busca') }}"
                           placeholder="Pesquisar por nome" class="border-gray-300 rounded-md shadow-sm">

                    <select name="curso_id" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">Todos os cursos</option>
                        @foreach ($cursos as $curso)
                            <option value="{{ $curso->id }}" @selected(request('curso_id') == $curso->id)>{{ $curso->nome }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="idade_min" value="{{ request('idade_min') }}" min="0" max="120"
                        placeholder="Idade mín." class="w-28 border-gray-300 rounded-md shadow-sm">

                    <input type="number" name="idade_max" value="{{ request('idade_max') }}" min="0" max="120"
                        placeholder="Idade máx." class="w-28 border-gray-300 rounded-md shadow-sm">

                    <select name="ordem" class="border-gray-300 rounded-md shadow-sm">
                        <option value="nome_completo" @selected(request('ordem', 'nome_completo') === 'nome_completo')>Ordenar por nome</option>
                        <option value="data_nascimento" @selected(request('ordem') === 'data_nascimento')>Ordenar por data de nascimento</option>
                        <option value="numero_matricula" @selected(request('ordem') === 'numero_matricula')>Ordenar por matrícula</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Filtrar</button>
                    <a href="{{ route('alunos.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700">Limpar</a>
                    <a href="{{ route('alunos.exportar', request()->query()) }}"
                    class="px-4 py-2 border border-green-600 text-green-700 rounded-md">Exportar para Excel</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-gray-900">
                        <thead class="border-b font-semibold">
                            <tr>
                                <th class="py-2 pr-4">Matrícula</th>
                                <th class="py-2 pr-4">Nome</th>
                                <th class="py-2 pr-4">Curso</th>
                                <th class="py-2 pr-4">E-mail</th>
                                <th class="py-2 pr-4">Telefone</th>
                                <th class="py-2 pr-4">Nascimento</th>
                                @if (auth()->user()->is_admin)
                                    <th class="py-2">Ações</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($alunos as $aluno)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $aluno->numero_matricula }}</td>
                                    <td class="py-2 pr-4">{{ $aluno->nome_completo }}</td>
                                    <td class="py-2 pr-4">{{ $aluno->curso->nome }}</td>
                                    <td class="py-2 pr-4">{{ $aluno->email }}</td>
                                    <td class="py-2 pr-4">{{ $aluno->telefone }}</td>
                                    <td class="py-2 pr-4">{{ $aluno->data_nascimento->format('d/m/Y') }}</td>
                                    @if (auth()->user()->is_admin)
                                        <td class="py-2 whitespace-nowrap">
                                            <a href="{{ route('alunos.edit', $aluno) }}" class="text-indigo-600 hover:underline mr-3">Editar</a>
                                            <form method="POST" action="{{ route('alunos.destroy', $aluno) }}" class="inline"
                                                  onsubmit="return confirm('Eliminar este aluno?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-500">Nenhum aluno encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">{{ $alunos->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>