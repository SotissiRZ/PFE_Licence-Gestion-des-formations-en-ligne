<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
                            <!-- Bootstrap CSS & JS -->
                            <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/all.min.css">
    <script src="/js/bootstrap.bundle.min.js" ></script>
                            <!-- END Bootstrap -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    
<!-- Jouer une vidéo -->
<div class="row">

            @if(!isset($auteur))
                <div class="alert alert-info" role="alert">
                    Cliquez sur une vidéo pour commencer la lecture.
                </div>
            @else   
                <div class="card col-7 m-0 p-0 " >
                    <div class="card-body   " >
                        <h3 class=" bg-primary  text-light text-center ">Lecture</h3>
                        <div style="width:inherit; ">
                        <video src="{{Storage::url($video->Contenu)}}"  width="100%" style="border-radius: 12px;" controls></video>
                        </div>
                        <div>
                            <h4>{{$video->Titre}}</h4>
                            <div class="row">
                            <div class=" col-5">
                                <div class="col">
                                    <img src="{{Storage::url($auteur->Image)}}" alt="auteur" style="border-radius: 50px;" width="40px" height="40px">
                                    <span class="direct-chat-name "><b>{{$auteur->nom}} {{$auteur->prénom}}</b></span><br>
                                    <span class="direct-chat-timestamp float-right">Puliée : {{ $video->created_at->format('d M Y H:i') }}</span>
                                </div>
                                
                            </div>
                            <h5 class="col-4"><i class="bi bi-eye"></i><span class="fs-6"> 1354</span></h5>
                            <h5 class="text-danger col-3"><i class="bi bi-suit-heart-fill"></i><span class="fs-6"> 987</span></h5> 

                            </div>
                            <p class="text-justify m-3"> {{$video->Description}}</p>

                            <div class="container m-2">
    
                                <section id="commentform" class="m-2">
                                    <div class="row">
                                        <div class="col-1 justify-content-center">
                                        <img class="img " src="{{Storage::url(Auth::user()->Image)}}" alt="Profil" width="40px" height="40px" style="border-radius: 50%;">
                                        </div>
                                        <!--ajout d'un  commentaire -->
                                        <form class="col-11" method="POST" action="{{ route('commentaire',['video'=>$video]) }}">
                                            @csrf
                                            <input type="hidden" name="video_id" value="{{ $video->id}}">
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
                            <div class="col-4 col-md-10">
                                <a href="{{route('lecteur',['video'=>$tuto])}}" class="video-link">
                                <video  src="{{Storage::url($tuto->Contenu)}}" poster="{{Storage::url($tuto->Miniature)}}" height="80px" style="border-radius: 5px;"></video>
                                </a>
                            </div>
                            <div class="col-8 d-none d-md-flex">
                                <h5> {{$tuto->Titre}}</h5>
                                <p>{{$auteur->nom}} {{$auteur->prénom}}</p>
                            </div>                        
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
</div>
<!-- /Jouer une vidéo -->


    <script>
        // changer la hauteur du champ de saisi automatiquement en fonction du contenu
        const commentTextarea = document.getElementById('commentyield');
        commentTextarea.addEventListener('input', function() {
            this.style.height = '40px'; 
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>  

</body>
</html>