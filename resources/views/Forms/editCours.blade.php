<!DOCTYPE html>
<html lang="fr">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Mettre à jour un cours</title>
      <link rel="stylesheet" href="/css/formstep.css">

      <!-- IonIcons --> 
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">  
                    <!-- Bootstrap CSS & JS -->
      <link rel="stylesheet" href="/css/bootstrap.min.css">                                                                
      <script src="/js/bootstrap.bundle.min.js" ></script>
              <!-- END Bootstrap -->
              <!-- Font Awesome Library -->
      <link rel="stylesheet" href="/css/all.min.css">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600&family=Open+Sans&display=swap"
      rel="stylesheet">              
  </head>
 
  <body >
    
    

        <!-- Modifier un cours -->
    <div class="col-6 position-absolute top-50 start-50 translate-middle  ">
      <div class="card  ">
        <div class="card-body login-card-body m-0 p-0 opacity-10">
          <p class="login-box-msg bg-primary fs-4 text-white text-center ">Modifier un cours</p> 
                @if(session('successUpdate'))
          <div class="alert alert-success">
              {{session('successUpdate')}}
          </div>

    @endif
          <div class="cc-container opacity-50 ">
              <div class="cc-progress-bar ">
                <div class="step ms-3 ">
                  <div class="bullet">
                    <span><i class="bi bi-info-circle"></i></span>
                    <div class="Ival"><i class="bi bi-check-lg"></i></div>
                  </div>
                </div>
                <div class="step">
                  <div class="bullet">
                    <span><i class="bi bi-film"></i></span>
                    <div class="Ival light"><i class="bi bi-check-lg"></i></div>
                  </div>
                </div>
                <div class="step">
                  <div class="bullet">
                    <span><i class="bi bi-person-workspace"></i></span>
                    <div class="Ival"><i class="bi bi-check-lg"></i></div>
                  </div>
                  
                </div>
              </div>
          
              @if ($errors->any())
              <ul>
                @foreach($errors->all() as $error)
                  <li class="alert alert-danger">{{$error}}</li>
                @endforeach
              </ul>
              @endif
            <div class="form-container ">
              <form action="{{ route('update_cours',['cours'=>$cours->id]) }}" method="POST" enctype="multipart/form-data">
              @csrf
                <input type="hidden" name="_method" value="put">
                  <div class="page slide-page ">
                    <h3 class="title text-warning"> Etape (1/3)</h3>
                    <div class="field">
                      <div class="input-group mb-3">
                      <label class="input-group-text ms-3" for="categorie">Catégorie</label>
                        <select class="block form-select mt-1 me-3 w-full" name="categorie" id="categorie" value="" >
                          <option value="{{ $cours->Catégorie}}" selected>{{ $cours->Catégorie}}</option>
                          <option value="payant">Payant</option>
                          <option value="gratuit">Gratuit</option>
                        </select>
                      </div>
                    </div>
                  
                    <div class="field">
                      <div class="input-group mb-3">
                      <label class="input-group-text ms-3" for="domaine">Domaine</label>
                        <select name="domaine" id="domaine" class="block form-select mt-1 me-3 w-full">
                          <option value="{{ $cours->Domaine}}" selected>{{ $cours->Domaine}}</option>
                          <option value="bureautique">Bureautique</option>
                          <option value="infographie">Infographie</option>
                          <option value="développement-web">Développement web</option>
                          <option value="programmation">Programmation</option>
                          <option value="développement-mobile">Développement mobile</option>
                          <option value="Base de données">Base de données</option>
                          <option value="gestion de projet">Gestion de projet</option>
                          <option value="modélisation">Modélisation</option>
                          <option value="réseau informatique">Réseaux informatiques</option>
                        </select>
                      </div>
                    </div>

                    <div class="field" style="display: none;">
                      <div class="input-group mb-3">
                        <select  class="block form-control mt-1  w-full" name="format" id="type_contenu" class="block form-control mt-1  me-3 ms-3 w-full" >
                          <option value="{{ $cours->Format }}">{{ $cours->Format }}</option>
                          <option value="pdf">PDF</option>
                          <option value="video">Vidéo</option>
                        </select>
                      </div>
                    </div>

                    <div class="field">
                      <div class="input-group mb-3"> 
                      <label class="input-group-text ms-3" for="langue">Langue</label>
                        <select name="langue" class="block form-select mt-1 me-3 w-full" id="langue" >
                          <option value="{{ $cours->Langue }}">{{ $cours->Langue }}</option>
                          <option value="français">Francais</option>
                          <option value="anglais">Anglais</option>
                          <option value="arabe">Arabe</option>
                        </select>
                      </div>
                    </div>

                    <div class="field d-md-flex justify-content-center gap-5  p-3">
                      <button type="reset" class="btn btn-danger mb-1 w-50"> Annuler</button>
                      <button class="firstNext next btn btn-primary w-50">Suivant</button>
                    </div> 
                    <div class="d-grid ">
                        <button class="btn btn-primary" type="button"><a href="{{route('instructorview')}}" class="text-light fw_bolder">Retour à l'accueil</a></button>
                    </div>
                  </div>

                  <div class="page">
                    <h3 class="title text-warning">Etape (2/3)</h3>
                    <div class="field">
                      <div class="input-group mb-3">
                      <label class="input-group-text ms-3" for="titre">Titre </label>
                        <input type="text" class="block form-control mt-1 me-3 w-full" id="titre" placeholder="Enter le titre du cours" name="titre" value="{{ $cours->Titre }}">
                      </div>
                    </div>
                    
                    <div class="field" id="champ_miniature" >
                      <div class="input-group mb-3">
                      <input type="file" class="form-control  ms-3 "  value="{{ $cours->Miniature}}" id="miniature" name="miniature" >
                      <label class="input-group-text me-3" for="miniature">Minuature de la vidéo</label>
                      </div>
                    </div>

                    <div class="field">
                      <div class="input-group mb-3">
                      <label class="input-group-text ms-3" for="niveau">Niveau</label>
                        <select class="block form-control mt-1 me-3 w-full" name="niveau" id="niveau" >
                          <option value="{{ $cours->Niveau}}">{{ $cours->Niveau}}</option>
                          <option value="debutant">Débutant</option>
                          <option value="intermediaire">Intermédiaire</option>
                          <option value="expert">Expert</option>
                        </select>
                      </div>
                    </div>

                    <div class="field">
                        <div class="input-group mb-3">
                        <label class="input-group-text ms-3" for="prix">Prix</label>
                          <input type="number" class="block form-control mt-1 me-3 w-full" id="prix" placeholder="Entrer le prix du cours" name="prix" value="{{ $cours->Prix}}">
                        </div>
                    </div>

                    <div class="field  d-md-flex justify-content-center gap-5  p-3">
                      <button class=" prev btn btn-primary mb-1 text-lightc w-50">Précédent</button>
                      <button class=" next btn btn-primary text-light w-50">Suivant</button>
                    </div>
                    <div class="d-grid ">
                        <button class="btn btn-primary" type="button"><a class="text-light fw_bolder" href="{{route('instructorview')}}">Retour à l'accueil</a></button>
                    </div>
                  </div> 

                  <div class="page">
                      <h3 class="title text-info">Finalisation (3/3)</h3>
                      
                      <div class="field">
                        <div class="input-group mb-3">
                          <input type="hidden" class="block form-control mt-1 w-full" id="Ins_mail" placeholder="email de l'auteur" value="{{(Auth::user()->email)}}" name="ins_mail" >
                        </div>
                      </div>

                      <div class="field">
                        <div class="input-group mb-3">
                        <label class="input-group-text ms-3" for="description">Description</label>
                          <textarea name="description" class="block form-control mt-1 me-3 w-full" id="description" rows="10" >{{ $cours->Description}}</textarea>
                        </div>
                      </div>

                    <div class="field d-md-flex justify-content-center gap-5  p-3">
                        <button class=" btn btn-primary  mb-1 prev w-50">Précédent</button>
                        <button type="submit" class="btn btn-success mb-2 w-50">Valider </button>
                    </div>
                    <div class="d-grid ">
                        <button class="btn btn-primary" type="button"><a class="text-light fw_bolder" href="{{route('instructorview')}}">Retour à l'accueil</a></button>
                    </div>
                    

                  </div>

              </form>
            </div>
      
          </div>                 
        </div>
      </div>
    </div>

    <script>
        // Ajouter un écouteur d'événements sur le champ de sélection du type de contenu
        document.getElementById('type_contenu').addEventListener('change', function() {
            var champMiniature = document.getElementById('champ_miniature');
            // Afficher le champ de chargement de la miniature si le type de contenu est "video", sinon le masquer
            if (this.value === 'video') {
                champMiniature.style.display = 'block';
            } else {
                champMiniature.style.display = 'none';
            }
       });
    </script> 

    <script>
        // Ajouter un écouteur d'événements sur le champ de sélection de la catégorie de cours
        document.getElementById('categorie').addEventListener('change', function() {
            var champPrix = document.getElementById('prix');
            // Afficher le champ de chargement du prixsi la catégoriede la vidéo est "payant, sinon le masquer
            if (this.value === 'payant') {
                champPrix.style.display = 'block';
            } else {
                champPrix.style.display = 'none';
            }
       });
    </script>

    <script  src="/js/formstep.js" ></script>

  </body>
</html>
 <!-- fin d'enregistrement du cours -->
 
    