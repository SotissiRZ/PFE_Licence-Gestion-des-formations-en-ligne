<?php

namespace App\Http\Controllers;

use App\Models\ContactUs;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\FormationInteractive;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class RegisterFormationController extends Controller
{
     /**
     * Display the registration view.
     */
   
    public function create(): View{
            return view('Forms.FormationInteractives');        
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
        {
            
        $request->validate([
            'domaine' => [ 'required','string', 'max:50'],
            'prix' => ['integer' ,'required','min:5',],
            'nbseance' => ['integer' ,'required', 'min:1'], 
            'ins_mail' => ['required' ,'email', 'max:100'], 
            'description' => [ 'required','string'],  
            'titre' => ['required', 'string', 'unique:'.FormationInteractive::class], 
                        /**@var UoloadedFile|null */      
            'illustration' => ['required', 'image','max:3000']  ,
            'programme' => 'nullable|file|mimes:pdf,doc,docx',       
        ]);
       //dd($request->ins_mail);
       $mfilename= time().'.'.$request->illustration->extension();
       $path=$request->file('illustration')->storeAs('Formation_Illustrations',$mfilename, 'public');

       $programme= time().'.'.$request->programme->extension();
       $Programmepath=$request->file('programme')->storeAs('Formation_Programme',$programme, 'public');
        //dd($mpath);
        FormationInteractive::create([
                'Domaine' => $request->domaine,
                'Titre' => $request->titre,
                'Prix' => $request->prix,
                'Nb_séances' => $request->nbseance,
                'Image' => $path,
                'Mail_Instituteur' => $request->ins_mail,
                'Description' => $request->description,  
                'programmes' => $Programmepath,
        ]); 

           return back()->with('status','Enrégistrement de la formation effectué avec succès !');
    }  
        
    public function list_formations(){
            $formations = FormationInteractive::paginate(6);
            return view('partials.list_formations',compact('formations'))
            ;
    }

    public function list_formationsG(){
        $formations = FormationInteractive::paginate(10);
        $nb_Newmessages = ContactUs::where('Lu', false)->count();
        return view('admin.gestionFormation',compact('formations','nb_Newmessages'))
        ;
}

    public function mes_formations(){
            $formations= FormationInteractive::where('Mail_Instituteur',Auth::user()->email)->paginate(10);
            return view('instructeur.mesFormationPubliées' ,compact('formations'));
    }

        
    public function delete_formation(FormationInteractive $formation) {
            if ($formation->Mail_Instituteur !== Auth::user()->email && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à supprimer cette formation.");
            }
            $title=$formation->Titre ;
            $formation->delete();
            return back()->with('successDelete','La formation intitulé'.$title .'a été supprimé !');
    }
        
    public function update_formation(Request $request ,FormationInteractive $formation){

            if ($formation->Mail_Instituteur !== Auth::user()->email && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à modifier cette formation.");
            }

        $request->validate([
                'domaine' => [ 'required','string', 'max:50'],
                'titre' => [ 'required','string'],
                'nbseance' => ['required', ], 
                'description' => [ 'string'],  
                       
            ]);
            
            $path=$formation->Image;
            $Programmepath=$formation->programme;
            
            if ($request->hasFile('illustration') && $request->file('illustration')->isValid()) {
                $mfilename= time().'.'.$request->illustration->extension();
                $path=$request->file('illustration')->storeAs('Formation_Illustrations',$mfilename, 'public');
            } 
            if ($request->hasFile('programme') && $request->file('programme')->isValid()) {
                $programme= time().'.'.$request->programme->extension();
                $Programmepath=$request->file('programme')->storeAs('Formation_Programme',$programme, 'public');
            } 
            //dd($path );
            $formation->update([
                'Domaine' => $request->domaine,
                'Titre' => $request->titre,
                'Prix' => $request->prix,
                'Nb_séances' => $request->nbseance,
                'Image' => $path,
                'programme' => $Programmepath,
                'Mail_Instituteur' => $request->ins_mail,
                'Description' => $request->description,  
    
            ]); 
    
            return redirect()->route('Gestionformation')->with('successUpdate','Mise à jour éffectuée avec succès !');
    }
    
    public function editformation(FormationInteractive $formation){

            if ($formation->Mail_Instituteur !== Auth::user()->email && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à modifier cette formation.");
            }

            return view('Forms/editFormation',compact('formation'));
    
    }

    public function recherche(){
       $formations= FormationInteractive::search(request(key:'q'))->get();
        return view('adminview', compact('formations'));
    }
}