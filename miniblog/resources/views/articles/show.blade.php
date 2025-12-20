<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded p-6">
            <p class="text-gray-700">{{ $article->content }}</p>

            <div class="mt-4 flex space-x-2">
                <a href="{{ route('articles.edit', $article->id) }}"
                   class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                    Modifier
                </a>
                <a href="{{ route('articles.index') }}"
                   class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600">
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
