<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    
    if (empty($email)) {
        $error = 'Please enter a valid email address';
    } else {
        // Check if email exists in alumni database
        $alumniData = $firebase->retrieve("alumni");
        $alumniData = json_decode($alumniData, true) ?? [];
        
        $found = false;
        $alumni_id = null;
        
        foreach ($alumniData as $id => $alumni) {
            if (($alumni['email'] ?? '') === $email) {
                $found = true;
                $alumni_id = $id;
                break;
            }
        }
        
        if ($found) {
            // Generate verification code
            $verificationCode = random_int(100000, 999999);
            $expiryTime = date('Y-m-d H:i:s', time() + 3600); // 1 hour expiry
            
            // Update alumni record with verification code
            $updateData = [
                'verification_code' => $verificationCode,
                'verification_code_expires' => $expiryTime
            ];
            
            $firebase->update("alumni", $alumni_id, $updateData);
            
            // Send verification email
            require 'mailer.php';
            
            try {
                $mail->setFrom(EMAIL_USERNAME, 'MCC Alumni Portal');
                $mail->addAddress($email);
                $mail->Subject = 'Email Verification Code - MCC Alumni Portal';
                $mail->Body = "
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background: #667eea; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                            .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 5px 5px; }
                            .code { background: white; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; color: #667eea; border: 2px solid #667eea; border-radius: 5px; margin: 20px 0; }
                            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>
                                <h1>Email Verification</h1>
                            </div>
                            <div class='content'>
                                <p>Hello,</p>
                                <p>Your email verification code is:</p>
                                <div class='code'>$verificationCode</div>
                                <p>This code will expire in 1 hour.</p>
                                <p>If you did not request this code, please ignore this email.</p>
                                <p>Best regards,<br>MCC Alumni Portal Team</p>
                            </div>
                            <div class='footer'>
                                <p>&copy; 2026 MCC Alumni Portal. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ";
                
                $mail->send();
                $success = 'Verification code sent to your email. Please check your inbox.';
                $_SESSION['verification_email'] = $email;
                $_SESSION['verification_code'] = $verificationCode;
                
            } catch (Exception $e) {
                $error = 'Failed to send verification email. Please try again later.';
            }
        } else {
            $error = 'Email not found in our alumni database';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - MCC Alumni</title>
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

        .container-verify {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }

        .verify-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .verify-header i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 15px;
        }

        .verify-header h1 {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .verify-header p {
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

        .btn-verify {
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

        .btn-verify:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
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
    </style>
</head>
<body>
    <div class="container-verify">
        <div class="verify-header">
            <i class="fas fa-envelope-open-text"></i>
            <h1>Email Verification</h1>
            <p>Verify your email to access your alumni account</p>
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
                <strong>Next Step:</strong> Enter the verification code sent to your email to complete the verification process.
            </div>
            <a href="verify_code.php" class="btn btn-verify">
                <i class="fas fa-arrow-right"></i> Enter Verification Code
            </a>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Enter your registered email"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="info-box">
                    <strong>Note:</strong> We'll send a verification code to your registered email address. The code will expire in 1 hour.
                </div>

                <button type="submit" class="btn-verify">
                    <i class="fas fa-paper-plane"></i> Send Verification Code
                </button>
            </form>

            <div class="footer-link">
                Remember your password? <a href="includes/auth.php">Sign In</a><br>
                Don't have an account? <a href="includes/auth.php">Sign Up</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
