<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Cours;
use App\Models\Image;
use App\Models\ContactUs;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use App\Models\FormationInteractive;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\RedirectResponse;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    
    public function create(): View
    {
            return view('auth.register');
            
    }
    
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        //dd($request->nom);
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prénom' => ['required', 'string', 'max:255'],
            'pays' => [ 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'domaine' => ['string', 'max:255'],
            'nbExperience' => [ 'integer', 'min:0'],           
        ]);
        $path="";
        if($request->image){
            $filename= time().'.'.$request->image->extension();
            $path=$request->file('image')->storeAs('ProfilImages',$filename, 'public');
        }
        $user = User::create([
            'nom' => $request->nom,
            'prénom' => $request->prénom,
            'email' => $request->email,
            'Pays' => $request->pays,
            'Domaine' => $request->domaine,
            'NB_A_Expérience' => $request->nbExperience,
            'password' => Hash::make($request->password),
            'Image' => $path,
            'Type' => 'user', // Jamais confiance au client pour le rôle : toute inscription publique crée un compte "user".
        ]);

        event(new Registered($user));
         
        return back()->with('status','Bienvenue  :' .$request->nom. '. Création de compte réussie !');     
    }

    /**
     * Créer un compte admin ou instructeur.
     * Accessible uniquement via les routes protégées par le middleware 'Administration'
     * (CheckAdmin), donc le champ 'type' envoyé par le formulaire caché peut être
     * validé contre une liste fermée sans risque d'escalade de privilège par un tiers.
     */
    public function storePerso(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prénom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'type' => ['required', 'string', 'in:admin,instructor'],
            'nbExperience' => ['nullable', 'integer', 'min:0'],
        ]);

        $path = "";
        if ($request->image) {
            $filename = time().'.'.$request->image->extension();
            $path = $request->file('image')->storeAs('ProfilImages', $filename, 'public');
        }

        $user = User::create([
            'nom' => $request->nom,
            'prénom' => $request->prénom,
            'email' => $request->email,
            'NB_A_Expérience' => $request->nbExperience,
            'password' => Hash::make($request->password),
            'Image' => $path,
            'Type' => $request->type,
        ]);

        event(new Registered($user));

        return back()->with('status', 'Compte '.$request->type.' créé avec succès pour '.$request->nom.' !');
    }

    public function list_instructeurs(){
        $instructors = User::where('Type','instructor')->paginate(10);
        $nbInstructor= User::where('Type','instructor')->count();
        $nb_Newmessages = ContactUs::where('Lu', false)->count();
        return view('admin.list_instructeur',compact('instructors','nbInstructor','nb_Newmessages'))
        ;
    }
    public function list_collaborateurs(){
        $users = User::where('Type','instructor')->paginate(10);
        return view('instructeur.mesCollaborateurs',compact('users'))
        ;
    }
    public function list_instructeursUser(){
        $instructors = User::where('Type','instructor')->paginate(8);
        return view('User.list_instructeur',compact('instructors'))
        ;
    }

    public function list_users(Request $request){
        $users = User::where('Type','user')->paginate(10);
        $nbUser= User::where('Type','user')->count();
        $nb_Newmessages = ContactUs::where('Lu', false)->count();
        $query = $request->input('query');
    
        if ($query) {
    
            // Filtrer les vidéos en fonction du terme de recherche
            $users = $users->filter(function ($video) use ($query) {
                return stripos($video->nom, $query) !== false ||
                       stripos($video->Domaine, $query) !== false ||
                       stripos($video->prénom, $query) !== false ||
                       stripos($video->email, $query) !== false ||
                       stripos($video->Pays, $query) !== false;
            });
           
        }
        
        return view('admin.listUser',compact('users','nbUser','nb_Newmessages')); ;
    }

    public function list_admins(){
        $admins = User::orderBy('id')->where('Type','admin')->paginate(10);
        $mainAdminId = $admins->first()->id;
        $nbAdmin= User::where('Type','admin')->count();
        $nb_Newmessages = ContactUs::where('Lu', false)->count();
        return view('admin.list-admins',compact('admins','nbAdmin','mainAdminId','nb_Newmessages'));
        ;
    }

    public function delete_user(User $user) {
        $nom=$user->nom ;
        $user->delete();
        return back()->with('successDelete','Le compte associé à  '.$nom .'a été supprimé !');
    }



   
}    
    

    

