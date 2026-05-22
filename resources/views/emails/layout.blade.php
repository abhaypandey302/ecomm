<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'GoShop' }}</title>
    <style>
        body {
            margin: 0; padding: 0;
            background-color: #f1f5f9;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 24px 16px; }
        .card { background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #0F172A 0%, #1e293b 100%); padding: 32px 40px 28px; text-align: center; }
        .header h1 { margin: 0; color: #34d399; font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }
        .header span { color: #fbbf24; }
        .body { padding: 32px 40px; color: #334155; font-size: 15px; line-height: 1.7; }
        .body h2 { margin: 0 0 16px; color: #0F172A; font-size: 22px; font-weight: 700; }
        .body p { margin: 0 0 16px; }
        .btn { display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #34d399, #059669); color: #ffffff; text-decoration: none; border-radius: 12px; font-size: 15px; font-weight: 700; margin: 8px 0 16px; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35); }
        .details { background: #f8fafc; border-radius: 12px; padding: 20px 24px; margin: 16px 0; border: 1px solid #e2e8f0; }
        .details dt { font-size: 12px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 12px; }
        .details dt:first-child { margin-top: 0; }
        .details dd { margin: 2px 0 0; color: #0F172A; font-weight: 600; font-size: 14px; }
        .footer { padding: 24px 40px; text-align: center; border-top: 1px solid #e2e8f0; color: #94a3b8; font-size: 13px; line-height: 1.6; }
        .footer a { color: #059669; text-decoration: none; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-indigo { background: #e0e7ff; color: #3730a3; }
        hr { border: none; border-top: 1px solid #e2e8f0; margin: 20px 0; }
        .text-center { text-align: center; }
        .text-muted { color: #94a3b8; font-size: 13px; }
        .font-mono { font-family: 'Courier New', monospace; font-size: 13px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; }
        @media only screen and (max-width: 480px) {
            .body, .footer, .header { padding-left: 20px; padding-right: 20px; }
            .btn { display: block; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1>Go<span>Shop</span></h1>
            </div>
            <div class="body">
                @yield('content')
            </div>
            <div class="footer">
                <p>&copy; {{ date('Y') }} GoShop. All rights reserved.</p>
                <p>If you have any questions, <a href="mailto:{{ config('mail.from.address') }}">contact us</a>.</p>
                @if(isset($unsubscribeUrl))
                <p><a href="{{ $unsubscribeUrl }}">Unsubscribe</a></p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
