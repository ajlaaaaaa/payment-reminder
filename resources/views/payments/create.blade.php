<!-- resources/views/payments/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Create Payment</title>
</head>
<body>
    <h1>Add New Payment</h1>

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf
        <label>Payment Name:</label>
        <input type="text" name="name" required><br>

        <label>Due Date:</label>
        <input type="date" name="due_date" required><br>

        <label>Reminder Date:</label>
        <input type="date" name="reminder_date" required><br>

        <label>Amount:</label>
        <input type="number" step="0.01" name="amount" required><br>

        <label>Status:</label>
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="Paid">Paid</option>
        </select><br>

        <label>Enable Reminder:</label>
        <input type="checkbox" name="reminder_on" value="1"><br>

        <button type="submit">Save</button>
    </form>
</body>
</html>
