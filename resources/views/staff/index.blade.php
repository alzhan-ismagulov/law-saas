<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Управление персоналом') }}: {{ Auth::user()->company->name }}
            </h2>
            <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm font-bold">
                Всего в штате: {{ $staff->count() }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm border-l-4 border-green-500">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @can('manage-company')
                <div class="bg-white p-6 mb-6 shadow-sm sm:rounded-lg border border-gray-100">
                    <h3 class="font-bold text-lg mb-4 text-gray-700">Нанять нового сотрудника</h3>
                    <form action="{{ route('staff.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <x-input-label for="name" value="ФИО сотрудника" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                    placeholder="Иван Иванов" required />
                            </div>

                            <div>
                                <x-input-label for="email" value="Email (Логин)" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                    placeholder="ivan@example.com" required />
                            </div>

                            <div>
                                <x-input-label for="password" value="Временный пароль" />
                                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                                    required />
                            </div>

                            <div>
                                <x-input-label for="position" value="Должность" />
                                <select id="position" name="position"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="Юридический консультант">Юридический консультант</option>
                                    <option value="Помощник">Помощник</option>
                                    <option value="Стажер">Стажер</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4">
                            <x-primary-button class="bg-indigo-600">
                                {{ __('Добавить в штат') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            @endcan

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="font-bold text-lg mb-4 text-gray-700">Ваша команда</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 uppercase text-xs text-gray-500 tracking-wider">
                                <th class="py-3 px-4 font-semibold">Имя</th>
                                <th class="py-3 px-4 font-semibold">Email</th>
                                <th class="py-3 px-4 font-semibold text-center">Статус / Должность</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($staff as $person)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-4 font-medium text-gray-900">{{ $person->name }}</td>
                                    <td class="py-4 px-4 text-gray-600">{{ $person->email }}</td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($person->role == 'director' || ($person->role == 'lawyer' && $person->id == Auth::user()->id))
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                                Владелец / Глава
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                                {{ $person->position ?? 'Сотрудник' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
