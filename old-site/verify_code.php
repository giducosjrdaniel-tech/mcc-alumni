<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

$error = '';
$success = '';

if (!isset($_SESSION['verification_email'])) {
    header('Location: verify_email.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $verificationCode = trim($_POST['code'] ?? '');
    $email = $_SESSION['verification_email'];
    
    if (empty($verificationCode)) {
        $error = 'Please enter the verification code';
    } else {
        // Find alumni by email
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
            $alumni = $alumniData[$alumni_id];
            $storedCode = $alumni['verification_code'] ?? null;
            $codeExpiry = $alumni['verification_code_expires'] ?? null;
            
            // Check if code matches and hasn't expired
            if ($verificationCode == $storedCode) {
                $expiryTime = strtotime($codeExpiry);
                $currentTime = time();
                
                if ($currentTime <= $expiryTime) {
                    // Code is valid
                    $updateData = [
                        'email_verified' => true,
                        'verification_code' => null,
                        'verification_code_expires' => null,
                        'verified_at' => date('Y-m-d H:i:s')
                    ];
                    
                    $firebase->update("alumni", $alumni_id, $updateData);
                    
                    $success = 'Email verified successfully! You can now log in.';
                    $_SESSION['verification_email'] = null;
                    
                } else {
                    $error = 'Verification code has expired. Please request a new code.';
                }
            } else {
                $error = 'Invalid verification code. Please try again.';
            }
        } else {
            $error = 'Email not found. Please start over.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Code - MCC Alumni</title>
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
            font-size: 1.5rem;
            text-align: center;
            letter-spacing: 8px;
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
            <i class="fas fa-key"></i>
            <h1>Verify Code</h1>
            <p>Enter the 6-digit code sent to your email</p>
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
                <strong>Success!</strong> Your email has been verified. You can now proceed to sign in.
            </div>
            <a href="includes/auth.php" class="btn-verify" style="display: inline-block; text-align: center; text-decoration: none;">
                <i class="fas fa-sign-in-alt"></i> Go to Sign In
            </a>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="code">
                        <i class="fas fa-hashtag"></i> Verification Code
                    </label>
                    <input 
                        type="text" 
                        id="code" 
                        name="code" 
                        placeholder="000000"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        required
                        autocomplete="off"
                        inputmode="numeric"
                    >
                </div>

                <div class="info-box">
                    <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['verification_email']); ?><br>
                    <strong>Note:</strong> Enter the 6-digit code sent to your email. It expires in 1 hour.
                </div>

                <button type="submit" class="btn-verify">
                    <i class="fas fa-check"></i> Verify Code
                </button>
            </form>

            <div class="footer-link">
                Didn't receive the code? <a href="verify_email.php">Request a new code</a><br>
                <a href="includes/auth.php">Back to Sign In</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
