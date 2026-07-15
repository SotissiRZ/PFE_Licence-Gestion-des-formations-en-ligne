<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\ContactUs;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\FormationInteractive;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ResisterCourController extends Controller
{
     /**
     * Display the registration view.
     */
   
    public function create(): View{
            return view('Forms.formcours');        
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
        {
        if($request->prix===null){
                $prix=0;
        }else $prix=$request->prix;
            
        $request->validate([
            'categorie' => ['required', 'string', 'max:50'],
            'domaine' => ['required', 'string', 'max:50'],
            'format' => [ 'required','string', 'max:50'],
            'langue' => ['required', 'string',  'max:20',],
            'titre' => ['required', 'string', 'unique:'.Cours::class], 
                        /**@var UoloadedFile|null */      
            'contenu' => ['required', 'file', 'mimes:pdf,mp4,mov,avi,webm', 'max:512000'],
            'niveau' => ['required', 'string', 'max:60'],
            'prix' => ['min:0'],
            'ins_mail' => ['required' ,'email', 'max:100'], 
            'description' => [ 'string'],  
            'miniature' => [ 'image','max:3000']         
        ]);
       //dd($request->ins_mail);
        
       $filename= time().'.'.$request->contenu->extension();
        $path=$request->file('contenu')->storeAs('Cours',$filename, 'public');
        $mpath='pdf';
        
        if($request->miniature!== null) {
            $mfilename= time().'.'.$request->miniature->extension();
            $mpath=$request->file('miniature')->storeAs('Mituatures',$mfilename, 'public');
        }  
        //dd($mpath);
        Cours::create([
            'Catégorie' => $request->categorie,
            'Domaine' => $request->domaine,
            'Format' => $request->format,
            'user_id' => Auth::user()->id,
            'Contenu' => $path,
            'Miniature' => $mpath,
            'Titre' => $request->titre,
            'Langue' => $request->langue,
            'Niveau' => $request->niveau,
            'Prix' => $prix,
            'Mail_Instituteur' => $request->ins_mail,
            'Description' => $request->description  

        ]); 

           return back()->with('status','Enrégistrement du cours effectué avec succès !');
        }  
        
    public function list_cours(){
            $videosG = Cours::where('Format','video')->paginate(6);
            $videosP = Cours::where('Format','video')->where('Catégorie','payant')->get();
            $docsG = Cours::where('Format','pdf')->where('Catégorie','gratuit')->get();
            $docsP = Cours::where('Format','pdf')->where('Catégorie','payant')->get();

            return view('UserView' ,compact('videosG','videosP','docsG','docsP'));
        }

    public function list_videos(Request $request){
            $videos = Cours::where('Format','video')->paginate(6);
            $nb_Newmessages = ContactUs::where('Lu', false)->count();
            $query = $request->input('query');

            if ($query) {
        
                // Filtrer les vidéos en fonction du terme de recherche
                $videos = $videos->filter(function ($video) use ($query) {
                    return stripos($video->Titre, $query) !== false ||
                           stripos($video->Domaine, $query) !== false ||
                           stripos($video->Description, $query) !== false ||
                           stripos($video->Catégorie, $query) !== false ||
                           stripos($video->Niveau, $query) !== false;
                });
            }
            return view('admin.list_Cours' ,compact('videos','nb_Newmessages'));
        }


        
    public function list_pdfs(Request $request){
            $pdfs = Cours::where('Format','pdf')->paginate(10);
            $nb_Newmessages = ContactUs::where('Lu', false)->count();
            $query = $request->input('query');

            if ($query) {
                // Filtrer les documents PDF en fonction du terme de recherche
                $pdfs = $pdfs->filter(function ($doc) use ($query) {
                    return stripos($doc->Titre, $query) !== false ||
                           stripos($doc->Domaine, $query) !== false ||
                           stripos($doc->Description, $query) !== false ||
                           stripos($doc->Catégorie, $query) !== false ||
                           stripos($doc->Niveau, $query) !== false;
                });
                
            }
            return view('admin.list-Pdf' ,compact('pdfs','nb_Newmessages'));
        }
        public function mes_pdfs(){
            $pdfs = Cours::where('Format','pdf')->where('Mail_Instituteur',Auth::user()->email)->paginate(10);

            return view('instructeur.mesPDFs' ,compact('pdfs'));
        }
    public function mes_cours(){
            $mes_cours= Cours::where('Format','video')->where('Mail_Instituteur',Auth::user()->email)->paginate(10);
           
            return view('instructeur.videoPubliées' ,compact('mes_cours'));
        }
        
    public function delete_cours(Cours $cours) {
            if ($cours->user_id !== Auth::id() && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à supprimer ce cours.");
            }
            $title=$cours->Titre ;
            $cours->delete();
            return back()->with('successDelete','Le cours intitulé'.$title .'a été supprimé !');
        }
        
    public function update_cours(Request $request ,Cours $cours){

            if ($cours->user_id !== Auth::id() && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à modifier ce cours.");
            }

        $request->validate([
                'categorie' => ['required', 'string', 'max:50'],
                'domaine' => ['', 'string', 'max:50'],
                'format' => [ 'required','string', 'max:50'],
                'langue' => ['required', 'string',  'max:20',],
                'titre' => ['required', 'string'], 
                'niveau' => ['required', 'string', 'max:60'],
                'prix' => ['integer','min:0'],
                'ins_mail' => ['required' ,'email', 'max:100'], 
                'description' => [ 'string'],  
                       
            ]);
            //dd($cours->Miniature );
            $mpath=$cours->Miniature ;
            
            if ($request->hasFile('miniature') && $request->file('miniature')->isValid()) {
                $mfilename= time().'.'.$request->miniature->extension();
                $mpath=$request->file('miniature')->storeAs('Mituatures',$mfilename, 'public');
            } 
            
            $cours->update([
                'Catégorie' => $request->categorie,
                'Domaine' => $request->domaine,
                'Format' => $request->format,
                'Contenu' => $cours->Contenu,
                'Miniature' => $mpath,
                'Titre' => $request->titre,
                'Langue' => $request->langue,
                'Niveau' => $request->niveau,
                'Prix' => $request->prix,
                'Mail_Instituteur' => $request->ins_mail,
                'Description' => $request->description,  
    
            ]); 
    
            return back('instructorview')->with('successUpdate','Mise à jour éffectuée avec succès !');
        }
    
    public function editCours(Cours $cours){

            if ($cours->user_id !== Auth::id() && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à modifier ce cours.");
            }

            return view('Forms/editCours',compact('cours'));
    
        }

    public function premiumNotice()
    {
        return view('premium_notice');
    }

    public function Like(Request $request)
    {
        $video = Cours::findOrFail($request->video_id);
        $user = Auth::user();

        if ($user->likes->contains($video->id)) {
            $user->likes()->detach($video->id);
            $liked = false;
        } else {
            $user->likes()->attach($video->id);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likesCount' => $video->likes()->count(),
        ]);
}
}