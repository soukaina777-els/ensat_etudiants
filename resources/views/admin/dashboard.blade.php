<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-700 text-lg">
                    Bienvenue, <strong>{{ auth()->user()->name }}</strong> 👋
                </p>

                <!-- BOUTONS ACTIONS -->
                <div class="mt-6 flex gap-4">
                    <!-- Voir la liste -->
                    <a href="{{ route('admin.etudiants.index') }}"
   class="inline-flex items-center gap-2 px-5 py-2.5
          border border-gray-300 rounded-lg
          text-gray-700 bg-white
          hover:border-gray-400 hover:bg-gray-50
          transition">
    📋 <span>Liste des étudiants</span>
</a>



                    
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
