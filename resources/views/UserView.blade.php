@extends("layouts.utilisateur")

@section('contentutilisateur')

    <div class="justify-content-around" >
        <div id="app">
            <ais-instant-search index-name="ikea" v-bind:search-client="searchClient">
            <!-- regular Vue InstantSearch app inside -->
            </ais-instant-search>
        </div>

        @if(!isset($auteur))
            <div id="standard " class=" row justify-content-around">
                <div class="col-11"  >
                    <div class="row">
                        <!-- cours vidéo -->               
                        <div class="card col-md-9 "  style="height: 700px; overflow:scroll">
                            <div class="card-body m-0 p-0 text-center " >
                                <h3 class=" bg-primary  text-light ">Tutoriels</h3>
                                
                                <!-- Condition pour afficher soit les résultats de recherche, soit les vidéos initiales -->
                                @if($query)
                                    <div class="row justify-content-center justify-content-md-between" >
                                        @foreach($videos as $video)
                                        <div class="col-10 col-md-6 col-lg-4  p-1" style="height: 27rem;">
                                            <div id="videoplay" class="card m-0   justify-content-center" style="width: 99%; height:100%">
                                            @if($video->Catégorie==='payant' && !Auth::user()->isPremium())
                                            <a href="{{route('InvitPremium')}}" class="">
                                                <video id="player" src="{{Storage::url($video->Contenu)}}" controlsList="nodownload" type="video/mp4" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px" style="border-radius: 10px;"></video>
                                            </a>
                                            @else
                                            <a href="{{route('lecteur',['video'=>$video])}}" class="">
                                                <video id="player" src="{{Storage::url($video->Contenu)}}" controlsList="nodownload" type="video/mp4" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px"  controls style="border-radius: 10px;"></video>
                                            </a>
                                            @endif
                                            
                                            <div class="card-body " style=" height:55%;">
                                                    <h5 class="card-title text-start">{{$video->Titre}}</h5>
                                                    <p class="card-text text-start">{{$video->Domaine}}</p>
                                                    <div class="row">
                                                        <p class="col-6">Catégorie :<span class="text-danger "> {{$video->Catégorie}}</span> </p>
                                                        <p class="col-6 text-secondary "><span> {{$video->Niveau}}</p>
                                                    </div>
                                                    <div class="row">
                                                        <h5 class="col-4"><i class="bi bi-eye"></i><span class="fs-6"> {{$video->views}} </span></h5>
                                                        @if($video->Catégorie==='payant' && !Auth::user()->isPremium())
                                                            <h5 class="text-danger col-4 "><a class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }} like"  id="like-button" href="{{route('InvitPremium')}}" style="text-decoration: none;">
                                                            <i class="bi bi-suit-heart-fill"></i></a><span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>
                                                            <span class="col-4"><a class="text-dark" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;"> <i class="bi bi-chat-left-dots"></i> </a><span class="fs-6"> 
                                                            {{ $video->comments->count() }}
                                                            </span></span> 
                                                        @else
                                                            <h5 class="text-danger col-4 "><a class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }} like"  id="like-button" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;">
                                                            <i class="bi bi-suit-heart-fill"></i></a><span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>
                                                            <span class="col-4"><a class="text-dark" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;"> <i class="bi bi-chat-left-dots"></i> </a><span class="fs-6"> 
                                                            {{ $video->comments->count() }}
                                                            </span></span> 
                                                        @endif 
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
                                @elseif($filter)
                                    <div class="row justify-content-center justify-content-md-between" >
                                        @foreach($videos as $video)
                                        <div class="col-10 col-md-6 col-lg-4  p-1" style="height: 27rem;">
                                            <div id="videoplay" class="card m-0   justify-content-center" style="width: 99%; height:100%">
                                            @if($video->Catégorie==='payant' && !Auth::user()->isPremium())
                                            <a href="{{route('InvitPremium')}}" class="">
                                                <video id="player" src="{{Storage::url($video->Contenu)}}" controlsList="nodownload" type="video/mp4" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px" style="border-radius: 10px;"></video>
                                            </a>
                                            @else
                                            <a href="{{route('lecteur',['video'=>$video])}}" class="">
                                                <video id="player" src="{{Storage::url($video->Contenu)}}" controlsList="nodownload" type="video/mp4" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px"  controls style="border-radius: 10px;"></video>
                                            </a>
                                            @endif
                                            
                                            <div class="card-body " style=" height:55%;">
                                                    <h5 class="card-title text-start">{{$video->Titre}}</h5>
                                                    <p class="card-text text-start">{{$video->Domaine}}</p>
                                                    <div class="row">
                                                        <p class="col-6">Catégorie :<span class="text-danger "> {{$video->Catégorie}}</span> </p>
                                                        <p class="col-6 text-secondary "><span> {{$video->Niveau}}</p>
                                                    </div>
                                                    <div class="row">
                                                        <h5 class="col-4"><i class="bi bi-eye"></i><span class="fs-6"> {{$video->views}} </span></h5>
                                                        @if($video->Catégorie==='payant' && !Auth::user()->isPremium())
                                                            <h5 class="text-danger col-4 "><a class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }} like"  id="like-button" href="{{route('InvitPremium')}}" style="text-decoration: none;">
                                                            <i class="bi bi-suit-heart-fill"></i></a><span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>
                                                            <span class="col-4"><a class="text-dark" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;"> <i class="bi bi-chat-left-dots"></i> </a><span class="fs-6"> 
                                                            {{ $video->comments->count() }}
                                                            </span></span> 
                                                        @else
                                                            <h5 class="text-danger col-4 "><a class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }} like"  id="like-button" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;">
                                                            <i class="bi bi-suit-heart-fill"></i></a><span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>
                                                            <span class="col-4"><a class="text-dark" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;"> <i class="bi bi-chat-left-dots"></i> </a><span class="fs-6"> 
                                                            {{ $video->comments->count() }}
                                                            </span></span> 
                                                        @endif  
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
                                @else
                                    <div class="row justify-content-center justify-content-md-between" >
                                        @foreach($videos as $video)
                                        <div class="col-10 col-md-6 col-lg-4  p-1" style="height: 27rem;" style="border-radius: 10px;">
                                            <div id="videoplay" class="card m-0   justify-content-center" style="width: 99%; height:100%" style="border-radius: 10px;">
                                            @if($video->Catégorie==='payant' && !Auth::user()->isPremium())
                                            <a href="{{route('InvitPremium')}}" class="">
                                                <video id="player" src="{{Storage::url($video->Contenu)}}" controlsList="nodownload" type="video/mp4" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px" style="border-radius: 10px;"></video>
                                            </a>
                                            @else
                                            <a href="{{route('lecteur',['video'=>$video])}}" class="">
                                                <video id="player" src="{{Storage::url($video->Contenu)}}" controlsList="nodownload" type="video/mp4" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px"  controls style="border-radius: 10px;"></video>
                                            </a>
                                            @endif
                                            
                                                <div class="card-body " style=" height:55%;">
                                                    <h5 class="card-title text-start">{{$video->Titre}}</h5>
                                                    <p class="card-text text-start">{{$video->Domaine}}</p>
                                                    <div class="row">
                                                        <p class="col-6">Catégorie :<span class="text-danger "> {{$video->Catégorie}}</span> </p>
                                                        <p class="col-6 text-secondary "><span> {{$video->Niveau}}</p>
                                                    </div>
                                                    <div class="row" >
                                                    <h5 class="col-4"><i class="bi bi-eye"></i><span class="fs-6"> {{$video->views}} </span></h5>
                                                        @if($video->Catégorie==='payant' && !Auth::user()->isPremium())
                                                            <h5 class="text-danger col-4 "><a class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }} like"  id="like-button" href="{{route('InvitPremium')}}" style="text-decoration: none;">
                                                            <i class="bi bi-suit-heart-fill"></i></a><span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>
                                                            <span class="col-4"><a class="text-dark" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;"> <i class="bi bi-chat-left-dots"></i> </a><span class="fs-6"> 
                                                            {{ $video->comments->count() }}
                                                            </span></span> 
                                                        @else
                                                            <h5 class="text-danger col-4 "><a class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }} like"  id="like-button" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;">
                                                            <i class="bi bi-suit-heart-fill"></i></a><span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>
                                                            <span class="col-4"><a class="text-dark" href="{{route('lecteur',['video'=>$video])}}" style="text-decoration: none;"> <i class="bi bi-chat-left-dots"></i> </a><span class="fs-6"> 
                                                            {{ $video->comments->count() }}
                                                            </span></span> 
                                                        @endif  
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
                                    <div class="d-flex justify-content-around">{{$videos->links('pagination::Bootstrap-4')}}</div>  
                                @endif      
                                
                            </div> 
                                        
                        </div>
                        <!-- Cours PDF -->
                        <div class=" card col-md-3   ">
                            <div class="card-body m-0 p-0 text-center justify-content-center">
                                <h3 class="bg-info text-light">Cours en PDF</h3>
                                <div class="card" >
                                    <div class="card-header fw-bold">
                                        Documents
                                    </div>
                                    <ul class="list-group list-group-flush text-start">
                                        @if($query)
                                            @foreach( $docs as $doc )
                                                @if($doc->Catégorie==='payant')
                                                    @if(!Auth::user()->isPremium())
                                                        <li class="list-group-item nav-link"><a href="{{route('InvitPremium')}}"><span class="text-warning"><i class="bi bi-gem"></i></span> {{$doc->Titre}}</a></li>
                                                    @else
                                                     <li class="list-group-item nav-link"><a href="{{Storage::url($doc->Contenu)}}" target="_blank"><span class="text-warning"><i class="bi bi-gem"></i></span> {{$doc->Titre}}</a></li>
                                                    @endif
                                                @else
                                                    <li class="list-group-item nav-link"><a href="{{Storage::url($doc->Contenu)}}" target="_blank">{{$doc->Titre}}</a></li>
                                                @endif
                                            @endforeach
                                        @elseif($filter)
                                            @foreach( $docs as $doc )
                                                @if($doc->Catégorie==='payant')
                                                    @if(!Auth::user()->isPremium())
                                                        <li class="list-group-item nav-link"><a href="{{route('InvitPremium')}}"><span class="text-warning"><i class="bi bi-gem"></i></span> {{$doc->Titre}}</a></li>
                                                    @else
                                                     <li class="list-group-item nav-link"><a href="{{Storage::url($doc->Contenu)}}" target="_blank"><span class="text-warning"><i class="bi bi-gem"></i></span> {{$doc->Titre}}</a></li>
                                                    @endif
                                                @else
                                                    <li class="list-group-item nav-link"><a href="{{Storage::url($doc->Contenu)}}" target="_blank">{{$doc->Titre}}</a></li>
                                                @endif
                                            @endforeach
                                        @else
                                            @foreach( $docs as $doc )
                                                @if($doc->Catégorie==='payant')
                                                    @if(!Auth::user()->isPremium())
                                                        <li class="list-group-item nav-link"><a href="{{route('InvitPremium')}}"><span class="text-warning"><i class="bi bi-gem"></i></span> {{$doc->Titre}}</a></li>
                                                    @else
                                                     <li class="list-group-item nav-link"><a href="{{Storage::url($doc->Contenu)}}" target="_blank"><span class="text-warning"><i class="bi bi-gem"></i></span> {{$doc->Titre}}</a></li>
                                                    @endif
                                                @else
                                                    <li class="list-group-item nav-link"><a href="{{Storage::url($doc->Contenu)}}" target="_blank">{{$doc->Titre}}</a></li>
                                                @endif
                                            @endforeach
                                        @endif
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Formation -->
                
                <!--   Liste des formations user -->

                <div class="card-body m-3 p-0 text-center " >
                    <h3 class=" bg-danger  text-light ">Formations Interactives</h3>
                    
                    
                        <div id="formationCarousel" class="carousel slide">
                                @php $chunkedFormations = $formations->chunk(4); @endphp
                            <div class="carousel-indicators text-danger">
                                
                                @foreach($chunkedFormations as $key => $chunk)
                                    <button data-bs-target="#formationCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key === 0 ? 'active' : '' }} text-red"></button>
                                @endforeach
                            
                            </div>
                            <div class="carousel-inner">
                            @foreach($chunkedFormations as $key => $chunk)
                            <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                <div class="row">
                                @if($query)
                                    <div class="row  justify-content-md-between m-3" >
                                        @foreach($chunk as $formation)
                                            <div class="col-10 col-md-6 col-lg-3  p-2" style="height: 400px; border-radius: 10px;">
                                                <div class="card m-0   justify-content-center" style="width: 99%; height:100%">
                                                <img src="{{Storage::url($formation->Image)}}" alt="Imade d'illustration" height="140px" style="border-radius: 10px;">
                                                    <div class="card-body " style=" height:55%;">
                                                    <h4 class="card-text text-start"><span class="text-danger "> Domaine :</span> {{$formation->Domaine}}</h4>
                                                        <h5 class="card-title text-start">{{$formation->Titre}}</h5>
                                                        <p class="card-text text-start"><span>Nombre de séances :</span> {{$formation->Nb_séances}}</p>
                                                        <span class="m-2">
                                                            <a href="{{ Storage::url($formation->programme) }}" download class=" btn btn-primary"><i class="bi bi-download"></i> programme</a>
                                                        </span>
                                                        <div class="row d-flex " style="height:20px;">
                                                            <p class="btn-warning  text-light fw-bold ">{{$formation->Prix}} <span class=" ">$</span></p>
                                                            <p class="btn btn-primary "><a href="{{route('inscriptionF',['id' => $formation->id])}}" class="nav-link fw-bold text-light ">S'inscrire</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach                                                                       
                                    </div>
                                @elseif($filter)
                                    <div class="row  justify-content-md-between m-3" >
                                        @foreach($chunk as $formation)
                                            <div class="col-10 col-md-6 col-lg-3  p-2" style="height: 400px; border-radius: 10px;">
                                                <div class="card m-0   justify-content-center" style="width: 99%; height:100%">
                                                <img src="{{Storage::url($formation->Image)}}" alt="Imade d'illustration" height="140px" style="border-radius: 10px;">
                                                    <div class="card-body " style=" height:55%;">
                                                    <h4 class="card-text text-start"><span class="text-danger "> Domaine :</span> {{$formation->Domaine}}</h4>
                                                        <h5 class="card-title text-start">{{$formation->Titre}}</h5>
                                                        <p class="card-text text-start"><span>Nombre de séances :</span> {{$formation->Nb_séances}}</p>
                                                        <span class="m-2">
                                                            <a href="{{ Storage::url($formation->programme) }}" download class=" btn btn-primary"><i class="bi bi-download"></i> programme</a>
                                                        </span>
                                                        <div class="row d-flex " style="height:20px;">
                                                            <p class="btn-warning  text-light fw-bold ">{{$formation->Prix}} <span class=" ">$</span></p>
                                                            <p class="btn btn-primary "><a href="{{route('inscriptionF',['id' => $formation->id])}}" class="nav-link fw-bold text-light ">S'inscrire</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach                                                                       
                                    </div>
                                @else
                                    <div class="row  justify-content-md-between m-3" >
                                    @foreach($chunk as $formation)
                                        <div class="col-10 col-md-6 col-lg-3  p-2" style="height: 450px;border-radius: 10px;">
                                            <div class="card m-0   justify-content-center" style="width: 99%; height:100%">
                                            <img src="{{Storage::url($formation->Image)}}" alt="Imade d'illustration" height="140px" style="border-radius: 10px;">
                                                <div class="card-body " style=" height:55%;">
                                                <h4 class="card-text text-start"><span class="text-danger "> Domaine :</span> {{$formation->Domaine}}</h4>
                                                    <h5 class="card-title text-start">{{$formation->Titre}}</h5>
                                                    <p class="card-text text-start"><span>Nombre de séances :</span> {{$formation->Nb_séances}}</p>
                                                    <span class="m-2">
                                                        <a href="{{ Storage::url($formation->programme) }}" download class=" btn btn-primary"><i class="bi bi-download"></i> programme</a>
                                                    </span>
                                                    <div class="row d-flex " style="height:20px;">
                                                        <p class="btn-warning  text-light fw-bold ">{{$formation->Prix}} <span class=" ">$</span></p>
                                                        <p class="btn btn-primary "><a href="{{route('inscriptionF',['id' => $formation->id])}}" class="nav-link fw-bold text-light ">S'inscrire</a></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach                                                                      
                                    </div>
                                @endif
                                </div>
                            </div>
                            @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#formationCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon fs-1" aria-hidden="true"><i class="bi bi-caret-left-fill"></i></span>
                            <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next " type="button" data-bs-target="#formationCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon fs-1 " aria-hidden="true"><i class="bi bi-caret-right-fill"></i></span>
                            <span class="visually-hidden">Next</span>
                            </button>
                        </div>

                </div> 
                <!-- Formation_fin -->
            </div>
        @else  
            <div id="player" class="m-5 mt-2">           
                <!-- Jouer une vidéo -->
                <div class="row">
    
                                <div class="card col-7 m-0 p-0 " >
                                    <div class="card-body   " >
                                        <h3 class=" bg-primary  text-light text-center ">Lecture</h3>
                                        <div style="width:inherit; ">
                                        <video id="player" src="{{Storage::url($video->Contenu)}}"  width="100%" style="border-radius: 12px;" controls></video>
                                        </div>
                                        <div>
                                            <h4>{{$video->Titre}}</h4>
                                            <div class="row">
                                            <div class=" col-5">
                                                <div class="col">
                                                    <img src="{{Storage::url($auteur->Image)}}" alt="auteur" style="border-radius: 50px;" width="40px" height="40px">
                                                    <span class="direct-chat-name "><b>{{$auteur->nom}} {{$auteur->prénom}}</b></span><br>
                                                    <span class="direct-chat-timestamp float-right">Publiée : {{ $video->created_at->format('d M Y H:i') }}</span>
                                                </div>
                                                
                                            </div>
                                            <h5 class="col-4"><i class="bi bi-eye"></i> <span class="fs-6"> {{$video->views}}</span></h5> 
                                            <h5 class="text-danger col-3 video-stats"><button class="{{ Auth::user()->likes->contains(['cours_id'=>$video->id]) ? 'liked' : '' }}"  id="like-button" data-video-id="{{ $video->id}}" style="border-style: none;"><i class="bi bi-suit-heart-fill"></i></button>
                                            <span class="fs-6" id="likes-count"> {{$video->likes()->count()}} </span></h5>

                                            </div>
                                            <p class="text-justify m-3"> {{$video->Description}}</p>

                                            <div class="container m-2">
                    
                                                <section id="commentform" class="m-2">
                                                    <div class="row">
                                                        <div class="col-1 justify-content-center">
                                                        <img class="img " src="{{Storage::url(Auth::user()->Image)}}" alt="Profil" width="40px" height="40px" style="border-radius: 50%;">
                                                        </div>
                                                        @if ($errors->any())
                                                        <ul>
                                                            @foreach($errors->all() as $error)
                                                            <li class="alert alert-danger">{{$error}}</li>
                                                            @endforeach
                                                        </ul>
                                                        @endif
                                                        <!--ajout d'un  commentaire -->
                                                        <form class="col-11" method="POST" action="{{ route('commentaire',['video'=>$video])}}">
                                                            @csrf
                                                            <input type="hidden" name="video_id" value="{{$video->id}}">
                                                            <textarea id="commentyield" name="content" required placeholder="Ajouter un commentaire..."></textarea>
                                                            <div class="col justify-content-between d-flex">
                                                                <button class="btn btn-light commentbtn" type="reset">Annuler</button>
                                                                <button class="btn btn-light commentbtn" type="submit">Ajouter un commentaire</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </section>
                                                <section id="head">
                                                    <b class="fs-4">{{$nbComment }} commentaires</b>
                                                </section>
                                                <section id="commentlist">
                                                    <!-- liste des commentaires -->
                                                    @foreach($comments as $comment)
                                                        <div class="comment m-2">
                                                             
                                                            <div class="row">
                                                                <div class="col-1">
                                                                <img class="" src="{{Storage::url($comment->user->Image)}}" alt="Profil" width="40px" height="40px" style="border-radius: 50%;">
                                                                </div>
                                                                <div class="col-11">
                                                                    <div class="direct-chat-infos clearfix">
                                                                        <span class="direct-chat-name float-left fw-bold">{{ $comment->user->nom }} {{ $comment->user->prénom }}</span>
                                                                        <span class="direct-chat-timestamp float-right">{{ $comment->created_at->format('d M Y H:i') }}</span>
                                                                    </div>
                                                                    {{ $comment->Contenu }}
                                                                    <div class=" row justify-content-center"><button class="btn btn-light commentbtn "  type="reset" style="width: min-content;">Répondre</button></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </section>
                                            </div>                            
                                        </div>
                                        
                                    </div>
                                </div>

                                <div class="card col-5  p-0 d-flex">
                                    <div class="card-body  " >
                                        <h4 class=" bg-primary  text-light text-center">Tutoriels du domaine</h4>
                                        
                                        @foreach($tutoriels as $tuto)
                                        <div class="row ">
                                            <div class="col-4">
                                                <a href="{{route('lecteur',['video'=>$tuto])}}" class="video-link">
                                                <video  src="{{Storage::url($tuto->Contenu)}}" poster="{{Storage::url($tuto->Miniature)}}" height="80px" style="border-radius: 5px;"></video>
                                                </a>
                                            </div>
                                            <div class="col-8">
                                                <h5> {{$tuto->Titre}}</h5>
                                                <p>{{$auteur->nom}} {{$auteur->prénom}}</p>
                                            </div>                        
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                </div>
                <!-- /Jouer une vidéo -->       
            </div>
        @endif
    </div>


    <!-- Plyr JavaScript -->
    <script src="https://cdn.plyr.io/3.6.8/plyr.polyfilled.js"></script>

    <!-- Initialisation de Plyr -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const players = Plyr.setup('#player');
        });
    </script>

     <script>
        // Initialisation des popovers Bootstrap
        var popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
        popovers.forEach(function (popover) {
            new bootstrap.Popover(popover);
        });
     </script>
     <script>
            document.addEventListener('DOMContentLoaded', function () {
                var myCarousel = new bootstrap.Carousel(document.getElementById('formationCarousel'), {
                    interval: false // Pour désactiver le défilement automatique
                });
            });
    </script>
     <!-- bloquer le clic droit -->
    <script>
        //document.addEventListener('contextmenu', event => event.preventDefault());

        document.addEventListener('DOMContentLoaded', () => {
        const player = new Plyr('#player', {
            controls: [   'play-large', // The large play button in the center
            'rewind', // Rewind by the seek time (default 10 seconds)
            'play', // Play/pause playback
            'fast-forward', // Fast forward by the seek time (default 10 seconds)
            'progress', // The progress bar and scrubber for playback and buffering
            'current-time', // The current time of playback
            'duration', // The full duration of the media
            'mute', // Toggle mute
            'volume', // Volume control
            'captions', // Toggle captions
            'settings', // Settings menu
            'pip', // Picture-in-picture (currently Safari only)
            'airplay', // Airplay (currently Safari only)
            'download', // Show a download button with a link to either the current source or a custom URL you specify in your options
            'fullscreen' // Toggle fullscreen
        ],
        });
        });
    </script>

    <script>
        // changer la hauteur du champ de saisi automatiquement en fonction du contenu
        const commentTextarea = document.getElementById('commentyield');
        commentTextarea.addEventListener('input', function() {
            this.style.height = '40px'; 
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>
      <!-- Script JavaScript pour gérer le clic sur le bouton de like -->
      <script>
      document.getElementById('like-button').addEventListener('click', function() {
        var videoId = this.getAttribute('data-video-id');

        fetch('/liker' ,{
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ video_id: videoId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.liked) {
                this.classList.add('liked');
            } else {
                this.classList.remove('liked');
            }
            document.getElementById('likes-count').textContent = data.likesCount;
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
</script>
    <style>
        
        
        #like-button.liked {
            color: red;
        }
        .like{
            color: red;
        }
    </style>
    
@endsection