
@extends("layouts.FormLayout")
@section("form_layout")

   <!-- Afficher les erreurs -->
        
                        <p class="login-box-msg bg-info fs-4 mb-3 text-center text-white text-decoration-underline ">Connectez-vous</p>
                        @if($errors->any())
                          @foreach($errors->all() as $error)
                          <div class="text-red">
                              {{$error}}
                          </div>
                          @endforeach 
                        @endif  
                        <x-auth-session-status class="mb-4" :status="session('status')" />
                              <form method="POST" action="{{ route('login') }}">
                              @csrf
                              <div class="input-group mb-3">
                                <x-input-label for="email"  />
                                <x-text-input id="email" class="block mt-1 w-full me-3 ms-3 form-control" type="email" placeholder="Email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                              </div>

                              <div class="input-group mb-3">
                                  <x-input-label for="password"  />
                                  <x-text-input id="password" class="block me-3 ms-3 form-control mt-1 w-full form-control" placeholder="Password"
                                  type="password"
                                  name="password"
                                  required autocomplete="current-password" />
                                  <x-input-error :messages="$errors->get('password')" class="mt-2 " />
                              </div>
                              <div class="row">
                              <div class="col-8">
                                <div class=" ms-3 icheck-primary">
                                  <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                    <span class="ms-2  ms-3 ">{{ __('Se souvenir de moi') }}</span>
                                  </label>
                                </div>
                              </div>
                              <!-- /.col -->
                              <div class="col-4">
                                <button type="submit" class="btn btn-info btn-block">Se connecter</button>
                              </div>
                              <!-- /.col -->
                              </div>
                              </form>
                              <p class="mb-1  ms-3">
                                @if (Route::has('password.request'))
                                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                  {{ __('Mot de passe oublié ?') }}
                                </a><br>
                                @endif
                                  <span>Vous n'avez pas de compte ?</span><a href="{{ route('inscription') }}"> Inscrivez-Vous !</a>
                              </p>
                          </div>
                          <!-- /.login-card-body -->
                      </div>
                      @endsection           
                 