<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ProfileUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }
 
    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        $user = Auth::user();
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $filename= time().'.'.$request->image->extension();
            $path=$request->file('image')->storeAs('ProfilImages',$filename, 'public');
             // Supprimez l'ancienne image de profil s'il en existe une
             if ($user->Image) {
                Storage::disk('public')->delete($user->Image);
            }
            $user->Image = $path;
        } 
           
        $request->user()->save();
        // Mettre à jour les autres champs du profil
        $user->update($request->only(['nom', 'prénom', 'Domaine', 'Pays', 'NB_A_Expérience',]));

        return redirect()->intended(auth()->user()->getRedirectRoute())
            ->with('status', 'Votre profil a été  mis à jour');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

   
    

    public function updateProfile(Request $request,User $user)
    {
        // Édition du profil d'un tiers : réservé aux administrateurs.
        if (Auth::user()->Type !== 'admin') {
            abort(403, "Vous n'êtes pas autorisé à modifier ce profil.");
        }

        $request->validate([
        
            'nom' => ['required', 'string', 'max:255'],
            'prénom' => ['required', 'string', 'max:255'],
            'pays' => [ 'string', 'max:100'],
            'type' => ['required', 'string', 'in:user,instructor,admin'],
            'domaine' => ['string', 'max:255'],
            'nbExperience' => [ 'string', 'max:255'],   
        ]);

       
        
        $path=$user->Image ;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $filename= time().'.'.$request->image->extension();
            $path=$request->file('image')->storeAs('ProfilImages',$filename, 'public');
        } 
        

        $user->update([
            'nom' => $request->nom,
            'prénom' => $request->prénom,
            'Pays' => $request->pays,
            'Domaine' => $request->domaine,
            'NB_A_Expérience' => $request->nbExperience,
            'Image' => $path,
            'Type' => $request->type,            
        ]);
        return redirect()->route('profile.show')->with('success', 'Profil mis à jour avec succès.');
    }
}
