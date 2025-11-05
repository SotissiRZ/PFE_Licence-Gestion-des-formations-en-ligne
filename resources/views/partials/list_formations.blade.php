
    <!--   Liste des formations user -->

        <div class="card-body m-3 p-0 text-center " >
            <h3 class=" bg-danger  text-light ">Formations Interactives</h3>
            
            <div class="row  justify-content-md-between m-3" >
                @foreach($formations as $formation)
                <div class="col-10 col-md-6 col-lg-4  p-2" style="height: 400px;">
                    <div class="card m-0   justify-content-center" style="width: 99%; height:100%">
                    <img src="{{Storage::url($formation->Image)}}" alt="Imade d'illustration" height="140px">
                        <div class="card-body " style=" height:55%;">
                        <h4 class="card-text text-start"><span class="text-danger "> Domaine :</span> {{$formation->Domaine}}</h4>
                            <h5 class="card-title text-start">{{$formation->Titre}}</h5>
                            <p class="card-text text-start"><span>Nombre de séances :</span> {{$formation->Nb_séances}}</p>
                            <div class="row d-flex " style="height:20px;">
                                <p class="btn-warning  text-light fw-bold ">{{$formation->Prix}} <span class=" ">Dhs</span></p>
                                <p class="btn btn-primary "><a href="#" class="nav-link fw-bold text-light ">S'inscrire</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                    @endforeach 
                                                                       
            </div>
            <div class="d-flex justify-content-around">{{$formations->links('pagination::Bootstrap-4')}}</div>
        </div>
    


          