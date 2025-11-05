@extends("layouts.formateur")

@section('contentformateur')
<h5 class="bg-info text-center text-light">Mes tutoriels</h5>

    @if(session('successDelete'))
    <div class="alert alert-success">
        {{session('successDelete')}}
    </div>

    @endif
    @if(session('successUpdate'))
    <div class="alert alert-success">
        {{session('successUpdate')}}
    </div>

    @endif
    <table class="table table-striped">
        <thead>
            <th>#</th>
            
            <th>Dernière modification</th>
            <th>Vidéo</th>
            <th>Titre</th>
            <th class="text-primary">Modifier</th>
            <th class="text-danger">Supprimer</th>
        </thead>
        <tbody>
            @foreach($mes_cours as $i=> $cours)
            <tr>
                <td>{{$i+1}}</td>
                
                <td class="fw-bold">{{$cours->updated_at}}</td>
                <th><video  src="{{Storage::url($cours->Contenu)}}"  type="video/mp4" poster="{{Storage::url($cours->Miniature)}}"  height="70px" 
                 controls style="border-radius: 10px;"></video>
               </th>
                <td>{{$cours->Titre}}</td>
                <td><a href="{{route('editCours',['cours'=>$cours->id])}}" class="text-primary fs-3 text-center"><i class="bi bi-highlighter"></i></a></td>

                <td><a onclick="if(confirm('Voulez vous vraiment supprimer ce cours ?')){
                        document.getElementById('form-{{$cours->id}}').submit();
                    }" href="#" class="text-danger fs-3 text-center"><i class="bi bi-trash" ></i></a>
                    <form id="form-{{$cours->id}}" action="{{route('delete_cours',['cours'=>$cours->id])}}" method="post">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                    </form>
                
                </td>
                
                
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-around">{{$mes_cours->links('pagination::Bootstrap-4')}}</div>


@endsection