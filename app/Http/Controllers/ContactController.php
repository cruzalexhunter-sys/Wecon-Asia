<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Temporary admin receiver email (configurable via MAIL_NOTIFICATION_ADDRESS in .env)
     */
    protected function adminReceiverEmail(): string
    {
        return env('MAIL_NOTIFICATION_ADDRESS', 'cruzalex.branzuela@marketech-apac.com');
    }

    /**
     * Brand metadata shared across newsletter and form email templates
     */
    protected function brandCatalog(): array
    {
        return [
            'MARKETECH APAC' => [
                'name' => 'MARKETECH APAC',
                'tagline' => 'Marketing, MarTech & Brand Innovation across Asia-Pacific',
                'url' => 'https://marketech-apac.com/subscribe/',
                'color' => '#DC2626',
                'email' => 'subscription@marketech-apac.com',
                'logo' => 'images/marketech-logo.png',
            ],
            'UpTech Media' => [
                'name' => 'UpTech Media',
                'tagline' => 'Enterprise Technology, AI, Cybersecurity, Cloud & Fintech',
                'url' => 'https://uptech-media.com/subscribe/',
                'color' => '#0D9488',
                'email' => 'subscription@weconasiamedia.com',
                'logo' => 'images/uptech-logo.png',
            ],
            'HR Forward Asia' => [
                'name' => 'HR Forward Asia',
                'tagline' => 'Human Resources, People Leadership & the Future of Work in Asia',
                'url' => 'https://hrforwardasia.com/subscribe/',
                'color' => '#C06C44',
                'email' => 'subscription@weconasiamedia.com',
                'logo' => 'images/hrforward-logo.png',
            ],
        ];
    }

    /**
     * Resolve checked publication names against brandCatalog() and format display headings
     */
    protected function resolveSelectedBrands(array $rawItems, array $legacyMap = []): array
    {
        $catalog = $this->brandCatalog();
        $selectedKeys = [];

        foreach ($rawItems as $item) {
            $mapped = $legacyMap[strtolower($item)] ?? $item;
            if (isset($catalog[$mapped]) && !in_array($mapped, $selectedKeys, true)) {
                $selectedKeys[] = $mapped;
            }
        }

        if (empty($selectedKeys)) {
            $selectedKeys = array_keys($catalog);
        }

        $selectedBrands = array_values(array_map(fn($k) => $catalog[$k], $selectedKeys));

        if (count($selectedBrands) === 1) {
            $brandsHeading = $selectedBrands[0]['name'];
            $displayBrand = $selectedBrands[0]['name'];
        } else {
            $keysCopy = $selectedKeys;
            $last = array_pop($keysCopy);
            $brandsHeading = implode(', ', $keysCopy) . ' and ' . $last;
            $displayBrand = 'WECON ASIA';
        }

        return [
            'brands' => $selectedBrands,
            'keys' => $selectedKeys,
            'heading' => $brandsHeading,
            'displayBrand' => $displayBrand,
            'list' => implode(', ', array_column($selectedBrands, 'name')),
        ];
    }

    /**
     * Format interest area slugs to readable labels
     */
    protected function formatInterestAreas(array $rawInterests): string
    {
        if (empty($rawInterests)) {
            return 'General Feedback';
        }

        $labelMap = [
            'conference_attendance' => 'Conference Attendance',
            'awards_nominations' => 'Awards & Nominations',
            'speaking_opportunities' => 'Speaking Opportunities',
            'sponsorship_partnerships' => 'Sponsorship & Partnerships',
            'editorial_submissions' => 'Editorial Submissions',
            'content_collaboration' => 'Content Collaboration',
            'other_inquiries' => 'Other Inquiries',
        ];

        $labels = array_map(
            fn($slug) => $labelMap[$slug] ?? ucwords(str_replace('_', ' ', $slug)),
            $rawInterests
        );

        return implode(', ', $labels);
    }

    /**
     * Submit contact inquiry from Contact Our Team modal
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:120',
            'last_name' => 'required|string|max:120',
            'business_email' => 'required|email|max:190',
            'contact_number' => 'required|string|max:60',
            'job_title' => 'nullable|string|max:120',
            'company_name' => 'required|string|max:150',
            'purpose' => 'required|string|max:150',
            'details' => 'required|string|max:5000',
            'brands' => 'nullable|array',
            'brands.*' => 'string|max:100',
            'collaborations' => 'required|array|min:1',
            'collaborations.*' => 'string|max:120',
            'collaborations_other' => 'nullable|string|max:250',
            'consent_agreed' => 'required|accepted',
        ]);

        $firstName = $validated['first_name'];
        $lastName = $validated['last_name'];
        $fullName = "{$firstName} {$lastName}";
        $email = $validated['business_email'];
        $company = $validated['company_name'];
        $purpose = $validated['purpose'];
        $details = $validated['details'];
        $phone = $validated['contact_number'];
        $jobTitle = $validated['job_title'] ?? 'N/A';

        $rawBrands = $validated['brands'] ?? [];
        if (!empty($rawBrands)) {
            $resolved = $this->resolveSelectedBrands($rawBrands);
            $selectedBrands = $resolved['brands'];
            $brandsHeading = $resolved['heading'];
            $displayBrand = $resolved['displayBrand'];
            $brands = $resolved['list'];
        } else {
            $selectedBrands = [];
            $brandsHeading = 'WECON ASIA';
            $displayBrand = 'WECON ASIA';
            $brands = 'WECON ASIA (General)';
        }

        $collabList = $validated['collaborations'] ?? [];
        if (!empty($validated['collaborations_other'])) {
            $collabList = array_map(
                fn($c) => $c === 'Others' ? "Others ({$validated['collaborations_other']})" : $c,
                $collabList
            );
            if (!in_array('Others', $validated['collaborations'] ?? [])) {
                $collabList[] = "Others ({$validated['collaborations_other']})";
            }
        }
        $collaborations = !empty($collabList) ? implode(', ', $collabList) : 'N/A';
        $submittedAt = now()->timezone(config('app.timezone', 'Asia/Manila'))->format('D, M j, Y g:i A T');
        $smtpFromAddress = env('MAIL_FROM_ADDRESS', 'noreply@weconasiamedia.com');
        $adminEmail = $this->adminReceiverEmail();

        try {
            DB::table('contact_inquiries')->insert([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'business_email' => $email,
                'contact_number' => $phone,
                'job_title' => $validated['job_title'] ?? null,
                'company_name' => $company,
                'purpose' => $purpose,
                'details' => $details,
                'brands' => json_encode($rawBrands),
                'collaborations' => json_encode($validated['collaborations'] ?? []),
                'collaborations_other' => $validated['collaborations_other'] ?? null,
                'consent_agreed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning("Could not persist contact inquiry to DB: " . $e->getMessage());
        }

        Log::info("Contact Inquiry Received: {$fullName} ({$company}) <{$email}> - {$purpose} [Brands: {$brands}] [Collaborations: {$collaborations}]");

        // 1. Admin Notification Email
        try {
            Mail::send('emails.contact-admin', [
                'displayBrand' => $displayBrand,
                'firstName' => $firstName,
                'lastName' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'jobTitle' => $jobTitle,
                'company' => $company,
                'brands' => $brands,
                'collaborations' => $collaborations,
                'purpose' => $purpose,
                'details' => $details,
                'submittedAt' => $submittedAt,
            ], function ($mailMessage) use ($adminEmail, $smtpFromAddress, $firstName, $lastName, $fullName, $email, $company) {
                $mailMessage->to($adminEmail)
                            ->from($smtpFromAddress, "{$lastName}, {$firstName}")
                            ->replyTo($email, $fullName)
                            ->subject("New Contact Inquiry: {$fullName} ({$company})");
            });
        } catch (\Throwable $e) {
            Log::error("Contact admin email failed: " . $e->getMessage());
        }

        // 2. User Notification Email
        try {
            Mail::send('emails.contact-user', [
                'displayBrand' => $displayBrand,
                'brandsHeading' => $brandsHeading,
                'selectedBrands' => $selectedBrands,
                'firstName' => $firstName,
                'company' => $company,
                'purpose' => $purpose,
                'collaborations' => $collaborations,
                'adminEmail' => $adminEmail,
            ], function ($mailMessage) use ($email, $smtpFromAddress, $displayBrand, $adminEmail) {
                $mailMessage->to($email)
                            ->from($smtpFromAddress, "{$displayBrand} Team")
                            ->replyTo($adminEmail, "{$displayBrand} Team")
                            ->subject("Thank You for Contacting {$displayBrand}");
            });
        } catch (\Throwable $e) {
            Log::error("Contact user email failed: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your information has been submitted. Our team will get in touch shortly.',
        ]);
    }

    /**
     * Submit newsletter subscriber from Section 7
     */
    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'nullable|string|max:150',
            'email' => 'required|email|max:190',
            'interests' => 'required|array|min:1',
            'interests.*' => 'string|max:100',
        ]);

        $email = $validated['email'];
        $fullName = !empty($validated['full_name']) ? trim($validated['full_name']) : 'N/A';
        $firstName = ($fullName !== 'N/A') ? explode(' ', $fullName)[0] : 'there';

        $legacyMap = [
            'events' => 'MARKETECH APAC',
            'awards' => 'UpTech Media',
            'insights' => 'HR Forward Asia',
        ];

        $resolved = $this->resolveSelectedBrands($validated['interests'] ?? [], $legacyMap);
        $selectedBrands = $resolved['brands'];
        $brandsHeading = $resolved['heading'];
        $interestsList = $resolved['list'];

        if (count($selectedBrands) === 1) {
            $userSubject = "{$selectedBrands[0]['name']} Newsletter Subscription";
            $userFromName = $selectedBrands[0]['name'];
            $replyToEmail = $selectedBrands[0]['email'];
        } else {
            $userSubject = 'WECON ASIA Newsletter Subscription';
            $userFromName = 'WECON ASIA';
            $replyToEmail = env('MAIL_SUBSCRIPTION_ADDRESS', 'subscription@weconasiamedia.com');
        }

        $formTitle = 'WECON ASIA Newsletter Subscription';
        $submittedAt = now()->timezone(config('app.timezone', 'Asia/Manila'))->format('D, M j, Y g:i A T');
        $smtpFromAddress = env('MAIL_FROM_ADDRESS', 'noreply@weconasiamedia.com');

        try {
            DB::table('newsletter_subscribers')->updateOrInsert(
                ['email' => $email],
                [
                    'full_name' => $validated['full_name'] ?? null,
                    'interests' => json_encode(array_column($selectedBrands, 'name')),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        } catch (\Throwable $e) {
            Log::warning("Could not persist newsletter subscriber to DB: " . $e->getMessage());
        }

        Log::info("Newsletter Subscription: {$email} ({$fullName}) - Interests: {$interestsList}");

        // 1. Admin Notification Email (Audience Growth Team / Temporary Admin Receiver)
        try {
            Mail::send('emails.newsletter-admin', [
                'formTitle' => $formTitle,
                'fullName' => $fullName,
                'email' => $email,
                'interestsList' => $interestsList,
                'submittedAt' => $submittedAt,
            ], function ($message) use ($formTitle, $smtpFromAddress) {
                $message->to($this->adminReceiverEmail())
                        ->from($smtpFromAddress, 'WECON ASIA Newsletter Subscription Notification')
                        ->subject("Attention Audience Growth Team, someone has subscribed to {$formTitle}");
            });
        } catch (\Throwable $e) {
            Log::error("Newsletter admin email failed: " . $e->getMessage());
        }

        // 2. User Notification Email (Customized strictly to the checked publication brand(s))
        try {
            Mail::send('emails.newsletter-user', [
                'firstName' => $firstName,
                'fullName' => $fullName,
                'email' => $email,
                'selectedBrands' => $selectedBrands,
                'brandsHeading' => $brandsHeading,
                'replyToEmail' => $replyToEmail,
            ], function ($message) use ($email, $userSubject, $userFromName, $replyToEmail, $smtpFromAddress) {
                $message->to($email)
                        ->from($smtpFromAddress, $userFromName)
                        ->replyTo($replyToEmail, $userFromName)
                        ->subject($userSubject);
            });
        } catch (\Throwable $e) {
            Log::error("Newsletter user email failed: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing! Your subscription is active.',
        ]);
    }

    /**
     * Submit interest / comment from Section 11 ("Let's Stay Connected") modal
     */
    public function submitInterest(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'work_email' => 'required|email|max:190',
            'job_title' => 'nullable|string|max:150',
            'company' => 'nullable|string|max:150',
            'publications' => 'required|array|min:1',
            'publications.*' => 'string|max:100',
            'interests' => 'nullable|array',
            'interests.*' => 'string|max:100',
            'message' => 'required|string|max:5000',
        ]);

        $fullName = trim($validated['full_name']);
        $firstName = explode(' ', $fullName)[0] ?: 'there';
        $email = $validated['work_email'];
        $jobTitle = $validated['job_title'] ?? null;
        $company = $validated['company'] ?? null;
        $resolved = $this->resolveSelectedBrands($validated['publications']);
        $selectedBrands = $resolved['brands'];
        $brandsHeading = $resolved['heading'];
        $displayBrand = $resolved['displayBrand'];
        $publications = $resolved['list'];
        $interestsList = $this->formatInterestAreas($validated['interests'] ?? []);
        $commentMessage = $validated['message'];
        $submittedAt = now()->timezone(config('app.timezone', 'Asia/Manila'))->format('D, M j, Y g:i A T');
        $smtpFromAddress = env('MAIL_FROM_ADDRESS', 'noreply@weconasiamedia.com');
        $adminEmail = $this->adminReceiverEmail();
        $formTitle = "Let's Stay Connected / Register Your Interest";
        $signatureTeam = "{$displayBrand} Team";

        $submissionId = null;
        try {
            $submissionId = DB::table('interest_submissions')->insertGetId([
                'full_name' => $fullName,
                'work_email' => $email,
                'job_title' => $jobTitle,
                'company' => $company,
                'publications' => json_encode($resolved['keys']),
                'interests' => json_encode($validated['interests'] ?? []),
                'message' => $commentMessage,
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning("Could not persist interest submission to DB: " . $e->getMessage());
        }

        $jobTitleDisplay = $jobTitle ?: 'N/A';
        $companyDisplay = $company ?: 'N/A';
        Log::info("Publication Interest / Comment Received: {$fullName} ({$jobTitleDisplay} at {$companyDisplay}) <{$email}> [Publications: {$publications}] [Interests: {$interestsList}]");

        // 1. Admin Notification Email
        try {
            Mail::send('emails.interest-admin', [
                'formTitle' => $formTitle,
                'brandsHeading' => $brandsHeading,
                'publicationsList' => $publications,
                'fullName' => $fullName,
                'email' => $email,
                'jobTitle' => $jobTitleDisplay,
                'company' => $companyDisplay,
                'interestsList' => $interestsList,
                'commentMessage' => $commentMessage,
                'submittedAt' => $submittedAt,
            ], function ($mailMessage) use ($adminEmail, $smtpFromAddress, $displayBrand, $formTitle) {
                $mailMessage->to($adminEmail)
                            ->from($smtpFromAddress, "{$displayBrand} | Let's Stay Connected")
                            ->subject("New submission from {$formTitle}");
            });
        } catch (\Throwable $e) {
            Log::error("Interest admin email failed: " . $e->getMessage());
        }

        // 2. User Notification Email (Customized strictly to the checked publication brand(s))
        try {
            Mail::send('emails.interest-user', [
                'displayBrand' => $displayBrand,
                'brandsHeading' => $brandsHeading,
                'selectedBrands' => $selectedBrands,
                'firstName' => $firstName,
                'interestsList' => $interestsList,
                'adminEmail' => $adminEmail,
            ], function ($mailMessage) use ($email, $smtpFromAddress, $displayBrand, $adminEmail, $signatureTeam) {
                $mailMessage->to($email)
                            ->from($smtpFromAddress, "{$displayBrand} | Let's Stay Connected")
                            ->replyTo($adminEmail, $signatureTeam)
                            ->subject("Confirmation: {$displayBrand} Interest Form");
            });
        } catch (\Throwable $e) {
            Log::error("Interest user email failed: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => "Thank you! Your comment and interest for {$publications} has been received.",
            'submission' => [
                'id' => $submissionId,
                'full_name' => $fullName,
                'job_title' => $jobTitle ?: $fullName,
                'company' => $company ?: 'WECON ASIA Community Member',
                'primary_publication' => $resolved['keys'][0] ?? 'MARKETECH APAC',
                'publications' => $resolved['keys'],
                'message' => $commentMessage,
            ],
        ]);
    }

    /**
     * Submit Media Kit request from brand pages
     */
    public function submitStorytellingKit(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'nullable|string|max:120',
            'first_name' => 'required|string|max:120',
            'last_name' => 'required|string|max:120',
            'job_title' => 'required|string|max:150',
            'country' => 'required|string|max:120',
            'company_name' => 'required|string|max:150',
            'industry' => 'required|string|max:120',
            'business_email' => 'required|email|max:190',
            'contact_number' => 'required|string|max:60',
            'consent_agreed' => 'required|accepted',
        ]);

        $brand = $validated['brand_name'] ?? 'MARKETECH APAC';
        $brandCatalog = $this->brandCatalog();
        $brandMeta = $brandCatalog[$brand] ?? $brandCatalog['MARKETECH APAC'];
        $firstName = $validated['first_name'];
        $lastName = $validated['last_name'];
        $fullName = "{$firstName} {$lastName}";
        $businessEmail = $validated['business_email'];
        $submittedAt = now()->timezone(config('app.timezone', 'Asia/Manila'))->format('D, M j, Y g:i A T');
        $smtpFromAddress = env('MAIL_FROM_ADDRESS', 'noreply@weconasiamedia.com');
        $adminEmail = $this->adminReceiverEmail();

        try {
            DB::table('media_kit_requests')->insert([
                'brand_name' => $brand,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'job_title' => $validated['job_title'],
                'country' => $validated['country'],
                'company_name' => $validated['company_name'],
                'industry' => $validated['industry'],
                'business_email' => $businessEmail,
                'contact_number' => $validated['contact_number'],
                'consent_agreed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning("Could not persist media kit request to DB: " . $e->getMessage());
        }

        Log::info("Media Kit Request ({$brand}): {$fullName} ({$validated['job_title']}, {$validated['company_name']}) <{$businessEmail}> [{$validated['country']} / {$validated['industry']}]");

        // 1. Admin Notification Email
        try {
            Mail::send('emails.mediakit-admin', [
                'brandName' => $brandMeta['name'],
                'brandColor' => $brandMeta['color'],
                'firstName' => $firstName,
                'lastName' => $lastName,
                'jobTitle' => $validated['job_title'],
                'companyName' => $validated['company_name'],
                'country' => $validated['country'],
                'industry' => $validated['industry'],
                'businessEmail' => $businessEmail,
                'contactNumber' => $validated['contact_number'],
                'submittedAt' => $submittedAt,
            ], function ($mailMessage) use ($brandMeta, $firstName, $lastName, $fullName, $businessEmail, $smtpFromAddress, $adminEmail) {
                $mailMessage->to($adminEmail)
                            ->from($smtpFromAddress, "{$lastName}, {$firstName}")
                            ->replyTo($businessEmail, $fullName)
                            ->subject("{$brandMeta['name']} - Request Media Kit");
            });
        } catch (\Throwable $e) {
            Log::error("Media kit admin email failed: " . $e->getMessage());
        }

        // 2. User Notification Email
        try {
            Mail::send('emails.mediakit-user', [
                'brandName' => $brandMeta['name'],
                'brandColor' => $brandMeta['color'],
                'logoPath' => public_path($brandMeta['logo']),
                'firstName' => $firstName,
                'businessEmail' => $businessEmail,
                'adminEmail' => $adminEmail,
            ], function ($mailMessage) use ($brandMeta, $businessEmail, $smtpFromAddress, $adminEmail) {
                $mailMessage->to($businessEmail)
                            ->from($smtpFromAddress, "{$brandMeta['name']} Team")
                            ->replyTo($adminEmail, "{$brandMeta['name']} Team")
                            ->subject("Media Kit Request [{$brandMeta['name']}]");
            });
        } catch (\Throwable $e) {
            Log::error("Media kit user email failed: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => "Thank you! Your {$brand} Media Kit request has been received. We will send it to {$businessEmail} shortly.",
        ]);
    }

    /**
     * Submit Sponsorship inquiry from brand pages
     */
    public function submitSponsorship(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'nullable|string|max:120',
            'first_name' => 'required|string|max:120',
            'last_name' => 'required|string|max:120',
            'job_title' => 'required|string|max:150',
            'business_email' => 'required|email|max:190',
            'contact_number' => 'required|string|max:60',
            'company_name' => 'required|string|max:150',
            'consent_agreed' => 'required|accepted',
        ]);

        $brand = $validated['brand_name'] ?? 'MARKETECH APAC';
        $brandCatalog = $this->brandCatalog();
        $brandMeta = $brandCatalog[$brand] ?? $brandCatalog['MARKETECH APAC'];
        $firstName = $validated['first_name'];
        $lastName = $validated['last_name'];
        $fullName = "{$firstName} {$lastName}";
        $businessEmail = $validated['business_email'];
        $submittedAt = now()->timezone(config('app.timezone', 'Asia/Manila'))->format('D, M j, Y g:i A T');
        $smtpFromAddress = env('MAIL_FROM_ADDRESS', 'noreply@weconasiamedia.com');
        $adminEmail = $this->adminReceiverEmail();

        try {
            DB::table('sponsorship_inquiries')->insert([
                'brand_name' => $brand,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'job_title' => $validated['job_title'],
                'business_email' => $businessEmail,
                'contact_number' => $validated['contact_number'],
                'company_name' => $validated['company_name'],
                'consent_agreed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning("Could not persist sponsorship inquiry to DB: " . $e->getMessage());
        }

        Log::info("Sponsorship Inquiry ({$brand}): {$fullName} ({$validated['job_title']}, {$validated['company_name']}) <{$businessEmail}>");

        // 1. Admin Notification Email
        try {
            Mail::send('emails.sponsor-admin', [
                'brandName' => $brandMeta['name'],
                'brandColor' => $brandMeta['color'],
                'firstName' => $firstName,
                'lastName' => $lastName,
                'jobTitle' => $validated['job_title'],
                'companyName' => $validated['company_name'],
                'businessEmail' => $businessEmail,
                'contactNumber' => $validated['contact_number'],
                'submittedAt' => $submittedAt,
            ], function ($message) use ($brandMeta, $firstName, $lastName, $fullName, $businessEmail, $smtpFromAddress, $adminEmail) {
                $message->to($adminEmail)
                        ->from($smtpFromAddress, "{$lastName}, {$firstName}")
                        ->replyTo($businessEmail, $fullName)
                        ->subject("{$brandMeta['name']} - Sponsorship");
            });
        } catch (\Throwable $e) {
            Log::error("Sponsor admin email failed: " . $e->getMessage());
        }

        // 2. User Notification Email
        try {
            Mail::send('emails.sponsor-user', [
                'brandName' => $brandMeta['name'],
                'brandColor' => $brandMeta['color'],
                'logoPath' => public_path($brandMeta['logo']),
                'firstName' => $firstName,
            ], function ($message) use ($brandMeta, $businessEmail, $smtpFromAddress, $adminEmail) {
                $message->to($businessEmail)
                        ->from($smtpFromAddress, "{$brandMeta['name']} Team")
                        ->replyTo($adminEmail, "{$brandMeta['name']} Team")
                        ->subject("Sponsorship Opportunities [{$brandMeta['name']}]");
            });
        } catch (\Throwable $e) {
            Log::error("Sponsor user email failed: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => "Thank you! Your {$brand} sponsorship inquiry has been submitted. Our partnerships team will connect with you shortly.",
        ]);
    }
}
