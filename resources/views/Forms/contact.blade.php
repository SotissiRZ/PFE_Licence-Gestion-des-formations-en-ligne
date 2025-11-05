
@extends("layouts.FormLayout")
@section("form_layout") 
                      <p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Contactez-nous</span></p>
                      @if (session("status")) 
                      <div class="alert alert-success">
                        {{ session("status") }}
                      </div>

                      @endif
                      @if ($errors->any())
              <ul>
                @foreach($errors->all() as $error)
                  <li class="alert alert-danger">{{$error}}</li>
                @endforeach
              </ul>
            @endif
        <form action="{{route('contact')}}" method="post">
            @csrf
            <div class="input-group mb-3  ">
                <input type="text" class="form-control ms-3  " placeholder="Entrer le nom" name="nom">
                <input type="text" class="form-control me-3" placeholder="Entrer le prenom" name="prenom">
            </div>
            <div class="input-group mb-3">
              <input type="email" class="form-control me-3 ms-3" id="email" placeholder="E-mail" name="email" value="{{Auth::user()->email}}">
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control me-3 ms-3" id="sujet" placeholder="Vous nous contactez par rapport à quel sujet ?" name="sujet">
            </div>
            <div class="input-group mb-3">
                <textarea name="contenu" class="form-control me-3 ms-3" id=""  rows="10" placeholder="Laissez votre message ici"></textarea>
            </div>

            <div class=" fw-bold text-center">
              <button type="submit" class="btn btn-success mb-2 w-50 submit">Envoyer </button>
            </div>
        </form> 
       @endsection