<!-- resources/views/settings/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
</head>
<body>
    <h1>Reminder Settings</h1>

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <label>
            <input type="checkbox" name="reminder_enabled" {{ $setting->value == '1' ? 'checked' : '' }}>
            Enable Email Reminders
        </label>
        <br>
        <button type="submit">Save</button>
    </form>
</body>
</html>
