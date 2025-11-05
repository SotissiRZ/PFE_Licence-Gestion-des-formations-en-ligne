@extends("layouts.formateur")

@section('contentformateur')
    
    <div id="main-content">
        <h2 class="bg-primary text-center text-light">Tableau de bord</h2>
        <div class="card">
            <div class="card-body row justify-content-around">
                <div class="card col-4" style="width: 10rem;">
                    <div class="card-body bg-primary text-center" style="border-radius: 50%;">
                        <p class="card-text fs-1 fw-bolder text-light">{{$nb_videos}}</p>
                    </div>
                    <h6 class="text-center">Mes vidéos</h6>
                </div>

                <div class="card col-4" style="width: 10rem;">
                    <div class="card-body bg-primary text-center" style="border-radius: 50%;">
                        <p class="card-text fs-1 fw-bolder text-light">{{$nb_docs}}</p>
                    </div>
                    <h6 class="text-center">Mes documents</h6>
                </div>
                <div class="card col-4" style="width: 10rem;">
                    <div class="card-body bg-primary text-center" style="border-radius: 50%;">
                        <p class="card-text fs-1 fw-bolder text-warning">{{$commentCount}}</p>
                        <a href=""><span class="position-absolute top-0 start-100 translate-middle badge fs-6 rounded-pill bg-danger">0</span></a>
                    </div>
                    <h6 class="text-center">Commentaires</h6>
                </div>
                <div class="card col-4" style="width: 10rem;">
                    <div class="card-body bg-primary text-center" style="border-radius: 50%;">
                        <a href="{{route('mes_messages')}}"><p class="card-text fs-1 fw-bolder text-warning ">{{$nb_messages}}</p></a>
                        <a href="{{route('mes_Newmessages')}}"><span class="position-absolute top-0 start-100 translate-middle badge fs-6 rounded-pill bg-danger">{{$nb_Newmessages}}</span></a>
                    </div>
                    <h6 class="text-center">Mes messages</h6>
                </div>
            </div>
        </div>
        <div>
            <div class="row justify-content-around">
                <div class="card col-6">
                    
                    <h5 class="input-group-text fw-bold">Derniers cours publiées</h5>
                    @if($videos->isEmpty())
                        <p>Aucun cours trouvé.</p>
                    @else
                    @foreach($videos as $tuto)
                        <div class="row ">
                            <div class="col-4">
                                <a href="{{route('lecteur',['video'=>$tuto])}}" class="video-link">
                                <video  src="{{Storage::url($tuto->Contenu)}}" poster="{{Storage::url($tuto->Miniature)}}" height="80px" style="border-radius: 5px;"></video>
                                </a>
                            </div>
                            <div class="col-8">
                                <h5 class="text-start"> {{$tuto->Titre}}</h5>
                                <div class="row">
                                    <p class="col-3"><i class="bi bi-eye"></i> {{$tuto->views}}</p>
                                    <p class=" col-3"><i class="bi bi-chat-left-dots"></i>  {{$tuto->comments->count()}}</p>
                                </div>
                            
                            </div>                        
                        </div>
                    @endforeach
                    @endif
                </div>
                <div class="card col-6">
                    <h5 class="input-group-text fw-bold">Commentaires recents</h5>
                    @if($comments->isEmpty())
                        <p>Aucun commentaire trouvé.</p>
                    @else
                    @foreach($comments as $comment)
                        <div class="row ">      
                            <div class="col-9">
                                <div class="comment m-2">                                                           
                                    <div class="row">
                                        <div class="col-2 ">
                                        <img class="" src="{{Storage::url($comment->user->Image)}}" alt="Profil" width="40px" height="40px" style="border-radius: 50%;">
                                        </div>
                                        <div class="col-10 ">
                                            <div class="direct-chat-infos clearfix">
                                                <span class="direct-chat-name float-left fw-bold">{{ $comment->user->nom }} {{ $comment->user->prénom }}</span>
                                                <span class="direct-chat-timestamp float-right">{{ $comment->created_at->format('d M Y H:i') }}</span>
                                            </div>
                                            {{ $comment->Contenu }}
                                            <div class=" row justify-content-center"><button class="btn btn-light commentbtn "  type="button" style="width: min-content;">Répondre</button></div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            <div class="col-3">
                                <a href="{{route('lecteur',['video'=>$comment->video])}}" class="video-link">
                                <video  src="{{ Storage::url($comment->video->Contenu) }}" poster="{{ Storage::url($comment->video->Miniature) }}" height="70px" style="border-radius: 5px;"></video>
                                </a>
                            </div>  <hr>                      
                        </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection