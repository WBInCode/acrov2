@extends('emails.layout')
@section('title', 'Rejestracja odrzucona')
@section('content')
<table role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td style="padding-bottom: 20px;">
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05)); border:1px solid rgba(239,68,68,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">😔</div>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Informacja o rejestracji</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">Niestety, Twoja rejestracja w systemie Acroclinic nie została zatwierdzona.</p>
        </td>
    </tr>
    <tr>
        <td>
            <div style="background-color:#161616; border:1px solid #1a1a1a; border-radius:10px; padding:16px 20px; margin:0 0 20px; text-align:center;">
                <p style="margin:0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.7;">
                    Jeśli uważasz, że to pomyłka lub chcesz uzyskać więcej informacji, skontaktuj się bezpośrednio z klubem Acroclinic.
                </p>
            </div>
        </td>
    </tr>
    <tr>
        <td style="padding-top: 8px;">
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:12px; color:#4a4a4a; text-align:center; margin:0;">Ta wiadomość została wysłana automatycznie.</p>
        </td>
    </tr>
</table>
@endsection
