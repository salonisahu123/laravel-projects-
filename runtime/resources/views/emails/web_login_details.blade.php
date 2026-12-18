<!DOCTYPE html>
<html>
<head>
    <title>Web Portal Login Details</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eaeaea; border-radius: 5px;">
        <div style="text-align: center; margin-bottom: 20px;">
            @if(isset($businessLogo) && $businessLogo)
                <img src="{{ $businessLogo }}" alt="{{ $businessName }} Logo" style="max-height: 50px;">
            @else
                <h2 style="color: #4a5568;">Welcome to {{ $businessName ?? 'Our Portal' }}!</h2>
            @endif
        </div>
        
        <p>Dear {{ $employeeName }},</p>
        
        <p>Your web portal access has been enabled. Below are your login credentials:</p>
        
        <div style="background-color: #f7fafc; padding: 15px; border-radius: 4px; margin: 20px 0;">
            <p style="margin: 0;"><strong>Email:</strong> {{ $email }}</p>
            <p style="margin: 10px 0 0 0;"><strong>Password:</strong> {{ $password }}</p>
        </div>
        
        <p>You can access the portal using the following link:</p>
        <p>
            <a href="{{ $loginUrl }}" style="display: inline-block; padding: 10px 20px; background-color: #3182ce; color: #ffffff; text-decoration: none; border-radius: 4px;">Login to Portal</a>
        </p>
        
        <p style="font-size: 13px; color: #718096; margin-top: 30px;">
            Please do not share these credentials with anyone. We recommend changing your password after your first login.
        </p>
        
        <p style="margin-top: 20px;">
            Best regards,<br>
            <strong>{{ $businessName ?? 'HR Team' }}</strong>
        </p>
    </div>
</body>
</html>
