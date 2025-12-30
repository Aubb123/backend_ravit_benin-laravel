<?php
use Carbon\Carbon;
use App\Models\User;

use App\Mail\EmailConfirm;
use App\Mail\EmailOtpCode;
use Illuminate\Support\Str;
use App\Models\EmailResetToken;
use App\Models\EmailResetOtpCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Helpers\Backend\BackendHelper;
use App\Helpers\Frontend\FrontendHelper;

if (!function_exists('getDateTime')) {
    function getDateTime()
    {
        // $date = Carbon::now();
        $date = Carbon::now()->addHours(2);
        return $date;
    }
}

if (!function_exists('getDateTimeAddMinutes')) {
    function getDateTimeAddMinutes()
    {
        $date = now()->addMinutes(130);
        return $date;
    }
}

if (!function_exists('getEnvFolder')) {
    function getEnvFolder()
    {
        return App::environment('local') ? 'storage/' : 'public/storage/';
    }
}

if (!function_exists('getUserAuth')) {
    function getUserAuth()
    {
        if(auth()->check()){
            $user = auth()->user();
            if($user){
                return $user;
            }else{
                return null;
            }
        } 
    }
}

// AuthController.php
if (!function_exists('sendEmailVerification')) {
    function sendEmailVerification($user){
        if ($user->email_verified_at) {
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale('fr_FR')->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('frontend.index')->with('success', "Votre compte est déjà actif depuis le $user_email_verified_at");
        } else {
            // Génération du token
            $token = Str::random(64);
            while (EmailResetToken::where('token', $token)->exists()) {
                $token = Str::random(64);
            }

            EmailResetToken::create([
                'email' => $user->email, 
                'token' => $token, 
                'reset_token_expires_at' => getDateTimeAddMinutes(),
                'use' => false,
                'user_id' => $user->id,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
            
            $email = $user->email;
            // Créez un lien signé temporaire qui expire dans 10 minutes
            $action_link = URL::temporarySignedRoute('email.confirm', getDateTimeAddMinutes(), ['token' => $token, 'email' => $email, 'user_id' => $user->id]);
            
            // dd($action_link);
            Mail::to($email)->send(new EmailConfirm($user, $action_link));

            return $action_link;

        }
    }
}

// AuthController.php
if (!function_exists('sendEmailOtpCode')) {
    function sendEmailOtpCode($user){
        if ($user->email_verified_at) {
            $user_email_verified_at =  Carbon::parse($user->email_verified_at)->locale('fr_FR')->isoFormat('D MMMM YYYY à HH:mm:ss');
            return redirect()->route('frontend.index')->with('success', "Votre compte est déjà actif depuis le $user_email_verified_at");
        } else {
            // Génération du token
            $token = Str::random(64);
            while (EmailResetOtpCode::where('token', $token)->exists()) {
                $token = Str::random(64);
            }

            // Génération du code OTP pour l'inscription
            $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            // Vérification de l'unicité (adapter le nom de la table selon votre structure)
            while (EmailResetOtpCode::where('otp_code', $otp_code)->exists()) {
                $otp_code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            }

            EmailResetOtpCode::create([
                'email' => $user->email, 
                'token' => $token, 
                'otp_code' => $otp_code, 
                'reset_token_expires_at' => getDateTimeAddMinutes(),
                'use' => false,
                'user_id' => $user->id,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
            
            $email = $user->email;
            
            // dd($otp_code);
            Mail::to($email)->send(new EmailOtpCode($user, $otp_code));

            return $otp_code;

        }
    }
}

if (!function_exists('pathDefaultUsers')) {
    function pathDefaultUsers()
    {
        $path_img = 'others/all/users/images/default.jpg';
        return $path_img;
    }
}

// backend-pages-packs-index-table.blade.php
if (!function_exists('getPackTotalWeightedSalePrice')) {
    function getPackTotalWeightedSalePrice($pack)
    {
        $total = 0;

        foreach ($pack->products as $product) { 
            $qty = $product->pivot->qty ?? 1;
            $price = $product->sale_price ?? 0;
            $total += $qty * $price;
        }

        return $total;
    }
}

// backend-pages-packs-index-table.blade.php
if (!function_exists('getPackTotalWeightedPurchasePrice')) {
    function getPackTotalWeightedPurchasePrice($pack)
    {
        $total = 0;

        foreach ($pack->products as $product) { 
            $qty = $product->pivot->qty ?? 1;
            $price = $product->purchase_price ?? 0;
            $total += $qty * $price;
        }

        return $total;
    }
}

// backend-pages-packs-products-table_products.blade.php
if (!function_exists('getProductWeightedSalePriceInPack')) {
    function getProductWeightedSalePriceInPack($product)
    {
        $qty = $product->pivot->qty ?? 1;
        $price = $product->sale_price ?? 0;
        return $qty * $price;
    }
}

// backend-pages-packs-products-table_products.blade.php
if (!function_exists('getProductWeightedPurchasePriceInPack')) {
    function getProductWeightedPurchasePriceInPack($product)
    {
        $qty = $product->pivot->qty ?? 1;
        $price = $product->purchase_price ?? 0;
        return $qty * $price;
    }
}

if (!function_exists('get_mobileDomains')) {
    function get_mobileDomains()
    {
        // $domains = 'http://127.0.0.1:8000/';
        $domains = 'https://mobile.ravit.bj/';
        return $domains;
    }
}

// Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
if (!function_exists('destroy_function')) {
    function destroy_function($entity, string $type)
    {
        return BackendHelper::destroy_function($entity, $type);
    }
}

if (!function_exists('get_firstImg')) {
    function get_firstImg($entity)
    {
        return BackendHelper::get_firstImg($entity);
    }
}

if (!function_exists('chart')) {
    function chart($datas, $nameChart, $colorChart)
    {
        return BackendHelper::chart($datas, $nameChart, $colorChart);
    }
}

// Fonction qui permet de faire la somme du montant du de l'utilisateur
if (!function_exists('get_totalAmountDue')) {
    function get_totalAmountDue($userToken)
    {
        return BackendHelper::get_totalAmountDue($userToken);
    }
}

