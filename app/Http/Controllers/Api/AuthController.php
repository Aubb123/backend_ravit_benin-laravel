<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\Api\AuthController\RegisterUserRequest;
use App\Http\Requests\Api\AuthController\LoginUserRequest;

class AuthController extends Controller
{
    // Function frontend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function frontend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function frontend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function frontend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function frontend ///////////////////////////////

    public function register_store(RegisterUserRequest $request) {
        try {
            $validatedData = $request->validated();

            // Génération d'un token unique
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

            
            // Déclencher l'événement d'inscription
            event(new Registered($user));
            
            
            // Fonction de vérification et d'envoi de l'e-mail de confirmation de compte
            $action_link = sendEmailVerification($user);
            
            // Créer un token d'authentification pour l'API (optionnel)
            $token = $user->createToken("token: [id_user = $user->id]")->plainTextToken;
            
            // Récupérer à nouveau l'utilisateur proprement dit
            $user = Auth::user();
            
            return response()->json([
                'success' => true,
                'message' => 'Inscrit avec succès',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de l\'inscription',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login_store(LoginUserRequest $request)
    {
        try {
            
            $validatedData = $request->validated();

            // Vérifier si l'utilisateur existe
            $user = User::where('email', $validatedData['email'])->firstOrFail();

            // Vérifier le mot de passe
            if (!Hash::check($validatedData['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'password' => ['Incorrect password.'],
                ]);
            }


            // Connecter l'utilisateur manuellement
            Auth::login($user);

            // Supprimer les anciens tokens (optionnel)
            $user->tokens()->delete();

            $token = $user->createToken("token: [id_user = $user->id]")->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de la connexion',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de la déconnexion',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
