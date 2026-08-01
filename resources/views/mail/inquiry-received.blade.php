<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New workshop inquiry</title>
</head>
<body style="margin: 0; background: #f5f4f2; color: #050201; font-family: Arial, sans-serif;">
    <div style="max-width: 640px; margin: 0 auto; padding: 32px 20px;">
        <div style="border-top: 5px solid #e00115; background: #ffffff; padding: 32px;">
            <p style="margin: 0 0 8px; color: #99000f; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
                Advance Auto Care Centre
            </p>
            <h1 style="margin: 0 0 24px; font-size: 28px;">New workshop inquiry</h1>

            <table role="presentation" style="width: 100%; border-collapse: collapse; font-size: 15px; line-height: 1.6;">
                <tr>
                    <td style="width: 130px; padding: 10px 0; border-bottom: 1px solid #e5e2df; font-weight: 700;">Name</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #e5e2df;">{{ $inquiry->name }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #e5e2df; font-weight: 700;">Phone</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #e5e2df;"><a href="tel:{{ $inquiry->phone }}" style="color: #99000f;">{{ $inquiry->phone }}</a></td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #e5e2df; font-weight: 700;">Service</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #e5e2df;">{{ $inquiry->service }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; font-weight: 700;">Submitted</td>
                    <td style="padding: 10px 0;">{{ $inquiry->created_at->format('d M Y, g:i A') }}</td>
                </tr>
            </table>

            <h2 style="margin: 28px 0 10px; font-size: 18px;">Car model and symptoms</h2>
            <div style="background: #f5f4f2; padding: 18px; line-height: 1.6; white-space: pre-line;">{{ $inquiry->message ?: 'No additional details provided.' }}</div>
        </div>
    </div>
</body>
</html>
