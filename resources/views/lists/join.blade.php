<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Присоединиться к списку
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('lists.join.post') }}" class="mb-6">
                    @csrf
                    <div class="mb-4">
                        <label for="link" class="block text-sm font-medium text-gray-700">Вставьте ссылку или токен от друга:</label>
                        <input type="text" name="link" id="link" placeholder="http://127.0.0.1:8000/lists/join/..." 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Присоединиться
                    </button>
                </form>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('lists.index') }}" class="text-gray-500 underline">← Назад к спискам</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>