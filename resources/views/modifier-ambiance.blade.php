<x-guest-layout>
    <section class="sf-wrap" style="min-height:auto;padding:5vh 0 2vh">

        <p class="note-technique">view : modifier-ambiance.blade.php</p>

        <h2 class="sf-h2">Modifier l'ambiance</h2>

        <form method="POST" action="{{ route('ambiances.mettreAJour', $ambiance) }}">

            <div>
                <x-input-label for="nom" :value="__('Nom')" />
                <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom" :value="old('nom', $ambiance->nom)" required autofocus />
            </div>

            <div class="mt-4">
                <x-input-label for="description" :value="__('Description')" />
                <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $ambiance->description) }}</textarea>
            </div>

            <div class="flex items-center justify-end mt-4 gap-4">
                <a href="{{ route('ambiances.index') }}">{{ __('Annuler') }}</a>
                <x-primary-button>{{ __('Enregistrer') }}</x-primary-button>
            </div>
        </form>
    </section>
</x-guest-layout>
