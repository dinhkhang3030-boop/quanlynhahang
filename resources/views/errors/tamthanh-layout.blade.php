<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') - @yield('title') | Nhà hàng Tam Thanh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Noto+Serif:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #F7F3EA;
            color: #2C241E;
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .topbar {
            background-color: #161311;
            border-bottom: 2px solid #C59D5F;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #F7F3EA;
        }
        .seal {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #9B1C1C;
            border: 1.5px solid #D4AF37;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Noto Serif', Georgia, serif;
            font-size: 18px;
            font-weight: 700;
            color: #F5D78E;
        }
        .brand-name {
            font-family: 'Noto Serif', Georgia, serif;
            font-size: 20px;
            letter-spacing: 2px;
            font-weight: 700;
        }
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        .card {
            width: 100%;
            max-width: 540px;
            background-color: #FFFDF9;
            border: 1px solid #DFD3BC;
            box-shadow: 0 12px 32px rgba(44, 36, 30, 0.08);
            padding: 44px 32px;
            text-align: center;
            position: relative;
        }
        .card::before {
            content: "";
            position: absolute;
            inset: 8px;
            border: 1px solid rgba(197, 157, 95, 0.45);
            pointer-events: none;
        }
        .error-code {
            font-family: 'Noto Serif', Georgia, serif;
            font-size: 84px;
            line-height: 1;
            font-weight: 700;
            color: #9B1C1C;
            letter-spacing: 4px;
            margin-bottom: 12px;
        }
        .divider {
            width: 72px;
            height: 2px;
            background-color: #C59D5F;
            margin: 0 auto 20px;
        }
        .error-title {
            font-family: 'Noto Serif', Georgia, serif;
            font-size: 24px;
            font-weight: 700;
            color: #1F1915;
            margin-bottom: 12px;
        }
        .error-message {
            font-size: 15px;
            line-height: 1.65;
            color: #5C5046;
            margin-bottom: 28px;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .btn {
            display: inline-block;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1.5px solid transparent;
            font-family: inherit;
        }
        .btn-primary {
            background-color: #9B1C1C;
            color: #FFFDF9;
            border-color: #9B1C1C;
        }
        .btn-primary:hover {
            background-color: #7D1515;
            border-color: #7D1515;
        }
        .btn-outline {
            background-color: transparent;
            color: #2C241E;
            border-color: #C59D5F;
        }
        .btn-outline:hover {
            background-color: #F3EAD8;
        }
        .footer {
            text-align: center;
            padding: 16px;
            font-size: 13px;
            color: #7A6E63;
        }
        @media (max-width: 480px) {
            .card { padding: 36px 20px; }
            .error-code { font-size: 68px; }
            .error-title { font-size: 20px; }
            .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a href="/" class="brand">
            <span class="seal">清</span>
            <span class="brand-name">TAM THANH</span>
        </a>
    </header>

    <main class="main">
        <section class="card">
            <div class="error-code">@yield('code')</div>
            <div class="divider"></div>
            <h1 class="error-title">@yield('title')</h1>
            <p class="error-message">@yield('message')</p>
            <div class="actions">
                @yield('actions')
            </div>
        </section>
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} Nhà hàng Tam Thanh &bull; Ẩm thực Trung Hoa truyền thống
    </footer>
</body>
</html>