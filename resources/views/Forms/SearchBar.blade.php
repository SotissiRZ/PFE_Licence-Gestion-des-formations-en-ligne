@extends("layouts.utilisateur")

@section('contentutilisateur')
    <div class="row justify-content-around" >

        <div class="col-2 d-none d-lg-grid " >
            
            <div>
                <p class="bg-primary text-light fs-5 fw-bold text-center">Filtre</p>
                <ul class="list-group flex-column">
                
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('bureautique')}}">Bureautique</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('infographie')}}">Infographie</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('modelisation')}}">Modélisation</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('programmation')}}">Programmation</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('bd')}}">Base de données</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('gp')}}">Gestion de projet</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('reseau')}}">Réseau informatique</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('devweb')}}">Développement web</a>
                    </li>
                    <li class="list-group-item">
                        <a class="nav-link" href="{{route('devmobile')}}">Développement mobile</a>
                    </li>
                    
                </ul>
            </div>


        </div>
        <div class="col-10">
            <div class="row">
            <input type="text" id="search-input" class="form-control mb-3" placeholder="Rechercher...">
                <!-- Cours vidéo -->
                <div class="card col-md-9" style="height: 700px; overflow: scroll">
                    <div class="card-body m-0 p-0 text-center">
                        <h3 class="bg-primary text-light">Tutoriels</h3>
                        <div class="row justify-content-center justify-content-md-between" id="videos-container">
                            <!-- Contenu des vidéos -->
                            @foreach($videos as $video)
                            <div class="col-10 col-md-6 col-lg-4 p-1" style="height: 25rem;">
                                <div class="card m-0 justify-content-center" style="width: 99%; height:100%">
                                    <video src="{{Storage::url($video->Contenu)}}" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px" controls></video>
                                    <div class="card-body" style="height: 55%;">
                                        <h5 class="card-title text-start">{{$video->Titre}}</h5>
                                        <p class="card-text text-start">{{$video->Domaine}}</p>
                                        <div class="row">
                                            <p class="col-6">Catégorie :<span class="text-danger "> {{$video->Catégorie}}</span> </p>
                                            <p class="col-6 text-secondary "><span> {{$video->Niveau}}</p>
                                        </div>
                                        <div class="row">
                                            <h5 class="col-4"><i class="bi bi-eye"></i><span class="fs-6"> 1354</span></h5>
                                            <h5 class="text-danger col-4"><i class="bi bi-suit-heart-fill"></i><span class="fs-6"> 987</span></h5>
                                            <h5 class="col-4"><i class="bi bi-chat-left-dots"></i> <span class="fs-6"> 29</span></h5>  
                                        </div>
                                        <button type="button" class="btn btn-primary" 
                                            data-bs-toggle="popover" data-bs-placement="top"
                                            data-bs-title="{{$video->Titre}}"
                                            data-bs-content="{{$video->Description}}">
                                            Lire la description                                      
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex justify-content-around">{{$videos->links('pagination::Bootstrap-4')}}</div>                
                </div>

                <!-- Cours PDF -->
                <div class=" card col-md-3">
                    <div class="card-body m-0 p-0 text-center justify-content-center">
                        <h3 class="bg-info text-light">Cours en PDF</h3>
                        <div class="card" id="docs-container">
                            <div class="card-header fw-bold">
                                Documents
                            </div>
                            <ul class="list-group list-group-flush">
                                <!-- Contenu des cours en PDF -->
                                @foreach( $docs as $doc )
                                <li class="list-group-item"><a href="{{Storage::url($doc->Contenu)}}" target="_blank">{{$doc->Titre}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Formation -->
        
        <!-- Formation_fin -->
    </div>
     <script>
        // Initialisation des popovers Bootstrap
        var popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
        popovers.forEach(function (popover) {
            new bootstrap.Popover(popover);
        });
     </script>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
     <script src="/js/search.js"></script>

@endsection