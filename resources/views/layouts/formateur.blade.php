<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <!-- Bootstrap CSS & JS -->
            <link rel="stylesheet" href="css/bootstrap.min.css"> 
    <link rel="stylesheet" href="css/all.min.css">
    <script src="js/bootstrap.bundle.min.js" ></script>
                  <!-- END Bootstrap -->
       <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- IonIcons --> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">          
        <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="css/all.css">

                  <!-- additional  CSS  -->
    <link rel="stylesheet" href="/css/style.css">
                 <!-- END additional CSS -->
    <title>Instructeurs</title>
</head>
<body>

    <nav class="navbar navbar-expand-md navbar-dark bg-dark p-0 sticky-md-top">
        <div class="container-fluid ">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-theme="dark" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
                <ul class="navbar-nav me-auto mb-lg-0 text-center">
                <li class="nav-item me-4">
                    <a class="nav-link active fs-3" aria-current="page" href="{{route('Accueil')}}"><img src = "img/TeachSpace.png" class=" img-circle img-fluid img-thumbnail me-4" 
                              alt="Logo"  style="height: 40px;"></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('videopubliée')}}">Vidéos publiées</a>
                </li>
   
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Formations
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#">En cours</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Terminées</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('listcollaborators')}}">Collaborateurs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('userview')}}"> Espace utilisateur </a>
                </li>
                
                </ul>
                <button class="btn me-5 "> <a href="{{route('chatpublic')}}" class="text-light fs-5" data-bs-toggle="tooltip" data-bs-placement="right" title="Chat en direct">
                    <i class="bi bi-chat-left-text"></i></a></button>
                </div>
                <div class="me-5">
                    <form class=" d-flex input-group ">
                            <input class="form-control  " id="search-input" type="search" placeholder=" Rechercher " aria-label="Search">
                            <button class="  input-group-text fs-5 fw-bold pe-3 ps-3" type="submit" id="searchBtn" data-bs-toggle="tooltip" data-bs-placement="right" title="Rechercher"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                
                <!--   Profile -->
                <div class="dropdstart d-md-flex">
                <img src="{{Auth::user()->Image!=='' ? Storage::url(Auth::user()->Image) : asset('/img/logo_user.jpeg')}}" alt="profil"  class=" img-thumbnail" style="height: 50px ;border-radius:50%; width: 50px;" data-bs-toggle="dropdown" aria-expanded="false">
                
                <ul class="dropdown-menu dropdown-menu-md-end ">
                    <li class="dropdown-item fw-bold bg-gray" >{{ (Auth::user()->nom)}} {{(Auth::user()->prénom)}}</li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{route('profile.edit')}}">Modifier</a></li>
                    <li><a class="dropdown-item" href="{{route('change-password')}}">Changer mon mot de passe</a></li>
                    <li><a class="dropdown-item fw-bold" href="{{route('logout')}}">Se déconnecter</a></li>
                </ul>
            </div>
                <!--   fin profile -->

            </div> 
    </nav>
    <div class="row p-2" style="height: 70rem;">
        
        <div class="col-2">
            <p class="bg-primary text-center text-light">Liens utils</p>

            <div class="list-group fw-bold">
            <a href="{{route('instructorview')}}" class="list-group-item list-group-item-action text-primary bg-secondary text-light text-center fs-3">Dashbord</a>
                <a href="{{route('addcours')}}" class="list-group-item list-group-item-action text-primary ">Ajouter un cours</a>
                <a href="{{route('addFI')}}" class="list-group-item list-group-item-action text-primary ">Ajouter une formation</a>
                <a href="{{route('addFI')}}" class="list-group-item list-group-item-action text-primary ">Ajouter une inscription</a>
                <a href="{{route('mesdocuments')}}" class="list-group-item list-group-item-action text-primary ">Mes documents</a>
                <a href="{{route('mesformations')}}" class="list-group-item list-group-item-action text-primary ">Mes Formations publiées</a>
                <a href="{{route('instructorfaq')}}" class="list-group-item list-group-item-action text-primary bg-secondary text-light text-center fs-3">FAQ</a>
                
            </div>
            <button class="btn btn-primary m-2 "><a class="fw-bold btn text-light " href="{{route('conference')}}"> <span class="fs-5"> 
                <i class="bi bi-camera-video-fill"></i></span> Réunion</a></button>
        </div>

        <div class="col-10">
        @if (session("error")) 
                <div class="alert alert-danger fw-bold text-center">
                  {{ session("error") }}
                </div>
            @endif

        
        @yield('contentformateur')
        
        </div>

        
    </div>
    @include('partials/footer')
</body>
</html>