<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Détails de l'étudiant
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informations complètes de l'étudiant sélectionné
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                
                {{-- En-tête avec photo et nom --}}
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-8 py-10 text-white text-center">
                    {{-- PHOTO --}}
                    <div class="flex justify-center mb-4">
    <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-white bg-white shadow-md flex items-center justify-center">
        @if($etudiant->photo)
            <img
                src="{{ asset('storage/'.$etudiant->photo) }}"
                alt="photo"
                class="w-full h-full object-cover"
            >
        @else
            <span class="text-xs text-gray-400">N/A</span>
        @endif
    </div>
</div>


                    {{-- Nom complet --}}
                    <h3 class="text-2xl font-bold mb-2">
                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                    </h3>
                    
                    {{-- Badge Apogée --}}
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                        </svg>
                        N° Apogée: {{ $etudiant->apogee }}
                    </div>
                </div>

                {{-- INFOS --}}
                <div class="p-8">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Informations personnelles
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Nom --}}
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Nom</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $etudiant->nom }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Prénom --}}
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Prénom</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $etudiant->prenom }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Email</p>
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ $etudiant->user?->email }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Téléphone --}}
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Téléphone</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $etudiant->tele }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="bg-gray-50 px-8 py-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <a href="{{ route('admin.etudiants.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                                  bg-white border-2 border-gray-300 text-gray-700 font-medium
                                  hover:bg-gray-50 hover:border-gray-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Retour à la liste
                        </a>

                        <a href="{{ route('admin.etudiants.edit', $etudiant) }}"
                           class="inline-flex items-center gap-2 px-5 py-2 rounded-lg
                                  bg-orange-500 text-white font-semibold
                                  hover:bg-orange-600 shadow-md hover:shadow-lg
                                  transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Modifier
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>