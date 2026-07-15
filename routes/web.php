<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DMessageController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\ResisterCourController;
use App\Http\Controllers\RegisterFormationController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', [ResultController::class, 'accueil'])->name('Accueil');
Route::get('/apropos', function () {return view('partials\aPropos');})->name('apropos');
Route::get('/contact', function () {return view('Forms\contact');})->name('contact');
Route::post('/contact', [ContactUsController::class, 'store']);
Route::get('/connexion', function () {return view('auth\login');})->name('connexion');
Route::get('/inscription', function () {return view('auth\register');})->name('inscription');
Route::get('/forgotpassword', function () {return view('auth\forgot-password');})->name('forgotpassword');
Route::get('formationSearch', [RegisterFormationController::class, 'recherche'])->name('formationSearch');
Route::get('search', [ResultController::class, 'search'])->name('search');
Route::get('filtre', [ResultController::class, 'filtre'])->name('filtre');
    //faq
Route::get('/faq', function () { return view('partials/faqform');})->name('faq');
Route::get('InvitPremium', [ResisterCourController::class, 'premiumNotice'])->name('InvitPremium');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('lecture', function () {return view('partials.videoplay');})->name('lecture');
    
    //chat
    Route::get('chat', function () {return view('partials/chatPublic');})->name('chat');
    Route::post('chatpublic', [ChatController::class, 'store'])->name('chatpublic');
    Route::get('/chatpublic', [ChatController::class, 'index']);
    Route::get('/faquser', [FaqController::class, 'indexfaq'])->name('faquser'); 
    Route::post('/liker', [ResisterCourController::class, 'like'])->name('liker');

    Route::get('Utilisateur', [ResultController::class, 'indexUser'])->name('userview');
    Route::get('Formations', [RegisterFormationController::class, 'list_formations'])->name('list_formations');
    Route::get('lecteur/{video}', [ResultController::class, 'player'])->name('lecteur');
    Route::get('listInstructorUser', [RegisteredUserController::class, 'list_instructeursUser'])->name('listInstructorUser');
    Route::get('commentaire/{video}', [CommentController::class, 'index']);
    Route::post('commentaire/{video}', [CommentController::class, 'store'])->name('commentaire');
    Route::get('directMessage/{Destinataire}', [DMessageController::class, 'show'])->name('directMessage');
    Route::post('directMessage/{Destinataire}', [DMessageController::class, 'store']);

    //paiement
    Route::get('inscriptionF/{id}', [PaiementController::class, 'showFormationForm'])->name('inscriptionF');
    Route::get('souscription', function () { return view('partials/paiementSouscription');})->name('souscription');
    Route::post('payment/{type}/{provider}', [PaiementController::class, 'processPayment'])->name('payment');
    Route::get('payment/success', [PaiementController::class, 'success'])->name('payment.success');
    Route::get('payment/cancel', [PaiementController::class, 'cancel'])->name('payment.cancel');
    Route::get('formation', [ResultController::class, 'formationUser'])->name('formation');

});
Route::get('/conference', function () {
    return view('instructeur.meet');
})->middleware('auth')->name('conference');

Route::middleware(['auth', 'checkPremium'])->group(function () {
    Route::get('/videos/{video}', [ResisterCourController::class, 'show'])->name('videos.show');
});

