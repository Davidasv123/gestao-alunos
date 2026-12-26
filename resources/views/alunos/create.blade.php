<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novo aluno</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('alunos.store') }}">
                    @include('alunos._form', ['botao' => 'Guardar'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>