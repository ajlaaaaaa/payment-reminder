<!-- resources/views/dashboard.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Payment Dashboard</h1>

    <a href="{{ route('payments.create') }}">➕ Add New Payment</a> |
    <a href="{{ route('settings.index') }}">⚙️ Settings</a>

    <!-- Later: You’ll loop through payments here -->
</body>
</html>
