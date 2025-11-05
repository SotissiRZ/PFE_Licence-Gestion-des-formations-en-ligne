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
       <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- IonIcons --> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">          
        <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="css/all.css">

                  <!-- additional  CSS  -->
    <link rel="stylesheet" href="/css/style.css">
                 <!--  Pour la recherche instantannée -->
    <script src="https://cdn.jsdelivr.net/npm/algoliasearch@4.23.3/dist/algoliasearch-lite.umd.js" integrity="sha256-1QNshz86RqXe/qsCBldsUu13eAX6n/O98uubKQs87UI=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/instantsearch.js@4.68.1/dist/instantsearch.production.min.js" integrity="sha256-AEialBwCKmHcqym8j00nCLu/FDy3530TKG9n6okJobM=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/instantsearch.css@8.1.0/themes/reset-min.css" integrity="sha256-2AeJLzExpZvqLUxMfcs+4DWcMwNfpnjUeAAvEtPr0wU=" crossorigin="anonymous">
<!--  Pour les graph -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../css/app.css">
    <title>administrateur</title>
</head>
<body>
    
    <nav class="navbar navbar-expand-md navbar-dark bg-dark p-0 sticky-md-top">
        <div class="container-fluid ">
            <a class="navbar-brand" href="#"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-theme="dark" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarTogglerDemo03">
                <ul class="navbar-nav me-auto mb-lg-0 text-center">
                    <li class="nav-item me-4">
                        <a class="nav-link active fs-3 " aria-current="page" href="{{route('Accueil')}}"><img src = "img/TeachSpace.png" class=" img-circle img-fluid img-thumbnail me-4" 
                                alt="Logo"  style="height: 45px;"></a>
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
                        <a class="nav-link" href="{{route('userview')}}">Espace Utilisateur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('instructorview')}}">Espace instructeur</a>
                    </li>
                    
                </ul>
                <div>
                <button class="btn me-5 "> <a href="{{route('chatpublic')}}" class="text-light fs-5" data-bs-toggle="tooltip" data-bs-placement="right" title="Chat en direct">
                    <i class="bi bi-chat-left-text"></i></a></button>
                </div>
                <div class="me-5">
                    <form class=" d-flex input-group " method="get" action="{{ route('searchAdmin') }}">
                            <input class="form-control  " id="search-input" type="search" name="query" placeholder=" Rechercher " aria-label="Search">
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

    <div class="row " >
        <div class="col-2 bg-dark mt-1">
        <div class="row justify-center m-2">

            <div class="col-12 m-2 bg-white text-center">
                <a href="{{route('adminview') }}" class="fw-bold fs-3" style="text-decoration: none;">Dashboard</a>
            </div>

            <div class="col-6 text-center p-1">
                <a href="{{ route('listUser')}} " class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="right" title="Utilisateur standard">
                <span class="fs-3 text-light"><i class="bi bi-person-circle "></i></span>
                </a>
                
            </div>
            <div class="col-6 text-center p-1">
                <a href=" {{ route('listInstructor')}}" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="right" title="Instructeurs">
                <span class="fs-3 text-light"><i class="bi bi-person-plus-fill"></i></span>
                </a>
                      
            </div>
            <div class="col-6 text-center p-1">
                <a href=" {{route('listVideo')}}" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="right" title="Tutoriels">
                <span class="fs-3 text-light"><i class="bi bi-microsoft"></i></span>
                </a>
            </div>
            <div class="col-6 text-center p-1">
                <a href=" {{route('listPdf')}}" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="right" title="PDFs">
                <span class="fs-3 text-light"><i class="bi bi-file-earmark-word-fill"></i></span>
                </a>
            </div>
            
            <div class="col-6 text-center p-1">
            <a href="{{route('contactus')}} " class="btn btn-secondary position-relative" data-bs-toggle="tooltip" data-bs-placement="right" title="Messages (conactez-nous)">
                <span class="fs-3 text-light "><i class="bi bi-envelope-arrow-down-fill"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge fs-6 rounded-pill bg-danger">{{$nb_Newmessages}}</span></span>
                </a>
            </div>
            <div class="col-6 text-center p-1" > 
                 <a href=" " class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="right" title="Transactions">
                <span class="fs-3 text-light"><i class="bi bi-briefcase-fill"></i></span>
                </a>
            </div>

            

            <div class="col-12 m-2 bg-white text-center">
                <a href="{{route('addadmin')}} " class="fw-bold " style="text-decoration: none;">Ajouter un admin</a>
            </div>
            <div class="col-12 m-2 bg-white text-center">
                <a href=" {{route('addinstructor')}}" class="fw-bold" style="text-decoration: none;">Ajouter un instructeur</a>
            </div>
            <div class="col-12 m-2 bg-white text-center">
                <a href=" {{route('Gestionformation')}}" class="fw-bold" style="text-decoration: none;">Liste des formations</a>
            </div> 
            <div class="col-12 m-2 bg-white text-center">
                <a href=" {{route('listAdmin')}}" class="fw-bold" style="text-decoration: none;">Administrateurs</a>
            </div>                                                                                
            <div class="col-12 m-2 bg-white text-center">
                <a href=" {{route('adminfaq')}}" class="fw-bold fs-1" style="text-decoration: none;">FAQ</a>
            </div>

            

        </div>


    </div>


    <div class="col-10 p-2">
        
        @if($errors->any())
        @foreach($errors->all() as $error)
        <div class="text-red">
            {{$error}}
        </div>
        @endforeach 
        @endif

                @if (session("successDelete")) 
                    <div class="alert alert-success">
                    {{ session("successDelete") }}
                    </div>
                @endif
        <div>

        </div>
    <div id="app">
        <search-component></search-component>
    </div>
    <script src="../../js/app.js"></script>
        @yield("contentadministrateur")

    </div>
</div>
   

    @include('partials/footer')


</body>
</html>
