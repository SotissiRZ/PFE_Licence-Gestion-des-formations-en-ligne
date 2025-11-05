
@extends("layouts.administrateur")
                
@section('contentadministrateur')

 
<p class="bg-primary text-light text-center fw-bold">Liste des instructeurs</p>
     <!--   Liste des instructeurs -->
     <section id="listInstructeurs">
     <table class="table table-striped">
        <thead>
            <th>#</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Domaine</th>
            <th >Expérience</th>
            <th>Contact</th>
            <th>Profil</th>
            <th class="text-danger">Supprimer</th>
        </thead>
        <tbody>
            @foreach($instructors as $i=>$instructor)
            <tr>
                <td>{{$i+1}}</td>
                <td class="fw-bold">{{$instructor->nom}}</td>
                <td class="fw-bold">{{$instructor->prénom}}</td>
                <td>{{$instructor->Domaine}}</td>
                <td>{{$instructor->NB_A_Expérience}}</td>
                <td><button class="btn btn-primary"><a href="mailto:{{$instructor->email}}.com" class="text-light"><i class="bi bi-envelope-plus-fill"></i> E-mail</a></button></td>
                <td>
                <img src="{{Storage::url($instructor->Image)}}" alt="profil"  class=" img-thumbnail" style="height: 50px ;border-radius:50%; width: 50px;" >
                </td>
                <td><a onclick="if(confirm('Voulez vous vraiment supprimer cette formation ?')){
                        document.getElementById('form-{{$instructor->id}}').submit();
                    }" href="#" class="text-danger fs-3 text-center"><i class="bi bi-trash" ></i></a>
                    <form id="form-{{$instructor->id}}" action="{{route('delete_user',['user'=>$instructor->id])}}" method="post">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                    </form>
                
                </td>
                
                
            </tr>
            @endforeach
        </tbody>
    </table>
     

  
@endsection