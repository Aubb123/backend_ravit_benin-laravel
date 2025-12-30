<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Api\UserController\UpdateUserRequest;

class UserController extends Controller
{
    // Function frontend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function frontend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function frontend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function frontend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function frontend ///////////////////////////////
    
    public function frontend_users_show(Request $request)
    {
        try {
            $user = $request->user();

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de la récupération du profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function frontend_users_edit(Request $request)
    {
        try {
            $user = $request->user();

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de la récupération du profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function frontend_users_update(UpdateUserRequest $request)
    {
        try {
            $validatedData = $request->validated();

            // Récupérer l'utilisateur après mis à jour
            $user = $request->user();

            if ($request->hasFile('path_img')) {
                // Générer un nom de fichier unique basé sur la date et l'heure
                $path_img = Str::random(50);
                $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $validatedData['path_img']->getClientOriginalExtension();

                // Stocker le fichier avec le nouveau nom dans le dossier spécifié
                $filepath_img = Storage::disk('public')->putFileAs('others/all/users/images', $validatedData['path_img'], $fileName);

                // Pour les images
                if ($user->path_img && !Str::contains($user->path_img, 'default')) {
                    Storage::disk('public')->delete($user->path_img);
                }

            }else{
                $filepath_img = $user->path_img;
            }

            // Récupérer l'utilisateur avant mis à jour
            $user = $request->user();

            // Récupérer l'email actuel avant mis à jour
            $email_avant_update = $user->email;

            // Mise à jour de l'utilisateur
            User::where('id', $user->id)->update([
                'fullname' => $validatedData['fullname'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'sexe' => $validatedData['sexe'],
                'path_img' => $filepath_img,
                'updated_at' => getDateTime(),
            ]);

            // Récupérer l'utilisateur après mis à jour
            $user = User::where('id', $user->id)->firstOrFail();

            if($user->email !== $email_avant_update){
                // Anuller l'ancienne confirmation d'email
                User::where('id', $user->id)->update([
                    'email_verified_at' => null,
                    'updated_at' => getDateTime(),
                ]);

                // Fonction de vérification et d'envoi de l'e-mail de confirmation de compte
                $action_link = sendEmailVerification($user);
            }

            // Récupérer encore l'utilisateur après mis à jour
            $user = User::where('id', $user->id)->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Profil mis à jour avec succès',
                'data' => [
                    'user' => $user,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de la mise à jour du profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}