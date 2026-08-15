<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

$error = '';
$success = '';
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = 'Invalid password reset link';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($password) || empty($confirmPassword)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        // Verify token
        $tokenHash = hash('sha256', $token);
        $alumniData = $firebase->retrieve("alumni");
        $alumniData = json_decode($alumniData, true) ?? [];
        
        $found = false;
        $alumni_id = null;
        
        foreach ($alumniData as $id => $alumni) {
            $storedHash = $alumni['reset_token_hash'] ?? null;
            $expiryTime = $alumni['reset_token_expires'] ?? null;
            
            if ($storedHash === $tokenHash) {
                $expiry = strtotime($expiryTime);
                if (time() <= $expiry) {
                    $found = true;
                    $alumni_id = $id;
                }
                break;
            }
        }
        
        if ($found) {
            // Update password
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $updateData = [
                'password' => $passwordHash,
                'reset_token_hash' => null,
                'reset_token_expires' => null,
                'password_reset_at' => date('Y-m-d H:i:s')
            ];
            
            $firebase->update("alumni", $alumni_id, $updateData);
            
            $success = 'Your password has been reset successfully! You can now sign in with your new password.';
            $token = ''; // Clear token to hide form
            
        } else {
            $error = 'Invalid or expired password reset link. Please request a new one.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - MCC Alumni</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .container-reset {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }

        .reset-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .reset-header i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 15px;
        }

        .reset-header h1 {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .reset-header p {
            color: #666;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-reset {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .btn-reset:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-reset:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert i {
            font-size: 1.5rem;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .footer-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .footer-link a:hover {
            color: #764ba2;
        }

        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            color: #333;
            font-size: 0.95rem;
        }

        .info-box strong {
            color: #667eea;
        }

        .password-strength {
            margin-top: 10px;
        }

        .strength-bar {
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
        }

        .strength-text {
            font-size: 0.85rem;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container-reset">
        <div class="reset-header">
            <i class="fas fa-key"></i>
            <h1>Reset Password</h1>
            <p>Create a new password for your account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
            <div class="info-box">
                <strong>Success!</strong> Your password has been reset. You can now sign in with your new password.
            </div>
            <a href="includes/auth.php" class="btn-reset" style="display: inline-block; text-align: center; text-decoration: none;">
                <i class="fas fa-sign-in-alt"></i> Go to Sign In
            </a>
        <?php elseif (!empty($token)): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> New Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter new password"
                        required
                        autocomplete="new-password"
                        onkeyup="checkPasswordStrength(this.value)"
                    >
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div id="strengthFill" class="strength-fill"></div>
                        </div>
                        <div class="strength-text">
                            Password strength: <span id="strengthText">Weak</span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i> Confirm Password
                    </label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        placeholder="Confirm new password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="info-box">
                    <strong>Requirements:</strong>
                    <ul style="margin: 10px 0 0 20px; font-size: 0.9rem;">
                        <li>At least 6 characters long</li>
                        <li>Mix of uppercase and lowercase letters recommended</li>
                        <li>Include numbers and symbols for better security</li>
                    </ul>
                </div>

                <button type="submit" class="btn-reset">
                    <i class="fas fa-check"></i> Reset Password
                </button>
            </form>

            <div class="footer-link">
                <a href="forgot_password.php">Request a new reset link</a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span>Invalid or expired password reset link</span>
            </div>
            <a href="forgot_password.php" class="btn-reset" style="display: inline-block; text-align: center; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Request New Reset Link
            </a>
        <?php endif; ?>
    </div>

    <script>
        function checkPasswordStrength(password) {
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            
            if (password.length >= 6) strength += 25;
            if (password.length >= 12) strength += 25;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 12.5;
            if (/[^a-zA-Z0-9]/.test(password)) strength += 12.5;
            
            strengthFill.style.width = strength + '%';
            
            if (strength < 30) {
                strengthFill.style.background = '#dc3545';
                strengthText.textContent = 'Weak';
            } else if (strength < 60) {
                strengthFill.style.background = '#ffc107';
                strengthText.textContent = 'Fair';
            } else if (strength < 85) {
                strengthFill.style.background = '#17a2b8';
                strengthText.textContent = 'Good';
            } else {
                strengthFill.style.background = '#28a745';
                strengthText.textContent = 'Strong';
            }
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
