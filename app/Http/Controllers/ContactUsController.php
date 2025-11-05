<?php

namespace App\Http\Controllers;

use view;
use Carbon\Carbon;
use App\Models\User;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Mockery\Matcher\Contains;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ContactUsController extends Controller
{
   
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
        {
            
        $request->validate([
            'nom' => ['required','String'], 
            'prenom' => ['required','String'], 
            'sujet' => ['required','String'],
            'contenu' => ['required','String'],
            'email' => ['required','String'],        
        ]);
      
        ContactUs::create([
                'Nom' => $request->nom,
                'user_id' => Auth::user()->id,
                'Prénom' => $request->prenom,
                'Email' => $request->email,
                'Sujet' => $request->sujet,
                'Contenu' => $request->contenu,             
        ]); 

           return back()->with('status','Message envoyé avec succès !');
    }  

    public function index(){
        $nb_Newmessages = ContactUs::where('Lu', false)->count();
        $messages = ContactUs::OrderBy('created_at', 'desc')->paginate(4);
        return view('admin.ContentContactUs', compact('messages','nb_Newmessages'));
    }

    public function lire($id)
    {
        $message = ContactUs::findOrFail($id);
        $message->Lu = true;
        $message->save();
        return redirect()->back();
    }
}