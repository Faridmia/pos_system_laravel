<!DOCTYPE html>
<html>
<head>
    <title>Transaction Details</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        h2 { text-align: left; border-bottom: 2px solid #ddd; padding-bottom: 10px; font-size: 16px; margin-bottom: 0px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 10px 0; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; font-size: 14px; margin-bottom: 5px; display: block; color: #555; }
        .value { color: #000; font-size: 15px; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td>
                <span class="label">Transaction ID</span>
                <span class="value">{{ $transaction->id }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Customer Name</span>
                <span class="value">{{ !empty($transaction->user) ? $transaction->user->name : 'N/A' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Amount</span>
                <span class="value">${{ number_format($transaction->amount, 2) }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Payment Type</span>
                <span class="value">{{ ucfirst($transaction->payment_type) }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Status</span>
                <span class="value">{{ $transaction->status == 1 ? 'Completed' : 'Pending' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Description</span>
                <span class="value">{{ $transaction->description }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Created At</span>
                <span class="value">{{ date('d-m-Y h:i A', strtotime($transaction->created_at)) }}</span>
            </td>
        </tr>
        <tr>
            <td style="border-bottom: none;">
                <span class="label">Updated At</span>
                <span class="value">{{ date('d-m-Y h:i A', strtotime($transaction->updated_at)) }}</span>
            </td>
        </tr>
    </table>
</body>
</html>
