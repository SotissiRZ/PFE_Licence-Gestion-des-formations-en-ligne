@extends("layouts.formateur")

@section('contentformateur')
<h5 class="bg-info text-center text-light">Mes formations publiées</h5>
    <table class="table table-striped">
        <thead>
            <th>#</th>
            <th>Dernière modification</th>
            <th>Titre</th>
            <th>Prix</th>
            <th>Nombre de séances</th> 
            <th class="text-primary">Modifier</th>
            <th class="text-danger">Supprimer</th>
        </thead>
        <tbody>
            @foreach($formations as $i=>$formation)
            <tr>
                <td>{{$i+1}}</td>
                <td >{{$formation->updated_at}}</td>
                <td class="fw-bold">{{$formation->Titre}}</td>
                <td>{{$formation->Prix}}</td>
                <td>{{$formation->Nb_séances}}</td>
                <td><a href="{{route('editFormation',['formation'=>$formation->id])}}" class="text-primary fs-3 text-center"><i class="bi bi-highlighter"></i></a></td>

                <td><a onclick="if(confirm('Voulez vous vraiment supprimer cette formation ?')){
                        document.getElementById('form-{{$formation->id}}').submit();
                    }" href="#" class="text-danger fs-3 text-center"><i class="bi bi-trash" ></i></a>
                    <form id="form-{{$formation->id}}" action="{{route('delete_formation',['formation'=>$formation->id])}}" method="post">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                    </form>
                
                </td>
                
                
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-around">{{$formations->links('pagination::Bootstrap-4')}}</div>     <section id="listUser">

@endsection