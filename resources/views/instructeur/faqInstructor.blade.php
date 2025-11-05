<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Teaching Space | FAQ</title>
        <!-- IonIcons --> 
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> 
    <!-- jQuery (Nécessaire pour Bootstrap) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/all.min.css">
    <script src="/js/bootstrap.bundle.min.js" ></script>
                  <!-- END Bootstrap -->
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Theme style -->
  <link rel="stylesheet" href="/css/adminlte.min.css">
</head>

<body >
<!-- Site wrapper -->
<div class="container">
  <!-- Navbar --> 
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{route('adminview')}}" class="nav-link fs-3"><i class="bi bi-house-door-fill"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <h5 class="ms-5 fw-bolder">Teaching Space | FAQ</h5>
      </li>
    </ul>
 
  </nav>
  <!-- /.navbar -->

  <!-- Content Wrapper. Contains page content -->
  <div class="">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>FAQ</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('chat')}}">Chat en direct</a></li>
              <li class="breadcrumb-item active">FAQ</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="accordion" id="accordionFlushExample">
                @foreach ($questions as $index => $question)
                    <div class="col-12">
                        <div class="card card-primary card-outline">                    
                            <div class="accordion-item">
                                <h2 class="accordion-header row ">
                                    <button class="accordion-button fw-bold col-10" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$index}}" aria-expanded="true" aria-controls="collapse{{$index}}">
                                        Question {{$index + 1}}: {{$question->Question}}
                                    </button>

                                    <button class="btn btn-primary col-1">
                                        <a href="{{route('editQuestion',['question'=>$question->id])}}" class=" fs-5 text-light "><i class="bi bi-highlighter"></i></a>
                                    </button>
                                    <button class=" btn btn-danger col-1"><a onclick="if(confirm('Voulez vous vraiment supprimer cette formation ?')){
                                        document.getElementById('form-{{$question->id}}').submit();
                                            }" href="#" class=" text-light fw-bold fs-5 " style="text-decoration: none;" ><i class="bi bi-trash3"></i></a>
                                        <form id="form-{{$question->id}}" action="{{route('delete_Question',['question'=>$question->id])}}" method="post">
                                            @csrf
                                            <input type="hidden" name="_method" value="delete">
                                        </form>                                       
                                    </button>
                                </h2>
                               
                                    
                                
                                
                                <div id="collapse{{$index}}" class="accordion-collapse collapse show" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        {{$question->Reponse}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>   
                @endforeach
            </div>
        </div>
        <div class="row">
            <div class="col-12 mt-3 text-center">
                <p class="lead">
                    <a href="{{route('faq')}}" class="btn btn-primary"><b>Ajouter une question </b></a>
                    <br />
                </p>
            </div>
        </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b><a href="{{route('Accueil')}}">Teaching Space</a></b> 
    </div>
    <strong>Copyright &copy; 2024 .</strong> Tout droit réservés.
  </footer>


</div>
<!-- ./wrapper -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="/js/jquery.min.js"></script>
<!-- AdminLTE App -->
<script src="/js/adminlte.min.js"></script>
    <script>
        // Initialise l'accordion
        var accordions = document.querySelectorAll('.accordion');
        accordions.forEach(function(accordion) {
            new bootstrap.Collapse(accordion);
        });
    </script>
</body>
</html>
