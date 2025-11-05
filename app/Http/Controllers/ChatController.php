<?php
namespace App\Http\Controllers;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class ChatController extends Controller
{
    public function index()
    {
        $messages = ChatMessage::orderBy('created_at', 'desc')->get();
        return view('partials.chatPublic')->with('messages', $messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contenu' => 'required|string',
        ], [
            'Contenu.required' => 'Le champ contenu est obligatoire.',
            'Contenu.string' => 'Le champ contenu doit être une chaîne de caractères.',
        ]);

        
    $user = auth()->user(); 

    $chat = ChatMessage::create([
        'Contenu' => $request->contenu,
        'user_id' => $user->id,
    ]);
    $messages = ChatMessage::with('user')->orderBy('created_at', 'desc')->get();
        return back()->with('messages', $messages); 

}

public function getNewMessages()
{
    $newMessages = ChatMessage::where('created_at', '>', Carbon::now()->subSeconds(5))->get();
    return response()->json($newMessages);
}

}