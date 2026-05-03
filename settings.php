<?php
session_start();
if(!isset($_SESSION['loggedin'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoGuard | Settings</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root { --primary: #38bdf8; --bg: #0f172a; --card: rgba(30, 41, 59, 0.7); }
        body { background: var(--bg); color: white; font-family: 'Inter', sans-serif; margin: 0; padding: 20px; }
        .card { background: var(--card); border-radius: 20px; padding: 20px; margin-bottom: 15px; }
        select, input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; border-radius: 10px; color: white; margin-top: 10px; }
        .save-btn { background: var(--primary); border: none; color: #0f172a; width: 100%; padding: 15px; border-radius: 12px; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    <h3><i class='bx bx-cog'></i> Device Settings</h3>
    
    <form class="card">
        <label style="font-size: 14px; font-weight: bold;">GPS Reporting Interval</label>
        <select>
            <option>Every 10 seconds (Real-time)</option>
            <option selected>Every 30 seconds (Normal)</option>
            <option>Every 1 minute (Power Saver)</option>
        </select>

        <label style="font-size: 14px; font-weight: bold; display: block; margin-top: 20px;">Geofence Radius (meters)</label>
        <input type="number" value="100" placeholder="e.g. 100">
        
        <label style="font-size: 14px; font-weight: bold; display: block; margin-top: 20px;">SIM Alert Number</label>
        <input type="text" value="+639XXXXXXXXX">

        <button type="submit" class="save-btn">SAVE CONFIGURATION</button>
    </form>
    
    <a href="dashboard.php" style="color: var(--primary); text-decoration: none; display: block; text-align: center; margin-top: 20px;">Back to Dashboard</a>
</body>
</html>