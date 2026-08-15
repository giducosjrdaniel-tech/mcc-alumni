<?php
session_start();
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: #9ec2ff;
            background: radial-gradient(circle at top, rgba(255, 255, 255, 0.55), transparent 30%),
                        linear-gradient(180deg, #9ec2ff 0%, #d5e6ff 100%);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .auth-card {
            width: min(100%, 420px);
            background: rgba(255, 255, 255, 0.96);
            border-radius: 28px;
            border: 1px solid rgba(124, 58, 237, 0.12);
            box-shadow: 0 40px 80px rgba(15, 23, 42, 0.12);
            padding: 40px 32px;
        }

        .auth-card h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
        }

        .auth-card p.subtitle {
            color: #6b7280;
        }

        .input-field {
            width: 100%;
            border: 1px solid rgba(124, 58, 237, 0.24);
            border-radius: 16px;
            padding: 14px 18px;
            background: #ffffff;
            color: #111827;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.12);
        }

        .button-primary {
            width: 100%;
            border: none;
            border-radius: 16px;
            padding: 14px 18px;
            color: white;
            font-weight: 700;
            background: linear-gradient(90deg, #6d28d9 0%, #4338ca 100%);
            cursor: pointer;
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .button-primary:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        .link-small {
            color: #4338ca;
            text-decoration: none;
            font-weight: 600;
        }

        .link-small:hover {
            text-decoration: underline;
        }

        .logo-badge {
            width: 84px;
            height: 84px;
            border-radius: 22px;
            background: white;
            border: 1px solid rgba(124, 58, 237, 0.15);
            display: grid;
            place-items: center;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }

        .logo-badge img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }
    </style>
</head>
<body class="grid place-items-center px-4 py-10">
    <div class="auth-card">
        <div class="flex flex-col items-center gap-4 text-center">
            <div class="logo-badge">
                <img src="../images/logo/alumni_logo.png" alt="Alumni logo">
            </div>
            <div>
                <p class="text-sm uppercase tracking-[0.35em] text-violet-700/80">Create account</p>
                <h1>Sign up</h1>
                <p class="subtitle mt-2 text-sm">Register with your alumni credentials to access the portal.</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="mt-8 rounded-3xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php elseif ($success): ?>
            <div class="mt-8 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form id="signupForm" action="signup_action.php" method="POST" class="mt-8 space-y-5" autocomplete="off">
            <div>
                <label for="schoolId" class="block text-sm font-medium text-slate-700">Alumni ID</label>
                <input id="schoolId" name="schoolId" type="text" required placeholder="1234-5678" class="input-field mt-3" />
            </div>

            <div>
                <label for="lastname" class="block text-sm font-medium text-slate-700">Last Name</label>
                <input id="lastname" name="lastname" type="text" required placeholder="Enter your last name" class="input-field mt-3" />
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" required placeholder="you@example.com" class="input-field mt-3" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" required placeholder="Create a password" class="input-field mt-3" />
            </div>

            <div>
                <label for="curpassword" class="block text-sm font-medium text-slate-700">Confirm Password</label>
                <input id="curpassword" name="curpassword" type="password" required placeholder="Confirm your password" class="input-field mt-3" />
            </div>

            <button type="submit" class="button-primary">Create account</button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-600">
            <p>Already have an account? <a href="login_page.php" class="link-small">Sign in</a></p>
        </div>
    </div>

    <script>
        document.getElementById('signupForm').addEventListener('submit', function (e) {
            const schoolId = document.getElementById('schoolId').value.trim();
            const lastname = document.getElementById('lastname').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('curpassword').value;

            if (!schoolId || !lastname || !email || !password || !confirmPassword) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match.');
                return;
            }

            if (!/^\d{4}-\d{4}$/.test(schoolId)) {
                e.preventDefault();
                alert('Alumni ID must be formatted as 1234-5678.');
                return;
            }
        });
    </script>
</body>
</html>
