<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
                        <!-- Bootstrap CSS & JS -->
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/all.min.css">
    <script src="/js/bootstrap.bundle.min.js" ></script>
                  <!-- END Bootstrap -->
    <link rel="stylesheet" href="https://cdn.plyr.io/3.6.8/plyr.css" />
       <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- IonIcons --> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">          

                  <!-- additional  CSS  -->
    <link rel="stylesheet" href="/css/style.css">
                 <!-- END additional CSS -->
    <link rel="stylesheet" href="/css/chatStyle.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/algoliasearch@4.23.3/dist/algoliasearch-lite.umd.js" integrity="sha256-1QNshz86RqXe/qsCBldsUu13eAX6n/O98uubKQs87UI=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.plyr.io/3.6.8/plyr.css" />
    <title>Utilisateur | Teaching Space</title>
</head>
<body>


            <!--   Navbar -->
            <div class="sticky-md-top bg-light">
              <nav class="navbar navbar-expand-md navbar-dark bg-dark p-0">
                <div class="container-fluid ">
                    <a class="navbar-brand" href="#"></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-theme="dark" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                      <span class="navbar-toggler-icon "></span>
                    </button>
                    <div class="row justify-content-between p-0  collapse navbar-collapse" id="navbarTogglerDemo03">
                      
                        <ul class="col-md-8 navbar-nav  mb-lg-0 text-center">
                          <li class="nav-item me-4">
                            <a class="nav-link active fs-3" aria-current="page" href="{{route('Accueil')}}"><img src = "/img/TeachSpace.png" class=" img-circle img-fluid img-thumbnail me-4" 
                                alt="Logo"  style="height: 45px;"></a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{route('userview')}}"> Cours </a>
                          </li>
                          
                          <li class="nav-item ">
                            <a class="nav-link " href="{{route('formation')}}"  role="button">
                              Formations
                            </a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{route('listInstructorUser')}}">Instructeurs</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{route('apropos')}}">A propos</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{route('contact')}}">Contactez-nous</a>
                          </li>
                        </ul>
                      
                        <div class="col-md-2 justify-content-end ">
                          <a class=" nav-link text-light fs-3 " href="#"><i class="bi bi-bell-fill"></i>
                          <span class=" top-0 fs-6 start-100 translate-middle badge rounded-pill bg-danger">0 </span>
                          </a>
                        </div>
                        <!--   Profile -->
                        <div class=" col-md-2 dropdstart d-md-flex justify-content-end">
                          <img src="{{Auth::user()->Image!=='' ? Storage::url(Auth::user()->Image) : asset('/img/logo_user.jpeg')}}" alt="profil"  class=" img-thumbnail" style="height: 50px ;border-radius:50%; width: 50px;" data-bs-toggle="dropdown" aria-expanded="false">
                          
                          <ul class="dropdown-menu dropdown-menu-md-end ">
                            <li class="dropdown-item fw-bold bg-gray" >{{ (Auth::user()->nom)}} {{(Auth::user()->prénom)}}</li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{route('souscription')}}">Compte premium</a></li>
                            <li><a class="dropdown-item" href="{{route('profile.edit')}}">Modifier</a></li>
                            <li><a class="dropdown-item" href="{{route('change-password')}}">Changer mon mot de passe</a></li>
                            <li><a class="dropdown-item fw-bold" href="{{route('logout')}}">Se déconnecter</a></li>
                          </ul>
                        </div>
                        <!--   fin profile -->
                      
                  </div> 
              </nav>

                <div class="row  align-items-center m-0 p-1">
                  <div class="col-2  text-center">
                    <a class=" fs-4 " href="{{route('faquser')}}">FAQ</a>
                  </div>
                  <div class="col-5">
                    <form class=" d-flex input-group ">
                            <input class="form-control  " id="search-input" type="search" placeholder="Recherchez ici" aria-label="Search" name="query" method="get" action="{{route('search')}}">
                              <button class="  input-group-text fs-5 fw-bold pe-3 ps-3" type="submit" id="searchBtn" data-bs-toggle="tooltip" data-bs-placement="right" title="Rechercher"><i class="bi bi-search"></i></button>
                    </form>
                    
                  </div>
                  <div class="col-3 d-none d-md-grid d-lg-flex" >  
                    
                              <form  class="row d-flex">
                                <select class="col-8" id="search-input" name="filter" class="form-select" method="get" action="{{route('search')}}">
                                  <option class="dropdown-item" value="">Choisir un domaine</option>
                                  <option class="dropdown-item" value="bureautique">Bureautique</option>
                                  <option class="dropdown-item" value="infographie">Infographie</option>
                                  <option class="dropdown-item" value="modélisation">Modélisation</option>
                                  <option class="dropdown-item" value="programmation">Programmation</option>
                                  <option class="dropdown-item" value="Base de données">Base de données</option>
                                  <option class="dropdown-item" value="gestion de projet">Gestion de projet</option>
                                  <option class="dropdown-item" value="réseau informatique">Réseau informatique</option>
                                  <option class="dropdown-item" value="développement-web">Développement web</option>
                                  <option class="dropdown-item" value="développement-mobile">Développement mobile</option>
                                  
                                </select>
                                <button class="col-3 input-group-text " type="submit" >Filtrer</button>
                              </form>
                  
                    </div>
                
                  <div class="col-2">
                    <button class="btn btn-primary "> <a href="{{route('chatpublic')}}" class="text-light fs-5" data-bs-toggle="tooltip" data-bs-placement="right" title="Chat en direct">
                      <i class="bi bi-chat-left-text"></i></a></button>
                  
                </div>
              </div>
              </div>
            </div>
            @if (session("error")) 
                <div class="alert alert-danger fw-bold text-center">
                  {{ session("error") }}
                </div>
            @endif

    @yield("contentutilisateur")
    @include("partials.footer")

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
     <script src="/js/search.js"></script>

     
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