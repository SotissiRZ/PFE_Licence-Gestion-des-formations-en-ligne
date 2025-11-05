@extends("layouts.administrateur")
                
@section('contentadministrateur')

<p class="bg-primary text-light text-center fw-bold">Liste des administrateurs</p>

     <!--   Liste des instructeurs -->
     <section id="listInstructeurs">
     <table class="table table-striped">
        <thead>
            <th>#</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Contact</th>
            <th>Profil</th>
            <th class="text-danger">Supprimer</th>
        </thead>
        <tbody>
            @foreach($admins as $i => $admin)
            <tr>
                <td>{{$i+1}}</td>
                <td class="fw-bold">{{$admin->nom}}</td>
                <td class="fw-bold">{{$admin->prénom}}</td>
                <td>{{$admin->email}}</td>
                <td>
                    <img src="{{Storage::url($admin->Image)}}" alt="profil" class=" img-thumbnail" style="height: 50px; border-radius:50%; width: 50px;">
                </td>
                <td>
                    @if(Auth::user()->id === $mainAdminId ) 
                        @if($admin->id !== $mainAdminId )           
                            <a onclick="if(confirm('Voulez-vous vraiment supprimer cet utilisateur ?')){
                                document.getElementById('form-{{$admin->id}}').submit();
                            }" href="#" class="text-danger fs-3 text-center"><i class="bi bi-trash" ></i></a>
                            <form id="form-{{$admin->id}}" action="{{route('delete_user',['user'=>$admin->id])}}" method="post">
                                @csrf
                                <input type="hidden" name="_method" value="delete">
                            </form>
                        @else
                             ---
                        @endif
                    @else
                        ---
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection