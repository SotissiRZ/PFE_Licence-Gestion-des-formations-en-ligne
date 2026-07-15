<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\FormationInteractive;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\Cast\String_;
use Symfony\Component\HttpFoundation\RedirectResponse;

class DMessageController extends Controller
{
     /**
     * Display the registration view.
     */
   
     public function show( String $Destinataire) {
        return view('partials.messages', ['Destinataire' => $Destinataire]);
    }
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
        {
            
        $request->validate([
            'message' => ['required','String'],       
        ]);
      
        Message::create([ 
                'Message' => $request->message,
                'user_id' => Auth::user()->id,
                'Destinataire' => $request->destinataire             
        ]); 

           return back()->with('status','Message envoyé avec succès !');
    }  
    public function indexNew(){
        $messages= Message::where('Lu', false)->where('Destinataire',Auth::user()->email)->OrderBy('created_at', 'desc')->paginate(4);
        return view('instructeur.mesMessages',compact('messages'));
    }
    public function indexAll(){
        $messages= Message::where('Destinataire',Auth::user()->email)->OrderBy('created_at', 'desc')->paginate(4);
        return view('instructeur.mesMessages',compact('messages'));
    }

    public function lire($id)
    {
        $message = Message::findOrFail($id);

        if ($message->Destinataire !== Auth::user()->email) {
            abort(403, "Vous n'êtes pas autorisé à accéder à ce message.");
        }

        $message->Lu = true;
        $message->save();

        return redirect()->back();
    }
}