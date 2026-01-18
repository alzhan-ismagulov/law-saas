<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🌍 Справочник регионов</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <form action="{{ route('regions.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Название региона"
                        class="border-gray-300 rounded-md w-full" required>
                    <x-primary-button>Добавить</x-primary-button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">ID</th>
                            <th class="py-2">Текущее название</th>
                            <th class="py-2">История переименований</th>
                            <th class="py-2">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($regions as $region)
                            <tr class="border-b">
                                <td class="py-4">{{ $region->id }}</td>
                                <td class="py-4">
                                    <form action="{{ route('regions.update', $region) }}" method="POST"
                                        class="flex gap-2">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" value="{{ $region->current_name }}"
                                            class="border-gray-200 rounded text-sm">
                                        <button class="text-xs text-blue-600 underline">Переименовать</button>
                                    </form>
                                </td>
                                <td class="py-4 text-xs text-gray-500">
                                    @foreach ($region->namesHistory as $history)
                                        <div>• {{ $history->name }} (с
                                            {{ $history->active_from }}{{ $history->active_to ? ' по ' . $history->active_to : '' }})
                                        </div>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
