<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cours;
use App\Models\Commentaire;
use Illuminate\Http\Request;
use App\Models\FormationInteractive;


class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'video_id' => 'required|exists:cours,id',
            'content' => 'required',
        ]);

        $comment = new Commentaire();
        $comment->user_id = auth()->user()->id; 
        $comment->cours_id = $request->video_id;
        $comment->Contenu = $request->content;
        $comment->save();
        
        return back()->with('status','commentaire ajouté  !!!');
    }

    public function index(Cours $video) {
        $comments = Commentaire::where('cours_id', $video->id)->orderBy('created_at', 'desc')->get();
        $nbComment= $comments->count();
        return view('partials.commentaire', compact( 'comments','nbComment','video' ));
    }


}