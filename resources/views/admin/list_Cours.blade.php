@extends("layouts.administrateur")
                
@section('contentadministrateur')


     <!-- cours vidéo -->
     <div class="card col "  style="height: 700px; overflow:scroll">
                    <div class="card-body m-3 p-2 text-center " >
                        <h3 class=" bg-secondary  text-light ">Cours disponibles</h3>
                        
                        <div class="row justify-content-center justify-content-md-between" >
                            @foreach($videos as $video)
                            <div class="col-10 col-md-6 col-lg-4  p-2" style="height: 22rem;">
                                <div class="card m-0   justify-content-center" style="width: 99%; height:100%">
                                <video src="{{Storage::url($video->Contenu)}}" poster="{{Storage::url($video->Miniature)}}" class="w-full" height="130px"  controls></video>
                                    <div class="card-body " style=" height:45%;">
                                        <div class="row">
                                            <h5 class="card-title text-start col-10">{{$video->Titre}}</h5>
                                            <a href="{{route('editCours',['cours'=>$video->id])}}" class="text-primary fs-4 text-end col-2"><i class="bi bi-highlighter"></i></a>
                                        </div>
                                        <p class="card-text text-start">{{$video->Domaine}}</p>
                                        <p class="card-text text-start"> <span>Auteur : </span>{{$video->Mail_Instituteur}}</p>
                                        
                                       <div class="row d-flex ">
                                            <p class="card-text text-start text-bg-danger col-7"><span class="text-danger fw-bold">Prix : </span>{{$video->Prix}} Dhs</p>
                                            <button class="col-4 btn btn-danger "><a onclick="if(confirm('Voulez vous vraiment supprimer cette formation ?')){
                                                document.getElementById('form-{{$video->id}}').submit();
                                                    }" href="#" class=" text-light fw-bold " style="text-decoration: none;" >Supprimer</a>
                                                <form id="form-{{$video->id}}" action="{{route('delete_cours',['cours'=>$video->id])}}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="_method" value="delete">
                                                </form>                                       
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             @endforeach                                                     
                        </div>
                    </div> 
                    <div class="d-flex justify-content-around">{{$videos->links('pagination::Bootstrap-4')}}</div>                
                </div>
  
@endsection