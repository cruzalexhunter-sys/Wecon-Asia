<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Notification - WECON ASIA Newsletter Subscription</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F4F6F9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0B2B55;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #F4F6F9; padding: 28px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 10px; border: 1px solid #E2E8F0; overflow: hidden;">
                    <!-- Header Banner -->
                    <tr>
                        <td style="background-color: #FEF3C7; border-bottom: 1px solid #FDE68A; padding: 16px 24px;">
                            <div style="font-size: 14px; font-weight: 800; color: #0B2B55; text-transform: uppercase; letter-spacing: 0.04em;">
                                Admin Notification &mdash; Audience Growth Team
                            </div>
                            <div style="font-size: 13px; color: #475569; margin-top: 4px;">
                                Someone has subscribed to <strong>{{ $formTitle }}</strong>
                            </div>
                        </td>
                    </tr>

                    <!-- Submitted Fields Table ({all_fields}) -->
                    <tr>
                        <td style="padding: 24px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse: collapse; border: 1px solid #E2E8F0;">
                                <tr>
                                    <td style="width: 36%; padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Form</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $formTitle }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Full Name</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $fullName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Email</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1261B5;">
                                        <a href="mailto:{{ $email }}" style="color: #1261B5; text-decoration: none;">{{ $email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Selected Interests / Publications</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $interestsList }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; font-size: 13px; font-weight: 700; color: #0B2B55;">Submitted At</td>
                                    <td style="padding: 11px 14px; font-size: 13px; color: #475569;">{{ $submittedAt }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
