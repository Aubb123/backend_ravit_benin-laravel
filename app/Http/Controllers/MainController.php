<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Pack;
use App\Models\User;
use App\Models\Order;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\OrderDeliverie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

class MainController extends Controller
{
    // Fonction frontend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction frontend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction frontend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction frontend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction frontend ///////////////////////////////
    public function frontend_index(): View
    {  
        // Récupérer 06 faqs par ordre aléatoire
        $faqs = Faq::inRandomOrder()->take(6)->get();

        //Récupérer 03 packs de manière aléatoire
        // $packs = Pack::inRandomOrder()->take(3)->get();
        $packs = Pack::orderBy('id', 'asc')->take(3)->get();

        return view('frontend/pages/index', compact('faqs', 'packs'));
    }

    public function dashboard(): View
    {  
        // Récupérer 06 faqs par ordre aléatoire
        $faqs = Faq::inRandomOrder()->take(6)->get();

        //Récupérer 03 packs de manière aléatoire
        $packs = Pack::inRandomOrder()->take(3)->get();

        return view('frontend/pages/index', compact('faqs', 'packs'));
    }

    public function download_ios(): RedirectResponse
    {  
        // Version ios n'ont disponible pour le moment
        return redirect()->back()->with('info', "La version iOS n'est pas encore disponible pour le moment, mais en attendant sa sortie, vous pouvez utiliser notre site web mobile, l'équivalent de l'application iOS accessible à l'adresse suivante : https://mobile.ravit.bj/");


        // Rediriger vers la page de téléchargement de l'application iOS sur l'App Store
        // return redirect('https://apps.apple.com/app/ravit/id6444937351');
    }

    // Fonction backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction backend ///////////////////////////////
    public function backend_index(): View
    {  
        // Les commandes
        $orders = Order::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))->groupBy(DB::raw('MONTH(created_at)'))->orderBy(DB::raw('MONTH(created_at)'))->get();
        $nameChart = 'Commandes';
        $colorChart = '#FF5733';
        $chartDataOrder = chart($orders, $nameChart, $colorChart);

        // Les livraisons
        $orderDeliveries = OrderDeliverie::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))->groupBy(DB::raw('MONTH(created_at)'))->orderBy(DB::raw('MONTH(created_at)'))->get();
        $nameChart = 'Livraisons';
        $colorChart = '#33FF57';
        $chartDataDelivery = chart($orderDeliveries, $nameChart, $colorChart);

        // Les utilisateurs
        $users = User::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))->groupBy(DB::raw('MONTH(created_at)'))->orderBy(DB::raw('MONTH(created_at)'))->get();
        $nameChart = 'Utilisateurs';
        $colorChart = '#4D44B5';
        $chartDataUser = chart($users, $nameChart, $colorChart);


        return view('backend/pages/index', compact('chartDataOrder', 'chartDataDelivery', 'chartDataUser'));
    }

    public function backend_profile_show(): View
    {  
        $user = getUserAuth();
        return view('backend/pages/profile/details', compact('user'));
    }

    public function backend_profile_edit(): View
    {  
        $user = getUserAuth();
        return view('backend/pages/profile/edit', compact('user'));
    }

    public function backend_profile_update(Request $request, $token): RedirectResponse
    {
        $user = User::where('token', $token)->firstOrFail();

        // Validation des données du formulaire
        $validatedData = $request->validate([
            'fullname' => ['required','string','max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email,'. $user->id],
            'sexe' => ['required','in:homme,femme'],
            'password' => ['nullable','string','min:8','max:25'],
            'password_confirmation' => ['nullable','string','min:8', 'max:25', 'same:password'],
        ]);

        //Récupérer l'email de l'utilisateur
        $old_user_email = $user->email;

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
            'sexe' => $validatedData['sexe'],
            'password' => $password,
            'updated_at' => getDateTime(),
        ]);
        
        $user = User::where('id', $user->id)->where('token', $user->token)->firstOrFail();
    
        //Si l'email de l'utilisateur stocké dans $user est différentes de l'email stocké dans $old_user alors -->
        if($user->email !== $old_user_email){
            $user->email_verified_at = null;
            $user->save();
        }

        return redirect()->route('backend.profile.show',$user->token)->with('success', 'Profil mis à jour avec succès');
    }

    // Fonction community ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction community ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction community ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction community ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction community ///////////////////////////////
    public function community_index(): View
    {  
        return view('community/pages/index');
    }
}
