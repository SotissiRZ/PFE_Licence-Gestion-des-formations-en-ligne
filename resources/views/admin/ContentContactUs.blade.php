@extends("layouts.administrateur")

@section('contentadministrateur')
            <div class="accordion ms-2" id="accordionFlushExample ">
                @foreach ($messages as $message)
                    <div class="col-12">
                        <div class="card card-primary card-outline">                    
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-bold row justify-content-between" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{$message->id}}" aria-expanded="" aria-controls="collapse{{$message->id}}">
                                          <p class="col-6"> {{$message->Sujet}}</p> <p class="col-6 text-end">{{$message->created_at}}</p>
                                    </button>
                                </h2> 
                                <div id="collapse{{$message->id}}" class="accordion-collapse collapse show" data-bs-parent="#accordionFlushExample">              
                                    <div class="accordion-body">
                                        <div class=" row " style="background-color:var(--bs-border-color); border-radius:5px;" >
                                        <span class="col-8 ">                                         
                                        @php
                                            $userImage = $message->user && $message->user->Image ? Storage::url($message->user->Image) : asset('/images/logo_user.jpeg');
                                        @endphp

                                        <img src="{{ $userImage }}" alt="profil" class="img-thumbnail" style="height: 50px; border-radius: 50%; width: 50px;" data-bs-toggle="dropdown" aria-expanded="false">  
                                        <span class="fw-bold ms-2">{{$message->Nom}} {{$message->Prénom}}</span></span>
                                        <span class="col-4 fw-bold  text-end text-center">{{$message->user->Pays}}</span>
                                        </div>
                                        <p class="text-justify p-3" >
                                        {{$message->Contenu}}
                                        </p>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>   
                @endforeach
                <div class="d-flex justify-content-around">{{$messages->links('pagination::Bootstrap-4')}}</div>
        </div>
    <script>
            document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.accordion-button').forEach(button => {
                button.addEventListener('click', function() {
                    const messageId = this.getAttribute('aria-controls').replace('collapse', '');
                    lire(messageId);
                });
            });

            function lire(messageId) {
                fetch(`/message/${messageId}/lu`, {
                    method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: messageId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('lecture marquée');
                }
            })
            .catch(error => console.error('Error:', error));
         }
            });
    </script>
@endsection