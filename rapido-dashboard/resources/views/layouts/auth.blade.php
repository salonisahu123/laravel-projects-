<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') - Rapido Dashboard</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --rapido-red: #dc2626;
            --rapido-red-dark: #b91c1c;
            --rapido-red-subtle: #fee2e2;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #fff1f2 0%, #ffffff 50%, #fee2e2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 20px 40px -15px rgba(220, 38, 38, 0.15), 0 0 1px 1px rgba(0, 0, 0, 0.05);
            max-width: 440px;
            width: 100%;
            overflow: hidden;
            border: 1px solid #fecdd3;
        }
        .brand-header {
            background: #ffffff;
            padding: 2.5rem 2rem 1.5rem;
            text-align: center;
            color: #0f172a;
            position: relative;
            border-bottom: 1px solid #f1f5f9;
        }
        .brand-logo-badge {
            width: 68px;
            height: 68px;
            background: var(--rapido-red);
            color: #ffffff;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 14px;
            box-shadow: 0 10px 20px -3px rgba(220, 38, 38, 0.35);
        }
        .brand-title {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
            color: #0f172a;
        }
        .brand-title span {
            color: var(--rapido-red);
        }
        .brand-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0;
            font-weight: 500;
        }
        .auth-body {
            padding: 2rem;
            background: #ffffff;
        }
        .btn-rapido {
            background: var(--rapido-red);
            color: #ffffff;
            font-weight: 700;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-rapido:hover {
            background: var(--rapido-red-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: var(--rapido-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
        }
        .input-group-text {
            border-radius: 0.75rem 0 0 0.75rem;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            background: #f8fafc;
            color: #64748b;
        }
        .input-group .form-control {
            border-radius: 0 0.75rem 0.75rem 0;
        }
    </style>
</head>
<body>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
