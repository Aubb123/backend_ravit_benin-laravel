<?php

namespace App\Http\Controllers;

use App\Mail\EmailSend;
use App\Models\AccountDeletionRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AccountDeletionRequestController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////

    public function backend_account_deletion_request_index(): View
    {
        return view('backend/pages/account_deletion_request/index');
    }

    // Function frontend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function frontend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function frontend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function frontend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function frontend ///////////////////////////////

    // Afficher le formulaire de demande de suppression de compte
    public function frontend_delete_account_index(): View
    {
        return view('frontend/pages/account/deletion_request/index');
    }

    // Soumettre la demande de suppression de compte
    public function frontend_delete_account_store(Request $request): View|RedirectResponse
    {
        
        // Nettoyer la session
        session()->forget(['deletionRequest', 'deletionRequest_otp_code', 'deletionRequest_expires_at']);
        
        // Règles de validation
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+229 [0-9]{10}$/', 'exists:users,phone'],
            'password' => ['required', 'string', 'min:8', 'max:25'],
        ], [
            'phone.regex' => 'Le format du numéro est incorrect. Format accepté : +229 01XXXXXXXX',
            'phone.exists' => 'Le numéro de téléphone fourni n\'existe pas.',
        ]);

            $query1 = User::where('email', $request->email)->first();
            // if($query1->phone && $request->phone === null){ 
            //     return redirect()->back()->with('error', 'Veuillez fournir votre numéro de téléphone, associé à votre compte, pour vérifier votre identité.']);
            // }

            $query2 = User::where('phone', $request->phone)->first();

            // if ($request->phone && $query1->id !== $query2->id) {
            //     return redirect()->back()->with('error', 'Le numéro de téléphone ne correspond pas à l\'email fourni.']);
            // }

            // $user = User::where('email', $request->email)->where('phone', $request->phone)->first();
            $user = User::where('email', $request->email)->first();

            // Vérifier le mot de passe
            if (!Hash::check($request->password, $user->password)) {
                return redirect()->back()->with('error', 'Le mot de passe est incorrect.');
            }

            // Vérifier si l'utilisateur a déjà une demande en cours
            $existingRequest = AccountDeletionRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'approved'])->first();

            if ($existingRequest) {
                return redirect()->back()->with('error', 'Vous avez déjà une demande de suppression de compte en cours.');
            }

            // Supprimer toutes sessions 'deletionRequest' (pas nécessaire ici car tu vas écraser)
            // session()->forget('deletionRequest'); // ← Pas besoin, la ligne suivante écrase déjà

            // Créer une nouvelle demande de suppression de compte
            $deletionRequest = new AccountDeletionRequest([
                'user_id' => $user->id,
                'fullname' => $user->fullname,
                'email' => $request->email,
                'phone' => $request->phone ?? null,
                'status' => 'pending',
            ]);

            // Génération du code OTP pour la vérification
            $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

            // Stocker dans une session
            session([
                'deletionRequest' => $deletionRequest,
                'deletionRequest_otp_code' => $otp_code, // Utilise underscore au lieu de point
                'deletionRequest_expires_at' => getDateTime()->addMinutes(2)
            ]);

            // Récupérer depuis la session
            $deletionRequest = session('deletionRequest');
            $otp_code = session('deletionRequest_otp_code');
            $expires_at = session('deletionRequest_expires_at');

            // Envoyé un email suivie d'un code otp
            $email = $user->email;
            $emailSubject = 'Code de vérification pour la demande de suppression de compte';
            $emailMessage = "Votre code de vérification pour la demande de suppression de compte est : $otp_code. Ce code est valide pendant 2 minutes.";

            Mail::to($email)->send(new EmailSend($emailSubject, $emailMessage));

            return redirect()->route('frontend.account.deletion.verify')->with('success', 'Un code de vérification a été envoyé à votre adresse email. Veuillez vérifier votre email et entrer le code pour confirmer la demande de suppression de compte. Le code est valide pendant 2 minutes.');
    }

    public function frontend_account_deletion_verify(): View
    {
        return view('frontend/pages/account/deletion_request/verify');
    }

    // Vérifier le code OTP et finaliser la demande de suppression de compte
    public function frontend_account_deletion_verify_post(Request $request)
    {
        // Validation du code OTP
        $data = $request->validate([
            'otp_code' => ['required', 'string', 'size:6'],
        ]);

        // Vérifier si le code OTP est correct
        if ($request->otp_code !== session('deletionRequest_otp_code')) {
            return redirect()->back()->with('error', 'Le code de vérification est incorrect.');
        }

        // Vérifier si la demande a expiré
        if (getDateTime()->isAfter(session('deletionRequest_expires_at'))) {
            
            // Nettoyer la session
            session()->forget(['deletionRequest', 'deletionRequest_otp_code', 'deletionRequest_expires_at']);

            return redirect()->route('frontend.delete_account.index')->with('error', 'Le code de vérification a expiré.');
        }

        // Finaliser la demande de suppression de compte
        $deletionRequest = session('deletionRequest');
        $deletionRequest->save();

        // Récupérer l'utilisateur
        $user = User::find($deletionRequest->user_id);
        if (!$user) {
            return redirect()->route('frontend.delete_account.index')->with('message', 'Utilisateur non trouvé.');
        }

        // // Envoyer une notification aux admin
        // $emetteur = $user;
        // $title = "Demande de suppression de compte";
        // $actionUrl = route('back.users.deletion_requests');
        // $message = "Bonjour, une nouvelle demande de suppression de compte a été soumise par {$user->fullname}. Veuillez la consulter et la traiter.";
        
        // foreach (getAdminsAndDevs() as $recepteur) {
        //     // Notifier l'utilisateur qui vient d'acheter des tickets pour un événement
        //     notifyUser($emetteur, $recepteur, $title, $message, $actionUrl);
        // }

        // Nettoyer la session
        session()->forget(['deletionRequest', 'deletionRequest_otp_code', 'deletionRequest_expires_at']);

        return redirect()->route('frontend.delete_account.index')->with('success', 'Votre demande de suppression de compte a été envoyée avec succès.');
    }

}
