<?php
namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FaqController extends Controller
{  
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'reponse' => 'required|string',
        ]);


        $user = auth()->user();

        $chat = Faq::create([
        'Question' => $request->question,
        'Reponse' => $request->reponse,
        'user_id' => $user->id,
        ]);

        return back()->with('status','Question ajoutée  !!!');
    }

    public function update_question(Request $request ,Faq $question){

            if ($question->user_id !== Auth::id() && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à modifier cette question.");
            }

        $request->validate([
                'question' => [ 'required','string'],
                'reponse' => [ 'required','string'],
                       
            ]);

            $question->update([
                'Question' => $request->question,
                'Reponse' => $request->reponse,
            ]); 
    
            return back()->with('status','Mise à jour effectuée  !!!');
    }

    public function indexfaq(){
        $questions= Faq::get();
        return view('partials.faq', compact( 'questions'));
    }
    public function indexfaqAdmin(){
        $questions= Faq::get();
        return view('admin.faqAdmin', compact( 'questions'));
    }
    public function indexfaqInstructor(){
        $questions= Faq:: where('user_id',Auth::user()->id)->get();
        return view('instructeur.faqInstructor', compact( 'questions'));
    }
    public function editQuestion(Faq $question){
        if ($question->user_id !== Auth::id() && Auth::user()->Type !== 'admin') {
            abort(403, "Vous n'êtes pas autorisé à modifier cette question.");
        }
        return view('partials/editFaq',compact('question'));
    }
    public function delete_Question(Faq $question){
            if ($question->user_id !== Auth::id() && Auth::user()->Type !== 'admin') {
                abort(403, "Vous n'êtes pas autorisé à supprimer cette question.");
            }
            $question->delete();
            return back()->with('successDelete','La question a été supprimé !');
    }
}