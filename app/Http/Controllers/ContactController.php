<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Submit contact inquiry from Section 9 modal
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
        $email = $validated['business_email'];
        $company = $validated['company_name'];
        $purpose = $validated['purpose'];
        $details = $validated['details'];
        $phone = $validated['contact_number'];
        $jobTitle = $validated['job_title'] ?? 'N/A';
        $brands = !empty($validated['brands']) ? implode(', ', $validated['brands']) : 'WECON ASIA (General)';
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

        Log::info("Contact Inquiry Received: {$firstName} {$lastName} ({$company}) <{$email}> - {$purpose} [Brands: {$brands}] [Collaborations: {$collaborations}]");

        // Automated Email Notification to Staff (if mail driver is configured)
        $staffEmail = env('MAIL_NOTIFICATION_ADDRESS', env('MAIL_FROM_ADDRESS', 'management@wecon.asia'));

        $this->notifyStaff(
            $staffEmail,
            "New Contact Inquiry: {$firstName} {$lastName} ({$company})",
            "A new inquiry has been submitted through the WECON ASIA website:\n\n" .
            "Name: {$firstName} {$lastName}\n" .
            "Email: {$email}\n" .
            "Phone: {$phone}\n" .
            "Company: {$company}\n" .
            "Job Title: {$jobTitle}\n" .
            "Interested Brand Website(s): {$brands}\n" .
            "Collaboration Opportunities: {$collaborations}\n" .
            "Purpose: {$purpose}\n" .
            "Details: {$details}\n\n" .
            "Submitted at: " . now()->toDayDateTimeString()
        );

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
            'interests' => 'nullable|array',
        ]);

        $email = $validated['email'];
        $fullName = $validated['full_name'] ?? 'N/A';
        $interestsList = !empty($validated['interests']) ? implode(', ', $validated['interests']) : 'General Updates';

        Log::info("Newsletter Subscription: {$email} ({$fullName}) - Interests: {$interestsList}");

        // Automated Email to Staff (if mail driver is configured)
        $staffEmail = env('MAIL_NOTIFICATION_ADDRESS', env('MAIL_FROM_ADDRESS', 'management@marketech-apac.com'));

        $this->notifyStaff(
            $staffEmail,
            "New Newsletter Subscriber: {$email}",
            "A new subscriber has joined the WECON ASIA information network:\n\n" .
            "Name: {$fullName}\n" .
            "Email: {$email}\n" .
            "Interests: {$interestsList}\n\n" .
            "Subscribed at: " . now()->toDayDateTimeString()
        );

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

        $fullName = $validated['full_name'];
        $email = $validated['work_email'];
        $jobTitle = $validated['job_title'] ?? 'N/A';
        $company = $validated['company'] ?? 'N/A';
        $publications = implode(', ', $validated['publications']);
        $interests = !empty($validated['interests']) ? implode(', ', $validated['interests']) : 'General Feedback';
        $message = $validated['message'];

        Log::info("Publication Interest / Comment Received: {$fullName} ({$jobTitle} at {$company}) <{$email}> [Publications: {$publications}] [Interests: {$interests}]");

        $staffEmail = env('MAIL_NOTIFICATION_ADDRESS', env('MAIL_FROM_ADDRESS', 'management@wecon.asia'));

        $this->notifyStaff(
            $staffEmail,
            "New Publication Comment/Interest: {$fullName} ({$publications})",
            "A new comment/interest submission has been received through the WECON ASIA website:\n\n" .
            "Name: {$fullName}\n" .
            "Email: {$email}\n" .
            "Job Title / Type: {$jobTitle}\n" .
            "Company: {$company}\n" .
            "Selected Publications: {$publications}\n" .
            "Areas of Interest: {$interests}\n" .
            "Comment / Inquiry:\n{$message}\n\n" .
            "Submitted at: " . now()->toDayDateTimeString()
        );

        return response()->json([
            'success' => true,
            'message' => "Thank you! Your comment and interest for {$publications} has been received.",
        ]);
    }

    /**
     * Submit Brand Storytelling Kit request from brand pages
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
        $fullName = "{$validated['first_name']} {$validated['last_name']}";

        Log::info("Media Kit Request ({$brand}): {$fullName} ({$validated['job_title']}, {$validated['company_name']}) <{$validated['business_email']}> [{$validated['country']} / {$validated['industry']}]");

        $staffEmail = env('MAIL_NOTIFICATION_ADDRESS', env('MAIL_FROM_ADDRESS', 'management@wecon.asia'));

        $this->notifyStaff(
            $staffEmail,
            "New Media Kit Request [{$brand}]: {$fullName} ({$validated['company_name']})",
            "A new Media Kit request has been submitted on the {$brand} page:\n\n" .
            "Brand: {$brand}\n" .
            "Name: {$fullName}\n" .
            "Job Title: {$validated['job_title']}\n" .
            "Company: {$validated['company_name']}\n" .
            "Country: {$validated['country']}\n" .
            "Industry: {$validated['industry']}\n" .
            "Business Email: {$validated['business_email']}\n" .
            "Contact Number: {$validated['contact_number']}\n\n" .
            "Submitted at: " . now()->toDayDateTimeString()
        );

        return response()->json([
            'success' => true,
            'message' => "Thank you! Your {$brand} Media Kit request has been received. We will send it to {$validated['business_email']} shortly.",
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
        $fullName = "{$validated['first_name']} {$validated['last_name']}";

        Log::info("Sponsorship Inquiry ({$brand}): {$fullName} ({$validated['job_title']}, {$validated['company_name']}) <{$validated['business_email']}>");

        $staffEmail = env('MAIL_NOTIFICATION_ADDRESS', env('MAIL_FROM_ADDRESS', 'management@wecon.asia'));

        $this->notifyStaff(
            $staffEmail,
            "New Sponsorship Inquiry [{$brand}]: {$fullName} ({$validated['company_name']})",
            "A new Sponsorship inquiry has been submitted on the {$brand} page:\n\n" .
            "Brand: {$brand}\n" .
            "Name: {$fullName}\n" .
            "Job Title: {$validated['job_title']}\n" .
            "Company: {$validated['company_name']}\n" .
            "Business Email: {$validated['business_email']}\n" .
            "Contact Number: {$validated['contact_number']}\n\n" .
            "Submitted at: " . now()->toDayDateTimeString()
        );

        return response()->json([
            'success' => true,
            'message' => "Thank you! Your {$brand} sponsorship inquiry has been submitted. Our partnerships team will connect with you shortly.",
        ]);
    }

    /**
     * Helper to safely dispatch notification email without crashing if mail driver is unconfigured
     */
    protected function notifyStaff(string $toEmail, string $subject, string $bodyText)
    {
        try {
            Mail::raw($bodyText, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::info("Automated email notification note: " . $e->getMessage());
        }
    }
}
