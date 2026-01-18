<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="p-6 text-gray-900 shadow-sm sm:rounded-lg bg-white">
            <h3 class="text-lg font-bold">Добро пожаловать, {{ Auth::user()->name }}!</h3>
            <p class="mt-2">Вы вошли как:
                <strong>{{ Auth::user()->role == 'director' ? 'Директор' : 'Сотрудник' }}</strong>
            </p>
            {{ Auth::user()->company?->name }}

            @if (Auth::user()->company)
                {{ Auth::user()->company->name }}
            @else
                Частная практика
            @endif
        </div>
    </div>

    <div class="mt-6 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <h4 class="font-semibold mb-4 text-gray-800">Доступные действия:</h4>

        <div class="flex gap-4">
            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                Просмотр документов
            </a>

            @can('defend-suspect')
                <a href="#" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded shadow">
                    Защита подозреваемого
                </a>
            @endcan
        </div>
    </div>
</x-app-layout>
