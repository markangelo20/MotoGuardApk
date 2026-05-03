<?php
session_start();
if(!isset($_SESSION['loggedin'])) { header("Location: login.php"); exit(); }
$user_email = $_SESSION['email'] ?? "User@gmail.com";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoGuard | Profile</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root { --primary: #38bdf8; --bg: #0f172a; --card: rgba(30, 41, 59, 0.7); }
        body { background: var(--bg); color: white; font-family: 'Inter', sans-serif; margin: 0; padding: 20px; }
        .profile-header { text-align: center; margin-bottom: 30px; }
        .p-avatar { width: 80px; height: 80px; background: var(--primary); border-radius: 25px; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; font-size: 32px; color: #0f172a; }
        .info-card { background: var(--card); border-radius: 20px; padding: 20px; margin-bottom: 10px; display: flex; align-items: center; gap: 15px; }
        .info-card i { font-size: 24px; color: var(--primary); }
    </style>
</head>
<body>
    <div class="profile-header">
        <div class="p-avatar"><?php echo strtoupper(substr($user_email, 0, 1)); ?></div>
        <h2 style="margin: 0;"><?php echo explode('@', $user_email)[0]; ?></h2>
        <p style="color: #94a3b8; font-size: 14px;">MotoGuard User</p>
    </div>

    <div class="info-card">
        <i class='bx bx-envelope'></i>
        <div>
            <div style="font-size: 11px; color: #94a3b8;">Email Address</div>
            <div style="font-weight: bold;"><?php echo $user_email; ?></div>
        </div>
    </div>

    <div class="info-card">
        <i class='bx bx-id-card'></i>
        <div>
            <div style="font-size: 11px; color: #94a3b8;">Device ID</div>
            <div style="font-weight: bold;">MG-9DB725-PH</div>
        </div>
    </div>

    <div class="info-card">
        <i class='bx bx-calendar'></i>
        <div>
            <div style="font-size: 11px; color: #94a3b8;">Member Since</div>
            <div style="font-weight: bold;">April 2026</div>
        </div>
    </div>

    <a href="dashboard.php" style="color: var(--primary); text-decoration: none; display: block; text-align: center; margin-top: 30px;">Back to Dashboard</a>
</body>
</html>