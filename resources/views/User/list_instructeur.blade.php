@extends("layouts.utilisateur")

@section('contentutilisateur')
    <div class="row justify-content-around" > 
                   
                <div class="card col-md-11 p-1 "  style="height: 500px; overflow:scroll">
                    <div class="card-body m-0 p-0 text-center  " >
                        <h3 class=" bg-primary  text-light ">Retrouvez votre mentor</h3>
                        <div class="row justify-content-center justify-content-md-around" >
                        @foreach($instructors as $instructor)
                        <div class="col-7 col-md-5 col-lg-3  p-3" style="height: 25rem;">
                                <div class="card m-0   justify-content-center" >
                                    <div class="p-1 " style="height: 120px;">
                                        <img class="img  img-thumbnail" src="{{Storage::url($instructor->Image)}}"  width="100px" height="100%" alt="Photo de l'instructeur" style="border-radius:90px;">
                                    </div>
                                    <div class="card-body " style=" height:70%;">
                                        <h5 class="card-title text-start">{{$instructor->nom}} {{$instructor->prénom}}</h5>    
                                        <p class=" text-start"><span class="fs-5 text-danger"> Domaine : </span>{{$instructor->Domaine}}</p>
                                        <p class=" text-start"> <span class="fw-bolder me-5">Expérience : </span>{{$instructor->NB_A_Expérience}} ans</p>
                                        <div>
                                            <button class="btn btn-primary"><a href="mailto:{{$instructor->email}}.com" class="text-light"><i class="bi bi-envelope-plus-fill"></i> E-mail</a></button>
                                            <button class="btn btn-success"><a href="{{route('directMessage',['Destinataire'=>$instructor->email])}}" class="text-light "><i class="bi bi-chat-fill"></i> Inbox</a> </button>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        @endforeach
                    </div> 
                    <div class="d-flex justify-content-around">{{$instructors->links('pagination::Bootstrap-4')}}</div>                
                </div>

    </div>


    @endsection