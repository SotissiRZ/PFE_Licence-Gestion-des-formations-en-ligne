<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ChangePasswordController extends Controller
{
    public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();

        // Récupérer le mot de passe de l'utilisateur depuis la table des mots de passe
        $password = User::where('id', $user->id)->first();

        // Vérifier si l'ancien mot de passe est correct
        if (!Hash::check($request->current_password, $password->password)) {
            return redirect()->back()->with('error', 'Ancien mot de passe incorrect.');
        }

        // Mettre à jour le mot de passe de l'utilisateur dans la table des mots de passe
        $password->password = Hash::make($request->password);
        $password->save();

        return redirect()->route('Accueil')->with('success', 'Mot de passe modifié avec succès. Veuillez vous connectez avec ce nouveau !');
    }
}
