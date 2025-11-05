

<h1>Commentaires des vidéos de l'auteur</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Commentaire</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comments as $comment)
                <tr>
                    <td>{{ $comment->user->name }}</td>
                    <td>{{ $comment->Contenu }}</td>
                    <td>{{ $comment->created_at->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>