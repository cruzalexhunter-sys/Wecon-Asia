<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Notification - {{ $brandName }} Media Kit Request</title>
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
                                Admin Notification &mdash; Request Media Kit Form
                            </div>
                            <div style="font-size: 13px; color: #475569; margin-top: 4px;">
                                New Media Kit request received for <strong>{{ $brandName }}</strong>
                            </div>
                        </td>
                    </tr>

                    <!-- Submitted Fields Table -->
                    <tr>
                        <td style="padding: 24px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse: collapse; border: 1px solid #E2E8F0;">
                                <tr>
                                    <td style="width: 38%; padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Publication / Brand</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: {{ $brandColor }};">{{ $brandName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">First Name</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $firstName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Last Name</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $lastName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Job Title</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $jobTitle }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Company Name</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $companyName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Country</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $country }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Industry</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $industry }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Business Email Address</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1261B5;">
                                        <a href="mailto:{{ $businessEmail }}" style="color: #1261B5; text-decoration: none;">{{ $businessEmail }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 14px; background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13px; font-weight: 700; color: #0B2B55;">Contact Number</td>
                                    <td style="padding: 11px 14px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">{{ $contactNumber }}</td>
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
