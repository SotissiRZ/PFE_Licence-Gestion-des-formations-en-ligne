@extends("layouts.formateur")

@section('contentformateur')
<h5 class="bg-info text-center text-light">Mes messages</h5>
<div class="accordion ms-2" id="accordionFlushExample ">
                @foreach ($messages as $index => $message)
                    <div class="col-12">
                        <div class="card card-primary card-outline">                    
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-bold row justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$index}}" aria-expanded="true" aria-controls="collapse{{$message->id}}">
                                        <span class="row justify-content-between">
                                            <span>
                                                <img src="{{Storage::url($message->user->Image)}}" alt="profil"  class=" img-thumbnail" style="height: 50px ;border-radius:50%; width: 50px;" 
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <span class="fw-bold ">{{$message->user->nom}} {{$message->user->prénom}}</span> 
                                            </span>
                                            <span class=" text-end">{{$message->created_at}}</span>
                                        </span>                                     
                                    </button>
                                </h2>
                                <div id="collapse{{$index}}" class="accordion-collapse collapse show" data-bs-parent="#accordionFlushExample">              
                                    <div class="accordion-body">
                                        <p class="text-justify p-3" >
                                        {{$message->Message}}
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
                markAsRead(messageId);
            });
        });

        function markAsRead(messageId) {
            fetch(`/messages/${messageId}/lu`, {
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
                    console.log('Message marked as read');
                }
            })
            .catch(error => console.error('Error:', error));
        }
        });
    </script>
@endsection 