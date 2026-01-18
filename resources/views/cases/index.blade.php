<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            💼 Реестр юридических дел: {{ Auth::user()->company->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 mb-6 shadow-sm sm:rounded-lg border border-gray-100">
                <h3 class="font-bold text-lg mb-4 text-gray-700">Завести новое дело</h3>
                <form action="{{ route('cases.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf

                    <input type="text" name="client_name" placeholder="ФИО клиента"
                        class="rounded-md border-gray-300 shadow-sm focus:ring-indigo-500" required>

                    {{-- <input type="text" name="case_number" placeholder="№ дела (в суде)"
                        class="rounded-md border-gray-300 shadow-sm focus:ring-indigo-500"> --}}

                    <select name="case_type_id" class="rounded-md border-gray-300 shadow-sm focus:ring-indigo-500"
                        required>
                        <option value="" disabled selected>Вид дела</option>
                        @foreach ($caseTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>

                    <x-primary-button class="justify-center">
                        {{ __('Завести дело') }}
                    </x-primary-button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-xs uppercase text-gray-500 font-bold">
                            <th class="py-3 px-4">№ дела</th>
                            <th class="py-3 px-4">Название (ID)</th>
                            <th class="py-3 px-4">Вид дела</th>
                            <th class="py-3 px-4">Ответственный</th>
                            <th class="py-3 px-4 text-center">Статус</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($cases as $case)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-4 font-mono text-sm text-gray-600">
                                    {{ $case->case_number ?? 'Б/Н' }}
                                </td>
                                <td class="py-4 px-4">
                                    <a href="{{ route('cases.show', $case->id) }}"
                                        class="font-bold text-indigo-700 hover:text-indigo-900 hover:underline transition">
                                        {{ $case->title }}
                                    </a>
                                    <div class="text-xs text-gray-400 italic">{{ $case->client_name }}</div>
                                    <div class="text-xs text-gray-400">Создано:
                                        {{ $case->created_at->format('d.m.Y H:i') }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs font-semibold border border-indigo-100">
                                        {{ $case->caseType->name ?? 'Не указан' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-600">
                                    {{ $case->user->name }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span
                                        class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                        В работе
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-400">
                                    <div class="text-4xl mb-2">📂</div>
                                    <p>Дел пока нет.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
