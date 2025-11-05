
    // Fonction pour envoyer une requête AJAX de recherche
    function search() {
        // Récupérer le terme de recherche saisi par l'utilisateur
        var searchTerm = document.getElementById('search-input').value;

        // Envoyer une requête AJAX au serveur pour obtenir les résultats de recherche
        $.ajax({
            url: '/userview', // URL de l'endpoint de recherche dans Laravel
            type: 'GET',
            data: {
                searchTerm: searchTerm
            },
            success: function(response) {
                // Mettre à jour dynamiquement les conteneurs de vidéos et de cours en PDF avec les nouveaux résultats
                $('#videos-container').html(response.videosHtml);
                $('#docs-container').html(response.docsHtml);
                $('#formations-container').html(response.formationsHtml);
            },
            error: function(xhr) {
                console.error('Erreur lors de la recherche : ' + xhr.responseText);
            }
        });
    }

    // Ajouter un gestionnaire d'événements pour la saisie dans la barre de recherche
    $(document).ready(function() {
        $('#search-input').on('input', function() {
            search();
        });
    });