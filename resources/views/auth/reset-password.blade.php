@extends("layouts.FormLayout")
@section("form_layout")

<p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Réinitialiser mon mot de passe</span></p>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        
        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="input-group mb-3 ">
            <x-text-input placeholder="E-mail" id="email" class="block mt-1  me-3 ms-3 form-control w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="input-group mb-3 ">
            <x-text-input id="password" placeholder="Mot de passe" class="block mt-1  me-3 ms-3 form-control w-full"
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

       <div class="d-grid gap-2 pe-5 ps-5">
        <button type="reset" class="btn btn-danger  mb-2  ">Annuler</button>
            <button type="submit" class="btn btn-success ">Réinitialiser</button>
        </div>
    </form>
@endsection
