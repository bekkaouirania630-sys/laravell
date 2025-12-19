<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded p-6">
            <p class="mb-4">{{ $article->content }}</p>

            <a href="{{ route('articles.index') }}" 
               class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                Retour à la liste
            </a>
        </div>
    </div>
</x-app-layout>
