<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Resume;
use App\Models\ResumeTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\StripeClient;
use Stripe\Webhook;
use UnexpectedValueException;

class ResumeController extends Controller
{
    public function templates(): View
    {
        $templates = ResumeTemplate::where('status', true)->get();
        $resume = Resume::firstOrCreate(['user_id' => Auth::id()]);

        return view('templates.index', compact('templates', 'resume'));
    }

    public function payments(Request $request): View
    {
        $payments = Payment::where('user_id', Auth::id())
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->string('from_date'));
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->string('to_date'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function adminTemplates(): View
    {
        $this->ensureAdmin();
        $templates = ResumeTemplate::latest()->get();

        return view('templates.admin', compact('templates'));
    }

    public function storeTemplate(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'template_name' => ['required', 'string', 'max:255'],
            'preview_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_premium' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('preview_image')->store('templates', 'public');

        ResumeTemplate::create([
            'template_name' => $validated['template_name'],
            'template_slug' => Str::slug($validated['template_name']).'-'.Str::random(6),
            'preview_image' => 'storage/'.$path,
            'is_premium' => (bool) $request->boolean('is_premium'),
            'status' => $request->has('status') ? (bool) $request->boolean('status') : true,
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template added successfully.');
    }

    public function updateTemplate(Request $request, ResumeTemplate $template): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'template_name' => ['required', 'string', 'max:255'],
            'preview_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_premium' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
        ]);

        $newImagePath = $template->preview_image;
        if ($request->hasFile('preview_image')) {
            if (str_starts_with((string) $template->preview_image, 'storage/templates/')) {
                $oldPath = str_replace('storage/', '', (string) $template->preview_image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('preview_image')->store('templates', 'public');
            $newImagePath = 'storage/'.$path;
        }

        $template->update([
            'template_name' => $validated['template_name'],
            'template_slug' => Str::slug($validated['template_name']).'-'.$template->id,
            'preview_image' => $newImagePath,
            'is_premium' => (bool) $request->boolean('is_premium'),
            'status' => $request->has('status') ? (bool) $request->boolean('status') : false,
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroyTemplate(ResumeTemplate $template): RedirectResponse
    {
        $this->ensureAdmin();

        $isInUse = Resume::where('template_id', $template->id)->exists();
        if ($isInUse) {
            return redirect()->route('admin.templates.index')->with('error', 'Template is in use by one or more resumes and cannot be deleted.');
        }

        if (str_starts_with((string) $template->preview_image, 'storage/templates/')) {
            $oldPath = str_replace('storage/', '', (string) $template->preview_image);
            Storage::disk('public')->delete($oldPath);
        }

        $template->delete();

        return redirect()->route('admin.templates.index')->with('success', 'Template deleted successfully.');
    }

    public function adminPayments(Request $request): View
    {
        $this->ensureAdmin();
        $paymentsQuery = $this->buildAdminPaymentsQuery($request);

        $summaryQuery = clone $paymentsQuery;
        $summary = [
            'total_count' => (clone $summaryQuery)->count(),
            'paid_count' => (clone $summaryQuery)->where('status', 'paid')->count(),
            'total_amount_cents' => (int) (clone $summaryQuery)->where('status', 'paid')->sum('amount'),
        ];
        $chartYear = (int) ($request->integer('chart_year') ?: now()->year);
        $monthlyRevenue = $this->buildMonthlyRevenueData($paymentsQuery, $chartYear);

        $payments = $paymentsQuery
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('payments.admin', compact('payments', 'summary', 'monthlyRevenue', 'chartYear'));
    }

    public function adminPaymentsExport(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->ensureAdmin();

        $payments = $this->buildAdminPaymentsQuery($request)->latest()->get();
        $filename = 'payments-export-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($payments): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['date', 'user_email', 'provider', 'amount_usd', 'currency', 'status', 'upgrade_type', 'source', 'stripe_session_id']);

            foreach ($payments as $payment) {
                fputcsv($handle, [
                    optional($payment->created_at)->format('Y-m-d H:i:s'),
                    $payment->user?->email ?? '',
                    $payment->provider,
                    number_format(($payment->amount ?? 0) / 100, 2, '.', ''),
                    $payment->currency,
                    $payment->status,
                    $payment->upgrade_type,
                    $payment->source,
                    $payment->stripe_session_id,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }


    public function selectTemplate($id): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $requestKey = 'template-select:'.Auth::id().':'.(int) $id;
        if (! Cache::add($requestKey, '1', 5)) {
            if (request()->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'message' => 'Template request already processed.',
                    'redirect_url' => route('resume.edit'),
                ]);
            }

            return redirect()->route('resume.edit')->with('success', 'Template request already processed.');
        }

        $template = ResumeTemplate::where('status', true)->findOrFail($id);
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($template->is_premium && ! $user->is_premium) {
            if (request()->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'This is a premium design. Upgrade to unlock it.',
                    'redirect_url' => route('upgrade'),
                ], 403);
            }

            return redirect()->route('upgrade')->with('error', 'This is a premium design. Upgrade to unlock it.');
        }

        $resume = Resume::firstOrCreate(['user_id' => Auth::id()]);
        if ((int) $resume->template_id === (int) $id) {
            if (request()->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'message' => 'Template already active.',
                    'redirect_url' => route('resume.edit'),
                ]);
            }

            return redirect()->route('resume.edit')->with('success', 'Template already active.');
        }

        $resume->template_id = $id;
        $resume->save();

        if (request()->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Template auto-activated successfully.',
                'redirect_url' => route('resume.edit'),
            ]);
        }

