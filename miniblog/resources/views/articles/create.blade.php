<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter un nouvel article
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded p-6">
            <form action="{{ route('articles.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 font-medium mb-2">Titre</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="content" class="block text-gray-700 font-medium mb-2">Contenu</label>
                    <textarea name="content" id="content" rows="5"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex space-x-2">
                    <button type="submit"
                            class="bg-gray-200 text-black px-4 py-2 rounded hover:bg-indigo-700">
                        Ajouter
                    </button>
                    <a href="{{ route('articles.index') }}"
                       class="bg-gray-200 text-black px-4 py-2 rounded hover:bg-gray-600 ">
                        Retour à la liste
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
