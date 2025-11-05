<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teaching Space | Facturation</title>
                            <!-- Bootstrap CSS & JS -->
                            <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/all.min.css">
    <script src="/js/bootstrap.bundle.min.js" ></script>
                  <!-- END Bootstrap -->
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <div class="container">
          
        <div class="col-8 position-absolute top-50 start-50 translate-middle " style="height: 400px;">
        <h1 class="text-primary text-center">Teaching Space | Facturation </h1>
        <div>
            <h3 class="text-center"> Bienvenue {{Auth::user()->prénom}} {{Auth::user()->nom}} !</h3>
            <p class="text-center">
                Pour le passage à un compte premium , vous serez facturé à <span class="fw-bold text-danger">25$</span> . Cette abonnement est valide pour <span class="text-danger">30 jours</span>
                à compter de la date de votre paiement . Toutefois , il reste renouvelabe après expiration .
            </p>
            <h5 class="text-secondary text-center">La somme payée n'est pas remboursable , en continuant l'opération de paiement ,vous acceptez nos politiques .</h5>
            <p>Pour toutes autres réclamations ,veuillez <a href="{{route('contact')}}">nous contacter</a></p>
        </div>
            <div class="card  ">
              
                <div class="card-body login-card-body m-0 p-0 ">
                    @if(session('success'))
                        <p>{{ session('success') }}</p>
                    @endif

                    @if(session('error'))
                        <p>{{ session('error') }}</p>
                    @endif

                    <div class="row justify-content-center">

                        <!-- Formulaire pour le compte premium -->
                        <div class="col-8 justify-content-around">
                            <h5 class="bg-primary text-center text-light">Paiement par carte</h5>
                            <img src="/img/stripe-card_logo.jpeg" alt="card logo" class="m-1">
                            <form class="justify-content-around ms-1" id="payment-form" method="POST" action="{{ route('payment', ['type' => 'premium', 'provider' => 'stripe']) }}">
                                @csrf
                                <div class="form-row">
                                    <label for="card-number-element">Numéro de carte</label>
                                    <div id="card-number-element" class="StripeElement"></div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <label for="card-expiry-element">Date d'expiration</label>
                                        <div id="card-expiry-element" class=" StripeElement "></div>
                                    </div>
                                    <div class="col-6">
                                        <label for="card-cvc-element">Code de sécurité</label>
                                        <div id="card-cvc-element" class="StripeElement "></div>
                                    </div>
                                </div>
                                <button type="submit " class="btn btn-primary mt-3">Valider le paiement</button>
                                <div id="card-errors" role="alert" class="text-danger"></div>
                                <input type="hidden" name="payment_method" id="payment_method">
                            </form>
                        </div>
                        <div class=" card col-4 justify-content-center">
                            <img src="/img/paypal_logo.jpeg" alt="logo_paypal">
                            <form class="  p-5 " method="POST" action="{{ route('payment', ['type' => 'premium', 'provider' => 'paypal']) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary fw-bold ">Paiement avec PayPal</button>
                            </form>
                        </div>
                    </div>
                </div>                 
            </div>
        </div>
    </div>
   <script>
        var stripe = Stripe('{{ env("STRIPE_KEY") }}');
        var elements = stripe.elements();

        var style = {
            base: {
                color: '#32325d',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '16px',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        };

        var cardNumber = elements.create('cardNumber', {style: style});
        cardNumber.mount('#card-number-element');

        var cardExpiry = elements.create('cardExpiry', {style: style});
        cardExpiry.mount('#card-expiry-element');

        var cardCvc = elements.create('cardCvc', {style: style});
        cardCvc.mount('#card-cvc-element');

        var form = document.getElementById('payment-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            stripe.createToken(cardNumber).then(function(result) {
                if (result.error) {
                    var errorElement = document.getElementById('card-errors');
                    errorElement.textContent = result.error.message;
                } else {
                    stripeTokenHandler(result.token);
                }
            });
        });

        function stripeTokenHandler(token) {
            var form = document.getElementById('payment-form');
            var hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'stripeToken');
            hiddenInput.setAttribute('value', token.id);
            form.appendChild(hiddenInput);
            form.submit();
        }
    </script>

</body>
</html>