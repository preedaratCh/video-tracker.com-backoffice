<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2c5530; border-bottom: 2px solid #2c5530; padding-bottom: 10px; margin-top: 0;">
            New Contact Form Submission
        </h2>
        
        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr>
                <td style="padding: 10px; background-color: #f8f9fa; font-weight: bold; width: 30%;">Name:</td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $name }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; background-color: #f8f9fa; font-weight: bold;">Email:</td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $email }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; background-color: #f8f9fa; font-weight: bold;">Phone:</td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $phone }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; background-color: #f8f9fa; font-weight: bold;">Subject:</td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;">{{ $subject }}</td>
            </tr>
        </table>
        
        <div style="margin: 20px 0;">
            <h3 style="color: #2c5530; margin-bottom: 10px;">Message:</h3>
            <div style="background-color: #f8f9fa; padding: 15px; border-left: 4px solid #2c5530; white-space: pre-wrap;">{{ $contactMessage }}</div>
        </div>
        
        <hr style="margin: 30px 0; border: none; border-top: 1px solid #dee2e6;">
        <p style="color: #6c757d; font-size: 12px; text-align: center;">
            This email was sent from the Hub of Flowers contact form<br>
            Submitted on: {{ $submittedAt }}
        </p>
    </div>
</body>
</html> 