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
        <a href="{{route('userview')}}" class="nav-link fs-3"><i class="bi bi-house-door-fill"></i></a>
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
              <li class="breadcrumb-item"><a href="{{route('chatpublic')}}">Chat en direct</a></li>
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
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$index}}" aria-expanded="true" aria-controls="collapse{{$index}}">
                                        Question {{$index + 1}}: {{$question->Question}}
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
                    <a href="{{route('contact')}}"><b>Contactez-nous </b></a>,
                    si vous n'avez pas trouvé la bonne réponse ou si vous avez une autre question ?<br />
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
