<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIG-CEEAC') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body {
            background: linear-gradient(135deg, var(--ceeac-blue-dark) 0%, var(--ceeac-blue) 50%, #004d9a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }
        .auth-header {
            background: linear-gradient(135deg, var(--ceeac-blue-dark), var(--ceeac-blue));
            border-radius: 16px 16px 0 0;
            padding: 28px 32px 24px;
            text-align: center;
            border-bottom: 3px solid var(--ceeac-gold);
        }
        .auth-logo {
            width: 64px;
            height: 64px;
            background: var(--ceeac-gold);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 22px;
            color: var(--ceeac-blue-dark);
            margin-bottom: 12px;
        }
        .auth-title    { color: var(--ceeac-gold); font-size: 22px; font-weight: 800; margin: 0 0 4px; letter-spacing: 0.5px; }
        .auth-subtitle { color: rgba(200,169,81,0.7); font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 0; }
        .auth-body { padding: 28px 32px 24px; }
        .auth-footer { padding: 0 32px 24px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">SIG</div>
            <h1 class="auth-title">SIG-CEEAC</h1>
            <p class="auth-subtitle">Système d'Information Géographique · CEEAC</p>
        </div>
        <div class="auth-body">
            {{ $slot }}
        </div>
        <div class="auth-footer">
            &copy; {{ date('Y') }} Commission Économique des États de l'Afrique Centrale
        </div>
    </div>
    @vite(['resources/js/app.js'])
</body>
</html>
