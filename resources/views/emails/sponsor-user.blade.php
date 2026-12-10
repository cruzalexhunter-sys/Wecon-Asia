<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sponsorship Opportunities [{{ $brandName }}]</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F4F6F9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0B2B55;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #F4F6F9; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                    <!-- Brand Accent Bar -->
                    <tr>
                        <td style="height: 5px; background: {{ $brandColor }};"></td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 36px 36px 30px;">
                            <p style="margin: 0 0 18px; font-size: 15px; line-height: 1.65; color: #0B2B55;">
                                Hi {{ $firstName }}!
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Thank you for your interest in partnering with us at <strong>{{ $brandName }}</strong>!
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                We will be in touch with you as soon as we can.
                            </p>

                            <p style="margin: 0 0 28px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Thank you!
                            </p>

                            <!-- Signature -->
                            <p style="margin: 0 0 12px; font-size: 15px; color: #1E293B;">Regards,</p>

                            @if(isset($message) && !empty($logoPath) && file_exists($logoPath))
                                <div style="margin-bottom: 10px;">
                                    <img src="{{ $message->embed($logoPath) }}" alt="{{ $brandName }}" style="max-height: 44px; width: auto; display: block;">
                                </div>
                            @endif

                            <p style="margin: 4px 0 2px; font-size: 14px; font-weight: 700; color: #0B2B55;">
                                {{ $brandName }} Team
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
