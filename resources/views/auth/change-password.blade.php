
@extends("layouts.FormLayout")
@section("form_layout")
 
<!-- Enregistrer un instructeur -->
<p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Changer mon mot de passe</span></p>

            @if (session("error")) 
                <div class="alert alert-success">
                  {{ session("error") }}
                </div>
            @endif
<form method="POST" action="{{ route('change-password') }}">
    @csrf

    <!-- Ancien mot de passe -->
    <div class="input-group mb-3 ">
            <input type="password" name="current_password" placeholder="Ancien mot de passe" required class="block form-control mt-1  me-3 ms-3 w-full">
            @error('current_password')
                <div>{{ $message }}</div>
            @enderror           
        </div> 

          <!-- Nouveau mot de passe -->
        <div class="input-group mb-3 ">
            <input type="password" name="password" placeholder="Nouveau mot de passe" required class="block form-control mt-1  me-3 ms-3 w-full">
            @error('password')
            <div>{{ $message }}</div>
            @enderror
        </div> 
    <!-- Confirmation du nouveau mot de passe -->
        <div class="input-group mb-3 ">
            <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required class="block form-control mt-1  me-3 ms-3 w-full">    
        </div> 
   
  
        <div class="d-grid gap-2 pe-5 ps-5">
            <button type="submit" class="btn btn-warning  mb-2 ">Changer le mot de passe</button>
        </div>

</form>
@endsection