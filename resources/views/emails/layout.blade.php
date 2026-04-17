<!DOCTYPE html>
<html lang="pl" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="dark">
    <meta name="supported-color-schemes" content="dark">
    <title>@yield('title', 'Acroclinic')</title>
    <!--[if mso]><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
    <style>
        /* === Reset === */
        body, table, td, p, a, li { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; background-color: #080808; }

        /* === Main styles === */
        .email-outer { background-color: #080808; }
        .email-inner { background-color: #111111; border-radius: 16px; }

        /* === Typography === */
        .t-heading { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 20px; font-weight: 700; color: #f0f0f0; line-height: 1.3; margin: 0 0 8px; }
        .t-body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 14px; color: #9a9a9a; line-height: 1.7; margin: 0 0 16px; }
        .t-small { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 12px; color: #4a4a4a; line-height: 1.5; margin: 0; }

        /* === Components === */
        .email-greeting { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 17px; color: #f0f0f0; font-weight: 700; margin: 0 0 6px; }
        .email-highlight { background-color: #161616; border-left: 3px solid #D4AF37; border-radius: 0 10px 10px 0; padding: 16px 20px; margin: 20px 0; }
        .email-highlight p { margin: 6px 0; font-size: 13px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #8a8a8a; line-height: 1.6; }
        .email-highlight strong { color: #c8c8c8; font-weight: 600; }
        .email-highlight .hl-value { color: #D4AF37; font-weight: 700; }
        .email-muted { font-size: 12px !important; color: #4a4a4a !important; }

        .btn-action {
            display: inline-block;
            background: linear-gradient(135deg, #D4AF37 0%, #C9A430 100%);
            color: #000000 !important;
            text-decoration: none;
            padding: 13px 36px;
            border-radius: 10px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 16px rgba(212,175,55,0.25);
            mso-padding-alt: 13px 36px;
        }
        .btn-wrapper { text-align: center; margin: 28px 0 12px; }

        /* === Statuses === */
        .status-approved { display: inline-block; padding: 4px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; background-color: rgba(34,197,94,0.15); color: #22c55e; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .status-rejected { display: inline-block; padding: 4px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; background-color: rgba(239,68,68,0.15); color: #ef4444; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .status-pending  { display: inline-block; padding: 4px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; background-color: rgba(234,179,8,0.15); color: #eab308; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }

        /* === Responsive === */
        @media only screen and (max-width: 620px) {
            .email-container { width: 100% !important; padding: 12px !important; }
            .email-body-td { padding: 28px 20px !important; }
            .email-header-td { padding: 24px 20px !important; }
            .email-footer-td { padding: 20px !important; }
            .t-heading { font-size: 18px !important; }
            .btn-action { padding: 12px 28px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#080808;">
    <!-- Outer wrapper -->
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" class="email-outer" style="background-color:#080808;">
        <tr>
            <td align="center" style="padding: 32px 16px;">

                <!-- Decorative glow -->
                <table role="presentation" cellpadding="0" cellspacing="0" width="580" class="email-container" style="max-width:580px; width:100%;">
                    <tr>
                        <td align="center" style="padding-bottom: 0;">
                            <!-- Subtle gold glow above card -->
                            <div style="width:120px; height:3px; background: linear-gradient(90deg, transparent, #D4AF37, transparent); border-radius: 2px; margin: 0 auto 20px;"></div>
                        </td>
                    </tr>
                </table>

                <!-- Main card -->
                <table role="presentation" cellpadding="0" cellspacing="0" width="580" class="email-container" style="max-width:580px; width:100%; background-color:#111111; border-radius:16px; overflow:hidden; border: 1px solid #1c1c1c; box-shadow: 0 24px 80px rgba(0,0,0,0.5);">
                    
                    <!-- ===== HEADER ===== -->
                    <tr>
                        <td class="email-header-td" style="padding: 32px 40px 28px; text-align: center; background: linear-gradient(180deg, #151515 0%, #111111 100%); border-bottom: 1px solid #1a1a1a;">
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <!-- Logo icon circle -->
                                        <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, rgba(212,175,55,0.15) 0%, rgba(212,175,55,0.05) 100%); border: 1px solid rgba(212,175,55,0.2); margin: 0 auto 14px; line-height: 48px; text-align: center;">
                                            <span style="font-size: 20px; font-weight: 800; color: #D4AF37; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">A</span>
                                        </div>
                                        <h1 style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 20px; font-weight: 700; color: #ffffff; margin: 0; letter-spacing: -0.5px;">
                                            Acro<span style="color: #D4AF37;">clinic</span>
                                        </h1>
                                        <p style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 11px; color: #4a4a4a; margin: 6px 0 0; letter-spacing: 1.5px; text-transform: uppercase;">
                                            Pierwszy Klub Akrobatyki
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ===== BODY ===== -->
                    <tr>
                        <td class="email-body-td" style="padding: 36px 40px 32px;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- ===== FOOTER ===== -->
                    <tr>
                        <td class="email-footer-td" style="padding: 24px 40px; border-top: 1px solid #1a1a1a; background-color: #0d0d0d;">
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <div style="width: 40px; height: 1px; background: linear-gradient(90deg, transparent, #2a2a2a, transparent); margin: 0 auto 14px;"></div>
                                        <p style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 11px; color: #3a3a3a; margin: 0 0 4px;">
                                            &copy; {{ date('Y') }} <span style="color:#4a4a4a;">Acroclinic</span> &middot; Dziennik
                                        </p>
                                        <p style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 10px; color: #2a2a2a; margin: 0;">
                                            Ta wiadomość została wygenerowana automatycznie. Nie odpowiadaj na nią.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Bottom decorative line -->
                <table role="presentation" cellpadding="0" cellspacing="0" width="580" class="email-container" style="max-width:580px; width:100%;">
                    <tr>
                        <td align="center" style="padding-top: 20px;">
                            <div style="width: 80px; height: 2px; background: linear-gradient(90deg, transparent, #1e1e1e, transparent); border-radius: 1px; margin: 0 auto;"></div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>
