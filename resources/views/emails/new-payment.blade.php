@extends('emails.layout')
@section('title', 'Nowa płatność')
@section('content')
<table role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td style="padding-bottom: 20px;">
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(234,179,8,0.15), rgba(234,179,8,0.05)); border:1px solid rgba(234,179,8,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">💳</div>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Nowa płatność do opłacenia</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">W systemie Acroclinic wygenerowano nową płatność na Twoje konto.</p>
        </td>
    </tr>
    <tr>
        <td>
            <!-- Amount badge -->
            <div style="text-align:center; margin:0 0 20px;">
                <div style="display:inline-block; background:linear-gradient(135deg, rgba(212,175,55,0.12), rgba(212,175,55,0.04)); border:1px solid rgba(212,175,55,0.2); border-radius:12px; padding:16px 32px;">
                    <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; color:#8a8a8a; margin:0 0 4px; text-transform:uppercase; letter-spacing:1px;">Kwota do zapłaty</p>
                    <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:28px; color:#D4AF37; font-weight:800; margin:0;">{{ number_format($amount, 2) }} <span style="font-size:16px; font-weight:600;">PLN</span></p>
                </div>
            </div>
        </td>
    </tr>
    <tr>
        <td>
            <div style="background-color:#161616; border-left:3px solid #D4AF37; border-radius:0 10px 10px 0; padding:16px 20px; margin:0 0 20px;">
                @if($periodLabel)
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Okres:</strong> {{ $periodLabel }}</p>
                @endif
                @if($dueDate)
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Termin płatności:</strong> <span style="color:#eab308; font-weight:600;">{{ $dueDate }}</span></p>
                @endif
                @if($description)
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Opis:</strong> {{ $description }}</p>
                @endif
            </div>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding: 20px 0 12px;">
            <a href="{{ $actionUrl }}" style="display:inline-block; background:linear-gradient(135deg,#D4AF37,#C9A430); color:#000000; text-decoration:none; padding:13px 36px; border-radius:10px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; font-weight:700; letter-spacing:0.3px;">Przejdź do płatności</a>
        </td>
    </tr>
    <tr>
        <td style="padding-top: 8px;">
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:12px; color:#4a4a4a; text-align:center; margin:0;">Po dokonaniu przelewu, prześlij potwierdzenie w zakładce „Płatności".</p>
        </td>
    </tr>
</table>
@endsection
