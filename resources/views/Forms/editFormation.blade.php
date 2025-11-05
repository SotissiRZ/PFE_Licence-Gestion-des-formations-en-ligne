@extends("layouts.FormLayout")
@section("form_layout") 

<!-- Enregistrer yne formation interactive -->

      <p class="login-box-msg bg-info fs-4 mb-3 text-white text-center">Ajouter une formation interactive</p>
      @if (session("status")) 
                <div class="alert alert-success">
                  {{ session("status") }}
                </div>
            @endif
            @if ($errors->any())
              <ul>
                @foreach($errors->all() as $error)
                  <li class="alert alert-danger">{{$error}}</li>
                @endforeach
              </ul>
            @endif
        <form action="{{ route('update_formation',['formation'=>$formation->id]) }}" method="post" enctype="multipart/form-data" style="background-color: cornflowerblue;">
          @csrf
          <input type="hidden" name="_method" value="put">
        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="domaine">Domaine de la formation</label>
          <select class="block form-select mt-1  me-3 w-full" placeholder="Le nom de la formation" name="domaine" id="domaine"  value="">
            <option value="{{ $formation->Domaine}}">{{ $formation->Domaine}}</option>
            <optgroup label="Bureautique">
            <option value="windows">Système windows</option>
            <option value="word">Word</option>
            <option value="powerpoint">PowerPoint</option>
            <option value="excel">Excel</option>
            <option value="powerbi">PowerBI</option>
            <option value="publisher">Publisher</option>
            <option value="teams">Microsoft Teams</option>
            <option value="project">Microsoft Project</option>
            </optgroup>
            <optgroup label="Infographie">
            <option value="photoshop">Adobe Photoshop</option>
            <option value="illustrator">Adobe Illustrator</option>
            <option value="indesign">Adobe Indesign</option>
            <option value="canva">Canva</option>
            <option value="inkscape">Inkscape</option>
            </optgroup>
            <optgroup label="Développement web">
            <option value="html">HTML</option>
            <option value="css">CSS</option>
            <option value="wordpress">Wordpress</option>
            <option value="js">Java Script</option>
            <option value="php">PHP</option>
            <option value="laravel">Laravel</option>
            <option value="bootstrap">Bootstrap</option>
            <option value="jee">JEE</option>
            <option value="angular">Angular</option>
            <option value="vue">Vue</option>
            <option value="django">Django</option>
            </optgroup>
            <optgroup label="Programmation">
            <option value="langage c">Langage C</option>
            <option value="c++">C++</option>
            <option value="c#">C#</option>
            <option value="python">Python</option>
            <option value="java">Java</option>
            <option value="dart">Dart</option>
            </optgroup>
            <optgroup label="Développement mobile">
            <option value="react native">React Native</option>
            <option value="flutter">Flutter</option>
            <option value="xamarin">Xamarin</option>
            </optgroup>
            <optgroup label="Base de données">
            <option value="sql">SQL</option>
            <option value="tsql">Transact SQl</option>
            <option value="plsql">PL/SQl</option>
            <option value="mysql">Mysql</option>
            <option value="postgresql">PosgreSQL</option>
            <option value="oracle">Oracle</option>
            </optgroup>
            <optgroup label="Modélisation">
            <option value="uml">UML</option>
            <option value="e/a">Entité/Assocition</option>
            </optgroup>
            <optgroup label="Autres">
            <option value="gestion">Gestion de projet</option>
            <option value="reseau">Réseaux informatiques</option>
            </optgroup>
            
          </select>
        </div>

        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="title">Titre de la formation</label>
          <input type="text" class="block form-control mt-1  me-3  w-full" id="title" placeholder=" Titre de la formation" name="titre" value="{{ $formation->Titre}}" >
        </div>

        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="prix">Prix de la formation</label>
          <input type="number" class="block form-control mt-1  me-3 w-full" id="prix" placeholder=" le prix de la formation" name="prix" value="{{ $formation->Prix}}" >
        </div>

        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="nbseance">Nombre de séances</label>
          <input type="number" class="block form-control mt-1  me-3  w-full" id="nbseance" placeholder=" Nombre de séances de la formation " name="nbseance" value="{{ $formation->Nb_séances}}" >
        </div>

        <div class="input-group mb-3">
          <input type="hidden" class="block form-control mt-1  me-3  w-full"  name="ins_mail" value="{{$formation->Mail_Instituteur}}" >
        </div>
       
        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="illustration">Image d'illustration</label>
          <input type="file" class="block form-control mt-1  me-3  w-full" id="illustration"  name="illustration" value="{{ $formation->Image}}" >
        </div>
        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="programme">Programme</label>
          <input type="file" class="block form-control mt-1  me-3  w-full" id="programme"  name="programme" value="{{ $formation->programme }}" >
        </div>
        <div class="input-group mb-3">
        <label class="input-group-text ms-3" for="description">Description</label>
        <textarea name="description" class="block form-control mt-1 w-full me-3" id="description"  rows="10" value="">{{ $formation->Description}}</textarea>
        </div>

        <div class="d-grid gap-2 pe-5 ps-5">
            <button type="reset" class="btn btn-danger  mb-2  ">Abandonner</button>
            <button type="submit" class="btn btn-success ">Modifier</button>
        </div>
        </form>
      </div>
    </div>
    <!-- fin dde l'enregistrement d'une formation interactive -->
@endsection