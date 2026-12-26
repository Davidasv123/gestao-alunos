<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar aluno</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('alunos.update', $aluno) }}">
                    @method('PUT')
                    @include('alunos._form', ['botao' => 'Atualizar'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>