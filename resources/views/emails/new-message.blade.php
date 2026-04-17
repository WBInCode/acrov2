@extends('emails.layout')
@section('title', 'Nowa wiadomość')
@section('content')
<table role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td style="padding-bottom: 20px;">
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(59,130,246,0.05)); border:1px solid rgba(59,130,246,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">💬</div>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Nowa wiadomość</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">Ktoś wysłał Ci wiadomość w systemie Acroclinic.</p>
        </td>
    </tr>
    <tr>
        <td>
            <div style="background-color:#161616; border-left:3px solid #D4AF37; border-radius:0 10px 10px 0; padding:16px 20px; margin:0 0 20px;">
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Od:</strong> <span style="color:#D4AF37; font-weight:700;">{{ $senderName }}</span></p>
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Temat:</strong> {{ $messageSubject }}</p>
            </div>
        </td>
    </tr>
    @if($bodyPreview)
    <tr>
        <td style="padding-bottom: 8px;">
            <div style="color:#7a7a7a; font-style:italic; padding:14px 18px; background-color:#141414; border:1px solid #1a1a1a; border-radius:10px; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; line-height:1.6;">
                „{{ $bodyPreview }}{{ mb_strlen($bodyPreview) >= 200 ? '…' : '' }}"
            </div>
        </td>
    </tr>
    @endif
    <tr>
        <td align="center" style="padding: 28px 0 12px;">
            <a href="{{ $actionUrl }}" style="display:inline-block; background:linear-gradient(135deg,#D4AF37,#C9A430); color:#000000; text-decoration:none; padding:13px 36px; border-radius:10px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; font-weight:700; letter-spacing:0.3px;">Zobacz wiadomość</a>
        </td>
    </tr>
</table>
@endsection