        return redirect()->route('resume.edit')->with('success', 'Template auto-activated successfully.');
    }


    public function upgrade(): View
    {
        return view('templates.upgrade', [
            'stripePublishableKeyConfigured' => (bool) Config::get('services.stripe.key'),
            'stripeSecretConfigured' => (bool) Config::get('services.stripe.secret'),
        ]);
    }

    public function processUpgrade(): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->is_premium = true;
        $user->save();



        return redirect()->route('templates')->with('success', 'Premium activated via demo upgrade.');
    }

    public function stripeCheckout(): RedirectResponse
    {
        if (! Config::get('services.stripe.key') || ! Config::get('services.stripe.secret')) {
            return redirect()->route('upgrade')->with('error', 'Add STRIPE_KEY and STRIPE_SECRET in your .env to enable Stripe checkout.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $stripe = new StripeClient((string) Config::get('services.stripe.secret'));
        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => 999,
                    'product_data' => [
                        'name' => 'Resume Builder Premium',
                        'description' => 'Unlock all premium resume templates.',
                    ],
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'user_id' => (string) $user->id,
                'upgrade_type' => 'premium',
            ],
            'success_url' => route('upgrade.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('upgrade').'?canceled=1',
        ]);

        return redirect()->away($session->url);
    }

    public function upgradeSuccess(): RedirectResponse
    {
        $sessionId = request()->query('session_id');
        if (! $sessionId) {
            return redirect()->route('upgrade')->with('error', 'Missing Stripe session ID.');
        }

        if (! Config::get('services.stripe.secret')) {
            return redirect()->route('upgrade')->with('error', 'Stripe secret key is not configured.');
        }

        $stripe = new StripeClient((string) Config::get('services.stripe.secret'));
        /** @var Session $session */
        $session = $stripe->checkout->sessions->retrieve((string) $sessionId);

        if ($session->payment_status !== 'paid' || $session->status !== 'complete') {
            return redirect()->route('upgrade')->with('error', 'Payment is not completed yet.');
        }

        if ((int) ($session->metadata->user_id ?? 0) !== (int) Auth::id()) {
            return redirect()->route('upgrade')->with('error', 'This payment does not belong to your account.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->is_premium = true;
        $user->save();
        $this->recordStripePayment($session, $user->id, 'verified_via_success_url');

        return redirect()->route('templates')->with('success', 'Premium activated after successful Stripe payment.');
    }

    public function stripeWebhook(Request $request): \Illuminate\Http\JsonResponse
    {
        $webhookSecret = (string) Config::get('services.stripe.webhook_secret');
        if (! $webhookSecret) {
            return response()->json(['message' => 'Stripe webhook secret is missing.'], 400);
        }

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature', ''),
                $webhookSecret
            );
        } catch (UnexpectedValueException|SignatureVerificationException $exception) {
            return response()->json(['message' => 'Invalid webhook signature.'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            /** @var Session $session */
            $session = $event->data->object;
            $userId = (int) ($session->metadata->user_id ?? 0);

            if ($userId > 0 && $session->payment_status === 'paid') {
                $user = \App\Models\User::find($userId);
                if ($user && ! $user->is_premium) {
                    $user->is_premium = true;
                    $user->save();
                }

                $this->recordStripePayment($session, $userId, 'verified_via_webhook');
            } else {
                Log::warning('Stripe checkout session metadata missing user_id.', ['event_id' => $event->id]);
            }
        }

        return response()->json(['received' => true]);
    }

    public function edit(): View|RedirectResponse
    {
        $resume = Resume::firstOrCreate(['user_id' => Auth::id()]);

        if (! $resume || ! $resume->template_id) {
            return redirect()->route('templates')->with('error', 'Select a template first.');
        }

        $templates = ResumeTemplate::where('status', true)->get();

        return view('resume.edit', compact('resume', 'templates'));
    }

    public function update(Request $request): RedirectResponse
    {
        $resume = Resume::firstOrCreate(['user_id' => Auth::id()]);
        if (! $resume) {
            return redirect()->route('templates')->with('error', 'Select a template first.');
        }

        $request->validate([
            'full_name' => ['nullable', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'education' => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
            'skills' => ['nullable', 'string'],
        ]);

        $resume->update($request->only([
            'full_name',
            'job_title',
            'email',
            'phone',
            'address',
            'summary',
            'education',
            'experience',
            'skills',
        ]));

        return redirect()->route('resume.edit')->with('success', 'Resume updated successfully.');
    }



//     public function preview(Request $request): View|RedirectResponse
//     {
//         $resume = Resume::where('user_id', Auth::id())->first();

//         if (! $resume || ! $resume->template_id) {
//             return redirect()->route('templates')->with('error', 'Choose a template before previewing.');
//         }

//         if (! $this->canUseSelectedTemplate($resume)) {
//             return redirect()->route('upgrade')->with('error', 'Upgrade required for this template.');
//         }

//         $embed = $request->boolean('embed');

//         return view('resume.templates.template'.$resume->template_id, compact('resume', 'embed'));
// is->canUseSelectedTemplate($resume)) {
//             return redirect()->route('upgrade')->with('error', 'Upgrade required for this template.');
//         }

//         $pdf = Pdf::loadView(
//             'resume.templates.template'.$resume->template_id,
//             compact('resume')
//         );

//         return $pdf->download('resume.pdf');
//     }



public function preview(Request $request)
{
    $resume = Resume::where('user_id', Auth::id())->first();

    if (! $resume || ! $resume->template_id) {
        return redirect()->route('templates')
            ->with('error', 'Choose a template before previewing.');
    }

    if (! $this->canUseSelectedTemplate($resume)) {
        return redirect()->route('upgrade')
            ->with('error', 'Upgrade required for this template.');
    }

    // 👉 If PDF requested
    if ($request->get('download') == 'pdf') {
        $pdf = Pdf::loadView(
            'resume.templates.template' . $resume->template_id,
            compact('resume')
        );

        return $pdf->download('resume.pdf');
    }

    // 👉 Normal preview
    $embed = $request->boolean('embed');

    return view(
        'resume.templates.template' . $resume->template_id,
        compact('resume', 'embed')
    );
}



 private function canUseSelectedTemplate(Resume $resume): bool
{
    $template = ResumeTemplate::find($resume->template_id);

    if (! $template) {
        return false;
    }

    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Example logic:
    // Free templates = always allowed
    // Premium templates = only for upgraded users

    if ($template->is_premium && ! $user->is_premium) {
        return false;
    }

    return true;
}




//     private function canUseSelectedTemplate(Resume $resume): bool
//     {
//         $template = ResumeTemplate::find($resume->template_id);
//       'currency' => (string) ($session->currency ?: 'usd'),
//                 'amount' => (int) ($session->amount_total ?? 0),
//                 'status' => (string) ($session->payment_status ?: 'unknown'),
//                 'upgrade_type' => (string) ($session->metadata->upgrade_type ?? 'premium');        $template = ResumeTemplate::find($resume->template_id);
//  void
//     {
//         /** @var \App\Models\User $currentUser */
//         $currentUser = Auth::user();
//         abort_unless($currentUser->is_admin, 403);
//     }


    private function buildAdminPaymentsQuery(Request $request): \Illuminate\Database\Eloquent\Builder
    {
        return Payment::with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('email'), function ($query) use ($request) {
                $query->whereHas('user', function ($userQuery) use ($request) {
                    $userQuery->where('email', 'like', '%'.$request->string('email').'%');
                });
            })
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->string('from_date'));
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->string('to_date'));
            });
    }


    // Revenue
    private function buildMonthlyRevenueData(\Illuminate\Database\Eloquent\Builder $baseQuery, int $year): array
    {
        $rows = (clone $baseQuery)
            ->where('status', 'paid')
            ->whereYear('created_at', $year)
            ->get(['amount', 'created_at']);

        $monthTotals = array_fill(1, 12, 0);
        foreach ($rows as $row) {
            $month = (int) Carbon::parse($row->created_at)->format('n');
            $monthTotals[$month] += (int) $row->amount;
        }

        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'values' => array_values(array_map(
                static fn (int $cents): float => round($cents / 100, 2),
                $monthTotals
            )),
        ];
    }

}
