@extends("layouts.FormLayout")
@section("form_layout")
    <div class="mb-4 text-sm ms-3 me-3 text-center text-gray-600">
        {{ __('Merci pour l\'enregistrement! Avant de commencer, pourriez-vous vérifier votre adresse e-mail en cliquant sur le lien que nous venons 
            de vous envoyer par e-mail ? Si vous n\'avez pas reçu l\'e-mail, nous vous en enverrons volontiers un autre.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm ms-3 me-3 text-center text-green-600">
            {{ __('Un nouveau lien de vérification est envoyé à l\'email que vous avez fourni lors de votre inscription.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div class="d-grid gap-2 pe-5 ps-5">
        <button type="reset" class="btn btn-primary  mb-2  ">Renvoyer le mail de vérification</button>
        </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <div class="d-grid gap-2 pe-5 ps-5">
        <button type="reset" class="btn btn-warning  mb-2  ">Se déconnecter</button>
        </div>
        </form>
    </div>
@endsection
