<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Liste des étudiants
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Gestion, consultation et administration des étudiants.
                </p>
            </div>

            <a href="{{ route('admin.etudiants.create') }}"
   class="inline-flex items-center gap-2 px-5 py-2.5
          rounded-lg font-semibold text-gray-800
          bg-gray-100 hover:bg-gray-200
          border border-gray-300
          transition-all duration-200">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
    </svg>
    Ajouter un étudiant
</a>


        </div>
    </x-slot>

    <div class="py-6">
        <div class="w-full px-4 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border-l-4 border-green-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-green-700 font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <th class="px-4 py-3 w-20">Photo</th>
                                <th class="px-4 py-3">Apogée</th>
                                <th class="px-4 py-3">Nom</th>
                                <th class="px-4 py-3">Prénom</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($etudiants as $e)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    {{-- PHOTO --}}
                                    <td class="px-4 py-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border-2 border-gray-200">
                                            @if($e->photo)
                                                <img
                                                    src="{{ asset('storage/'.$e->photo) }}"
                                                    alt="photo"
                                                    class="w-full h-full object-cover"
                                                >
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-4 py-2">
                                        <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700">
                                            {{ $e->apogee }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-2">
                                        <span class="text-sm font-semibold text-gray-900">{{ $e->nom }}</span>
                                    </td>

                                    <td class="px-4 py-2">
                                        <span class="text-sm text-gray-700">{{ $e->prenom }}</span>
                                    </td>

                                    <td class="px-4 py-2">
                                        <span class="text-sm text-gray-600">{{ $e->user?->email }}</span>
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="px-4 py-2">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.etudiants.show', $e) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md
                                                      bg-gray-800 text-white text-xs font-medium
                                                      hover:bg-gray-900 transition-colors"
                                               title="Voir les détails">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Voir
                                            </a>

                                            <a href="{{ route('admin.etudiants.edit', $e) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md
                                                      bg-orange-500 text-black text-xs font-medium
                                                      hover:bg-orange-600 transition-colors"
                                               title="Modifier">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Modifier
                                            </a>

                                            <form method="POST" action="{{ route('admin.etudiants.destroy', $e) }}"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')"
                                                  class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md
                                                           bg-red-600 text-white text-xs font-medium
                                                           hover:bg-red-700 transition-colors"
                                                    title="Supprimer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            <p class="text-gray-500 font-medium">Aucun étudiant trouvé</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $etudiants->links() }}
            </div>

        </div>
    </div>
</x-app-layout>