@extends('emails.layout')
@section('title', 'Konto aktywowane')
@section('content')
<table role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td style="padding-bottom: 20px;">
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(212,175,55,0.18), rgba(212,175,55,0.06)); border:1px solid rgba(212,175,55,0.25); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">🎉</div>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Witaj w Acroclinic!</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">Cześć, <strong style="color:#e0e0e0;">{{ $userName }}</strong>! Twoje konto zostało aktywowane przez administratora.</p>
        </td>
    </tr>
    <tr>
        <td>
            <div style="background-color:#161616; border-left:3px solid #D4AF37; border-radius:0 10px 10px 0; padding:16px 20px; margin:0 0 20px;">
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.8;">
                    <span style="color:#D4AF37;">●</span>&ensp;Sprawdź harmonogram zajęć<br>
                    <span style="color:#D4AF37;">●</span>&ensp;Zarządzaj swoim profilem<br>
                    <span style="color:#D4AF37;">●</span>&ensp;Przeglądaj płatności<br>
                    <span style="color:#D4AF37;">●</span>&ensp;Wymieniaj wiadomości z trenerami
                </p>
            </div>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding: 28px 0 12px;">
            <a href="{{ $loginUrl }}" style="display:inline-block; background:linear-gradient(135deg,#D4AF37,#C9A430); color:#000000; text-decoration:none; padding:13px 36px; border-radius:10px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; font-weight:700; letter-spacing:0.3px;">Zaloguj się</a>
        </td>
    </tr>
    <tr>
        <td style="padding-top: 8px;">
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:12px; color:#4a4a4a; text-align:center; margin:0;">Jeśli masz pytania, skontaktuj się przez zakładkę „Wiadomości".</p>
        </td>
    </tr>
</table>
@endsection
