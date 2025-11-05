
@extends("layouts.FormLayout")
@section("form_layout")

<p class="login-box-msg bg-info fs-4 mb-3 text-white text-center "><span class="">Mettre à jour mon profil</span></p>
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
       
        

    <form method="POST" action="{{ route('profile.update',['user'=>$user->id]) }} }}" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div class="input-group mb-3 ">
        
        <div class="input-group-text ms-3">Nom</div>
            <x-text-input  id="nom" class="block form-control mt-1  me-3  w-full" type="text" name="nom" value="{{ $user->nom }}" required/>
            <x-input-error :messages="$errors->get('nom')" class="mt-2" />
        </div> 
         <!-- Prénom -->
         <div class="input-group mb-3 ">
         <div class="input-group-text ms-3">Prénom</div>
            <x-text-input placeholder="Prénom" id="prénom" class="block form-control mt-1  me-3 w-full" type="text" name="prénom" value="{{ $user->prénom }}" required autofocus autocomplete="prénom" />
            <x-input-error :messages="$errors->get('prénom')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="input-group mb-3 ">
            <x-text-input placeholder="E-mail" id="email" class="block mt-1  me-3  form-control w-full" type="hidden" name="email" value="{{ $user->email}}" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

         <!--Type d'utilisateur -->
        <div>
        <x-text-input id="type"  type="hidden" name="type" value="{{(Auth::user()->Type) }}" />     
        </div>
        <!-- Pays -->
        <div class="input-group mb-3" id="pays">
        <label class="input-group-text ms-3" for="p">Pays</label>
            <select class="form-select  "  name="pays" id="p" >
                <option value="{{ $user->Pays}}" selected>{{ $user->Pays}}</option>
                <optgroup label="A">
                <option value="afghanistan">Afghanistan</option>
                <option value="afrique-du-sud">Afrique du Sud</option>
                <option value="albanie">Albanie</option>
                <option value="algerie">Algérie</option>
                <option value="allemagne">Allemagne</option>
                <option value="ancienne-republique-yougoslave-de-macedoine">Ancienne République yougoslave de Macédoine</option>
                <option value="andorre">Andorre</option>
                <option value="angola">Angola</option>
                <option value="anguilla">Anguilla</option>
                <option value="antarctique">Antarctique</option>
                <option value="antigua-et-barbuda">Antigua-et-Barbuda</option>
                <option value="antilles-neerlandaises">Antilles néerlandaises</option>
                <option value="arabie-saoudite">Arabie saoudite</option>
                <option value="argentine">Argentine</option>
                <option value="armenie">Arménie</option>
                <option value="aruba">Aruba</option>
                <option value="australie">Australie</option>
                <option value="autriche">Autriche</option>
                <option value="azerbaidjan">Azerbaïdjan</option>
                    </optgroup>
                    <optgroup label="B">
                <option value="bahamas">Bahamas</option>
                <option value="bahrein">Bahreïn</option>
                <option value="bangladesh">Bangladesh</option>
                <option value="barbade">Barbade</option>
                <option value="belgique">Belgique</option>
                <option value="belize">Belize</option>
                <option value="benin">Bénin</option>
                <option value="bermudes">Bermudes</option>
                <option value="bhoutan">Bhoutan</option>
                <option value="bielorussie">Biélorussie</option>
                <option value="bolivie">Bolivie</option>
                <option value="bosnie-et-herzegovine">Bosnie-et-Herzégovine</option>
                <option value="botswana">Botswana</option>
                <option value="bresil">Brésil</option>
                <option value="brunei-darussalam">Brunei Darussalam</option>
                <option value="bulgarie">Bulgarie</option>
                <option value="burkina-faso">Burkina Faso</option>
                        <option value="burundi">Burundi</option>
                    </optgroup>
                    <optgroup label="C">
                <option value="cambodge">Cambodge</option>
                <option value="cameroun">Cameroun</option>
                <option value="canada">Canada</option>
                <option value="cap-vert">Cap-Vert</option>
                <option value="chili">Chili</option>
                <option value="chine">Chine</option>
                <option value="chypre">Chypre</option>
                <option value="colombie">Colombie</option>
                <option value="comores">Comores</option>
                <option value="congo">Congo</option>
                <option value="costa-rica">Costa Rica</option>
                <option value="cote-d-ivoire">Côte d'Ivoire</option>
                <option value="croatie">Croatie</option>
                <option value="cuba">Cuba</option>
                    </optgroup>
                    <optgroup label="D">
                <option value="danemark">Danemark</option>
                <option value="djibouti">Djibouti</option>
                <option value="dominique">Dominique</option>
                </optgroup>
                <optgroup label="E">
                <option value="egypte">Égypte</option>
                <option value="el-salvador">El Salvador</option>
                <option value="emirats-arabes-unis">Émirats arabes unis</option>
                <option value="equateur">Équateur</option>
                <option value="erythree">Érythrée</option>
                <option value="espagne">Espagne</option>
                <option value="estonie">Estonie</option>
                <option value="etats-federes-de-micronesie">États fédérés de Micronésie</option>
                <option value="etats-unis">États-Unis</option>
                        <option value="ethiopie">Éthiopie</option>
                    </optgroup>
                    <optgroup label="F">
                <option value="fidji">Fidji</option>
                        <option value="finlande">Finlande</option>
                        <option value="france">France</option>
                    </optgroup>
                    <optgroup label="G">
                <option value="gabon">Gabon</option>
                <option value="gambie">Gambie</option>
                <option value="georgie">Géorgie</option>
                <option value="georgie-du-sud-et-les-iles-sandwich-du-sud">Géorgie du Sud-et-les Îles Sandwich du Sud</option>
                <option value="ghana">Ghana</option>
                <option value="gibraltar">Gibraltar</option>
                <option value="grece">Grèce</option>
                <option value="grenade">Grenade</option>
                <option value="groenland">Groenland</option>
                <option value="guadeloupe">Guadeloupe</option>
                <option value="guam">Guam</option>
                <option value="guatemala">Guatemala</option>
                <option value="guinee">Guinée</option>
                <option value="guinee-equatoriale">Guinée équatoriale</option>
                <option value="guinee-bissau">Guinée-Bissau</option>
                <option value="guyane">Guyane</option>
                <option value="guyane-francaise">Guyane française</option>
                    </optgroup>
                    <optgroup label="H">
                <option value="haiti">Haïti</option>
                <option value="honduras">Honduras</option>
                <option value="hong-kong">Hong Kong</option>
                <option value="hongrie">Hongrie</option>
                    </optgroup>
                    <optgroup label="I">
                <option value="ile-bouvet">Ile Bouvet</option>
                        <option value="ile-christmas">Ile Christmas</option>
                <option value="ile-norfolk">Île Norfolk</option>
                <option value="ile-pitcairn">Île Pitcairn</option>
                <option value="iles-aland">Iles Aland</option>
                <option value="iles-cayman">Iles Cayman</option>
                <option value="iles-cocos-keeling">Iles Cocos (Keeling)</option>
                <option value="iles-cook">Iles Cook</option>
                <option value="iles-feroe">Îles Féroé</option>
                <option value="iles-heard-et-macdonald">Îles Heard-et-MacDonald</option>
                <option value="iles-malouines">Îles Malouines</option>
                <option value="iles-mariannes-du-nord">Îles Mariannes du Nord</option>
                <option value="iles-marshall">Îles Marshall</option>
                <option value="iles-mineures-eloignees-des-etats-unis">Îles mineures éloignées des États-Unis</option>
                <option value="iles-salomon">Îles Salomon</option>
                <option value="iles-turques-et-caiques">Îles Turques-et-Caïques</option>
                <option value="iles-vierges-britanniques">Îles Vierges britanniques</option>
                <option value="iles-vierges-des-etats-unis">Îles Vierges des États-Unis</option>
                <option value="inde">Inde</option>
                <option value="indonesie">Indonésie</option>
                <option value="iraq">Iraq</option>
                <option value="irlande">Irlande</option>
                <option value="islande">Islande</option>
                <option value="israel">Israël</option>
                <option value="italie">Italie</option>
                    </optgroup>
                    <optgroup label="J">
                <option value="jamahiriya-arabe-libyenne">Jamahiriya arabe libyenne</option>
                <option value="jamaique">Jamaïque</option>
                <option value="japon">Japon</option>
                <option value="jordanie">Jordanie</option>
                    </optgroup>
                    <optgroup label="K">
                <option value="kazakhstan">Kazakhstan</option>
                <option value="kenya">Kenya</option>
                <option value="kirghizistan">Kirghizistan</option>
                <option value="kiribati">Kiribati</option>
                        <option value="koweit">Koweït</option>
                    </optgroup>
                    <optgroup label="L">
                <option value="lesotho">Lesotho</option>
                <option value="lettonie">Lettonie</option>
                <option value="liban">Liban</option>
                <option value="liberia">Libéria</option>
                <option value="liechtenstein">Liechtenstein</option>
                <option value="lituanie">Lituanie</option>
                <option value="luxembourg">Luxembourg</option>
                    </optgroup>
                    <optgroup label="M">
                <option value="macao">Macao</option>
                <option value="madagascar">Madagascar</option>
                <option value="malaisie">Malaisie</option>
                <option value="malawi">Malawi</option>
                <option value="maldives">Maldives</option>
                <option value="mali">Mali</option>
                <option value="malte">Malte</option>
                <option value="maroc">Maroc</option>
                <option value="martinique">Martinique</option>
                <option value="maurice">Maurice</option>
                <option value="mauritanie">Mauritanie</option>
                <option value="mayotte">Mayotte</option>
                <option value="mexique">Mexique</option>
                <option value="monaco">Monaco</option>
                <option value="mongolie">Mongolie</option>
                <option value="montserrat">Montserrat</option>
                <option value="mozambique">Mozambique</option>
                <option value="myanmar">Myanmar</option>
                </optgroup>
                <optgroup label="N">
                <option value="namibie">Namibie</option>
                <option value="nauru">Nauru</option>
                <option value="nepal">Népal</option>
                <option value="nicaragua">Nicaragua</option>
                <option value="niger">Niger</option>
                <option value="nigeria">Nigéria</option>
                <option value="niue">Niué</option>
                <option value="norvege">Norvège</option>
                <option value="nouvelle-caledonie">Nouvelle-Calédonie</option>
                <option value="nouvelle-zelande">Nouvelle-Zélande</option>
                </optgroup>
                <optgroup label="O">
                <option value="oman">Oman</option>
                        <option value="ouganda">Ouganda</option>
                        <option value="ouzbekistan">Ouzbékistan</option>
                    </optgroup>
                    <optgroup label="P">
                <option value="pakistan">Pakistan</option>
                <option value="palaos">Palaos</option>
                <option value="panama">Panama</option>
                <option value="papouasie-nouvelle-guinee">Papouasie-Nouvelle-Guinée</option>
                <option value="paraguay">Paraguay</option>
                <option value="pays-bas">Pays-Bas</option>
                <option value="perou">Pérou</option>
                <option value="philippines">Philippines</option>
                <option value="pologne">Pologne</option>
                <option value="polynesie-francaise">Polynésie française</option>
                <option value="porto-rico">Porto Rico</option>
                <option value="portugal">Portugal</option>
                <option value="province-chinoise-de-taiwan">Province chinoise de Taiwan</option>
                    </optgroup>
                    <optgroup label="Q">
                <option value="qatar">Qatar</option>
                    </optgroup>
                    <optgroup label="R">
                <option value="republique-arabe-syrienne">République arabe syrienne</option>
                <option value="republique-centrafricaine">République centrafricaine</option>
                <option value="republique-de-coree">République de Corée</option>
                <option value="republique-de-moldavie">République de Moldavie</option>
                <option value="republique-democratique-du-congo">République démocratique du Congo</option>
                <option value="republique-dominicaine">République dominicaine</option>
                <option value="republique-islamique-d-iran">République islamique d'Iran</option>
                <option value="republique-populaire-democratique-de-coree">République populaire démocratique de Corée</option>
                <option value="republique-populaire-du-laos">République Populaire du Laos</option>
                <option value="republique-tcheque">République tchèque</option>
                <option value="republique-unie-de-tanzanie">République-Unie de Tanzanie</option>
                <option value="reunion">Réunion</option>
                <option value="roumanie">Roumanie</option>
                <option value="royaume-uni">Royaume-Uni</option>
                <option value="russie">Russie</option>
                <option value="rwanda">Rwanda</option>
                </optgroup>
                <optgroup label="S">
                <option value="sahara-occidental">Sahara occidental</option>
                    <option value="saint-christophe-et-nieves">Saint-Christophe-et-Niévès</option>
                    <option value="saint-marin">Saint-Marin</option>
                    <option value="saint-pierre-et-miquelon">Saint-Pierre-et-Miquelon</option>
                    <option value="saint-siege-cite-du-vatican">Saint-Siège (Cité du Vatican)</option>
                    <option value="saint-vincent-et-les-grenadines">Saint-Vincent-et-les Grenadines</option>
                    <option value="sainte-helene">Sainte-Hélène</option>
                    <option value="sainte-lucie">Sainte-Lucie</option>
                    <option value="samoa">Samoa</option>
                    <option value="samoa-americaines">Samoa américaines</option>
                    <option value="sao-tome-et-principe">Sao Tomé-et-Principe</option>
                    <option value="senegal">Sénégal</option>
                    <option value="serbie-et-montenegro">Serbie-et-Monténégro</option>
                    <option value="seychelles">Seychelles</option>
                    <option value="sierra-leone">Sierra Leone</option>
                    <option value="singapour">Singapour</option>
                    <option value="slovaquie">Slovaquie</option>
                    <option value="slovenie">Slovénie</option>
                    <option value="somalie">Somalie</option>
                    <option value="soudan">Soudan</option>
                    <option value="sri-lanka">Sri Lanka</option>
                    <option value="suede">Suède</option>
                    <option value="suisse">Suisse</option>
                    <option value="suriname">Suriname</option>
                    <option value="svalbard-et-jan-mayen">Svalbard et Jan Mayen</option>
                    <option value="swaziland">Swaziland</option>
                    </optgroup>
                    <optgroup label="T">
                            <option value="tadjikistan">Tadjikistan</option>
                    <option value="tchad">Tchad</option>
                    <option value="territoire-britannique-de-l-ocean-indien">Territoire britannique de l'océan Indien</option>
                    <option value="territoire-francais-du-sud">Territoire Francais du Sud</option>
                    <option value="territoires-palestiniens-occupes">Territoires palestiniens occupés</option>
                    <option value="thailande">Thaïlande</option>
                    <option value="timor-oriental">Timor oriental</option>
                    <option value="togo">Togo</option>
                    <option value="tokelau">Tokelau</option>
                    <option value="tonga">Tonga</option>
                    <option value="trinite-et-tobago">Trinité-et-Tobago</option>
                    <option value="tunisie">Tunisie</option>
                    <option value="turkmenistan">Turkménistan</option>
                    <option value="turquie">Turquie</option>
                        <option value="tuvalu">Tuvalu</option>
                        </optgroup>
                        <optgroup label="U">
                        <option value="ukraine">Ukraine</option>
                        <option value="uruguay">Uruguay</option>
                        </optgroup>
                        <optgroup label="V">
                        <option value="vanuatu">Vanuatu</option>
                        <option value="venezuela">Vénézuéla</option>
                        <option value="vietnam">Vietnam</option>
                        </optgroup>
                        <optgroup label="W">
                        <option value="wallis-et-futuna">Wallis-et-Futuna</option>
                        </optgroup>
                        <optgroup label="Y">
                        <option value="yemen">Yémen</option>
                        </optgroup>
                        <optgroup label="Z">
                        <option value="zambie">Zambie</option>
                        <option value="zimbabwe">Zimbabwe</option>
                        </optgroup>
            </select>
             
        </div>

        <!--Nombre d'années d'expérience -->
        <div class="input-group mb-3 " id="experience">
        <div class="input-group-text ms-3">Nombre d'années d'expérience</div>
            <x-text-input  placeholder="Nombre d'années d'expérience" class="block  me-3 form-control mt-1 w-full" type="number" name="nbExperience" value="{{ $user->NB_A_Expérience }}"  />
            <x-input-error :messages="$errors->get('nbExperience')" class="mt-2" />
        </div>

         <!--Domaine -->
         <div class="input-group mb-3 " id="domaine">
            <div class="input-group-text ms-3">Domaine</div>
            <select class="me-3 form-select mt-1" name="domaine"   >
                <option value="{{ $user->Domaine}}" selected>{{ $user->Domaine}}</option>
                <option value="bureautique">Bureautique</option>
                <option value="infographie">Infographie</option>
                <option value="devweb">Développement web</option>
                <option value="programmation">Programmation</option>
                <option value="devmobile">Développement mobile</option>
                <option value="bd">Base de données</option>
                <option value="gestion">Gestion de projet</option>
                <option value="modelistion">Modélisation</option>
                <option value="reseau">Réseaux informatiques</option>
            </select>
            <x-input-error :messages="$errors->get('domaine')" class="mt-2" />
        </div>

        <!-- image de profil -->
        <div>
            <div class="input-group mb-3 ">
            <input type="file" class="form-control  ms-3 " id="inputGroupFile02" name="image" value="{{ $user->Image }}">
            <label class="input-group-text me-3" for="inputGroupFile02">Image de profil</label>
            </div>
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>

        <div class="d-grid gap-2 pe-5 ps-5">
            <a class="btn btn-danger  mb-2  " href="{{route('userview')}}">Abandonner</a>
            <button type="submit" class="btn btn-success ">Enregistrer </button>
        </div>
    </form>
    
   
    <script>
          var type=document.getElementById('type');
              var champPays = document.getElementById('pays');
              if (type.value === 'user') {
                champPays.style.display = 'flex';
              } else {
                champPays.style.display = 'none';
              }
         
    </script> 
    <script>
          var type=document.getElementById('type');
              var champDomaine = document.getElementById('domaine');
              var champExp = document.getElementById('experience');
              if (type.value === 'instructor') {
                champDomaine.style.display = 'flex';
                champExp.style.display = 'flex';
              } else {
                champExp.style.display = 'none';
                champDomaine.style.display = 'none';
              }
         
      </script>         
   @endsection