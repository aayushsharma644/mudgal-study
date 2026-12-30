<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/* START: BillingController - Handles plan checkout, Razorpay/Stripe signature verification, and transaction history */
class BillingController extends Controller
{
    /* START: checkout - Initialize a pending transaction order for the selected plan */
    public function checkout(Request $request, string $plan): View|RedirectResponse
    {
        $normalizedPlan = strtolower(trim($plan));

        if (! array_key_exists($normalizedPlan, PublicPageController::PLANS)) {
            abort(404, 'Selected plan was not found.');
        }

        if ($normalizedPlan === 'free') {
            return redirect()
                ->route('dashboard')
                ->with('status', 'You already have access to the Free Scholar plan.');
        }

        $planDetails = PublicPageController::PLANS[$normalizedPlan];
        $gateway = strtolower((string) $request->query('gateway', 'razorpay'));
        if (! in_array($gateway, ['razorpay', 'stripe'], true)) {
            $gateway = 'razorpay';
        }

        $orderId = strtoupper($gateway) . '_' . Str::upper(Str::random(14));
        $amount = $gateway === 'stripe' ? $planDetails['price_usd'] : $planDetails['price_inr'];
        $currency = $gateway === 'stripe' ? 'USD' : 'INR';

        $transaction = Transaction::create([
            'user_id' => $request->user()->id,
            'gateway' => $gateway,
            'order_id' => $orderId,
            'payment_id' => null,
            'amount' => $amount,
            'currency' => $currency,
            'status' => Transaction::STATUS_PENDING,
        ]);

        return view('billing.checkout', [
            'planKey' => $normalizedPlan,
            'plan' => $planDetails,
            'gateway' => $gateway,
            'transaction' => $transaction,
            'user' => $request->user(),
        ]);
    }
    /* END: checkout */

    /* START: verify - Verify Razorpay/Stripe payment payload, mark transaction paid, and activate Pro plan */
    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:120'],
            'payment_id' => ['required', 'string', 'max:120'],
            'gateway' => ['required', 'string', Rule::in(['razorpay', 'stripe'])],
            'signature' => ['nullable', 'string', 'max:255'],
        ]);

        $transaction = Transaction::where('order_id', $validated['order_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if (! $this->verifyGatewaySignature(
            $validated['gateway'],
            $validated['order_id'],
            $validated['payment_id'],
            (string) ($validated['signature'] ?? '')
        )) {
            $transaction->update([
                'payment_id' => $validated['payment_id'],
                'status' => Transaction::STATUS_FAILED,
            ]);

            return redirect()
                ->route('billing.history')
                ->withErrors(['billing' => 'Payment signature verification failed. Please retry or contact support.']);
        }

        $transaction->update([
            'payment_id' => $validated['payment_id'],
            'status' => Transaction::STATUS_PAID,
        ]);

        $user = $request->user();
        $baseExpiry = ($user->plan_expires_at && $user->plan_expires_at->isFuture())
            ? $user->plan_expires_at
            : now();

        $user->update([
            'plan_type' => 'pro',
            'plan_expires_at' => $baseExpiry->copy()->addDays(30),
        ]);

        return redirect()
            ->route('billing.history')
            ->with('status', 'Payment verified! Your Pro Fellow plan is active for 30 days.');
    }
    /* END: verify */

    /* START: history - Show all billing transactions and active plan status for the logged-in user */
    public function history(Request $request): View
    {
        $user = $request->user();
        $transactions = $user->transactions()->paginate(15);

        return view('billing.history', [
            'user' => $user,
            'transactions' => $transactions,
        ]);
    }
    /* END: history */

    /* START: verifyGatewaySignature - Validates HMAC signature when gateway secret is configured (sandbox fallback when empty) */
    private function verifyGatewaySignature(
        string $gateway,
        string $orderId,
        string $paymentId,
        string $signature
    ): bool {
        $secret = $gateway === 'razorpay'
            ? (string) config('services.razorpay.secret', '')
            : (string) config('services.stripe.webhook_secret', '');

        // Allow local test verification when secrets are not yet configured in .env
        if ($secret === '') {
            return app()->environment(['local', 'testing']);
        }

        $expected = hash_hmac('sha256', "{$orderId}|{$paymentId}", $secret);

        return hash_equals($expected, $signature);
    }
    /* END: verifyGatewaySignature */
}
/* END: BillingController */
