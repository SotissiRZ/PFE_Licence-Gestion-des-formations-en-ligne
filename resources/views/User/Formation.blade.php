@extends("layouts.utilisateur")

@section('contentutilisateur')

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
@endsection