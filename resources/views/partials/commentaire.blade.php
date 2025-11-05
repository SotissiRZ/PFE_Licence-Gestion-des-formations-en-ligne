
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>commenter</title>
    <!-- Bootstrap CSS & JS -->
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/all.min.css">
    <script src="/js/bootstrap.bundle.min.js" ></script>
                  <!-- END Bootstrap -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
         
    <div class="container">
        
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

