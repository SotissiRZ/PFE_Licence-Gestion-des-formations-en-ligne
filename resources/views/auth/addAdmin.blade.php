@extends("layouts.FormLayout")
@section("form_layout")
                      <p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Ajouter un administrateur</span></p>

                      @if (session("status")) 
                <div class="alert alert-success">
                  {{ session("status") }}
                </div>
            @endif
            

                      <!-- Enregistrer un administrateur -->

        <form method="POST" action="{{ route('addperso') }}" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div class="input-group mb-3 ">
            <x-text-input id="nom" class="block mt-1 w-full me-3 ms-3 form-control" placeholder="Nom" type="text" name="nom" :value="old('nom')" required autofocus autocomplete="nom" />
            <x-input-error :messages="$errors->get('nom')" class="mt-2" />
        </div>
         <!-- Prénom -->
         <div class="input-group mb-3 ">
            <x-text-input id="prénom" class="block mt-1 w-full me-3 ms-3 form-control" placeholder="Prénom" type="text" name="prénom" :value="old('prénom')" required autofocus autocomplete="prénom" />
            <x-input-error :messages="$errors->get('prénom')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="input-group mb-3 ">
            <x-text-input id="email" class="block mt-1 w-full me-3 ms-3 form-control" placeholder="E-mail" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

         <!--Type d'utilisateur -->
         <div>
        <x-text-input   type="hidden" name="type" value="admin" />     
        </div>

        <!-- Password -->
        <div class="input-group mb-3 ">

            <x-text-input id="password" placeholder="Mot de passe" class="block mt-1 w-full me-3 ms-3 form-control"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="input-group mb-3 ">
            <x-text-input id="password_confirmation" placeholder="Confirmer le mot de passe" class="block mt-1 w-full form-control me-3 ms-3"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <!-- image de profil -->
        <div>
        <div class="input-group mb-3 ">
        <input type="file" class="form-control  ms-3 " id="inputGroupFile02" name="image">
        <label class="input-group-text me-3" for="inputGroupFile02">Image de profil</label>
        </div>
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>
       

        <div class="d-grid gap-2 pe-5 ps-5">
            <button type="reset" class="btn btn-danger  mb-2  ">Annuler</button>
            <button type="submit" class="btn btn-success ">Ajouter</button>
        </div>
    </form>
    @if($errors->any())
        @foreach($errors->all() as $error)
        <div class="text-red-500">
            {{$error}}
        </div>
        @endforeach
        @endif
                 
   @endsection
  <!-- fin de l'enregistrement d'un administrateur -->