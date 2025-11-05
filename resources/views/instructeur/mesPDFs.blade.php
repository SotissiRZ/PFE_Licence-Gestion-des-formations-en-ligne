@extends("layouts.formateur")

@section('contentformateur')
<h5 class="bg-info text-center text-light">Mes documents</h5>
<section id="">
       <table class="table table-striped">
        <thead>
            <th>#</th>
            <th>Titre</th>
            <th>Domaine</th>
            <th>Prix</th>
            <th class="text-primary">Modifier</th>
            <th class="text-danger">Supprimer</th>
        </thead>
        <tbody>
            @foreach($pdfs as $index=>$pdf)
            <tr>
                <td>{{$index + 1}}</td>
                <td class="fw-bold"><a href="{{Storage::url($pdf->Contenu)}}" target="_blank" style="text-decoration: none;">{{$pdf->Titre}}</a></td>
                <td class="">{{$pdf->Domaine}}</td>
                <td>{{$pdf->Prix}}</td>
                <td><a href="{{route('editCours',['cours'=>$pdf->id])}}" class="text-primary fs-4 text-end col-2"><i class="bi bi-highlighter"></i></a></td>
                <td><a onclick="if(confirm('Voulez vous vraiment supprimer cette formation ?')){
                        document.getElementById('form-{{$pdf->id}}').submit();
                    }" href="#" class="text-danger fs-3 text-center"><i class="bi bi-trash" ></i></a>
                    <form id="form-{{$pdf->id}}" action="{{route('delete_cours',['cours'=>$pdf->id])}}" method="post">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                    </form>
                
                </td>               
            </tr>
            @endforeach
        </tbody>
        </table>
    </section>

@endsection