@extends("layouts.FormLayout")
@section("form_layout")
<p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Réinitialisation de mot de passe</span></p>
    <div class="mb-4 text-sm text-center ms-3 me-3 text-gray-600">
        {{ __("Vous avez oublié votre mot de passe , pas d'inquiétude ! Renseignez juste votre adresse email et nous vous enverrons le lien de réinitialisation.") }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="input-group mb-3 ">
            <x-text-input placeholder="E-mail" class="block form-control me-3 ms-3 mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="d-grid gap-2 pe-5 ps-5">
        <button type="submit" class="btn btn-primary  mb-2  ">Envoyer le lien</button>
        </div>
    </form>
@endsection
