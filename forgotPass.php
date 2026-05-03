<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

session_start();

// Siguraduhin na ang PHPMailer folder ay tama ang path
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Database Configuration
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

if(isset($_POST['send_reset'])){
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $token = bin2hex(random_bytes(16)); 
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $update = $conn->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE email=?");
        $update->bind_param("sss", $token, $expiry, $email);
        $update->execute();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'melanieocampo200519@gmail.com'; 
            $mail->Password   = 'rhmizuulajywknaj';   
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@motorguard.com', 'MotorGuard Support');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'MotorGuard - Password Reset Request';
            
            $resetLink = "http://motoguard.infinityfree.me/resetPass.php?token=$token";
            
            $mail->Body = "
                <div style='font-family: sans-serif; max-width: 400px; padding: 30px; background: #0f172a; color: #f1f5f9; border-radius: 20px; text-align: center; border: 1px solid #1e293b;'>
                    <h2 style='color: #38bdf8; margin-top: 0;'>MotorGuard Security</h2>
                    <p style='color: #94a3b8;'>Nakatanggap kami ng request na i-reset ang iyong password.</p>
                    <p style='margin: 25px 0;'>I-click ang button sa ibaba para mag-set ng bagong password:</p>
                    <a href='$resetLink' style='display: inline-block; padding: 14px 25px; background: #38bdf8; color: #0f172a; text-decoration: none; border-radius: 12px; font-weight: 800; text-transform: uppercase;'>RESET PASSWORD</a>
                    <p style='font-size: 11px; color: #64748b; margin-top: 25px;'>Mag-eexpire ang link na ito sa loob ng isang oras.</p>
                </div>";

            $mail->send();
            $message = "Reset link sent! Please check your email inbox.";
            $isError = false;
        } catch (Exception $e) {
            $message = "Message could not be sent. Error: {$mail->ErrorInfo}";
            $isError = true;
        }
    } else {
        $message = "Email address not found in our records.";
        $isError = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MotorGuard | Forgot Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* FIX: GLOBAL BOX SIZING */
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

        .box { 
            background: var(--card-bg); 
            backdrop-filter: blur(20px); 
            padding: 40px 30px; 
            border-radius: 32px; 
            width: 90%; 
            max-width: 380px; 
            text-align: center; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); 
        }

        h2 { color: var(--primary); font-size: 1.8rem; margin-bottom: 10px; font-weight: 800; }
        p { font-size: 0.9rem; color: var(--text-muted); margin-bottom: 25px; line-height: 1.5; }

        .input-field { 
            position: relative; 
            margin-bottom: 20px; 
            width: 100%; /* Saktong width */
        }

        .input-field i { 
            position: absolute; 
            left: 16px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: var(--text-muted); 
            pointer-events: none;
        }

        input { 
            width: 100%; 
            padding: 15px 15px 15px 48px; 
            border-radius: 14px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            background: rgba(15, 23, 42, 0.9); 
            color: white; 
            outline: none; 
            font-size: 16px;
            display: block; /* Para hindi mag-overlap */
        }

        button { 
            width: 100%; 
            padding: 16px; 
            background: var(--primary); 
            color: #0f172a; 
            border: none; 
            border-radius: 14px; 
            font-size: 1rem; 
            font-weight: 700; 
            cursor: pointer; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            transition: 0.3s; 
        }

        .msg { 
            padding: 12px; 
            border-radius: 12px; 
            font-size: 0.85rem; 
            margin-bottom: 20px; 
            border: 1px solid; 
        }
        .success { background: rgba(34, 197, 94, 0.15); color: #4ade80; border-color: rgba(34, 197, 94, 0.2); }
        .error { background: rgba(239, 68, 68, 0.15); color: #fca5a5; border-color: rgba(239, 68, 68, 0.2); }

        .back-link { display: inline-block; margin-top: 25px; color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 600; }
    </style>
</head>
<body>
    <div class="background-overlay"></div>
    <div class="box">
        <h2><i class="fa-solid fa-shield-halved"></i> Reset Help</h2>
        <p>Enter your email address and we'll send you a link to reset your password.</p>

        <?php if($message): ?>
            <div class="msg <?php echo $isError ? 'error' : 'success'; ?>">
                <i class="fa-solid <?php echo $isError ? 'fa-circle-xmark' : 'fa-circle-check'; ?>"></i> 
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-field">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <button name="send_reset" type="submit">Send Reset Link</button>
        </form>
        <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Login</a>
    </div>
</body>
</html>