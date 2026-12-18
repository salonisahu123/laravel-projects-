<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333333;
            line-height: 1.6;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #eeeeee;
            border-radius: 8px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            max-height: 50px;
        }
        .content {
            margin-bottom: 30px;
        }
        .details {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 40px;
            font-size: 14px;
            color: #777777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @if(isset($businessLogo) && $businessLogo)
                <img src="{{ $businessLogo }}" alt="{{ $businessName }} Logo">
            @else
                <img src="{{ url('build/images/logo-dark.png') }}" alt="HRMS Logo">
            @endif
        </div>
        
        <div class="content">
            <p>Hello <strong>{{ $firstName }}</strong>,</p>
            
            <p>Please note your Workman login details:</p>
            
            <div class="details">
                <p style="margin: 5px 0;"><strong>Company Code:</strong> {{ $businessCode }}</p>
                <p style="margin: 5px 0;"><strong>Employee Code:</strong> {{ $employeeCode }}</p>
                <p style="margin: 5px 0;"><strong>OTP/PIN:</strong> {{ $pin }}</p>
            </div>
            
            <p>Login here:<br>
            <a href="https://somya.acttconnect.com/">https://somya.acttconnect.com/</a></p>
        </div>
        
        <div class="footer">
            <p>HR Department<br>
            <strong>{{ $businessName }}</strong></p>
        </div>
    </div>
</body>
</html>
