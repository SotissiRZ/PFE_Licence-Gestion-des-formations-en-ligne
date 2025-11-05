
@extends("layouts.administrateur")
                
@section('contentadministrateur')

<h3 class=" bg-primary  text-light text-center mb-3">Tableau de bord</h3>
        <div class="card  " >
            <div class="card-body   " >
                <div class="card ">
                    <div class=" row justify-content-around ">
                        <div class="card bg-success mb-3 col-2 p-0" style="max-width: 18rem;">
                            <div class="card-header text-center fw-bold text-light bg-danger m-0 p-0">Chiffre d'affaire</div>
                            <div class="card-body text-center">
                                <h1 class="card-title fw-bold text-light">{{$ca}} $</h1>
                            
                            </div>
                        </div>
                        <div class="card bg-warning mb-3 col-2 p-0" style="max-width: 18rem;">
                            <div class="card-header text-center fw-bold text-light bg-dark m-0 p-0">Nouvelles inscriptions</div>
                            <div class="card-body text-center">
                                <h1 class="card-title fw-bolder">{{$new_inscriptions}}</h1>
                            
                            </div>
                        </div>
                        <div class="card bg-dark mb-3 col-2 p-0" style="max-width: 18rem;">
                            <div class="card-header text-center fw-bold text-light bg-primary m-0 p-0">Nombre d'abonnés</div>
                            <div class="card-body text-center text-light">
                                <h1 class="card-title fw-bold">{{$nb_abonnés}}</h1>
                            
                            </div>
                        </div>
                        <div class="card bg-info mb-3 col-2 p-0" style="max-width: 18rem;">
                            <div class="card-header text-center fw-bold text-light bg-danger m-0 p-0">Nombre de cours</div>
                            <div class="card-body text-center text-dark">
                                <h1 class="card-title fw-bold">{{$nb_cours}}</h1>
                            
                            </div>
                        </div>
                        <div class="card bg-secondary mb-3 col-2 p-0" style="max-width: 18rem;">
                            <div class="card-header text-center fw-bold text-light bg-dark m-0 p-0">Nombre d'Instructeurs</div>
                            <div class="card-body text-center text-light">
                                <h1 class="card-title fw-bold">{{$nb_instructeurs}}</h1>
                            
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row justify-content-around m-3">
                    <div class="card col-6 p-0" style="height: 340px; ">
                        <h5 class="input-group-text text-primary text-center fw-bold">Type de revenu</h5>
                        <canvas id="transactionChart">

                        </canvas>
                    </div>
                    <div  class="card col-6 p-0">
                        <h5 class="input-group-text text-primary text-center fw-bold">Abonnements par mois</h5>
                        <canvas id="subscriptionChart"></canvas>
                    </div>                   
                </div> 
            </div>
            <div class=" row ">
                    <div class="col-6">
                        <div class="  card  p-0 d-flex ">
                        <div class="card-body  " >
                        <h5 class="input-group-text text-primary text-center fw-bold">Vidéos les plus suivies</h5>
                            @foreach($tutoriels as $tuto)
                            <div class="row ">
                                <div class="col-4">
                                    <a href="{{route('lecteur',['video'=>$tuto])}}" class="video-link">
                                    <video  src="{{Storage::url($tuto->Contenu)}}" poster="{{Storage::url($tuto->Miniature)}}" height="80px" style="border-radius: 5px;"></video>
                                    </a>
                                </div>
                                <div class="col-8">
                                    <h6 class="text-start"> {{$tuto->Titre}}</h6>
                                    <div class="row">
                                        <p class="col-3"><i class="bi bi-eye"></i> {{$tuto->views}}</p>
                                        <p class="text-danger col-3"><i class="bi bi-suit-heart-fill"></i> {{$tuto->likes()->count()}}</p>
                                    </div>
                                
                                </div>                        
                            </div>
                            @endforeach
                        </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="  card  p-0 d-flex ">
                        <div class="card-body  " >
                        <h5 class="input-group-text text-primary text-center fw-bold">Formations les plus achetées</h5>
                            @foreach($topFormations as $f)
                            <div class="row ">
                                <div class="col-4 p-1">
                                    <img src="{{Storage::url($f->Image)}}" alt="" height="80px" width="140px" style="border-radius: 5px;">
                                </div>
                                <div class="col-8">
                                    <h6 class="text-start"> {{$f->Titre}}</h6>
                                    <div class="row">
                                        <p class="col-3 text-success"><i class="bi bi-cart-check-fill"></i> {{$f->showNA($f->id)}}</p>
                                        <p class="text-success col-4"><i class="bi bi-wallet-fill"></i>  {{$f->payments()->sum('prix')}} $</p>
                                    </div>
                                
                                </div>                        
                            </div>
                            @endforeach
                        </div>
                        </div>  
                    </div>
            </div>
        </div>

  
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Abonnements par Mois
            fetch('/chart/subscription-data')
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('subscriptionChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                            datasets: [{
                                label: 'Abonnements',
                                data: Object.values(data),
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 200, 
                                    ticks: {
                                        stepSize: 20 
                                    }
                                }
                            }
                        }
                    });
                });

            // Transactions (Premium vs Formation)
            fetch('/chart/transaction-data')
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('transactionChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: ['Premium', 'Formation'],
                            datasets: [{
                                label: 'Transactions',
                                data: [data.premium, data.formation],
                                backgroundColor: ['rgba(255, 99, 132, 0.2)', 'rgba(54, 162, 235, 0.2)'],
                                borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)'],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'right',
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (tooltipItem) {
                                            return tooltipItem.label + ': ' + tooltipItem.raw;
                                        }
                                    }
                                }
                            }

                        }
                    });
                });
        });
    </script>
@endsection