<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chat en direct</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="/css/chatStyle.css">
</head>
<body class="chat_body">

  <div class="chat-container bg-black">
    <div class="chat-header">
        <div class="card-header ui-sortable-handle row justify-content-between" style="cursor: move;">
          <h3 class="card-title ">Chat direct</h3>
          <div class="card-tools"> <!--
            <span title="3 nouveaux messages" class="badge badge-primary">3</span>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
              <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" title="Contacts" data-widget="chat-pane-toggle">
              <i class="fas fa-comments"></i>
            </button> -->
            <button type="button" class="btn btn-tool" data-card-widget="remove"><a href="{{route('redirection')}}">
              <i class="fas fa-times"></i></a>         
            </button>
          </div>
        </div>
    </div>
    <div class="chat-input m-0 p-0 ">
      <form id="messageForm" method="POST" action="{{route('chatpublic')}}"  class="row ms-1">
        @csrf
        <input type="text" name='contenu' class="form-control col-9 ms-1 m-2" id="messageInput" placeholder="Tapez votre message..." required>
        <input type="hidden" name="auteur" id="auteur" value="{{auth()->user()->id}}">
        <button type="submit" class="btn btn-primary m-2 ms-0 col-2">Envoyer</button>

      </form>
    </div>
    <div class="chat-messages" id="chatMessages">
      <!-- Messages will be displayed here -->
      
        @foreach($messages as $message)
        <div class="message">
                  @if($message->user->id===Auth::user()->id)
                  <div class="direct-chat-msg">
                    <div class="direct-chat-infos clearfix">
                      <span class="direct-chat-name float-left">Vous</span>
                      <span class="direct-chat-timestamp float-right">{{ $message->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <!-- /.direct-chat-infos -->
                    <img class="direct-chat-img" src="{{Storage::url($message->user->Image)}}" alt="Profil">
                    <!-- /.direct-chat-img -->
                    <div class="direct-chat-text bg-light">
                    {{ $message->Contenu }}
                    </div>
                    <!-- /.direct-chat-text -->
                  </div>   
                  @else
                  <div class="direct-chat-msg right">
                    <div class="direct-chat-infos clearfix">
                      <span class="direct-chat-name float-right">{{ $message->user->prénom }} {{ $message->user->nom }}</span>
                      <span class="direct-chat-timestamp float-left">{{ $message->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <!-- /.direct-chat-infos -->
                    <img class="direct-chat-img" src="{{Storage::url($message->user->Image)}}" alt="Profil">
                    <!-- /.direct-chat-img -->
                    <div class="direct-chat-text bg-primary text-light bg-primary">
                    {{ $message->Contenu }}
                    </div>
                    <!-- /.direct-chat-text -->
                  </div>  
                  @endif

                <hr>      
        </div>
        @endforeach
    </div>
  </div>

  <!-- Bootstrap et jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <!-- Axios pour faire des requêtes ajax  -->
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <script>
   
  function appendNewMessages(messages) {
    messages.forEach(function(message) {
        // Créer un élément HTML pour chaque nouveau message et l'ajouter à la vue du chat
        var messageDiv = document.createElement('div');
        messageDiv.classList.add('message');
        messageDiv.innerHTML = `
            <div class="direct-chat-msg">
                <div class="direct-chat-infos clearfix">
                    <span class="direct-chat-name float-left">${message.auteur.prenom} ${message.auteur.nom}</span>
                    <span class="direct-chat-timestamp float-right">${message.created_at}</span>
                </div>
                <img class="direct-chat-img" src="${message.auteur.image}" alt="Profil">
                <div class="direct-chat-text">${message.contenu}</div>
            </div>`;
        document.getElementById('chatMessages').appendChild(messageDiv);
    });
  }

  </script>
</body>
</html>