<!DOCTYPE html>
<html>
<head>
    <title>Payment Reminder</title>
</head>
<body>
    <h2>Upcoming Payment Reminder</h2>
    <p><strong>{{ $payment->name }}</strong> is due on <strong>{{ $payment->due_date }}</strong>.</p>
    <p>Amount: RM{{ $payment->amount }}</p>
    <p>Status: {{ $payment->status }}</p>
</body>
</html>
