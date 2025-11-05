@extends("layouts.FormLayout")
@section("form_layout") 

            @if ($errors->any())
              <ul>
                @foreach($errors->all() as $error)
                  <li class="alert alert-danger">{{$error}}</li>
                @endforeach
              </ul>
            @endif
        @if (session("status")) 
            <div class="alert alert-success">
            {{ session("status") }}
            </div>

        @endif
        <p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Contactez l'expert </span></p>
            <form action="{{route('directMessage',['Destinataire'=>$Destinataire])}}" method="post" class="p-3">
                @csrf
                <div class="input-group mb-3">
                    <span class="input-group-text">@</span>
                    <input type="text" class="form-control" placeholder="{{Auth::user()->email}}" aria-label="Username">
                    </div>
                    <input type="hidden" name="destinataire" value="{{$Destinataire}}">
                    <div class="input-group">
                    <span class="input-group-text">Message</span>
                    <textarea class="form-control" aria-label="With textarea" name="message"></textarea>
                </div>
                <div class=" fw-bold text-center m-2">
                    <button type="submit" class="btn btn-success mb-2 w-50 submit">Envoyer </button>
                </div>
            </form>
            @endsection