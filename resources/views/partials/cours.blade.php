<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js" ></script>

    <title>cours</title>
</head>
<body>
    <div class="row">
                    <div class="card col-md-9  ">
                        <div class="card-body m-0 p-0 text-center ">
                            <h3 class=" bg-primary  text-light ">Tutoriels</h3>
                            
                            <div class="row justify-content-center">
                            @foreach($videosG as $videoG)
                                <div class="col-11 col-sm-6 col-md-4 col-lg-3  m-1 p-0">
                                    <div class="card " style="width: 100%; height: 40%; ">
                                    <video src="{{Storage::url($videoG->Contenu)}}" poster="{{Storage::url($videoG->Miniature)}}" class="w-full" height="50%" controls></video>
                                        <div class="card-body" style="overflow:hidden">
                                            <h5 class="card-title">{{$videoG->Titre}}</h5>
                                            <p class="card-text">{{$videoG->Description}}.</p>
                                            <a href="#" class="btn btn-primary">Lire la suite</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            </div>
                            

                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                            <a class="page-link">Previous</a>
                            </li>
                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                    
                </div>                 
            </div>

            <div class=" card col-md-3   ">
                <div class="card-body m-0 p-0 text-center justify-content-center">
                    <h3 class="bg-info text-light">Cours en PDF</h3>
                    <div class="card" >
                        <div class="card-header fw-bold">
                            Documents
                        </div>
                        <ul class="list-group list-group-flush">
                            @foreach( $docsG as $doc )
                            <li class="list-group-item"><a href="{{Storage::url($doc->Contenu)}}" target="_blank">{{$doc->Titre}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        
    </div>
</body>
</html>