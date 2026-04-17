@extends('emails.layout')
@section('title', 'Status płatności')
@section('content')
<table role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td style="padding-bottom: 20px;">
            @if($status === 'approved')
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(34,197,94,0.15), rgba(34,197,94,0.05)); border:1px solid rgba(34,197,94,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">✅</div>
            @else
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05)); border:1px solid rgba(239,68,68,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">❌</div>
            @endif
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Status Twojej płatności</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">Twoje potwierdzenie płatności zostało zweryfikowane.</p>
        </td>
    </tr>
    <tr>
        <td>
            <div style="background-color:#161616; border-left:3px solid {{ $status === 'approved' ? '#22c55e' : '#ef4444' }}; border-radius:0 10px 10px 0; padding:16px 20px; margin:0 0 20px;">
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Kwota:</strong> <span style="color:#D4AF37; font-weight:700;">{{ number_format($amount, 2) }} PLN</span></p>
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Status:</strong>
                    @if($status === 'approved')
                        <span style="display:inline-block; padding:4px 14px; border-radius:6px; font-size:12px; font-weight:700; background-color:rgba(34,197,94,0.15); color:#22c55e;">✓ Zatwierdzona</span>
                    @else
                        <span style="display:inline-block; padding:4px 14px; border-radius:6px; font-size:12px; font-weight:700; background-color:rgba(239,68,68,0.15); color:#ef4444;">✗ Odrzucona</span>
                    @endif
                </p>
                @if($adminNote)
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Komentarz:</strong> {{ $adminNote }}</p>
                @endif
            </div>
        </td>
    </tr>
    @if($status === 'rejected')
    <tr>
        <td style="padding-bottom: 8px;">
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a; line-height:1.7; margin:0;">Jeśli uważasz, że to pomyłka, skontaktuj się z administratorem lub prześlij potwierdzenie ponownie.</p>
        </td>
    </tr>
    @endif
    <tr>
        <td align="center" style="padding: 28px 0 12px;">
            <a href="{{ $actionUrl }}" style="display:inline-block; background:linear-gradient(135deg,#D4AF37,#C9A430); color:#000000; text-decoration:none; padding:13px 36px; border-radius:10px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; font-weight:700; letter-spacing:0.3px;">Przejdź do płatności</a>
        </td>
    </tr>
</table>
@endsection