Route::middleware('Administration')->group(function () {
    Route::get('/Admin', [ResultController::class, 'indexAdmin'])->name('adminview');
    Route::get('/addAdmin', function () { return view('auth\addAdmin');})->name('addadmin');
    Route::get('/addInstructor', function () {return view('auth\addInstructor');})->name('addinstructor');
    Route::post('/addperso', [RegisteredUserController::class, 'storePerso'])->name('addperso');
    Route::get('listUser', [RegisteredUserController::class, 'list_users'])->name('listUser');
    Route::get('listAdmin', [RegisteredUserController::class, 'list_admins'])->name('listAdmin');
    Route::get('listVideo', [ResisterCourController::class, 'list_videos'],)->name('listVideo');
    Route::get('listPdf', [ResisterCourController::class, 'list_pdfs'],)->name('listPdf'); 
    Route::delete('delete_user/{user}', [RegisteredUserController::class, 'delete_user'])->name('delete_user');
    Route::get('listInstructor', [RegisteredUserController::class, 'list_instructeurs'])->name('listInstructor');
    Route::get('Gestionformation', [RegisterFormationController::class, 'list_formationsG'])->name('Gestionformation');
    Route::get('/adminfaq',[FaqController::class, 'indexfaqAdmin'])->name('adminfaq'); 
    Route::get('/Graph', function () {
        return view('admin.graphique');
    });
    Route::get('/chart/subscription-data', [GraphController::class, 'getSubscriptionData']);
    Route::get('/chart/transaction-data', [GraphController::class, 'getTransactionData']);
    Route::get('contactus', [ContactUsController::class, 'index'])->name('contactus');
    Route::patch('message/{id}/lu', [ContactUsController::class, 'lire'])->name('message.lu');
    Route::get('/searchAdmin', [ResultController::class, 'searchAdmin'])->name('searchAdmin');

});

Route::middleware('Instructeur')->group(function () {
    Route::get('/addcours', function () {return view('Forms\formcours');})->name('addcours');
    Route::get('/addFI', function () {return view('Forms\FormationInteractives');})->name('addFI');
    Route::get('/addformation', function () {return view('Forms\Formations');})->name('addformation');
    Route::get('listcollaborators', [RegisteredUserController::class, 'list_collaborateurs'])->name('listcollaborators');
    Route::post('registerformation', [RegisterFormationController::class, 'store'])->name('registerformation');
    Route::delete('delete_formation/{formation}', [RegisterFormationController::class, 'delete_formation'])->name('delete_formation');
    Route::put('update_formation/{formation}', [RegisterFormationController::class, 'update_formation'])->name('update_formation');
    Route::get('editFormation/{formation}', [RegisterFormationController::class, 'editformation'])->name('editFormation');
    Route::get('mesformations', [RegisterFormationController::class, 'mes_formations'])->name('mesformations');
    Route::get('mesdocuments', [ResisterCourController::class, 'mes_pdfs'],)->name('mesdocuments');
    Route::post('resistercours', [ResisterCourController::class, 'store'])->name('resistercours');
    Route::delete('delete_cours/{cours}', [ResisterCourController::class, 'delete_cours'])->name('delete_cours');
    Route::put('update_cours/{cours}', [ResisterCourController::class, 'update_cours'])->name('update_cours');
    Route::get('editCours/{cours}', [ResisterCourController::class, 'editCours'])->name('editCours');
    Route::get('Instructor', [ResultController::class, 'indexInstructor'])->name('instructorview');
    Route::get('videopubliée', [ResisterCourController::class, 'mes_cours'])->name('videopubliée');
    Route::get('/instructorfaq',[FaqController::class, 'indexfaqInstructor'])->name('instructorfaq');
    Route::post('/registerfaq', [FaqController::class, 'store'])->name('registerfaq'); 
    Route::delete('delete_Question/{question}', [FaqController::class, 'delete_Question'])->name('delete_Question');
    Route::put('update_question/{question}', [FaqController::class, 'update_question'])->name('update_question');
    Route::get('editQuestion/{question}', [FaqController::class, 'editQuestion'])->name('editQuestion');
    Route::get('mes_messages', [DMessageController::class, 'indexAll'])->name('mes_messages');
    Route::get('mes_Newmessages', [DMessageController::class, 'indexNew'])->name('mes_Newmessages');
    Route::patch('messages/{id}/lu', [DMessageController::class, 'lire'])->name('messages.lu');
    


});



require __DIR__.'/auth.php';
