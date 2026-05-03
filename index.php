<?php
session_start();

// Database Configuration for InfinityFree
$servername = "sql100.infinityfree.com";
$username = "if0_41739207";
$password = "motoguardPH2026";
$dbname = "if0_41739207_motoguard_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = '';
$show_forgot = false;

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        
        // Check if account is verified
        if(isset($user['is_verified']) && $user['is_verified'] == 0){
            $error = "Account not verified. Please check your email.";
        } 
        else if(password_verify($password_input, $user['password'])){
            $_SESSION['loggedin'] = true;
            $_SESSION['email'] = $user['email']; 
            $_SESSION['firstname'] = $user['firstname'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password!";
            $show_forgot = true; 
        }
    } else {
        $error = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MotorGuard | Secure Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --primary: #38bdf8;
            --danger: #ef4444;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
        }

        html, body {
            margin: 0; padding: 0; height: 100%; overflow: hidden;
            overscroll-behavior: none; background: var(--bg-color);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; user-select: none; }
        input { user-select: text; }

        body { display: flex; justify-content: center; align-items: center; color: var(--text-main); }

        .background-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1; background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
        }

        .animated-blob {
            position: absolute; background: linear-gradient(45deg, var(--primary), transparent);
            border-radius: 50%; filter: blur(80px); opacity: 0.15;
            animation: drift 25s infinite alternate ease-in-out;
        }

        @keyframes drift {
            from { transform: translate(-10%, -10%) rotate(0deg); }
            to { transform: translate(20%, 20%) rotate(360deg); }
        }

        .login-box {
            background: var(--card-bg); backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px); padding: 40px 30px;
            border-radius: 32px; width: 90%; max-width: 360px;
            text-align: center; border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            z-index: 10; animation: popUp 0.7s cubic-bezier(0.17, 0.67, 0.83, 0.67);
        }

        @keyframes popUp {
            from { opacity: 0; transform: scale(0.9) translateY(30px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .logo-title { 
            margin: 0; font-size: 2.4rem; font-weight: 800; letter-spacing: -1px;
            background: linear-gradient(to right, #fff, var(--primary), #fff);
            background-size: 200% auto; -webkit-background-clip: text;
            -webkit-text-fill-color: transparent; animation: shineEffect 4s linear infinite;
        }

        @keyframes shineEffect { to { background-position: 200% center; } }

        .subtitle { color: var(--text-muted); font-size: 0.95rem; margin-top: 5px; margin-bottom: 35px; }

        .input-field { position: relative; margin-bottom: 18px; }

        .input-field i.left-icon {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%); color: var(--text-muted); font-size: 1.1rem;
        }

        .toggle-pass {
            position: absolute; right: 16px; top: 50%;
            transform: translateY(-50%); color: var(--text-muted);
            cursor: pointer; padding: 5px; z-index: 10;
        }

        input {
            width: 100%; padding: 15px 45px 15px 48px; border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.9);
            color: white; outline: none; font-size: 16px; transition: all 0.3s ease;
        }

        input:focus {
            border-color: var(--primary); box-shadow: 0 0 20px rgba(56, 189, 248, 0.15);
            background: rgba(15, 23, 42, 1);
        }

        .login-btn {
            width: 100%; padding: 16px; background: var(--primary); color: #0f172a;
            border: none; border-radius: 14px; font-size: 1rem; font-weight: 700;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
            text-transform: uppercase; letter-spacing: 1px;
        }

        .login-btn:active { transform: scale(0.97); opacity: 0.9; }

        .error-msg { 
            background: rgba(239, 68, 68, 0.15); color: #fca5a5; padding: 12px;
            border-radius: 10px; font-size: 0.85rem; margin-bottom: 15px;
            border: 1px solid rgba(239, 68, 68, 0.2); display: flex;
            align-items: center; justify-content: center; gap: 8px;
        }

        .forgot-link {
            display: inline-block; margin-top: 10px; color: var(--danger);
            text-decoration: none; font-size: 0.85rem; font-weight: 600;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .footer { margin-top: 30px; font-size: 0.9rem; color: var(--text-muted); }
        .footer a { color: var(--primary); text-decoration: none; font-weight: 700; margin-left: 5px; }

        /* MODAL CUSTOM STYLING */
        .swal2-mobile-popup {
            border-radius: 28px !important;
            background: #1e293b !important;
            border: 1px solid rgba(56, 189, 248, 0.2) !important;
            padding: 2em 0 !important;
        }
        .swal2-mobile-title { color: #f1f5f9 !important; font-size: 1.4rem !important; font-weight: 700 !important; }
        .swal2-mobile-html { color: #94a3b8 !important; font-size: 1rem !important; }
    </style>
</head>
<body>

    <div class="background-overlay"></div>
    <div class="animated-blob" style="width: 250px; height: 250px; top: -5%; left: -5%;"></div>
    <div class="animated-blob" style="width: 350px; height: 350px; bottom: -10%; right: -10%;"></div>

    <div class="login-box">
        <h2 class="logo-title">MotorGuard</h2>
        <div class="subtitle">Advanced Anti-Theft System</div>

        <?php if($error): ?>
            <div class="error-msg">
                <i class="fa-solid fa-triangle-exclamation"></i> 
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="loginForm" autocomplete="off">
            <div class="input-field">
                <i class="fa-solid fa-envelope left-icon"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="input-field">
                <i class="fa-solid fa-lock left-icon"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i class="fa-solid fa-eye-slash toggle-pass" id="togglePassword"></i>
            </div>

            <button name="login" type="submit" class="login-btn">Sign In</button>
            
            <?php if($show_forgot): ?>
               <a href="http://motoguard.infinityfree.me/forgotPass.php" class="forgot-link">Forgot Password?</a>
            <?php endif; ?>
        </form>

        <div class="footer">
            New user? <a href="register.php">Create Account</a>
        </div>
    </div>

    <script>
        // MOBILE APP STYLE MODAL FOR LOADING
        document.getElementById('loginForm').onsubmit = function() {
            Swal.fire({
                title: 'Authenticating',
                html: 'Checking credentials...',
                allowOutsideClick: false,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#f1f5f9',
                customClass: {
                    popup: 'swal2-mobile-popup',
                    title: 'swal2-mobile-title',
                    htmlContainer: 'swal2-mobile-html'
                },
                didOpen: () => {
                    Swal.showLoading();
                    const loader = document.querySelector('.swal2-loader');
                    if (loader) {
                        loader.style.borderLeftColor = '#38bdf8';
                    }
                }
            });
        };

        // Password Show/Hide Logic
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Anti-Drag Layer
        document.addEventListener('touchmove', function (e) {
            if (e.target.tagName !== 'INPUT') {
                e.preventDefault();
            }
        }, { passive: false });
    </script>

</body>
</html>