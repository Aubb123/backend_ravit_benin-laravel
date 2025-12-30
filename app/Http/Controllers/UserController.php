<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_users_index(): View
    {
        $users = User::get();
        return view('backend/pages/users/index', compact('users'));
    }

    public function backend_users_create(): View
    {
        $roles = Role::all();
        return view('backend/pages/users/create', compact('roles'));
    }

    public function backend_users_store(Request $request): RedirectResponse
    {
        // Validation des données du formulaire
        $validatedData = $request->validate([
            'fullname' => ['required','string','max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email,'. User::class],
            'password' => ['required','string','min:8','max:25'],
            'password_confirmation' => ['required','string','min:8', 'max:25', 'same:password'],
            'sexe' => ['required','in:homme,femme'],
            'role_token' => ['required','exists:roles,token'], 
            'etat' => ['nullable','in:0,1'],
        ]);

        // Récupérer le role grace au token
        $role = Role::where('token', $validatedData['role_token'])->firstOrFail();
        
        $token = Str::random(10);
        while(User::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        // Création de l'utilisateur
        $user = User::create([
            'token' => $token,
            'fullname' => $validatedData['fullname'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'sexe' => $validatedData['sexe'],
            'etat' => true,
            'role_id' => $role->id,
            'etat' => $validatedData['etat'],
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.users.show', $user->token)->with('success', 'Utilisateur créé avec succès');
    }

    public function backend_users_show($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        return view('backend/pages/users/show', compact('user'));
    }

    public function backend_users_edit($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $roles = Role::get();

        return view('backend/pages/users/edit', compact('user', 'roles'));
    }

    public function backend_users_update(Request $request, $token): RedirectResponse
    {
        $user = User::where('token', $token)->firstOrFail();

        // Validation des données du formulaire
        $validatedData = $request->validate([
            'fullname' => ['required','string','max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email,'. $user->id],
            'role_token' => ['required','exists:roles,token'], 
            'sexe' => ['required','in:homme,femme'],
            'password' => ['nullable','string','min:8','max:25'],
            'password_confirmation' => ['nullable','string','min:8', 'max:25', 'same:password'],
            'etat' => ['nullable','in:0,1'],
        ]);

        //Récupérer l'email de l'utilisateur
        $old_user_email = $user->email;

        // Récupérer le role grace au token
        $role = Role::where('token', $validatedData['role_token'])->firstOrFail();

        // Traitement du mot de passe 
        if($validatedData['password']){
            $password = Hash::make($validatedData['password']);
        }else{
            $password = $user->password;
        }

        // Mise à jour de l'utilisateur
        User::where('token', $token)->update([
            'fullname' => $validatedData['fullname'],
            'email' => $validatedData['email'],
            'role_id' => $role->id,
            'sexe' => $validatedData['sexe'],
            'password' => $password,
            'etat' => $validatedData['etat'],
            'updated_at' => getDateTime(),
        ]);
        
        $user = User::where('id', $user->id)->where('token', $user->token)->firstOrFail();
    
        //Si l'email de l'utilisateur stocké dans $user est différentes de l'email stocké dans $old_user alors -->
        if($user->email !== $old_user_email){
            $user->email_verified_at = null;
            $user->save();
        }

        return redirect()->route('backend.users.show',$user->token)->with('success', 'Utilisateur mis à jour avec succès');
    }

    public function backend_users_destroy($token): RedirectResponse
    {
        return redirect()->back()->with('info', "Veuillez désactiver le compte de l'utilisateur en lieu et place de le supprimer ");
    }

    // ...

    public function backend_users_faqs($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $faqs = $user->faqs;

        return view('backend/pages/users/others/faqs', compact('user', 'faqs'));
    }

    public function backend_users_blogs($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $blogs = $user->blogs;

        return view('backend/pages/users/others/blogs', compact('user', 'blogs'));
    }

    public function backend_users_comments($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $comments = $user->comments;

        return view('backend/pages/users/others/comments', compact('user', 'comments'));
    }

    public function backend_users_replies($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $replies = $user->replys;

        return view('backend/pages/users/others/replies', compact('user', 'replies'));
    }

    public function backend_users_orders($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $orders = $user->orders;

        return view('backend/pages/users/others/orders', compact('user', 'orders'));
    }

    public function backend_users_add_points($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        return view('backend/pages/users/others/add_points', compact('user'));
    }

    public function backend_users_add_points_store(Request $request, $token): RedirectResponse
    {
        $user = User::where('token', $token)->firstOrFail();

        // Validation des données du formulaire
        $validatedData = $request->validate([
            'points' => ['required','integer','min:1', 'max:500'],
        ]);

        // Ajout des points à l'utilisateur
        $user->reward_points += $validatedData['points'];
        $user->updated_at = getDateTime();
        $user->save();

        return redirect()->route('backend.users.show',$user->token)->with('success', 'Points ajoutés avec succès');
    }

    // Function community ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function community ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function community ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function community ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function community ///////////////////////////////
    public function community_users_show($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        return view('community/pages/users/show', compact('user'));
    }

    public function community_users_blogs($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $blogs = $user->blogs;

        return view('community/pages/users/others/blogs', compact('user', 'blogs'));
    }

    public function community_users_comments($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $comments = $user->comments;

        return view('community/pages/users/others/comments', compact('user', 'comments'));
    }

    public function community_users_replies($token): View
    {
        $user = User::where('token', $token)->firstOrFail();
        $replies = $user->replys;

        return view('community/pages/users/others/replies', compact('user', 'replies'));
    }

}
