<x-guest-layout>
    <section class="sf-wrap" style="min-height:auto;padding:5vh 0 2vh">

        <p class="note-technique">view : ajouter-ambiance.blade.php</p>

        <h2 class="sf-h2">Ajouter une ambiance</h2>

        <form method="POST" action="{{ route('ambiances.ajouter') }}">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>

            <label for="description">Description</label>
            <textarea id="description" name="description"></textarea>

            <button type="submit">Ajouter</button>
        </form>
    </section>
</x-guest-layout>
