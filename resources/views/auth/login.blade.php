<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk — IPAL Recommender</title>

    <!-- Tambahkan ini -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400&display=swap" rel="stylesheet">

    <style>
        .login-wrapper {
            display: flex;
            align-items: center;
            gap: 80px;

            background: white;
            border: 0px solid var(--border);
            border-radius: 24px;

            padding: 40px 60px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .04);
        }

        .box {
            border: none;
            padding: 0;
        }

        .side-image img {
            width: 320px;
            max-width: 100%;
            object-fit: contain;
        }

        @media (max-width: 768px) {

            .main {
                padding: 20px 14px;
            }

            .login-wrapper {
                width: 100%;
                flex-direction: column;
                padding: 20px;
                gap: 24px;
                border-radius: 18px;
            }

            .box {
                max-width: 100%;
                padding: 0;
            }

            /* Sembunyikan gambar di mobile */
            .side-image {
                display: none;
            }

            .box-title {
                font-size: 16px;
            }

            .box-sub {
                font-size: 12px;
                line-height: 1.5;
            }

            .btn-login {
                padding: 11px;
            }
        }

        :root {
            --bg: #f6f6f2;
            --card: #fff;
            --border: #e5e5e0;
            --text: #1a1a1a;
            --sec: #6b6b6b;
            --ter: #a0a0a0;
            --green: #3B6D11;
            --green-med: #639922;
            --green-light: #EAF3DE;
            --green-dark: #27500A;
            --red: #dc2626;
            --red-light: #fef2f2;
            --r-md: 8px;
            --r-lg: 12px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            font-weight: 400;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 14px 28px;
            background: var(--card);
            border-bottom: 1px solid var(--border);
        }

        .logo {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo svg {
            width: 16px;
            height: 16px;
            fill: white;
        }

        .logo-text {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        /* MAIN */
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .box {
            background: var(--card);
            border: 0px solid var(--border);
            border-radius: var(--r-lg);
            padding: 38px 36px;
            width: 100%;
            max-width: 380px;
        }

        .box-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 28px;
        }

        .box-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .box-logo-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .box-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .box-sub {
            font-size: 13px;
            color: var(--sec);
            margin-bottom: 26px;
            line-height: 1.5;
        }

        /* FORM */
        .fg {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 14px;
        }

        .fl {
            font-size: 12px;
            font-weight: 500;
            color: var(--sec);
        }

        .fi {
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            padding: 9px 12px;
            font-size: 14px;
            color: var(--text);
            background: var(--card);
            outline: none;
            width: 100%;
            transition: border-color .15s, box-shadow .15s;
        }

        .fi:focus {
            border-color: var(--green-med);
            box-shadow: 0 0 0 3px rgba(99, 153, 34, .12);
        }

        .fi.err {
            border-color: var(--red);
        }

        .btn-login {
            width: 100%;
            background: var(--green);
            color: #fff;
            border: none;
            border-radius: var(--r-md);
            padding: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: background .15s;
            letter-spacing: .1px;
        }

        .btn-login:hover {
            background: #2d550d;
        }

        .btn-login:active {
            transform: scale(.99);
        }

        /* ALERT */
        .alert-err {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid #fca5a5;
            border-radius: var(--r-md);
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* HINT */
        .hint {
            background: var(--green-light);
            border-radius: var(--r-md);
            padding: 12px 14px;
            margin-top: 18px;
        }

        .hint-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--green-dark);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .hint-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--green-dark);
            padding: 2px 0;
        }

        .hint-row code {
            font-family: monospace;
            font-size: 12px;
            background: rgba(59, 109, 17, .1);
            padding: 1px 5px;
            border-radius: 3px;
        }
    </style>
</head>

<body>


    <div class="main">

        <div class="login-wrapper">

            <div class="box">
                <div class="box-logo">
                    <div class="box-logo-icon"><svg viewBox="0 0 24 24">
                            <path
                                d="M12 2C8 2 4 6 4 10c0 5 8 12 8 12s8-7 8-12c0-4-4-8-8-8zm0 10.5c-1.4 0-2.5-1.1-2.5-2.5S10.6 7.5 12 7.5 14.5 8.6 14.5 10 13.4 12.5 12 12.5z" />
                        </svg></div>
                    <span style="font-size:15px;font-weight:600;">TPA Supit Urang</span>
                </div>

                <div class="box-title">Masuk ke sistem</div>
                <div class="box-sub">
                    Sistem rekomendasi teknologi pengolahan limbah berbasis IBCF-kNN dan pemeriksaan baku mutu
                </div>

                @if ($errors->any())
                    <div class="alert-err">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                        </svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="fg">
                        <label class="fl" for="email">Email</label>
                        <input id="email" class="fi {{ $errors->any() ? 'err' : '' }}" type="email" name="email"
                            value="{{ old('email') }}" placeholder="contoh@email.com" autocomplete="email" autofocus
                            required>
                    </div>
                    <div class="fg">
                        <label class="fl" for="password">Password</label>
                        <input id="password" class="fi {{ $errors->any() ? 'err' : '' }}" type="password"
                            name="password" placeholder="••••••••" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn-login">Masuk</button>
                </form>

                <div class="hint">
                    <div class="hint-title">Sistem Rekomendasi IPAL</div>
                    <!--<div class="hint-row"><span>Admin</span><span><code>admin@ipal.id</code> /
                            <code>password</code></span>
                    </div>
                    <div class="hint-row"><span>User</span><span><code>user@ipal.id</code> /
                            <code>password</code></span>
                    </div>-->
                </div>
            </div>
            <!-- GAMBAR -->
            <div class="side-image">
                <img src="{{ asset('images/WWTP.png') }}" alt="IPAL">
            </div>
        </div>
    </div>
</body>

</html>
