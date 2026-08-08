<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; color:#0f172a; line-height:1.6;">
    <h2 style="margin:0 0 12px;">New contact form submission</h2>

    <table cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
        <tr>
            <td><strong>Name:</strong></td>
            <td>{{ $contact->name }}</td>
        </tr>
        <tr>
            <td><strong>Email:</strong></td>
            <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
        </tr>
        <tr>
            <td><strong>IP:</strong></td>
            <td>{{ $contact->ip_address ?? '—' }}</td>
        </tr>
        <tr>
            <td><strong>Received:</strong></td>
            <td>{{ $contact->created_at?->format('d M Y, h:i A') }}</td>
        </tr>
    </table>

    <h3 style="margin-top:18px;">Message</h3>
    <div style="background:#f1f5f9; padding:14px; border-radius:8px; white-space:pre-wrap;">{{ $contact->message }}</div>

    <p style="margin-top:18px; color:#64748b; font-size:12px;">
        Reply to this email to respond directly to {{ $contact->name }}.
    </p>
</body>
</html>
