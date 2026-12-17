<x-guest-layout>
    <section class="sf-wrap" style="min-height:auto;padding:5vh 0 2vh">

        <p class="note-technique">view : ambiances.blade.php</p>

        <h2 class="sf-h2">Ambiances</h2>

        <a href="{{ route('ambiances.ajouter') }}">Ajouter une ambiance</a>

        <table>
            <tr>
                <th>Nom</th>
                <th>Description</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
            @foreach ($ambiances as $ambiance)
                <tr>
                    <td>{{ $ambiance->nom }}</td>
                    <td>{{ $ambiance->description }}</td>
                    <td><a href="{{ route('ambiances.modifier', $ambiance) }}">Modifier</a></td>
                    <td><a href="{{ route('ambiances.supprimer', $ambiance) }}">Supprimer</a></td>
                </tr>
            @endforeach
        </table>
    </section>
</x-guest-layout>