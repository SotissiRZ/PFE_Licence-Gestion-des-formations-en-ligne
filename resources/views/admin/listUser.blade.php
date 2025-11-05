@extends("layouts.administrateur")
                
@section('contentadministrateur')
<p class="bg-primary text-light text-center fw-bold">Utilisateurs</p>
     <!--   liste des utilisateurs -->
     <section id="listUser">
       <table class="table table-striped">
        <thead>
            <th>#</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Pays</th>
            <th>Profil</th>
            <th class="text-danger">Supprimer</th>
        </thead>
        <tbody>
            @foreach($users as $i=>$user)
            <tr>
                <th>{{$i+1}}</th>
                <td class="fw-bold">{{$user->nom}}</td>
                <td class="fw-bold">{{$user->prénom}}</td>
                <td>{{$user->Pays}}</td>
                <td>
                <img src="{{Storage::url($user->Image)}}" alt="profil"  class=" img-thumbnail" style="height: 50px ;border-radius:50%; width: 50px;" >
                </td>
                <td><a onclick="if(confirm('Voulez vous vraiment supprimer cette formation ?')){
                        document.getElementById('form-{{$user->id}}').submit();
                    }" href="#" class="text-danger fs-3 text-center"><i class="bi bi-trash" ></i></a>
                    <form id="form-{{$user->id}}" action="{{route('delete_user',['user'=>$user->id])}}" method="post">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                    </form>
                
                </td>
                
                
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-around">{{$users->links('pagination::Bootstrap-4')}}</div>
       </section>

    @endsection