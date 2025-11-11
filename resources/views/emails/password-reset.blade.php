<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Password Reset Code</title>
</head>
<body style="margin:0; padding:0; background-color:#f6f9fc; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f6f9fc;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; width:100%; background:#ffffff; border-radius:12px; border:1px solid #e5e7eb; overflow:hidden; font-family:Arial,Helvetica,sans-serif; color:#111827;">
                    <tr>
                        <td align="center" style="background:linear-gradient(90deg,#059669,#10b981); padding:24px;">
                            <div style="font-size:20px; line-height:24px; color:#ecfdf5; font-weight:700; letter-spacing:.3px;">Efres Seedlings</div>
                            <div style="font-size:12px; line-height:18px; color:#d1fae5; margin-top:4px;">Sustainable Seedling Growers</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 28px 8px 28px;">
                            <div style="font-size:22px; line-height:30px; font-weight:700; color:#065f46;">Reset your password</div>
                            <p style="margin:12px 0 0 0; font-size:15px; line-height:22px; color:#374151;">Hi {{ $name ?? 'there' }},</p>
                            <p style="margin:8px 0 0 0; font-size:15px; line-height:22px; color:#374151;">Use the verification code below to reset your password and secure your account.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:8px 28px 4px 28px;">
                            <div style="display:inline-block; padding:16px 22px; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px;">
                                <div style="font-size:34px; line-height:38px; letter-spacing:8px; font-weight:800; color:#065f46; font-family:Courier,monospace;">{{ $code }}</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:12px 28px 0 28px;">
                            <p style="margin:0; font-size:13px; line-height:20px; color:#6b7280;">This code expires in 10 minutes. If you didn't request this, you can safely ignore this email.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 28px 0 28px;">
                            <hr style="border:none; border-top:1px solid #e5e7eb; margin:0;" />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px 28px 28px;">
                            <p style="margin:0 0 6px 0; font-size:13px; line-height:20px; color:#6b7280;">Need help? Reply to this email or contact us at <a href="mailto:efresseedlings@gmail.com" style="color:#059669; text-decoration:none;">efresseedlings@gmail.com</a>.</p>
                            <p style="margin:0; font-size:12px; line-height:18px; color:#9ca3af;">© {{ date('Y') }} Efres Seedlings. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>


