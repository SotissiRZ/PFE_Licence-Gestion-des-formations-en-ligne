
@extends("layouts.FormLayout")
@section("form_layout")
 
<!-- Enregistrer un instructeur -->
<p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Ajouter un instructeur</span></p>

            @if (session("status")) 
                <div class="alert alert-success">
                  {{ session("status") }}
                </div>
            @endif
    <form method="POST" action="{{ route('addperso') }}" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div class="input-group mb-3 ">
            <x-text-input placeholder="Nom" id="nom" class="block form-control mt-1  me-3 ms-3 w-full" type="text" name="nom" :value="old('nom')" required autofocus autocomplete="nom" />
            <x-input-error :messages="$errors->get('nom')" class="mt-2" />
        </div>
         <!-- Prénom -->
         <div class="input-group mb-3 ">
            <x-text-input placeholder="Prénom" id="prénom" class="block form-control mt-1  me-3 ms-3 w-full" type="text" name="prénom" :value="old('prénom')" required autofocus autocomplete="prénom" />
            <x-input-error :messages="$errors->get('prénom')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="input-group mb-3 ">
            <x-text-input placeholder="E-mail" id="email" class="block mt-1  me-3 ms-3 form-control w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
       
        <!--Type d'utilisateur -->
        <div>
        <x-text-input   type="hidden" name="type" value="instructor" />     
        </div>
        <!--Nombre d'années d'expérience -->
        <div class="input-group mb-3 ">
            <x-text-input id="nbExperience" placeholder="Nombre d'années d'expérience" class="block  me-3 ms-3 form-control mt-1 w-full" type="number" name="nbExperience" :value="old('nbExperience')" required autocomplete="nombre" />
            <x-input-error :messages="$errors->get('nbExperience')" class="mt-2" />
        </div>

         <!--Domaine -->
         <div class="input-group mb-3 ">
            <select class="me-3 ms-3" name="domaine" id="domaine" :value="old('domaine')" required>
      <option value="choix">Choisir le domaine</option>
      <option value="Bureautique ">Bureautique</option>
      <option value="infographie">Infographie</option>
      <option value="Developpement web">Développement web</option>
      <option value="Programmation">Programmation</option>
      <option value="Developpement mobile">Développement mobile</option>
      <option value="Base de données">Base de données</option>
      <option value="Gestion des projets">Gestion de projet</option>
      <option value="Modélistion">Modélisation</option>
      <option value="réseau Informatique">Réseaux informatiques</option>
    </select>
            <x-input-error :messages="$errors->get('domaine')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="input-group mb-3 ">
            <x-text-input id="password" placeholder="Mot de psse" class="block mt-1  me-3 ms-3 form-control w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="input-group mb-3 ">
              <x-text-input id="password_confirmation" placeholder="Confirmer le mot de psse" class="block mt-1  me-3 ms-3 form-control w-full"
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
  <!-- fin de l'enregistrement d'un instructeur -->