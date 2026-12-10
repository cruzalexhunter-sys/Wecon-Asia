<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ count($selectedBrands) === 1 ? $selectedBrands[0]['name'] : 'WECON ASIA' }} Newsletter Subscription</title>
</head>
@php
    $isSingleBrand = count($selectedBrands) === 1;
    $primaryBrand = $selectedBrands[0];
    $accentBar = $isSingleBrand
        ? $primaryBrand['color']
        : 'linear-gradient(90deg, ' . implode(', ', array_column($selectedBrands, 'color')) . ')';
    $proceedUrl = $isSingleBrand ? $primaryBrand['url'] : (config('app.url') . '/#stay-connected');
    $logoFile = $isSingleBrand
        ? public_path($primaryBrand['logo'])
        : public_path('images/WECON ASIA (2LINE)_Horizontal_Coloured.png');
@endphp
<body style="margin: 0; padding: 0; background-color: #F4F6F9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0B2B55;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #F4F6F9; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                    <!-- Top Accent Bar (Matches Selected Publication Brand(s)) -->
                    <tr>
                        <td style="height: 5px; background: {{ $accentBar }};"></td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 36px 36px 28px;">
                            <p style="margin: 0 0 18px; font-size: 15px; line-height: 1.65; color: #0B2B55;">
                                Hi {{ $firstName }},
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Thank you for subscribing to our <strong>{{ $brandsHeading }} Newsletters</strong>. Welcome to our vibrant community!
                            </p>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                We extend an invitation for you to finalize your subscription, allowing us to gain a better understanding of your preferences. This valuable information will enable us to tailor our content to better serve your interests.
                            </p>

                            <p style="margin: 0 0 14px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Additionally, we offer dedicated newsletters for specific regions that you may find relevant and worth subscribing to as well.
                            </p>

                            <!-- Selected Publication(s) Only -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin: 0 0 18px; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px;">
                                @foreach($selectedBrands as $index => $brand)
                                    <tr>
                                        <td style="padding: 14px 18px; {{ $index < count($selectedBrands) - 1 ? 'border-bottom: 1px solid #E2E8F0;' : '' }}">
                                            <a href="{{ $brand['url'] }}" style="font-size: 14px; font-weight: 700; color: {{ $brand['color'] }}; text-decoration: none;">{{ $brand['name'] }}</a>
                                            <div style="font-size: 13px; color: #475569; margin-top: 2px;">{{ $brand['tagline'] }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Completing this will require less than a minute of your time. Please click
                                <a href="{{ $proceedUrl }}" style="color: #1261B5; font-weight: 700; text-decoration: underline;">here</a>
                                to proceed.
                            </p>

                            <p style="margin: 0 0 28px; font-size: 15px; line-height: 1.65; color: #1E293B;">
                                Thank you so much for your support!
                            </p>

                            <!-- Signature with Embedded Logo -->
                            <p style="margin: 0 0 12px; font-size: 15px; color: #1E293B;">Regards,</p>

                            @if(isset($message) && file_exists($logoFile))
                                <div style="margin-bottom: 10px;">
                                    <img src="{{ $message->embed($logoFile) }}" alt="{{ $isSingleBrand ? $primaryBrand['name'] : 'WECON ASIA' }}" style="max-height: 44px; width: auto; display: block;">
                                </div>
                            @endif

                            @if($isSingleBrand)
                                <p style="margin: 4px 0 2px; font-size: 14px; font-weight: 700; color: #0B2B55;">{{ $primaryBrand['name'] }} Team</p>
                            @else
                                <p style="margin: 4px 0 4px; font-size: 12px; color: #475569;">
                                    @foreach($selectedBrands as $index => $brand)
                                        <strong style="color: {{ $brand['color'] }};">{{ $brand['name'] }}</strong>@if($index < count($selectedBrands) - 1) &nbsp;&bull;&nbsp; @endif
                                    @endforeach
                                </p>
                                <p style="margin: 6px 0 2px; font-size: 14px; font-weight: 700; color: #0B2B55;">WECON ASIA Team</p>
                            @endif

                            <p style="margin: 0; font-size: 13px; color: #475569;">
                                <a href="mailto:{{ $replyToEmail }}" style="color: #1261B5; text-decoration: none;">{{ $replyToEmail }}</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
