<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Contacting {{ $displayBrand }}</title>
</head>
@php
    $brandCount = count($selectedBrands);
    $isSingleBrand = $brandCount === 1;
    $primaryBrand = $isSingleBrand ? $selectedBrands[0] : null;
    if ($isSingleBrand) {
        $accentBar = $primaryBrand['color'];
        $logoFile = public_path($primaryBrand['logo']);
    } elseif ($brandCount > 1) {
        $accentBar = 'linear-gradient(90deg, ' . implode(', ', array_column($selectedBrands, 'color')) . ')';
        $logoFile = public_path('images/WECON ASIA (2LINE)_Horizontal_Coloured.png');
    } else {
        $accentBar = '#1261B5';
        $logoFile = public_path('images/WECON ASIA (2LINE)_Horizontal_Coloured.png');
    }
@endphp
<body style="margin: 0; padding: 0; background-color: #F4F6F9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0B2B55;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #F4F6F9; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                    <!-- Top Accent Bar -->
                    <tr>
                        <td style="height: 5px; background: {{ $accentBar }};"></td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 36px 36px 28px;">
                            <p style="margin: 0 0 18px; font-size: 15px; line-height: 1.65; color: #0B2B55;">
                                Dear {{ $firstName }},
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Thank you for reaching out to <strong>{{ $brandsHeading }}</strong>! We have received your inquiry regarding <strong>{{ $purpose }}</strong>.
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Our team is reviewing your request and will get back to you within 1&ndash;2 business days.
                            </p>

                            <!-- Inquiry Summary -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin: 0 0 18px; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px;">
                                <tr>
                                    <td style="padding: 13px 18px; border-bottom: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">
                                        <strong style="color: #0B2B55;">Company / Organization:</strong> {{ $company }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 13px 18px; {{ $brandCount > 0 ? 'border-bottom: 1px solid #E2E8F0;' : '' }} font-size: 13px; color: #1E293B;">
                                        <strong style="color: #0B2B55;">Collaboration Opportunities:</strong> {{ $collaborations }}
                                    </td>
                                </tr>
                                @if($brandCount > 0)
                                    <tr>
                                        <td style="padding: 13px 18px; font-size: 13px; color: #1E293B;">
                                            <strong style="color: #0B2B55;">Selected Publication(s):</strong>
                                            @foreach($selectedBrands as $index => $brand)
                                                <span style="font-weight: 700; color: {{ $brand['color'] }};">{{ $brand['name'] }}</span>@if($index < $brandCount - 1), @endif
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                            </table>

                            <p style="margin: 0 0 12px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                For urgent assistance, you may contact us at:
                            </p>

                            <p style="margin: 0 0 18px; font-size: 14px; line-height: 1.75; color: #1E293B;">
                                <strong>General Inquiries:</strong>
                                <a href="mailto:{{ $adminEmail }}" style="color: #1261B5; text-decoration: underline;">{{ $adminEmail }}</a><br>
                                <strong>Partnerships &amp; Sponsorships:</strong> Sales Team &ndash;
                                <a href="mailto:salesteam@marketech-apac.com" style="color: #1261B5; text-decoration: underline;">salesteam@marketech-apac.com</a>
                            </p>

                            <p style="margin: 0 0 24px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Thank you!
                            </p>

                            <!-- Signature with Embedded Logo -->
                            <p style="margin: 0 0 12px; font-size: 15px; color: #1E293B;">Best regards,</p>

                            @if(isset($message) && file_exists($logoFile))
                                <div style="margin-bottom: 10px;">
                                    <img src="{{ $message->embed($logoFile) }}" alt="{{ $displayBrand }}" style="max-height: 44px; width: auto; display: block;">
                                </div>
                            @endif

                            @if($brandCount > 1)
                                <p style="margin: 4px 0 4px; font-size: 12px; color: #475569;">
                                    @foreach($selectedBrands as $index => $brand)
                                        <strong style="color: {{ $brand['color'] }};">{{ $brand['name'] }}</strong>@if($index < $brandCount - 1) &nbsp;&bull;&nbsp; @endif
                                    @endforeach
                                </p>
                            @endif

                            <p style="margin: 6px 0 0; font-size: 14px; font-weight: 700; color: #0B2B55;">{{ $displayBrand }} Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
