<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Contact Inquiry</title></head>
<body style="font-family: Arial, sans-serif; color: #1A1A1A; padding: 20px;">
    <h2>New Contact Form Inquiry</h2>
    <p><strong>From:</strong> {{ $contactMessage->name }} ({{ $contactMessage->email }})</p>
    <p><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
    <hr>
    <p>{{ $contactMessage->message }}</p>
</body>
</html>
