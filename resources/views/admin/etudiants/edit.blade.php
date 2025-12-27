<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier Étudiant</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">

                @if($errors->any())
                    <div class="mb-4 p-3 rounded bg-red-50 text-red-700 border border-red-200">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.etudiants.update', $etudiant) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-gray-600">Apogée</label>
                            <input name="apogee" value="{{ old('apogee', $etudiant->apogee) }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Téléphone</label>
                            <input name="tele" value="{{ old('tele', $etudiant->tele) }}" class="mt-1 w-full rounded-lg border-gray-300">
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Nom</label>
                            <input name="nom" value="{{ old('nom', $etudiant->nom) }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Prénom</label>
                            <input name="prenom" value="{{ old('prenom', $etudiant->prenom) }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600">Email</label>
                            <input type="email" name="email" value="{{ old('email', $etudiant->user?->email) }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600">Nouvelle photo (optionnel)</label>
                            <input type="file" name="photo" accept="image/*" class="mt-1 w-full">
                        </div>
                    </div>

                    <div class="flex gap-3">
    {{-- Bouton Mettre à jour --}}
    <button
        type="submit"
        class="px-5 py-2 rounded-lg
               bg-red-600 text-white font-semibold
               hover:bg-red-700 transition">
        Mettre à jour
    </button>

    {{-- Bouton Annuler --}}
    <a href="{{ route('admin.etudiants.show', $etudiant) }}"
       class="px-5 py-2 rounded-lg
              bg-gray-100 text-gray-700 font-medium
              hover:bg-gray-200 transition">
        Annuler
    </a>
</div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
