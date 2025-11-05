<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cours;
use App\Models\Message;
use App\Models\Paiement;
use App\Models\Commentaire;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Models\SystemeNotification;
use App\Models\FormationInteractive;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');
       
    
        // Recherche des utilisateurs
        $users = User::where('nom', 'like', '%' . $query . '%')
                    ->orWhere('prénom', 'like', "%$query%")
                    ->orWhere('Pays', 'like', "%$query%")
                    ->orWhere('Domaine', 'like', "%$query%")
                    ->paginate(9);
    
        // Recherche des vidéos
        $videos = Cours::where('Format', 'video')
                    ->where(function ($q) use ($query) {
                        $q->where('Titre', 'like', '%' . $query . '%')
                          ->orWhere('Domaine', 'like', "%$query%")
                          ->orWhere('Description', 'like', "%$query%")
                          ->orWhere('Catégorie', 'like', "%$query%")
                          ->orWhere('Niveau', 'like', "%$query%");
                    })
                    ->paginate(9);
    
        // Recherche des documents
        $docs = Cours::where('Format', 'pdf')
                    ->where(function ($q) use ($query) {
                        $q->where('Titre', 'like', '%' . $query . '%')
                          ->orWhere('Domaine', 'like', "%$query%")
                          ->orWhere('Description', 'like', "%$query%")
                          ->orWhere('Catégorie', 'like', "%$query%")
                          ->orWhere('Niveau', 'like', "%$query%");
                    })
                    ->get();
                   
    
        // Recherche des formations
        $formations = FormationInteractive::where('Titre', 'like', '%' . $query . '%')
                    ->orWhere('Domaine', 'like', "%$query%")
                    ->orWhere('Description', 'like', "%$query%")
                    ->paginate(9);
    
                    return view('Forms.SearchBar', [
                        'videos' => $videos,
                        'docs' => $docs,
                        'users' => $users,
                        'formations' => $formations
                    ]);
    }

    public function searchAdmin(Request $request)
    {
        $query = $request->input('query');
        $users = User::search($query)->get();
        $tutoriels = Cours::search($query)->take(5)->get();
        $formations = FormationInteractive::search($query)->get();
        $ca = Paiement::sum('prix');  
        $nb_abonnés = User:: where('is_premium', 1)->count(); 
        $nb_cours= Cours::count() ;
        $nb_instructeurs=User::where('Type', 'instructor')->count() ;
        $nb_Newmessages = ContactUs::where('Lu', false)->count();
        $new_inscriptions= SystemeNotification::search($query)->get();
        $topFormations = FormationInteractive::withSum('payments', 'prix')->orderBy('payments_sum_prix', 'desc')->take(5)->get();

            return view('layouts.administrateur', compact('users','tutoriels','formations','ca','nb_abonnés',
            'nb_cours','nb_instructeurs','nb_Newmessages','new_inscriptions','topFormations'));
    }

    public function indexUser(Request $request)
{
    // Récupérer toutes les données initiales
    $videos = Cours::where('Format', 'video')->paginate(6);
    $docs = Cours::where('Format', 'pdf')->get();
    $formations = FormationInteractive::all();

    // Vérifier s'il y a une recherche
    $query = $request->input('query');
    $filter = $request->input('filter');

    if ($query) {

        // Filtrer les vidéos en fonction du terme de recherche
        $videos = $videos->filter(function ($video) use ($query) {
            return stripos($video->Titre, $query) !== false ||
                   stripos($video->Domaine, $query) !== false ||
                   stripos($video->Description, $query) !== false ||
                   stripos($video->Catégorie, $query) !== false ||
                   stripos($video->Niveau, $query) !== false;
        });
        // Filtrer les documents PDF en fonction du terme de recherche
        $docs = $docs->filter(function ($doc) use ($query) {
            return stripos($doc->Titre, $query) !== false ||
                   stripos($doc->Domaine, $query) !== false ||
                   stripos($doc->Description, $query) !== false ||
                   stripos($doc->Catégorie, $query) !== false ||
                   stripos($doc->Niveau, $query) !== false;
        });
        // Filtrer les formations interactives en fonction du terme de recherche
        $formations = $formations->filter(function ($formation) use ($query) {
            return stripos($formation->Titre, $query) !== false ||
                   stripos($formation->Domaine, $query) !== false ||
                   stripos($formation->Description, $query) !== false;
        });
    }

    if($filter){
        $videos = $videos->filter(function ($video) use ($filter) {
            return stripos($video->Domaine, $filter) !== false  ;                 
        });
        // Filtrer les documents PDF en fonction du terme de recherche
        $docs = $docs->filter(function ($doc) use ($filter) {
            return stripos($doc->Domaine, $filter) !== false  ;                
        });
        // Filtrer les formations interactives en fonction du terme de recherche
        $formations = $formations->filter(function ($formation) use ($filter) {
            return stripos($formation->Titre, $filter) !== false ||
            stripos($formation->Domaine, $filter) !== false ||
            stripos($formation->Description, $filter) !== false;
        });
    }
    // Retourner les données à la vue
    return view('userview', compact( 'videos', 'docs', 'formations', 'query','filter'));
}

