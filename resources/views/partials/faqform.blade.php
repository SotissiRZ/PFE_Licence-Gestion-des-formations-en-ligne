@extends("layouts.FormLayout")
@section("form_layout") 

<p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Ajouter une question</span></p>
                      @if (session("status")) 
                      <div class="alert alert-success">
                        {{ session("status") }}
                      </div>

                      @endif
        <form action="{{route('registerfaq')}}" method="post">
            @csrf

            <div class="input-group mb-3">
            <label for="question" class="input-group-text ms-3 ">Question</label>
              <input type="text" class="form-control  me-3" id="question" placeholder="Posez une question" name="question">
            </div>
            <div class="input-group mb-3">
                <label for="reponse" class="input-group-text ms-3">Réponse</label>
                <textarea name="reponse" class="form-control me-3" id="reponse"  rows="10" >Donnez la reponse</textarea>
            </div>

            <div class=" fw-bold text-center">
                <button type="reset" class="btn btn-danger mb-2 w-50 reset">Annuler</button>
              <button type="submit" class="btn btn-success mb-2 w-50 submit">Ajouter</button>
            </div>
        </form>



@endsection