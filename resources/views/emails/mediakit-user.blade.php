<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Kit Request [{{ $brandName }}]</title>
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
                                Thank you for requesting the <strong>{{ $brandName }}</strong> Media Kit!
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Our team has received your request and will send the latest media kit and partnership details to <strong>{{ $businessEmail }}</strong> shortly.
                            </p>

                            <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.65; color: #475569;">
                                For urgent assistance, you may contact us at
                                <a href="mailto:{{ $adminEmail }}" style="color: #1261B5; text-decoration: underline;">{{ $adminEmail }}</a>.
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
