<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payments Dashboard</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #111827;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0;">Admin Payments Dashboard</h1>
            <a href="{{ route('templates') }}">Back to Templates</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, minmax(180px, 1fr)); gap: 12px; margin-top: 14px;">
            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px;">
                <div style="color: #6b7280;">Total Payments</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $summary['total_count'] }}</div>
            </div>
            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px;">
                <div style="color: #6b7280;">Paid Payments</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $summary['paid_count'] }}</div>
            </div>
            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px;">
                <div style="color: #6b7280;">Paid Revenue</div>
                <div style="font-size: 24px; font-weight: 700;">${{ number_format($summary['total_amount_cents'] / 100, 2) }}</div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.payments.index') }}" style="margin-top: 14px; display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="email" placeholder="User email contains..." value="{{ request('email') }}">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="paid" @selected(request('status') === 'paid')>Paid</option>
                <option value="unpaid" @selected(request('status') === 'unpaid')>Unpaid</option>
                <option value="no_payment_required" @selected(request('status') === 'no_payment_required')>No Payment Required</option>
            </select>
            <input type="date" name="from_date" value="{{ request('from_date') }}">
            <input type="date" name="to_date" value="{{ request('to_date') }}">
            <input type="number" min="2000" max="2100" name="chart_year" value="{{ $chartYear }}" placeholder="Chart year">
            <button type="submit">Filter</button>
            <a href="{{ route('admin.payments.export', request()->query()) }}">Export CSV</a>
            <a href="{{ route('admin.payments.index') }}">Reset</a>
        </form>

        <div style="margin-top: 16px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px;">
            <h3 style="margin-top: 0;">Monthly Revenue ({{ $chartYear }})</h3>
            <div style="display: flex; align-items: end; gap: 8px; height: 220px; border-top: 1px solid #f3f4f6; padding-top: 14px;">
                @foreach($monthlyRevenue['values'] as $index => $value)
                    @php
                        $maxRevenue = max($monthlyRevenue['values']) ?: 1;
                        $barHeight = max(8, (int) (($value / $maxRevenue) * 180));
                    @endphp
                    <div style="display: flex; flex-direction: column; align-items: center; width: 100%;">
                        <div title="${{ number_format($value, 2) }}" style="width: 24px; height: {{ $barHeight }}px; background: #7c3aed; border-radius: 4px 4px 0 0;"></div>
                        <span style="font-size: 11px; margin-top: 6px;">{{ $monthlyRevenue['labels'][$index] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="margin-top: 16px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse: collapse;">
                <thead style="background: #f9fafb;">
                    <tr>
                        <th align="left">Date</th>
                        <th align="left">User</th>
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
                            <td>{{ $payment->user?->email ?? '-' }}</td>
                            <td>{{ strtoupper($payment->provider) }}</td>
                            <td>${{ number_format(($payment->amount ?? 0) / 100, 2) }}</td>
                            <td>{{ strtoupper($payment->currency ?? 'usd') }}</td>
                            <td>{{ $payment->status }}</td>
                            <td style="font-size: 12px;">{{ $payment->stripe_session_id }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #6b7280;">No payments found.</td>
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
