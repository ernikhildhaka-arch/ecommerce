<!DOCTYPE html>
<html>
<head>
    <title>Support Ticket Reply</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8e3; border-radius: 12px;">
    <h2 style="color: #1e4d2b; border-bottom: 2px solid #1e4d2b; padding-bottom: 10px;">Support Ticket Reply</h2>
    <p>Hello <strong>{{ $ticket->customer->name }}</strong>,</p>
    <p>Our support team has posted a reply to your ticket regarding "<strong>{{ $ticket->subject }}</strong>":</p>
    
    <div style="background-color: #f8faf7; border-left: 4px solid #d4af37; padding: 15px; border-radius: 4px; margin: 20px 0; font-style: italic;">
        {{ $reply->message }}
    </div>

    <p>To view the full discussion and respond, please visit your account dashboard.</p>
    
    <div style="margin-top: 30px; border-top: 1px solid #e2e8e3; padding-top: 15px; font-size: 12px; color: #6b7a70;">
        This email was sent automatically by {{ config('app.name', 'Abhinandan') }}. Please do not reply directly to this message.
    </div>
</body>
</html>
