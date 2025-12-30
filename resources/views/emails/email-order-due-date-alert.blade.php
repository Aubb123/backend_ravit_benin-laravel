@extends('emails/app')

@section('content')

    <tr>
        <td bgcolor="#ffffff" style="padding: 30px 40px;">
            <h2 style="margin-top: 0; color: #ff6b35;">⏰ Rappel de paiement - {{config('app.name')}}</h2>
            <p style="font-size: 16px; color: #333333;">
                <strong>Bonjour {{$order->user->fullname ?? 'Cher client'}},</strong>
            </p>
            <p style="font-size: 16px; color: #333333;">
                Nous vous rappelons que le paiement de votre commande arrive à échéance prochainement.
            </p>
            
            <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #ff6b35;">
                <h3 style="margin: 0 0 15px; color: #ff6b35; font-size: 18px;">📋 Détails de la commande</h3>
                
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold; color: #555;">Commande :</td>
                        <td style="padding: 8px 0; color: #333;">{{$order->token}}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold; color: #555;">Montant :</td>
                        <td style="padding: 8px 0; color: #333; font-weight: bold;">{{ $order->amount_total }} FCFA</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold; color: #555;">Date limite :</td>
                        <td style="padding: 8px 0; color: #e63946; font-weight: bold;">
                            {{ \Carbon\Carbon::parse($order->due_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold; color: #555;">Jours restants :</td>
                        <td style="padding: 8px 0;">
                            @if($daysRemaining > 0)
                                <span style="color: #ff9800; font-weight: bold;">{{$daysRemaining}} jour(s)</span>
                            @elseif($daysRemaining == 0)
                                <span style="color: #e63946; font-weight: bold;">Aujourd'hui !</span>
                            @else
                                <span style="color: #e63946; font-weight: bold;">Échéance dépassée</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            @if($daysRemaining > 0)
                <div style="background-color: #e8f5e8; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #4caf50;">
                    <p style="margin: 0; color: #2e7d32; font-size: 15px;">
                        <strong>💡 Action requise :</strong> Il vous reste <strong>{{$daysRemaining}} jour(s)</strong> pour effectuer votre paiement.
                    </p>
                </div>
            @elseif($daysRemaining == 0)
                <div style="background-color: #fff3e0; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ff9800;">
                    <p style="margin: 0; color: #f57c00; font-size: 15px;">
                        <strong>⚠️ Urgent :</strong> Votre paiement est dû <strong>aujourd'hui</strong> !
                    </p>
                </div>
            @else
                <div style="background-color: #ffebee; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #e63946;">
                    <p style="margin: 0; color: #c62828; font-size: 15px;">
                        <strong>🚨 Échéance dépassée :</strong> Votre paiement est en retard. Veuillez régulariser au plus vite.
                    </p>
                </div>
            @endif

            {{--<div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 25px 0;">
                <h4 style="margin: 0 0 10px; color: #555; font-size: 16px;">🔒 Méthodes de paiement acceptées</h4>
                <p style="font-size: 14px; color: #666; margin: 0;">
                    • Carte bancaire (Visa, Mastercard)<br>
                    • Virement bancaire<br>
                    • Mobile Money<br>
                    • PayPal
                </p>
            </div>--}}

            <p style="font-size: 14px; color: #666; border-top: 1px solid #eee; padding-top: 15px; margin-top: 25px;">
                <strong>❓ Besoin d'aide ?</strong><br>
                Si vous rencontrez des difficultés pour effectuer votre paiement ou avez des questions concernant votre commande, 
                n'hésitez pas à nous contacter :
            </p>
            
            <div style="font-size: 14px; color: #666; margin-top: 10px;">
                📧 Email : support@ravit.com<br>
                📱 WhatsApp : +229 XX XX XX XX<br>
                🕒 Du lundi au vendredi, 8h-18h
            </div>

            <p style="font-size: 12px; color: #999; margin-top: 20px; text-align: center; font-style: italic;">
                Cet email a été envoyé automatiquement. Merci de ne pas y répondre directement.
            </p>
        </td>
    </tr>

@endsection