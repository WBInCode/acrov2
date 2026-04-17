@extends('emails.layout')
@section('title', $type === 'new' ? 'Nowe zajęcia' : 'Odwołane zajęcia')
@section('content')
<table role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td style="padding-bottom: 20px;">
            @if($type === 'new')
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(34,197,94,0.15), rgba(34,197,94,0.05)); border:1px solid rgba(34,197,94,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">📅</div>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Nowe zajęcia w harmonogramie</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">
                @if($sessionCount > 1)
                    Dodano {{ $sessionCount }} nowych zajęć do Twojego harmonogramu.
                @else
                    Dodano nowe zajęcia do Twojego harmonogramu.
                @endif
            </p>
            @else
            <div style="display:inline-block; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05)); border:1px solid rgba(239,68,68,0.2); text-align:center; line-height:40px; font-size:18px; margin-bottom:14px;">🚫</div>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:17px; color:#f0f0f0; font-weight:700; margin:0 0 6px;">Zajęcia odwołane</p>
            <p style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; color:#9a9a9a; line-height:1.7; margin:0;">Zaplanowane zajęcia zostały odwołane.</p>
            @endif
        </td>
    </tr>
    <tr>
        <td>
            <div style="background-color:#161616; border-left:3px solid {{ $type === 'new' ? '#22c55e' : '#ef4444' }}; border-radius:0 10px 10px 0; padding:16px 20px; margin:0 0 20px;">
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Grupa:</strong> <span style="color:#D4AF37; font-weight:700;">{{ $groupName }}</span></p>
                @if($classTypeName)
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Typ:</strong> {{ $classTypeName }}</p>
                @endif
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Data:</strong> {{ $dateLabel }}</p>
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Godzina:</strong> {{ $timeLabel }}</p>
                @if($type === 'new' && $sessionCount > 1)
                <p style="margin:6px 0; font-size:13px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#8a8a8a; line-height:1.6;"><strong style="color:#c8c8c8;">Powtórzenia:</strong> {{ $sessionCount }} zajęć łącznie</p>
                @endif
            </div>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding: 28px 0 12px;">
            <a href="{{ $actionUrl }}" style="display:inline-block; background:linear-gradient(135deg,#D4AF37,#C9A430); color:#000000; text-decoration:none; padding:13px 36px; border-radius:10px; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:14px; font-weight:700; letter-spacing:0.3px;">Zobacz harmonogram</a>
        </td>
    </tr>
</table>
@endsection
