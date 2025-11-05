<!DOCTYPE html>
<html lang="fr">
<head>


                 <!-- Bootstrap CSS & JS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js" ></script>
                  <!-- END Bootstrap -->
       <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- IonIcons --> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">          
    <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="css/all.css">
    <!-- Theme style -->
  <link rel="stylesheet" href="css/adminlte.css">
  <!-- additional  CSS  -->
    <link rel="stylesheet" href="css/style.css">
                 <!-- END additional CSS -->

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Teaching Space</title>
</head>
<body>
    <!--  Header -->
        <header class="">
          <div class="row mb-5" >         
            <!--   Navbar -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top " style=" height: 55px;z-index:1;">
                <div class="container-fluid">  
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-theme="dark" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse bg-dark ps-2"  id="navbarTogglerDemo03">                 
                      <ul class="navbar-nav me-auto mb-2 mb-lg-0" >
                        <li class="nav-item">
                          <a class="nav-link active" aria-current="page" href="#"><img src = "img/TeachSpace.png" class=" img-circle img-fluid img-thumbnail me-4" 
                              alt="Logo"  style="height: 52px;"> </a>
                        </li>
                                    <li class="nav-item">
                          <a class="nav-link z-0" href="{{ route('contact') }}">Contactez-nous</a>
                        </li>
                        <li class="nav-item"> 
                          <a class="nav-link" href="{{route('apropos')}}" >A propos</a>
                        </li>
                      </ul>
                      <div class=" d-flex" >                      
                          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                            Se connecter
                          </button>
                          <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"  aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index:3">
                            <div class="modal-dialog" style="z-index:3" >
                              <div class="modal-content " >
                                <div class="modal-header"  style="z-index:1100">
                                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Se connecter</h1>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                               
                                @if($errors->any())
                                @foreach($errors->all() as $error)
                                <div class="text-red">
                                    {{$error}}
                                </div>
                                @endforeach 
                                @endif  
                          <div class="card p-0">
                          <div class="card-body login-card-body p-0 m-0">
                        <p class="login-box-msg bg-info fs-4 mb-3 text-center text-white text-decoration-underline ">Connectez-vous</p>
                            <x-auth-session-status class="mb-4" :status="session('status')" />
                              <form method="POST" action="{{ route('login') }}">
                              @csrf
                              <div class="input-group mb-3">
                                <x-input-label for="email"  />
                                <x-text-input id="email" class="block mt-1 w-full me-3 ms-3 form-control" type="email" placeholder="Email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                              </div>

                              <div class="input-group mb-3">
                                  <x-input-label for="password"  />
                                  <x-text-input id="password" class="block me-3 ms-3 form-control mt-1 w-full form-control" placeholder="Password"
                                  type="password"
                                  name="password"
                                  required autocomplete="current-password" />
                                  <x-input-error :messages="$errors->get('password')" class="mt-2 " />
                              </div>
                              <div class="row">
                              <div class="col-8">
                                <div class=" ms-3 icheck-primary">
                                  <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                    <span class="ms-2  ms-3 ">{{ __('Se souvenir de moi') }}</span>
                                  </label>
                                </div>
                              </div>
                              <!-- /.col -->
                              <div class="col-4">
                                <button type="submit" class="btn btn-info btn-block">Se connecter</button>
                              </div>
                              <!-- /.col -->
                              </div>
                              </form>
                              <p class="mb-1  ms-3">
                                @if (Route::has('password.request'))
                                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                  {{ __('Mot de passe oublié ?') }}
                                </a><br>
                                @endif
                                  <span>Vous n'avez pas de compte ?</span><a href="{{ route('inscription') }}"> Inscrivez-Vous !</a>
                              </p>
                          </div>
                          <!-- /.login-card-body -->
                      </div>
                              </div>
                            </div>
                          </div>
                          <a class=" nav-link btn btn-outline-primary me-1 fs-6 ms-1" href="{{route('inscription')}}" role="button" >S'inscrire</a>
                      </div>
                    </div>
                  </div> 
          </nav>
            <!--  End Navbar-->             
          </div> 
        </header>
        <!-- end Header -->

      <div class="row items-center mt-5" >
                    <!-- message d'accueil -->
          <div class="col-1 mt-3">
          </div>
          <div class="col-10   mt-3 card bg-light " >
          @if (session("error")) 
                <div class="alert alert-danger">
                  {{ session("error") }}
                </div>
          @endif
            
          @if(session('success'))
            <div class="cintainer">
              <div class="alert alert-success">
                  {{session('success')}}
              </div>
            </div>
          @endif
            <p class="bg-info fs-2 box-msg text-center">Bienvenue dans le monde du savoir!</p>
            <div class="m-5 text-justify">
              <img src = "img/TeachSpace.png" class=" img-circle img-fluid img-thumbnail me-4" 
                              alt="Logo"  style="float:right;">
                <p >
                  Bienvenue sur TeachingSpace, votre destination en ligne pour pour tout comprendre de l'informatique. Que vous soyez un passionné de
                  n'importe quel domaine de l'informatique ou simplement curieux d'en savoir plus, vous êtes au bon endroit.</p>

                  <h4>Découvrez notre contenu exclusif :</h4>Découvrez notre contenu exclusif :
                    <ul>
                      <li>Articles informatifs : Plongez dans notre collection d'articles détaillés sur les formations et cours.</li>
                      <li>Tutoriels pratiques : Apprenez de nouvelles compétences avec nos tutoriels faciles à suivre sur la plateforme.</li>
                      <li>Communauté engagée : Rejoignez notre communauté dynamique de passionnés de l'informatique et partagez votre passion avec d'autres.</li>
                    </ul>
                  
                    <h4>Pourquoi choisir <b>TeachingSpace</b>?</h4>
                      <ul>
                        <li> Expertise : Notre équipe d'experts est dévouée à fournir des informations précieuses et pertinentes sur les cours et formations.</li>
                        <li>Qualité : Nous nous engageons à offrir un contenu de haute qualité et précis pour répondre à vos besoins et vos questions.</li>
                        <li>Interactivité : Explorez, apprenez et partagez votre expérience avec une communauté active et bienveillante.</li>
                      </ul>
                
                    <P>Prêt à commencer votre voyage avec nous? Explorez notre site dès aujourd'hui et plongez dans le monde 
                fascinant de l'INFORMATIQUE.</P>
              </div>
                <div class="row justify-content-around">
                  <div class="card bg-info mb-3 col-2 p-0 " style="width: 140px;">
                      <div class="card-header text-center fw-bold text-light bg-dark m-0 p-0">Nombre d'Instructeurs</div>
                      <div class="card-body text-center text-light">
                          <h1 class=" fw-bold text-center">{{$nb_instructeurs}}</h1>
                      </div>
                  </div>
                  <div class="card bg-info mb-3 col-2 p-0" style="width:140px;">
                      <div class="card-header text-center fw-bold text-light bg-dark m-0 p-0">Nombre de tutoriels</div>
                      <div class="card-body text-center text-light">
                          <h1 class=" fw-bold text-center">{{$nb_cours}}</h1>
                      </div>
                  </div>
                  <div class="card bg-info mb-3 col-2 p-0" style="width: 140px;">
                      <div class="card-header text-center fw-bold text-light bg-dark m-0 p-0">Nombre de formations</div>
                      <div class="card-body text-center text-light">
                          <h1 class=" fw-bold text-center">{{$nb_formations}}</h1>
                      </div>
                  </div>
                </div>
          </div>
          </div>
        
        <div class="container-fluid row">
          <div class="card col-6">
            <div class="card-body">
              <h5 class="Text-light text-center bg-info">Tutoriels</h5>
              @foreach($tutoriels as $tuto)
                <div class="row ">
                    <div class="col-4">
                      @if($tuto->Catégorie==='payant' )
                        <a href="{{route('InvitPremium')}}" class="">
                            <video id="player" src="{{Storage::url($tuto->Contenu)}}" height="80px" width="140px" type="video/mp4" poster="{{Storage::url($tuto->Miniature)}}" class="w-full"  style="border-radius: 10px;"></video>
                        </a>
                      @else
                        <a href="{{route('lecteur',['video'=>$tuto])}}" class="">
                            <video id="player" src="{{Storage::url($tuto->Contenu)}}" height="80px" width="140px" type="video/mp4" poster="{{Storage::url($tuto->Miniature)}}" class="w-full"  style="border-radius: 10px;"></video>
                        </a>
                      @endif
                    </div>
                    <div class="d-none d-md-block col-8">
                        <h6 class="text-start fw-bold"> {{$tuto->Titre}}</h6>
                        <div class="row">
                            <p class="col-3"><i class="bi bi-eye"></i> {{$tuto->views}}</p>
                            <p class="text-danger col-3"><i class="bi bi-suit-heart-fill"></i> {{$tuto->likes()->count()}}</p>
                        </div>
                        <p class="text-secondary">Publiée : {{$tuto->created_at}}</p>
                    </div>                        
                </div>
              @endforeach
              <a href="{{route('userview')}}" class="text-center"><button class="btn btn-secondary">Voir plus</button></a>
            </div>
          </div>
          <div class="card col-6">
            <div class="card-body">
              <h5 class="Text-light text-center bg-info">Formations Interactives</h5>
                @foreach($formations as $f)
                  <div class="row ">
                      <div class="col-4 p-1">
                        <a href="{{route('inscriptionF',['id' => $f->id])}}">
                          <img src="{{Storage::url($f->Image)}}" alt="" height="80px" width="140px" style="border-radius: 5px;">
                          </a>
                      </div>
                      <div class="d-none d-md-block col-8">
                          <h6 class="text-start"> {{$f->Titre}}</h6>
                          <div class="row">
                              <p class="col-3 text-success"><i class="bi bi-cart-check-fill"></i> {{$f->showNA($f->id)}}</p>
                              <p class="text-danger col-4">Prix :  {{$f->Prix}} $</p>
                          </div>
                          <p class="text-secondary">Publiée : {{$f->created_at}}</p>
                      </div>                        
                  </div>
                @endforeach
                <a href="{{route('formation')}}" class="text-center"><button class="btn btn-secondary">Voir plus</button></a>
            </div>

          </div>
        </div>     
  
           
          <!-- /.login-card-body -->      
                    
          @include("partials.footer")
 </body>
</html>