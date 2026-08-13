<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

$error = '';
$success = '';
$alumniEmail = $_SESSION['alumni'] ?? '';

if (empty($alumniEmail)) {
    header('Location: includes/auth.php');
    exit();
}

// Get current alumni data
$alumniData = $firebase->retrieve("alumni");
$alumniData = json_decode($alumniData, true) ?? [];

$currentAlumni = null;
$alumni_id = null;

foreach ($alumniData as $id => $alumni) {
    if (($alumni['email'] ?? '') === $alumniEmail) {
        $currentAlumni = $alumni;
        $alumni_id = $id;
        break;
    }
}

if (!$currentAlumni) {
    header('Location: includes/auth.php');
    exit();
}

// Create uploads directory if it doesn't exist
$uploadDir = __DIR__ . '/images/profiles/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $graduationYear = trim($_POST['graduation_year'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $employmentStatus = trim($_POST['employment_status'] ?? '');
    $workEmail = filter_var($_POST['work_email'] ?? '', FILTER_SANITIZE_EMAIL);
    $currentCompany = trim($_POST['current_company'] ?? '');
    $jobTitle = trim($_POST['job_title'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zipCode = trim($_POST['zip_code'] ?? '');
    
    // Handle profile picture upload
    $profilePicture = $currentAlumni['profile_picture'] ?? null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_picture'];
        $fileType = mime_content_type($file['tmp_name']);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($fileType, $allowedTypes)) {
            $error = 'Invalid file type. Please upload an image (JPG, PNG, GIF, or WebP).';
        } elseif ($file['size'] > $maxSize) {
            $error = 'File size exceeds 5MB limit.';
        } else {
            // Generate unique filename
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = $alumni_id . '_' . time() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $newFileName;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Delete old profile picture if exists
                if ($profilePicture && file_exists($uploadDir . basename($profilePicture))) {
                    unlink($uploadDir . basename($profilePicture));
                }
                $profilePicture = 'images/profiles/' . $newFileName;
            } else {
                $error = 'Failed to upload profile picture. Please try again.';
            }
        }
    }
    
    $state = trim($_POST['state'] ?? '');
    $zipCode = trim($_POST['zip_code'] ?? '');
    
    // Validation
    if (empty($firstName) || empty($lastName)) {
        $error = 'First name and last name are required';
    } elseif (isset($error)) {
        // Error already set from file upload
    } else {
        $updateData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'department' => $department,
            'graduation_year' => $graduationYear,
            'gender' => $gender,
            'phone' => $phone,
            'employment_status' => $employmentStatus,
            'work_email' => $workEmail,
            'current_company' => $currentCompany,
            'job_title' => $jobTitle,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'zip_code' => $zipCode,
            'profile_picture' => $profilePicture,
            'profile_updated_at' => date('Y-m-d H:i:s')
        ];
        
        $firebase->update("alumni", $alumni_id, $updateData);
        $success = 'Profile updated successfully!';
        
        // Refresh current data
        $currentAlumni = array_merge($currentAlumni, $updateData);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile - MCC Alumni</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .container-form {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #667eea;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #667eea;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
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

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-submit,
        .btn-cancel {
            padding: 12px 30px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit {
            background: #667eea;
            color: white;
        }

        .btn-submit:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-cancel {
            background: #e0e0e0;
            color: #333;
        }

        .btn-cancel:hover {
            background: #d0d0d0;
        }

        .helper-text {
            font-size: 0.85rem;
            color: #999;
            margin-top: 5px;
        }

        .required {
            color: #dc3545;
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

        .employment-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .form-section {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-buttons {
                flex-direction: column;
            }

            .btn-submit,
            .btn-cancel {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container-form">
            <h1><i class="fas fa-user-edit"></i> Update Your Profile</h1>
            <p>Keep your alumni information up to date</p>
        </div>
    </div>

    <div class="container-form">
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
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <!-- Profile Picture Section -->
            <div class="form-section">
                <h2 class="section-title">
                    <i class="fas fa-camera"></i> Profile Picture
                </h2>

                <div class="profile-picture-container" style="text-align: center; margin-bottom: 20px;">
                    <?php if (!empty($currentAlumni['profile_picture']) && file_exists($currentAlumni['profile_picture'])): ?>
                        <img src="<?php echo htmlspecialchars($currentAlumni['profile_picture']); ?>" 
                             alt="Profile Picture" 
                             class="profile-picture-preview"
                             style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #667eea; margin-bottom: 15px;">
                    <?php else: ?>
                        <div class="no-profile-picture" 
                             style="width: 150px; height: 150px; border-radius: 50%; background: #e0e0e0; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: #999; font-size: 3rem;">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="profile_picture">Upload Profile Picture</label>
                    <input 
                        type="file" 
                        id="profile_picture" 
                        name="profile_picture"
                        accept="image/jpeg,image/png,image/gif,image/webp"
                        style="padding: 10px; cursor: pointer;"
                    >
                    <div class="helper-text">Accepted formats: JPG, PNG, GIF, WebP (Max size: 5MB)</div>
                </div>
            </div>

            <!-- Personal Information Section -->
            <div class="form-section">
                <h2 class="section-title">
                    <i class="fas fa-user"></i> Personal Information
                </h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">
                            First Name <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="first_name" 
                            name="first_name"
                            value="<?php echo htmlspecialchars($currentAlumni['first_name'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="last_name">
                            Last Name <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="last_name" 
                            name="last_name"
                            value="<?php echo htmlspecialchars($currentAlumni['last_name'] ?? ''); ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo ($currentAlumni['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($currentAlumni['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($currentAlumni['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                            <option value="Prefer not to say" <?php echo ($currentAlumni['gender'] ?? '') === 'Prefer not to say' ? 'selected' : ''; ?>>Prefer not to say</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone"
                            value="<?php echo htmlspecialchars($currentAlumni['phone'] ?? ''); ?>"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input 
                        type="text" 
                        id="address" 
                        name="address"
                        value="<?php echo htmlspecialchars($currentAlumni['address'] ?? ''); ?>"
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input 
                            type="text" 
                            id="city" 
                            name="city"
                            value="<?php echo htmlspecialchars($currentAlumni['city'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="state">State/Province</label>
                        <input 
                            type="text" 
                            id="state" 
                            name="state"
                            value="<?php echo htmlspecialchars($currentAlumni['state'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="zip_code">Zip/Postal Code</label>
                        <input 
                            type="text" 
                            id="zip_code" 
                            name="zip_code"
                            value="<?php echo htmlspecialchars($currentAlumni['zip_code'] ?? ''); ?>"
                        >
                    </div>
                </div>
            </div>

            <!-- Academic Information Section -->
            <div class="form-section">
                <h2 class="section-title">
                    <i class="fas fa-graduation-cap"></i> Academic Information
                </h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="department">Department</label>
                        <input 
                            type="text" 
                            id="department" 
                            name="department"
                            value="<?php echo htmlspecialchars($currentAlumni['department'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="graduation_year">Graduation Year</label>
                        <input 
                            type="number" 
                            id="graduation_year" 
                            name="graduation_year"
                            value="<?php echo htmlspecialchars($currentAlumni['graduation_year'] ?? ''); ?>"
                            min="1980"
                            max="<?php echo date('Y'); ?>"
                        >
                    </div>
                </div>
            </div>

            <!-- Employment Information Section -->
            <div class="form-section">
                <h2 class="section-title">
                    <i class="fas fa-briefcase"></i> Employment Information
                </h2>

                <div class="employment-section">
                    <div class="form-group">
                        <label for="employment_status">Employment Status</label>
                        <select id="employment_status" name="employment_status">
                            <option value="">Select Status</option>
                            <option value="Employed" <?php echo ($currentAlumni['employment_status'] ?? '') === 'Employed' ? 'selected' : ''; ?>>Employed</option>
                            <option value="Unemployed" <?php echo ($currentAlumni['employment_status'] ?? '') === 'Unemployed' ? 'selected' : ''; ?>>Unemployed</option>
                            <option value="Self-Employed" <?php echo ($currentAlumni['employment_status'] ?? '') === 'Self-Employed' ? 'selected' : ''; ?>>Self-Employed</option>
                            <option value="Freelance" <?php echo ($currentAlumni['employment_status'] ?? '') === 'Freelance' ? 'selected' : ''; ?>>Freelance</option>
                            <option value="Retired" <?php echo ($currentAlumni['employment_status'] ?? '') === 'Retired' ? 'selected' : ''; ?>>Retired</option>
                            <option value="Further Education" <?php echo ($currentAlumni['employment_status'] ?? '') === 'Further Education' ? 'selected' : ''; ?>>Further Education</option>
                        </select>
                        <div class="helper-text">Tell us about your current employment status</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_company">
                                <i class="fas fa-building"></i> Current Company/Organization
                            </label>
                            <input 
                                type="text" 
                                id="current_company" 
                                name="current_company"
                                value="<?php echo htmlspecialchars($currentAlumni['current_company'] ?? ''); ?>"
                                placeholder="Company name"
                            >
                        </div>

                        <div class="form-group">
                            <label for="job_title">
                                <i class="fas fa-id-card"></i> Job Title
                            </label>
                            <input 
                                type="text" 
                                id="job_title" 
                                name="job_title"
                                value="<?php echo htmlspecialchars($currentAlumni['job_title'] ?? ''); ?>"
                                placeholder="e.g. Software Engineer, Manager"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="work_email">
                            <i class="fas fa-envelope"></i> Work Email Address
                        </label>
                        <input 
                            type="email" 
                            id="work_email" 
                            name="work_email"
                            value="<?php echo htmlspecialchars($currentAlumni['work_email'] ?? ''); ?>"
                            placeholder="your.work@company.com"
                        >
                        <div class="helper-text">Your official work email address (different from your personal email)</div>
                    </div>

                    <div class="info-box">
                        <strong><i class="fas fa-info-circle"></i> Note:</strong> 
                        This employment information helps us connect alumni with job opportunities and networking events relevant to your field.
                    </div>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="form-section">
                <div class="form-buttons">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="index.php" class="btn-cancel">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
