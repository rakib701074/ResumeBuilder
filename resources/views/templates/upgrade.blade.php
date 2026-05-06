<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upgrade to Premium</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #111827;">
    <div style="max-width: 960px; margin: 0 auto; padding: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h1 style="margin: 0;">Upgrade for Premium Designs</h1>
            <a href="{{ route('templates') }}">Back to Templates</a>
        </div>
        <p style="margin-top: 0; color: #4b5563;">Unlock premium template styles and advanced design layouts.</p>

        @if(session('error'))
            <p style="color: #b91c1c;">{{ session('error') }}</p>
        @endif

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-top: 18px;">
            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;">
                <h2 style="margin-top: 0;">Demo Upgrade</h2>
                <p style="color: #4b5563;">Instantly activate premium for local testing.</p>
                <form method="POST" action="{{ route('upgrade.process') }}">
                    @csrf
                    <button type="submit">Activate Demo Premium</button>
                </form>
            </div>

            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;">
                <h2 style="margin-top: 0;">Stripe Sandbox</h2>
                <p style="color: #4b5563;">
                    @if($stripePublishableKeyConfigured && $stripeSecretConfigured)
                        Stripe keys detected. Continue to real Stripe Checkout.
                    @else
                        Configure `STRIPE_KEY` and `STRIPE_SECRET` in `.env` to enable this flow.
                    @endif
                </p>
                <form method="POST" action="{{ route('upgrade.stripe.checkout') }}">
                    @csrf
                    <button type="submit">Continue with Stripe</button>
                </form>
                <p style="margin-top: 10px; font-size: 13px; color: #6b7280;">
                    Webhook endpoint: <code>{{ route('stripe.webhook') }}</code>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
