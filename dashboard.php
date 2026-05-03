<?php
session_start();
if(!isset($_SESSION['loggedin'])){ 
    header("Location: login.php"); 
    exit(); 
}

$user_email = $_SESSION['email'] ?? "User@gmail.com"; 
$user_parts = explode('@', $user_email);
$user_name = ucfirst($user_parts[0]); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MotorGuard Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #38bdf8;
            --bg: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --text: #f8fafc;
            --accent: #ef4444;
            --success: #10b981;
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg); 
            color: var(--text); 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
        }

        .blob {
            position: fixed;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, rgba(15, 23, 42, 0) 70%);
            z-index: -1;
            filter: blur(40px);
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-20%, -20%); }
            to { transform: translate(50%, 50%); }
        }

        .container { 
            width: 100%;
            max-width: 500px; 
            padding: 20px 20px 100px 20px;
            animation: fadeIn 0.8s ease-out;
            flex-grow: 1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 45px; height: 45px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bg);
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.3);
        }

        .status-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .status-box {
            background: var(--card-bg);
            padding: 15px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
        }

        .status-label { font-size: 10px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-value { font-size: 14px; font-weight: 700; margin-top: 5px; display: flex; align-items: center; gap: 5px; transition: 0.3s; }

        .map-card {
            background: var(--card-bg);
            height: 160px;
            border-radius: 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-image: url('https://api.maptiler.com/maps/streets-v2/static/120.9615,15.4007,14/400x200.png?key=YOUR_KEY');
            background-size: cover;
            background-position: center;
            cursor: pointer;
        }

        .map-overlay {
            position: absolute;
            bottom: 0; width: 100%;
            padding: 12px;
            background: linear-gradient(transparent, rgba(15, 23, 42, 0.9));
        }

        .pulse-icon {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 12px; height: 12px;
            background: var(--primary);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(56, 189, 248, 0); }
            100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
        }

        .action-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .menu-btn {
            background: transparent;
            color: white;
            text-align: left;
            padding: 14px;
            margin: 4px 0;
            border-radius: 15px;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 15px;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .menu-btn:active { background: rgba(56, 189, 248, 0.1); }
        .menu-btn i { font-size: 22px; background: rgba(56, 189, 248, 0.1); padding: 8px; border-radius: 10px; color: var(--primary); }

        .bottom-nav {
            position: fixed;
            bottom: 0; width: 100%;
            max-width: 500px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            display: flex;
            justify-content: space-around;
            padding: 12px 0 25px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 1000;
        }

        .nav-item { color: #64748b; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 4px; font-size: 10px; font-weight: 600; }
        .nav-item.active { color: var(--primary); }
        .nav-item i { font-size: 24px; }

        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            display: none; 
            justify-content: center;
            align-items: center; 
            z-index: 2000;
            padding: 20px;
        }

        .modal-content {
            background: #1e293b;
            width: 100%;
            max-width: 340px;
            padding: 30px 20px;
            border-radius: 24px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: modalPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-btns {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-confirm { background: var(--accent); color: white; border: none; padding: 14px; border-radius: 14px; font-weight: 700; cursor: pointer; }
        .btn-cancel { background: rgba(255, 255, 255, 0.05); color: #94a3b8; border: 1px solid rgba(255, 255, 255, 0.1); padding: 14px; border-radius: 14px; font-weight: 600; cursor: pointer; }

        @media (max-height: 670px) {
            .container { padding-top: 10px; }
            .map-card { height: 130px; }
            .header { margin-bottom: 15px; }
        }
    </style>
</head>
<body>

    <div class="blob"></div>

    <div class="container">
        <div class="header">
            <div class="user-profile">
                <div class="avatar"><?php echo substr($user_name, 0, 1); ?></div>
                <div>
                    <div style="font-size: 11px; color: #94a3b8;">Welcome,</div>
                    <div style="font-size: 16px; font-weight: 700;"><?php echo $user_name; ?>!</div>
                </div>
            </div>
            <i class='bx bx-bell' style="font-size: 22px; color: #94a3b8;"></i>
        </div>

        <div class="status-grid">
            <div class="status-box">
                <div class="status-label">Device</div>
                <div id="deviceStatus" class="status-value" style="color: #94a3b8;">
                    <i class='bx bx-loader-alt bx-spin'></i> Syncing...
                </div>
            </div>
            <div class="status-box">
                <div class="status-label">Signal</div>
                <div id="signalStatus" class="status-value" style="color: #94a3b8;">
                    <i class='bx bx-loader-alt bx-spin'></i> Syncing...
                </div>
            </div>
        </div>

        <div class="map-card" onclick="window.location.href='live_tracking.php'">
            <div class="pulse-icon"></div>
            <div class="map-overlay">
                <div style="font-size: 13px; font-weight: 600;">San Leonardo, Nueva Ecija</div>
                <div style="font-size: 10px; color: #94a3b8;">Click to view live tracking</div>
            </div>
        </div>

        <div class="action-card">
            <button class="menu-btn" onclick="window.location.href='security.php'">
                <i class='bx bx-shield-alt-2'></i>
                <div>
                    <div style="font-weight: 700; font-size: 14px;">Security Settings</div>
                    <div style="font-size: 11px; color: #94a3b8;">Controls & Kill Switch</div>
                </div>
            </button>
            
            <button class="menu-btn" onclick="window.location.href='viewRoutehistory.php'">
                <i class='bx bx-history'></i>
                <div>
                    <div style="font-weight: 700; font-size: 14px;">Route History</div>
                    <div style="font-size: 11px; color: #94a3b8;">Trip Analytics & Logs</div>
                </div>
            </button>

            <button class="menu-btn" onclick="showLogoutModal()">
                <i class='bx bx-log-out-circle' style="color: var(--accent);"></i>
                <div style="font-weight: 600; font-size: 14px; color: var(--accent);">Logout Account</div>
            </button>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="#" class="nav-item active"><i class='bx bxs-home-alt-2'></i><span>Home</span></a>
        <a href="security.php" class="nav-item"><i class='bx bx-shield-quarter'></i><span>Security</span></a>
        <a href="viewRoutehistory.php" class="nav-item"><i class='bx bx-slider-alt'></i><span>History</span></a>
        <a href="profile.php" class="nav-item"><i class='bx bxs-user-circle'></i><span>Profile</span></a>
    </nav>

    <div class="modal-overlay" id="logoutModal">
        <div class="modal-content">
            <div style="font-size: 32px; margin-bottom: 10px;">🏍️</div>
            <div style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Logout MotorGuard?</div>
            <div style="font-size: 13px; color: #94a3b8; line-height: 1.4;">Are you sure you want to logout?</div>
            <div class="modal-btns">
                <button class="btn-confirm" onclick="window.location.href='logout.php'">YES, LOGOUT</button>
                <button class="btn-cancel" onclick="hideLogoutModal()">CANCEL</button>
            </div>
        </div>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
        import { getFirestore, doc, onSnapshot } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

        const firebaseConfig = {
            apiKey: "AIzaSyBSGpI30ZRL1i2x_r1mcUxfnrEVefxx4qs",
            authDomain: "motoguard-903ec.firebaseapp.com",
            projectId: "motoguard-903ec",
            storageBucket: "motoguard-903ec.firebasestorage.app",
            messagingSenderId: "256141999320",
            appId: "1:256141999320:web:7d44bfc7f31aa909482bad"
        };

        const app = initializeApp(firebaseConfig);
        const db = getFirestore(app);
        const imei = "867856037576599"; 
        
        const statusEl = document.getElementById('deviceStatus');
        const signalEl = document.getElementById('signalStatus');

        onSnapshot(doc(db, "devices", imei), (snapshot) => {
            if (snapshot.exists()) {
                const data = snapshot.data();
                const lastUpdateStr = data.last_update; 
                
                try {
                    // I-parse ang timestamp string mula sa Firebase
                    const lastUpdateDate = new Date(lastUpdateStr.replace(' at ', ' '));
                    const now = new Date();
                    const diff = now - lastUpdateDate;

                    // 45 seconds heartbeat threshold
                    if (diff < 45000) {
                        // DEVICE STATUS ACTIVE
                        statusEl.innerHTML = "<i class='bx bxs-check-shield'></i> Active";
                        statusEl.style.color = "var(--success)";
                        
                        // SIGNAL STATUS STRONG
                        signalEl.innerHTML = "<i class='bx bx-wifi' style='color: var(--primary);'></i> Strong";
                        signalEl.style.color = "var(--text)";
                    } else {
                        // DEVICE STATUS OFFLINE
                        statusEl.innerHTML = "<i class='bx bxs-x-circle'></i> Offline";
                        statusEl.style.color = "var(--accent)";
                        
                        // SIGNAL STATUS NO SIGNAL
                        signalEl.innerHTML = "<i class='bx bx-wifi-off'></i> No Signal";
                        signalEl.style.color = "var(--accent)";
                    }
                } catch (e) {
                    statusEl.innerHTML = "<i class='bx bxs-error-circle'></i> Offline";
                    signalEl.innerHTML = "<i class='bx bx-wifi-off'></i> No Signal";
                }
            }
        });

        // Modal Logic
        const modal = document.getElementById('logoutModal');
        window.showLogoutModal = () => modal.style.display = 'flex';
        window.hideLogoutModal = () => modal.style.display = 'none';
        window.onclick = (e) => { if (e.target == modal) hideLogoutModal(); }
    </script>
</body>
</html>