public function indexAdmin(Request $request)
{
    $users = User::all();
    $tutoriels = Cours::where('Format', 'video')->OrderBy('views', 'desc')->take(5)->get();
    $formations = FormationInteractive::all();
    $ca = Paiement::sum('prix');  
    $nb_abonnés = User:: where('is_premium', 1)->count(); 
    $nb_cours= Cours::count() ;
    $nb_instructeurs=User::where('Type', 'instructor')->count() ;
    $nb_Newmessages = ContactUs::where('Lu', false)->count();
    $new_inscriptions= SystemeNotification::OrderBy('created_at', 'desc')->get();
    $topFormations = FormationInteractive::withSum('payments', 'prix')->orderBy('payments_sum_prix', 'desc')->take(5)->get();
    
    return view('AdminView', compact('users','topFormations', 'tutoriels','new_inscriptions' , 'ca', 'formations','nb_Newmessages', 'nb_cours', 'nb_abonnés','nb_instructeurs'));
}

public function indexInstructor(Request $request)
{
   
    $nb_docs=Cours::where('Format','pdf')->where('Mail_Instituteur',Auth::user()->email)->count();
    $nb_videos = Cours::where('Format','video')->where('Mail_Instituteur',Auth::user()->email)->count();
    $videos=Cours::where('Format','video')->where('Mail_Instituteur',Auth::user()->email)->OrderBy('created_at', 'desc')->take(3)->get();
    $nb_messages = Message::where('Destinataire',Auth::user()->email)->count();
    $nb_Newmessages = Message::where('Lu', false)->where('Destinataire',Auth::user()->email)->count();
   
    $author = Auth::user();
    $videoIds = $author->cours()->pluck('id');
    $commentCount = Commentaire::whereIn('cours_id', $author->cours()->pluck('id'))->count();
    $comments=Commentaire::whereIn('cours_id', $videoIds)->OrderBy('created_at', 'desc')->take(3)->get();

    return view('InstructorView', compact( 'nb_videos', 'nb_docs', 'nb_messages','nb_Newmessages', 'videos','comments','commentCount'));
}

public function player(Cours $video){  
   
    $auteur=User::where('email', $video->Mail_Instituteur)->first();
    $tutoriels = Cours::where('Format', 'video')->where('Domaine', $video->Domaine)->with('user')->orderBy('created_at', 'desc')->get();
    $comments = Commentaire::where('cours_id', $video->id)->with('user')->orderBy('created_at', 'desc')->get();
    $nbComment= $comments->count();
    $video->increment('views');
      //dd($video);
    return view('UserView', compact('video', 'tutoriels','nbComment','comments','auteur',));
}

public function filtre(Request $request){
    $filter = $request->input('filter');


    $formations = FormationInteractive::where('Domaine', 'like', "%$filter%")
    ->paginate(9);
    $docs = Cours::where('Format', 'pdf')
    ->where(function ($f) use ($filter) {
        $f->where('Domaine', 'like', "%$filter%");
    })->get();

    $videos = Cours::where('Format', 'video')
    ->where(function ($f) use ($filter) {
        $f->where('Domaine', 'like', "%$filter%");
    })
    ->paginate(9);
    return view('Userview', [
        'videos' => $videos,
        'docs' => $docs,
        'formations' => $formations,
        'filter' => $filter
    ]);
}

public function getCommentsByAuthor($authorId)
{
    // Obtenir l'utilisateur (auteur)
    $author = User::find($authorId);

    if (!$author) {
        return response()->json(['error' => 'Auteur non trouvé'], 404);
    }

    // Récupérer les vidéos de l'auteur
    $videos = $author->videos()->pluck('id');

    // Récupérer les commentaires des vidéos de l'auteur
    $comments = Commentaire::whereIn('video_id', $videos)->get();

    return view('comments.index', compact('comments'));
}
public function accueil(){
    $tutoriels=Cours::where('Format','video')->OrderBy('views', 'desc')->take(5)->get();
    $formations=FormationInteractive::withSum('payments', 'prix')->orderBy('payments_sum_prix', 'desc')->take(5)->get();
    $nb_cours= Cours::where('Format','video')->count() ;
    $nb_formations= FormationInteractive::count() ;
    $nb_instructeurs=User::where('Type', 'instructor')->count() ;
    return view('Accueil',compact('tutoriels','formations','nb_cours','nb_formations','nb_instructeurs'));
}

public function formationUser(Request $request) {
    $formations = FormationInteractive::all();
    $query = $request->input('query');
    $filter = $request->input('filter');
    if ($query) {
        // Filtrer les formations interactives en fonction du terme de recherche
        $formations = $formations->filter(function ($formation) use ($query) {
            return stripos($formation->Titre, $query) !== false ||
                   stripos($formation->Domaine, $query) !== false ||
                   stripos($formation->Description, $query) !== false;
        });
    }

    if($filter){
        // Filtrer les formations interactives en fonction du terme de recherche
        $formations = $formations->filter(function ($formation) use ($filter) {
            return stripos($formation->Titre, $filter) !== false ||
            stripos($formation->Domaine, $filter) !== false ||
            stripos($formation->Description, $filter) !== false;
        });
    }

    return view('User.Formation',compact('formations','query','filter'));
}

}
