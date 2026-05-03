<?php
// Database Configuration for InfinityFree
$servername = "sql100.infinityfree.com";
$username = "if0_41739207";
$password = "motoguardPH2026";
$dbname = "if0_41739207_motoguard_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$isError = false;
$success = false;

// 1. I-check kung may token sa URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // 2. Hanapin ang user na may ganitong token at i-check kung hindi pa expire
    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ? AND token_expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $message = "Invalid or expired reset link. Please request a new one.";
        $isError = true;
    }
} else {
    header("Location: index.php");
    exit();
}

// 3. Pag-update ng Password
if (isset($_POST['reset_password'])) {
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $message = "Passwords do not match!";
        $isError = true;
    } else {
        // I-hash ang bagong password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // I-update ang DB at burahin ang token para hindi na maulit
        $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE reset_token = ?");
        $update->bind_param("ss", $hashedPassword, $token);
        
        if ($update->execute()) {
            $success = true; // Ito ang magti-trigger ng SweetAlert modal sa baba
        } else {
            $message = "Something went wrong. Please try again.";
            $isError = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MotorGuard | Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* CSS RESET PARA HINDI LUMAGPAS ANG INPUTS */
        * { box-sizing: border-box; }

        :root { 
            --bg-color: #0f172a; 
            --card-bg: rgba(30, 41, 59, 0.75); 
            --primary: #38bdf8; 
            --text-main: #f1f5f9; 
            --text-muted: #94a3b8; 
        }

        html, body { 
            margin: 0; 
            padding: 0;
            height: 100%; 
            background: var(--bg-color); 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            overflow: hidden; 
        }

        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            color: var(--text-main); 
        }

        .background-overlay { 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            z-index: -1; 
            background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%); 
        }

        .login-box { 
            background: var(--card-bg); 
            backdrop-filter: blur(20px); 
            padding: 40px 30px; 
            border-radius: 32px; 
            width: 90%; 
            max-width: 380px; 
            text-align: center; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); 
        }

        h2 { 
            margin: 0; 
            font-size: 1.8rem; 
            font-weight: 800; 
            color: var(--primary);
            margin-bottom: 10px; 
        }

        p { font-size: 0.9rem; color: var(--text-muted); margin-bottom: 25px; line-height: 1.5; }

        .input-group { 
            position: relative; 
            margin-bottom: 15px; 
            width: 100%;
        }

        input { 
            width: 100%; 
            padding: 14px 45px 14px 15px; /* Binigyan ng space sa kanan para sa icon */
            border-radius: 12px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            background: rgba(15, 23, 42, 0.8); 
            color: white; 
            outline: none; 
            font-size: 16px;
            display: block;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-muted);
            z-index: 10;
        }

        .toggle-password:hover {
            color: var(--primary);
        }

        button { 
            width: 100%; 
            padding: 15px; 
            background: var(--primary); 
            color: #0f172a; 
            border: none; 
            border-radius: 12px; 
            font-weight: 800; 
            cursor: pointer; 
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s; 
            margin-top: 10px;
        }

        button:hover { 
            background: #7dd3fc;
            transform: translateY(-2px); 
        }

        .error-msg { 
            background: rgba(239, 68, 68, 0.15); 
            color: #ffa3a3; 
            padding: 12px; 
            border-radius: 12px; 
            font-size: 0.85rem; 
            margin-bottom: 20px; 
            border: 1px solid rgba(239, 68, 68, 0.3); 
            text-align: left;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="background-overlay"></div>
    <div class="login-box">
        <h2><i class="fa-solid fa-lock-open"></i> New Password</h2>
        <p>Enter your new secure password below to regain access.</p>

        <?php if($message): ?>
            <div class="error-msg">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if(!$isError): ?>
        <form method="POST">
            <div class="input-group">
                <input type="password" name="password" id="password" placeholder="New Password" required minlength="6">
                <i class="fa-solid fa-eye toggle-password" onclick="toggleVisibility('password', this)"></i>
            </div>
            <div class="input-group">
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required minlength="6">
                <i class="fa-solid fa-eye toggle-password" onclick="toggleVisibility('confirm_password', this)"></i>
            </div>
            <button type="submit" name="reset_password">UPDATE PASSWORD</button>
        </form>
        <?php else: ?>
            <a href="forgotPass.php" class="back-link"><i class="fa-solid fa-rotate-right"></i> Request New Reset Link</a>
        <?php endif; ?>
    </div>

    <script>
        // Toggle Password Visibility
        function toggleVisibility(inputId, icon) {
            const inputField = document.getElementById(inputId);
            if (inputField.type === "password") {
                inputField.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                inputField.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        // Modal for Successful Password Change
        <?php if($success): ?>
            Swal.fire({
                title: 'Success!',
                text: 'Your password has been updated successfully.',
                icon: 'success',
                background: '#1e293b',
                color: '#f1f5f9',
                confirmButtonColor: '#38bdf8',
                confirmButtonText: 'Go to Login'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>