<?php

namespace App\Http\Controllers;

use DateTime;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Subscribe;
use Illuminate\View\View;
use App\Mail\EmailPassword;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\EmailResetToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\Auth\LoginRequest;

class AuthController extends Controller
{
    // Fonction système de connexion, inscription, déconnexion ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction système de connexion, inscription, déconnexion ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction système de connexion, inscription, déconnexion ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction système de connexion, inscription, déconnexion ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction système de connexion, inscription, déconnexion ///////////////////////////////
    public function register(): View
    {
        return view('auth/email/register');
    }

    public function register_store(Request $request): RedirectResponse
    {
        $validatedData =  $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required','string','min:8','max:25'],
            'password_confirmation' => ['required', 'string', 'min:8', 'max:25', 'same:password'],
            'sign_agree_check' => ['required', 'accepted'],
        ]);

        $token = Str::random(10);
        while(User::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        $user = User::create([
            'token' => $token,
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role_id' => 3,  // Pour les utilisateurs SIMPLE ('Client')
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);
        
        event(new Registered($user));

        Auth::login($user);

        //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
        $otp_code = sendEmailOtpCode($user);

        return redirect()->route('frontend.index')->with('welcome_alert', "Inscrit avec succès.");
    }

    public function login(): View
    {
        return view('auth/email/login');
    }

    public function login_store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        
        return redirect()->intended(route('frontend.index', absolute: false))->with('welcome_alert', "Connecté avec succès");
    }

    public function logout(Request $request): RedirectResponse
    {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Function d'activation de compte ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function d'activation de compte ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function d'activation de compte ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function d'activation de compte ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function d'activation de compte ///////////////////////////////
    public function email_verifie(): View|RedirectResponse
    {
        $user = getUserAuth();
        if($user && $user->email_verified_at == null){
            $user = User::where('id', $user->id)->firstOrFail();
            if($user){
                return view('auth/email/verify-email', compact('user'));
            }else{
                return abort('404');
            }
        }else{
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('frontend.index')->with('success', "Votre compte est actif depuis le : $user_email_verified_at");
        }
    }
    
    public function email_resend(Request $request): RedirectResponse
    {
        $user = $request->user();
        if($user && $user->email_verified_at == null){
            //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
            $link = sendEmailVerification($user);

            return redirect()->back()->with('success', "Un e-mail d'activation de compte a été envoyé à l'adresse suivante : $user->email ");
        }else{
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('frontend.index')->with('success', "Votre compte est actif depuis le : $user_email_verified_at");
        }
    }

    public function email_change(Request $request): RedirectResponse
    {
        $user = getUserAuth(); // Récupérer l'utilisateur authentifié
        if($user && $user->email_verified_at == null){

            $request->validate([
                'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            ]);

            //Récupérer l'email de l'utilisateur connecter avant mise à jour des nouvelles données en base de donner
            $old_user_email = $user->email;

            if($request->email !== $old_user_email){
                //Modifier les informations de l'utilisateurs directement dans la table User
                $user->email = $request->email;
                $user->updated_at = getDateTime();
                $user->save();
            }
            
            //Si l'email de l'utilisateur stocké dans $user est différentes de l'email stocké dans $old_user alors -->
            if($user->email !== $old_user_email){
                $user->email_verified_at = null;
                $user->save();

                //Fonction de vérification et d'envoie de l'e-mail de confirmation de compte
                sendEmailVerification($user);

                return redirect()->back()->with('success', "E-mail mis à jour avec succès. Un e-mail de confirmation a été envoyé à l'adresse suivante : $user->email");
            }

            return redirect()->back();
        }else{
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('frontend.index')->with('success', "Votre compte est actif depuis le : $user_email_verified_at");
        }
    }

    public function email_confirm(Request $request): RedirectResponse
    {
        $emailResetToken = EmailResetToken::orderBy('id', 'DESC')->where('email', $request->email)->where('user_id', $request->user_id)->first();
        if (!$emailResetToken){
            return redirect()->route('email.verifie')->with('error', "E-mail incorrect, ou l'utilisateur n'a pas été trouvé.");
        }
    
        if ($emailResetToken->use == true){
            return redirect()->route('email.verifie')->with('info', "Lien déjà utilisé");
        }
    
        $expiresAt = new DateTime($emailResetToken->reset_token_expires_at); 
        if ($emailResetToken->token !== $request->token || new DateTime(getDateTime()) > $expiresAt) {
            return redirect()->route('email.verifie')->with('error', 'Token invalide ou expiré');
        }
    
        $user = User::where('email', $request->email)->where('id', $request->user_id)->first();
        if (!$user) {
            return redirect()->route('email.verifie')->with('error', "Le compte de l'utilisateur n'a pas été trouvé.");
        }

        // Activation du compte 
        $user->email_verified_at = getDateTime();
        $user->updated_at = getDateTime();
        $user->save();

        // Mise à jour des informations dans la table ('email_reset_tokens')

        EmailResetToken::where('id', $emailResetToken->id)->where('email', $user->email)->update([
            'use' => true,
            'reset_token_expires_at' => $emailResetToken->reset_token_expires_at,
            'updated_at' => getDateTime(),
        ]);
    
        if (!Subscribe::where('email', $request->email)->exists()) {
            Subscribe::create([
                'email' => $request->email,
                'etat' => true,
                'token' => Str::random(10),
                'user_id' => $user->id,
                'created_at' => getDateTime(),
                'updated_at' => getDateTime(),
            ]);
        }
    
        $verifiedAt = Carbon::parse($user->email_verified_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm:ss');
        return redirect()->route('frontend.index')->with('success', "Votre compte a été activé le $verifiedAt");
    }

    // Function liée au système de mot de passe oublié ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function liée au système de mot de passe oublié ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function liée au système de mot de passe oublié ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function liée au système de mot de passe oublié ///////////////////////////////////////////////////
    public function password_forgot(): View
    {
        return view('auth/password/forgot-password');
    }

    public function password_send_link(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'email' => ['required', 'email', 'exists:users,email']
        ]);
        
        $user = User::where('email', $validatedData['email'])->first();

        if($user){
            
            // Génération du token
            $token = Str::random(64);
            
            // L'e-mail n'existe pas dans la table `password_reset_tokens`
            DB::table('password_reset_tokens')->insert([
                'email' => $user->email, 
                'token' => $token, 
                'use' => false,
                'reset_token_expires_at' => getDateTimeAddMinutes(),
                'user_id' => $user->id,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
            
            // Créez un lien signé temporaire qui expire dans 10 minutes
            $action_link = URL::temporarySignedRoute('password.edit.new.password', getDateTimeAddMinutes(), ['token' => $token, 'email' => $user->email, 'user_id' => $user->id]);

            Mail::to($user->email)->send(new EmailPassword($user, $action_link));
            
            return redirect()->back()->with('success', "Le lien de réinitialisation de votre mot de passe a été envoyé à l'adresse suivante : $user->email ");

        }else{
            return redirect()->back()->with('error', "Utilisateur non trouvé");
        }
    }

    public function password_edit_new_password(Request $request): View|RedirectResponse
    {
        $verification = DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('email', $request->email)->exists();

        if($verification){

            $data = DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('email', $request->email)->first();

            if($data->use == false){
                // Convertir la chaîne de date en objet DateTime
                $reset_token_expires_at = new DateTime($data->reset_token_expires_at);
                if($data->email == $request->email && $data->token == $request->token && new DateTime(getDateTime()) <= $reset_token_expires_at ){
                    return view('auth/password/reset-password',[
                        'request' => $request,
                        // 'token' => $request->token,
                        // 'request' => $request->email,
                        // 'user_id' => $request->user_id,
                    ]);
                        
                } else { 
                    return redirect()->route("login")->with('error', 'Token invalide ou expiré');
                }
            }else{  
                return redirect()->route("login")->with('info', "Lien déjà utilisé");
            }

        } else { 
            return redirect()->route("password.forgot")->with('error', 'E-mail incorecte');
        }
    }
    
    public function password_update_new_password(Request $request): RedirectResponse
    {
        $validatedData =  $request->validate([
            'token' => ['required', 'string', 'max:64', 'exists:password_reset_tokens,token'],
            'email' => ['required', 'string', 'email', 'max:255', 'exists:password_reset_tokens,email'],
            'user_id' => ['required', 'numeric', 'exists:users,id'],
            'password' => ['required','string','min:8','max:25'],
            'password_confirmation' => ['required','string','min:8', 'max:25', 'same:password'],
        ]);

        $verification = DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('email', $validatedData['email'])->exists();

        if($verification){

            $data = DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('email', $validatedData['email'])->first();

            if($data->use == false){
                $reset_token_expires_at = new DateTime($data->reset_token_expires_at);

                if($data->email == $validatedData['email'] && $data->token == $validatedData['token'] && new DateTime(getDateTime()) <= $reset_token_expires_at){
            
                    $user = User::where('id', $validatedData['user_id'])->where('email', $validatedData['email'])->first();
                    if($user){
                        $user->password = Hash::make($validatedData['password']);
                        $user->updated_at = getDateTime();
                        $user->save();

                        DB::table('password_reset_tokens')->orderBy('id', 'DESC')->where('id', $data->id)->where('email', $user->email)->update([
                            'use' => true,
                            'reset_token_expires_at' => $data->reset_token_expires_at,
                            'updated_at' => getDateTime(), 
                        ]);

                        return redirect()->route("login")->with('success', 'Mot de passe modifié avec succès');
                    }else{
                        return redirect()->back()->with('error', "Utilisateur non trouvé");
                    }

                }else{
                    return redirect()->route("login")->with('info', "Token invalide, ou le lien a expiré");
                }

            }else{  
                return redirect()->route("login")->with('info', "Lien déjà utilisé");
            }

        }else{
            return redirect()->route("frontend.index")->with('success', "Une erreur s'est produite lors de la réinitialisation de votre mot de passe");
        }
    }

    // Compte bloqué fonction
    public function account_blocked(Request $request): View|RedirectResponse
    {
        $user = getUserAuth();
        if($user && $user->etat == false){
            $user = User::where('id', $user->id)->where('etat', false)->first();
            if($user){
                // Déconnecter l'utilisateur de la plateforme
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return view('auth/account-blocked', compact('user'));
            }else{
                return abort('404');
            }
        }else{
            return redirect()->route('frontend.index');
        }
    }

}

