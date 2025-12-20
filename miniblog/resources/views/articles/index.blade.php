<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-bleu-800 leading-tight">
            Mes Articles
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <!-- Bouton Ajouter -->
        <div class="flex justify-end mb-6">
            <a href="{{ route('articles.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-black px-5 py-2 rounded shadow">
               Ajouter un nouvel article
            </a>
        </div>

        <div class="space-y-6">
            @foreach($articles as $article)
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition duration-300">
                    <h3 class="text-lg font-semibold text-bleu-800">{{ $article->title }}</h3>
                    <p class="mt-2 text-bleu-700">{{ $article->content }}</p>

                    <div class="mt-4 flex space-x-3">
                        <a href="{{ route('articles.show', $article->id) }}"
                           class="bg-green-500 hover:bg-green-600 text-black px-4 py-1 rounded shadow">
                           Voir
                        </a>
                        <a href="{{ route('articles.edit', $article->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-1 rounded shadow">
                           Modifier
                        </a>
                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-black px-4 py-1 rounded shadow">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    </div>
</x-app-layout>
