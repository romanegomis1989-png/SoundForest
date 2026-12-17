<x-guest-layout>
    <section class="sf-wrap" style="min-height:auto;padding:5vh 0 2vh">

        <p class="note-technique">view : supprimer-ambiance.blade.php</p>

        <h2 class="sf-h2">Supprimer l'ambiance</h2>

        <p>Êtes-vous sûr de vouloir supprimer l'ambiance « {{ $ambiance->nom }} » ?</p>

        <form method="POST" action="{{ route('ambiances.effacer', $ambiance) }}">
            @method('DELETE')

            <div class="flex items-center justify-end mt-4 gap-4">
                <a href="{{ route('ambiances.index') }}">{{ __('Annuler') }}</a>
                <x-danger-button>{{ __('Supprimer') }}</x-danger-button>
            </div>
        </form>
    </section>
</x-guest-layout>