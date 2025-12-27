<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajouter un étudiant</h2>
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

                <form method="POST" action="{{ route('admin.etudiants.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-gray-600">Apogée</label>
                            <input name="apogee" value="{{ old('apogee') }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Téléphone</label>
                            <input name="tele" value="{{ old('tele') }}" class="mt-1 w-full rounded-lg border-gray-300">
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Nom</label>
                            <input name="nom" value="{{ old('nom') }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Prénom</label>
                            <input name="prenom" value="{{ old('prenom') }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600">Email (login)</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600">Mot de passe (login)</label>
                            <input type="password" name="password" class="mt-1 w-full rounded-lg border-gray-300" required>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600">Photo</label>
                            <input type="file" name="photo" accept="image/*" class="mt-1 w-full">
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Enregistrer</button>
                        <a href="{{ route('admin.etudiants.index') }}" class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
