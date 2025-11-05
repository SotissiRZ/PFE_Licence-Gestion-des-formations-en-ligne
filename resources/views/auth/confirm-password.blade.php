@extends("layouts.FormLayout")
@section("form_layout")
    <div class="mb-4 text-sm text-center me-3 ms-3 text-gray-600">
        {{ __('Vous êtes dans un espace sécurisé de la plate-forme. Veuillez confirmer votre mot de passe avant de continuer.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="input-group mb-3 ">

            <x-text-input id="password" placeholder="Mot de passe" class="block form-control ms-3 me-3 mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="col-4">
        <button type="submit" class="btn btn-warning btn-block">Confirmer</button>
        </div>
    </form>
@endsection
