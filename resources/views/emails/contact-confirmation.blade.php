<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank You for Contacting Efres Seedlings</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #059669; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .logo { text-align: center; margin-bottom: 20px; }
        .highlight { background: #e6f7f0; padding: 15px; border-radius: 5px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Thank You for Contacting Us!</h2>
            <p>Efres Seedlings</p>
        </div>
        
        <div class="content">
            <p>Dear {{ $name }},</p>
            
            <p>Thank you for reaching out to us regarding "<strong>{{ $subject }}</strong>". We have received your message and will get back to you as soon as possible.</p>
            
            <div class="highlight">
                <h3>What happens next?</h3>
                <ul>
                    <li>Our team will review your message within 24 hours</li>
                    <li>We'll respond directly to your email address</li>
                    <li>For urgent inquiries, you can call us at +63 9510366119</li>
                </ul>
            </div>
            
            <p>In the meantime, feel free to:</p>
            <ul>
                <li>Browse our <a href="{{ url('/shop-plants') }}" style="color: #059669;">plant catalog</a></li>
                <li>Visit our <a href="{{ url('/about') }}" style="color: #059669;">about page</a> to learn more about us</li>
                <li>Check out our <a href="{{ url('/blogs') }}" style="color: #059669;">blog</a> for gardening tips</li>
            </ul>
            
            <p>Best regards,<br>
            <strong>The Efres Seedlings Team</strong></p>
            
            <hr style="margin: 20px 0;">
            <p style="font-size: 12px; color: #666;">
                Efres Seedlings | Cawa-cawa Purok 9, Catalunan Pequeno, Davao City<br>
                Phone: +63 9510366119 | Email: efresseedlings@gmail.com
            </p>
        </div>
    </div>
</body>
</html>
