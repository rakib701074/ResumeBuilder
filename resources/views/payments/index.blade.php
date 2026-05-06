<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #111827;">
    <div style="max-width: 1080px; margin: 0 auto; padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0;">Payment History</h1>
            <a href="{{ route('templates') }}">Back to Templates</a>
        </div>

        <form method="GET" action="{{ route('payments.index') }}" style="margin-top: 14px; display: flex; gap: 10px; flex-wrap: wrap;">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="paid" @selected(request('status') === 'paid')>Paid</option>
                <option value="unpaid" @selected(request('status') === 'unpaid')>Unpaid</option>
                <option value="no_payment_required" @selected(request('status') === 'no_payment_required')>No Payment Required</option>
            </select>
            <input type="date" name="from_date" value="{{ request('from_date') }}">
            <input type="date" name="to_date" value="{{ request('to_date') }}">
            <button type="submit">Filter</button>
            <a href="{{ route('payments.index') }}">Reset</a>
        </form>

        <div style="margin-top: 16px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse: collapse;">
                <thead style="background: #f9fafb;">
                    <tr>
                        <th align="left">Date</th>
                        <th align="left">Provider</th>
                        <th align="left">Amount</th>
                        <th align="left">Currency</th>
                        <th align="left">Status</th>
                        <th align="left">Session ID</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr style="border-top: 1px solid #f3f4f6;">
                            <td>{{ optional($payment->created_at)->format('Y-m-d H:i') }}</td>
                            <td>{{ strtoupper($payment->provider) }}</td>
                            <td>${{ number_format(($payment->amount ?? 0) / 100, 2) }}</td>
                            <td>{{ strtoupper($payment->currency ?? 'usd') }}</td>
                            <td>{{ $payment->status }}</td>
                            <td style="font-size: 12px;">{{ $payment->stripe_session_id }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #6b7280;">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 14px;">
            {{ $payments->links() }}
        </div>
    </div>
</body>
</html>
