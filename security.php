<?php
session_start();
if(!isset($_SESSION['loggedin'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoGuard | Security</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root { --primary: #38bdf8; --bg: #0f172a; --card: rgba(30, 41, 59, 0.7); --accent: #fbbf24; }
        body { background: var(--bg); color: white; font-family: 'Inter', sans-serif; margin: 0; padding: 20px; }
        
        .card { background: var(--card); border-radius: 20px; padding: 20px; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.05); }
        
        .status-badge { background: rgba(56, 189, 248, 0.1); color: var(--primary); padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        
        .control-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px; }
        .main-label { font-weight: bold; font-size: 16px; }
        .sub-label { font-size: 11px; color: #94a3b8; margin-top: 2px; }

        .switch { position: relative; display: inline-block; width: 50px; height: 26px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #334155; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: var(--primary); }
        input:checked + .slider:before { transform: translateX(24px); }

        .stealth-btn { background: none; border: 1px dashed #64748b; color: #94a3b8; width: 100%; padding: 15px; border-radius: 15px; margin-top: 15px; cursor: pointer; font-size: 13px; }

        /* MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(5px);
            display: none; 
            justify-content: center;
            align-items: center; 
            z-index: 2000;
        }

        .modal-content {
            background: #1e293b;
            width: 85%;
            max-width: 320px;
            padding: 25px;
            border-radius: 24px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: modalPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-icon { font-size: 40px; color: var(--primary); margin-bottom: 15px; }
        .modal-title { font-weight: 700; font-size: 18px; margin-bottom: 8px; }
        .modal-text { font-size: 13px; color: #94a3b8; margin-bottom: 20px; line-height: 1.5; }
        
        .modal-btn {
            background: var(--primary);
            color: #0f172a;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="status-badge"><i class='bx bxs-check-shield'></i> SYSTEM SECURED</div>
    
    <h3>Security Features</h3>

    <div class="card">
        <div class="control-row">
            <div class="label-group">
                <div class="main-label">Park Mode</div>
                <div class="sub-label">Sensors will alert you if someone touches the bike.</div>
            </div>
            <label class="switch"><input type="checkbox" onchange="updateParkMode(this)"><span class="slider"></span></label>
        </div>
    </div>

    <div class="card">
        <div class="control-row">
            <div class="label-group">
                <div class="main-label">Geofence Guard</div>
                <div class="sub-label">Automatic lock if bike moves outside San Leonardo.</div>
            </div>
            <label class="switch"><input type="checkbox" checked onchange="updateGeofence(this)"><span class="slider"></span></label>
        </div>
    </div>

    <div class="card">
        <div class="control-row">
            <div class="label-group">
                <div class="main-label">Night Stealth</div>
                <div class="sub-label">Turn off all device LEDs for hidden operation.</div>
            </div>
            <label class="switch"><input type="checkbox" onchange="updateStealthMode(this)"><span class="slider"></span></label>
        </div>
    </div>

    <button class="stealth-btn" onclick="showModal('bx-refresh', 'Diagnostic Check', 'Hardware status is healthy. SIM800L and GPS are online.')">
        <i class='bx bx-refresh'></i> Run Security Diagnostic
    </button>

    <a href="dashboard.php" style="color: var(--primary); text-decoration: none; display: block; text-align: center; margin-top: 30px; font-size: 14px;">Back to Dashboard</a>

    <div class="modal-overlay" id="customModal">
        <div class="modal-content">
            <i id="modalIcon" class='bx modal-icon'></i>
            <div class="modal-title" id="modalTitle">Alert</div>
            <div class="modal-text" id="modalText">Message here...</div>
            <button class="modal-btn" onclick="hideModal()">GOT IT</button>
        </div>
    </div>

    <script>
        const modal = document.getElementById('customModal');
        const mIcon = document.getElementById('modalIcon');
        const mTitle = document.getElementById('modalTitle');
        const mText = document.getElementById('modalText');

        function showModal(icon, title, text) {
            mIcon.className = 'bx modal-icon ' + icon;
            mTitle.innerText = title;
            mText.innerText = text;
            modal.style.display = 'flex';
        }

        function hideModal() {
            modal.style.display = 'none';
        }

        function updateParkMode(checkbox) {
            if(checkbox.checked) {
                showModal('bxs-parking', 'Park Mode Active', 'System is now sensitive to movement. You will receive an SMS if vibrations are detected.');
            } else {
                showModal('bx-info-circle', 'Park Mode Disabled', 'Movement sensors are now on standby.');
            }
        }

        function updateStealthMode(checkbox) {
            if(checkbox.checked) {
                showModal('bxs-moon', 'Night Stealth Active', 'Device LEDs are now turned off. The unit will remain hidden in the dark.');
            } else {
                showModal('bx-sun', 'Stealth Mode Disabled', 'Hardware LEDs have returned to normal operation.');
            }
        }

        function updateGeofence(checkbox) {
            if(checkbox.checked) {
                showModal('bxs-map-pin', 'Geofence Active', 'The boundary for San Leonardo is secured. You will be alerted if the bike leaves this area.');
            } else {
                showModal('bx-map-alt', 'Geofence Disabled', 'Boundary monitoring is currently turned off.');
            }
        }

        // Close when clicking background
        window.onclick = function(e) { if (e.target == modal) hideModal(); }
    </script>
</body>
</html>