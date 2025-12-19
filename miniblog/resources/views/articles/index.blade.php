<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes Articles
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-end mb-4">
            <a href="{{ route('articles.create') }}" 
               class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Ajouter un nouvel article
            </a>
        </div>

        <div class="space-y-6">
            @foreach($articles as $article)
                <div class="bg-white shadow rounded p-6">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $article->title }}</h3>
                    <p class="mt-2 text-gray-700">{{ $article->content }}</p>

                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('articles.show', $article->id) }}" 
                           class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                            Voir
                        </a>
                        <a href="{{ route('articles.edit', $article->id) }}" 
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Modifier
                        </a>
                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    </div>
</x-app-layout>
