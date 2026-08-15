<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator Sign In — MCC Alumni Tracker</title>

    {{--
        Deliberately self-contained: this page predates sign-in, so it pulls
        none of the admin console's Bootstrap/AdminLTE/FontAwesome bundle for
        what amounts to two fields and a button.
    --}}
    <style>
        :root {
            --ink:      #1b3a5c;
            --ink-soft: #5b6b7c;
            --muted:    #8a97a4;
            --line:     #dde3e9;
            --page:     #f5f7f9;
            --danger:   #a8322d;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: var(--page);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .signin { width: 100%; max-width: 380px; }

        .signin__brand { text-align: center; margin-bottom: 28px; }
        .signin__brand img { height: 52px; width: auto; }

        .signin__wordmark {
            margin: 12px 0 0;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: .01em;
        }

        .signin__eyebrow {
            margin: 2px 0 0;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .signin__panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 3px;
            padding: 32px 28px;
        }

        .signin__error {
            margin: 0 0 20px;
            padding: 10px 12px;
            border-left: 3px solid var(--danger);
            background: #fdf4f3;
            color: var(--danger);
            font-size: 13.5px;
        }

        .field { margin-bottom: 18px; }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink-soft);
        }

        .field input[type="text"],
        .field input[type="password"] {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid var(--line);
            border-radius: 3px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .field input:focus {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(27, 58, 92, .10);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 22px;
            font-size: 13.5px;
            color: var(--ink-soft);
            cursor: pointer;
        }

        .remember input { margin: 0; }

        .signin__submit {
            display: block;
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--ink);
            border-radius: 3px;
            background: var(--ink);
            color: #fff;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s ease;
        }

        .signin__submit:hover  { background: #16314d; }
        .signin__submit:focus-visible {
            outline: 2px solid var(--ink);
            outline-offset: 2px;
        }

        .signin__foot {
            margin: 22px 0 0;
            text-align: center;
            font-size: 13px;
        }

        .signin__foot a {
            color: var(--muted);
            text-decoration: none;
        }

        .signin__foot a:hover {
            color: var(--ink);
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <main class="signin">
        <div class="signin__brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="MCC Alumni Tracker">
            <p class="signin__wordmark">MCC Alumni Tracker</p>
            <p class="signin__eyebrow">Administrator Console</p>
        </div>

        <div class="signin__panel">
            @if ($errors->any())
                <p class="signin__error" role="alert">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}"
                           autocomplete="username" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password"
                           autocomplete="current-password" required>
                </div>

                {{-- Captured for the failed-login audit trail, as the legacy app did. --}}
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <label class="remember">
                    <input type="checkbox" name="remember"> Remember me
                </label>

                <button type="submit" class="signin__submit">Sign In</button>
            </form>
        </div>

        <p class="signin__foot"><a href="{{ route('home') }}">Back to the public site</a></p>
    </main>

    <script>
        // Best-effort geolocation for the audit log; ignored if declined.
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            }, function () {});
        }
    </script>
</body>

</html>
