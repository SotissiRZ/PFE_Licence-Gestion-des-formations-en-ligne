@extends("layouts.formateur")

@section('contentformateur')
<h5 class="bg-info text-center text-light">Mes collaborateurs</h5>
<section id="listUser">
       <table class="table table-striped">
        <thead>
            <th class="fw-bold">#</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Domaine</th>
            <th>Profil</th>
            <th class="primary">Contact</th>
        </thead>
        <tbody>
            @foreach($users as $index=>$user)
            <tr>
                @if($user->id!==Auth::user()->id)
                <td>{{$index + 1}}</td>
                <td class="fw-bold">{{$user->nom}}</td>
                <td class="fw-bold">{{$user->prénom}}</td>
                <td>{{$user->Domaine}}</td>
                <td>
                <img src="{{Storage::url($user->Image)}}" alt="profil"  class=" img-thumbnail" style="height: 50px ;border-radius:50%; width: 50px;" >
                </td>
                <td> <button class="btn btn-primary"><a href="mailto:{{$user->email}}.com" class="text-light"></a><i class="bi bi-envelope-plus-fill"></i> E-mail</button></td>  
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
       </section>


@endsection