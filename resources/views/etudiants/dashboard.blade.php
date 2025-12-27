<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Étudiant
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                        @if($etudiant && $etudiant->photo)
                            <img class="w-full h-full object-cover" src="{{ asset('storage/'.$etudiant->photo) }}" alt="photo">
                        @else
                            <span class="text-gray-400 text-sm">No photo</span>
                        @endif
                    </div>

                    <div class="ml-10">
                        <p class="text-gray-900 font-semibold">{{ $etudiant?->prenom }} {{ $etudiant?->nom }}</p>
                        <p class="text-gray-600 text-sm">{{ $user->email }}</p>
                        <p class="text-gray-600 text-sm">Apogée : {{ $etudiant?->apogee ?? '—' }}</p>
                        <p class="text-gray-600 text-sm">Téléphone : {{ $etudiant?->tele ?? '—' }}</p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="inline-block mt-6 px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">
                    Mon profil
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
