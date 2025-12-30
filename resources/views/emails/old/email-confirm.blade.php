@extends('emails/app')

@section('content')
<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px; margin:0 auto;">
    <tr>
        <td bgcolor="#e63946" style="padding: 30px 40px; text-align: center; color: #ffffff;">
            <h1 style="margin: 0; font-size: 24px;">Bienvenue sur {{config('app.name')}}</h1>
        </td>
    </tr>

    <tr>
        <td bgcolor="#ffffff" style="padding: 30px 40px;">
            <h2 style="margin-top: 0; color: #e63946;">Activation de votre compte</h2>
            <p style="font-size: 16px; color: #333333;">
                Vous êtes sur le point d'activer votre compte <a href="{{ route('frontend.index') }}" style="color: #e63946;" target="_blank" rel="noopener noreferrer">({{config('app.name')}})</a>. 
                Merci de vous être inscrit. Pour activer votre compte, veuillez cliquer sur le bouton ci-dessous :
            </p>

            <p style="text-align: center; margin: 30px 0;">
                <a target="_blank" href="{{$action_link}}" rel="noopener noreferrer" style="background-color: #e63946; color: #ffffff; padding: 14px 28px; text-decoration: none; font-weight: bold; border-radius: 5px;">
                    Activer mon compte
                </a>
            </p>

            <p style="font-size: 14px; color: #777777;">
                Si vous n'avez pas créé de compte, vous pouvez ignorer cet email.
            </p>
        </td>
    </tr>

    <!-- Réseaux sociaux -->
    <tr>
    <td bgcolor="#ffffff" style="padding: 20px 40px; text-align: center;">
        <p style="margin: 0 0 10px; font-size: 14px; color: #333;">Suivez-nous :</p>
        <a href="https://www.facebook.com/" style="margin: 0 5px;">
        <img src="https://cdn-icons-png.flaticon.com/24/733/733547.png" alt="Facebook" width="24" height="24" style="vertical-align: middle;" />
        </a>
        <a href="https://www.tiktok.com/" style="margin: 0 5px;">
        <img src="https://cdn-icons-png.flaticon.com/24/3046/3046122.png" alt="TikTok" width="24" height="24" style="vertical-align: middle;" />
        </a>
        <a href="https://www.twitter.com/" style="margin: 0 5px;">
        <img src="https://cdn-icons-png.flaticon.com/24/733/733579.png" alt="Twitter" width="24" height="24" style="vertical-align: middle;" />
        </a>
        <a href="https://www.linkedin.com/" style="margin: 0 5px;">
        <img src="https://cdn-icons-png.flaticon.com/24/733/733561.png" alt="LinkedIn" width="24" height="24" style="vertical-align: middle;" />
        </a>
    </td>
    </tr>

    <tr>
        <td bgcolor="#f1f1f1" style="padding: 20px 40px; text-align: center; font-size: 12px; color: #999999;">
            © 2025 {{config('app.name')}}. Tous droits réservés.<br>
            Cet email vous a été envoyé automatiquement, merci de ne pas y répondre.
        </td>
    </tr>
</table>
@endsection()