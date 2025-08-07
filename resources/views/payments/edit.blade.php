<!-- resources/views/payments/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
</head>
<body>
    <h1>Edit Payment</h1>

    <form method="POST" action="{{ route('payments.update', $payment->id) }}">
        @csrf
        @method('PUT')

        <label>Payment Name:</label>
        <input type="text" name="name" value="{{ $payment->name }}" required><br>

        <label>Due Date:</label>
        <input type="date" name="due_date" value="{{ $payment->due_date }}" required><br>

        <label>Reminder Date:</label>
        <input type="date" name="reminder_date" value="{{ $payment->reminder_date }}" required><br>

        <label>Amount:</label>
        <input type="number" step="0.01" name="amount" value="{{ $payment->amount }}" required><br>

        <label>Status:</label>
        <select name="status">
            <option value="Pending" {{ $payment->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Paid" {{ $payment->status == 'Paid' ? 'selected' : '' }}>Paid</option>
        </select><br>

        <label>Enable Reminder:</label>
        <input type="checkbox" name="reminder_on" value="1" {{ $payment->reminder_on ? 'checked' : '' }}><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
