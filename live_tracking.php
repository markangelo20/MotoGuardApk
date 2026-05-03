<?php
session_start();
if(!isset($_SESSION['loggedin'])){ header("Location: login.php"); exit(); }
// Default session settings (back-up lang ito, Firestore ang main source)
if(!isset($_SESSION['geofence'])){
    $_SESSION['geofence'] = ['lat' => 15.4000, 'lng' => 120.9614, 'radius' => 150, 'active' => false];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MotorGuard Live Tracking</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #38bdf8;
            --danger: #ef4444;
            --success: #10b981;
            --bg: #0f172a;
            --panel-bg: rgba(30, 41, 59, 0.95);
            --border: rgba(255, 255, 255, 0.1);
        }

        body { 
            margin: 0; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            background: var(--bg); 
            color: white; 
            overflow: hidden; 
        }
        
        .header-bar {
            padding: 15px 20px;
            background: var(--bg);
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1001;
        }

        .btn-back {
            display: flex; align-items: center; gap: 8px;
            color: var(--primary); text-decoration: none;
            font-weight: 600; font-size: 13px; transition: 0.3s;
        }
        .btn-back:hover { opacity: 0.8; transform: translateX(-3px); }

        #map { height: 55vh; width: 100%; transition: all 0.5s ease; z-index: 1; }
        
        .map-toggler {
            position: absolute; top: 80px; right: 20px; z-index: 1001;
            background: var(--panel-bg); border: 1px solid var(--border);
            padding: 5px; border-radius: 16px; backdrop-filter: blur(10px);
            display: flex; flex-direction: column; gap: 5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .map-toggler button {
            padding: 10px; border-radius: 12px; background: transparent;
            color: #94a3b8; cursor: pointer; border: none; font-size: 20px;
            transition: 0.3s; width: 45px; height: 45px;
        }
        .map-toggler button.active { background: var(--primary); color: #0f172a; box-shadow: 0 0 10px rgba(56, 189, 248, 0.4); }

        .panel { 
            position: fixed; bottom: 0; width: 100%; 
            background: var(--panel-bg); padding: 20px; box-sizing: border-box; 
            border-top: 1px solid var(--border); z-index: 1000; 
            border-radius: 30px 30px 0 0; backdrop-filter: blur(15px);
            box-shadow: 0 -10px 40px rgba(0,0,0,0.6);
            animation: panelSlideUp 0.7s cubic-bezier(0.19, 1, 0.22, 1);
        }
        @keyframes panelSlideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }

        .stats-bar {
            display: flex; justify-content: space-between;
            font-size: 12px; color: #94a3b8; margin-bottom: 15px;
            background: rgba(0,0,0,0.3); padding: 12px 18px; border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .range-box {
            background: rgba(255,255,255,0.03); padding: 15px; border-radius: 18px; 
            margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.05);
            display: none; animation: fadeIn 0.4s ease;
        }

        .btn-row { display: flex; gap: 12px; margin-top: 12px; }
        
        button { 
            flex: 1; padding: 15px; border: none; border-radius: 16px; 
            font-weight: 700; font-size: 12px; cursor: pointer; 
            display: flex; align-items: center; justify-content: center;
            gap: 10px; text-transform: uppercase; letter-spacing: 0.5px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        button:disabled { opacity: 0.3; cursor: not-allowed; filter: grayscale(0.8); }
        button:active:not(:disabled) { transform: scale(0.92); }
        button:hover:not(:disabled) { transform: translateY(-2px); filter: brightness(1.15); }

        .btn-blue { background: var(--primary); color: #0f172a; box-shadow: 0 4px 15px rgba(56, 189, 248, 0.2); }
        .btn-red { background: var(--danger); color: white; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.2); }
        .btn-gray { background: #334155; color: white; }

        @keyframes circle-pulse {
            0% { stroke-opacity: 1; stroke-width: 2; }
            50% { stroke-opacity: 0.4; stroke-width: 8; }
            100% { stroke-opacity: 1; stroke-width: 2; }
        }
        .geofence-active { animation: circle-pulse 2s infinite ease-in-out; }

        #toast { 
            position: fixed; top: 25px; left: 50%; transform: translateX(-50%); 
            background: rgba(15, 23, 42, 0.98); border: 1px solid var(--primary); 
            padding: 12px 28px; border-radius: 50px; z-index: 9999; 
            display: none; font-size: 13px; font-weight: 700;
            box-shadow: 0 15px 30px rgba(0,0,0,0.4); animation: slideDown 0.4s ease;
            text-align: center; min-width: 200px;
        }
        @keyframes slideDown { from { top: -50px; opacity: 0; } to { top: 25px; opacity: 1; } }
    </style>
</head>
<body>

    <div id="toast"></div>

    <div class="map-toggler">
        <button id="darkBtn" class="active" onclick="setMapMode('dark')"><i class='bx bxs-moon'></i></button>
        <button id="lightBtn" onclick="setMapMode('light')"><i class='bx bxs-sun'></i></button>
    </div>

    <div class="header-bar">
        <a href="dashboard.php" class="btn-back">
            <i class='bx bx-left-arrow-alt' style="font-size: 24px;"></i> BACK TO DASHBOARD
        </a>
    </div>

    <div id="map"></div>
    
    <div class="panel">
        <div class="stats-bar">
            <span><i class='bx bx-target-lock'></i> Geofence: <b id="geoDist">0 m</b></span>
            <span><i class='bx bx-navigation'></i> Travel: <b id="travelDist">0 m</b></span>
        </div>

        <div id="rangeBox" class="range-box">
            <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:10px; font-weight: 600;">
                <span>Boundary Radius</span> 
                <span><b id="rVal" style="color:var(--primary)"><?= $_SESSION['geofence']['radius'] ?></b> meters</span>
            </div>
            <input type="range" id="radius" min="10" max="500" value="<?= $_SESSION['geofence']['radius'] ?>" style="width:100%; accent-color:var(--primary); cursor: pointer;">
        </div>

        <div class="btn-row">
            <button id="startBtn" class="btn-blue" onclick="startTracking()">
                <i class='bx bx-play-circle'></i> Start Tracking
            </button>
            <button id="stopBtn" class="btn-red" onclick="stopTracking()" disabled>
                <i class='bx bx-stop-circle'></i> Stop Tracking
            </button>
        </div>

        <div class="btn-row">
            <button id="geoBtn" class="btn-blue" onclick="setGeofence()">
                <i class='bx bx-shield-quarter'></i> Set Geofence
            </button>
            <button id="killBtn" class="btn-gray" onclick="toggleEngine()">
                <i class='bx bx-power-off'></i> Kill Switch
            </button>
            <button id="removeGeoBtn" class="btn-red" style="flex:0.35" onclick="removeGeofence()" disabled>
                Remove Geofence
            </button>
        </div>
    </div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
    import { getFirestore, doc, onSnapshot, updateDoc } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBSGpI30ZRL1i2x_r1mcUxfnrEVefxx4qs",
        authDomain: "motoguard-903ec.firebaseapp.com",
        projectId: "motoguard-903ec",
        storageBucket: "motoguard-903ec.firebasestorage.app",
        messagingSenderId: "256141999320",
        appId: "1:256141999320:web:7d44bfc7f31aa909482bad",
        measurementId: "G-0TD5YR7VGL"
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);
    const imei = "867856037576599"; 
    const motorRef = doc(db, "devices", imei);

    // --- GLOBAL VARIABLES ---
    let geo = <?= json_encode($_SESSION['geofence']) ?>;
    let tracking = false, circle = null, engineKilled = false;
    let lastLat = geo.lat, lastLng = geo.lng;
    let path = [], totalDistance = 0;

    // --- INITIALIZE MAP ---
    let map = L.map('map', { zoomControl: false, attributionControl: false }).setView([lastLat, lastLng], 16);
    const darkTiles = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png');
    const lightTiles = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
    darkTiles.addTo(map);

    let vehicle = L.marker([lastLat, lastLng], { 
        icon: L.divIcon({ html:"<div id='vehicle-icon' style='color:#38bdf8; font-size:32px; filter: drop-shadow(0 0 8px rgba(56,189,248,0.8)); transition: 0.5s;'>➤</div>", className:"" }) 
    }).addTo(map);

    let line = L.polyline([], {color:"#38bdf8", weight:6, opacity:0.8, lineCap:'round'}).addTo(map);

    // --- FIREBASE REAL-TIME LISTENER ---
    onSnapshot(motorRef, (doc) => {
        if (doc.exists()) {
            const data = doc.data();
            updatePosition(data.latitude, data.longitude);
            
            // Real-time Sync for Engine Status
            engineKilled = !data.engine_status;
            updateKillUI();

            // Real-time Sync for Geofence (para kahit sa ibang phone i-set, makikita rito)
            if(data.geofence_active && !circle) {
                geo.active = true;
                geo.lat = data.geofence_lat;
                geo.lng = data.geofence_lng;
                geo.radius = data.geofence_radius;
                drawCircle();
                document.getElementById('removeGeoBtn').disabled = false;
            } else if (!data.geofence_active && circle) {
                removeGeofenceLocal();
            }
        }
    });

    // --- EXPOSE FUNCTIONS TO WINDOW ---
    window.setMapMode = (mode) => {
        if(mode === 'dark') {
            map.removeLayer(lightTiles); darkTiles.addTo(map);
            document.getElementById('darkBtn').classList.add('active');
            document.getElementById('lightBtn').classList.remove('active');
        } else {
            map.removeLayer(darkTiles); lightTiles.addTo(map);
            document.getElementById('lightBtn').classList.add('active');
            document.getElementById('darkBtn').classList.remove('active');
        }
    };

    window.startTracking = () => {
        tracking = true; path = []; totalDistance = 0; line.setLatLngs([]);
        document.getElementById('startBtn').disabled = true;
        document.getElementById('stopBtn').disabled = false;
        showAlert("TRACKING SYSTEM INITIALIZED");
        map.flyTo([lastLat, lastLng], 18, { duration: 1.5 });
    };

    window.stopTracking = () => {
        tracking = false;
        document.getElementById('startBtn').disabled = false;
        document.getElementById('stopBtn').disabled = true;
        if(path.length > 1) map.flyToBounds(L.polyline(path).getBounds(), { padding: [60, 60], duration: 1.5 });
        showAlert("🏁 TRACKING SESSION ENDED");
    };

    window.toggleEngine = async () => {
        const currentEngineStatus = !engineKilled;
        const targetStatus = !currentEngineStatus; 
        try {
            await updateDoc(motorRef, { engine_status: targetStatus });
            showAlert(targetStatus ? "ENGINE RESTORED" : "🔌 ENGINE KILLED");
        } catch (e) {
            showAlert("DB ERROR: Check Connection");
        }
    };

    window.setGeofence = async () => {
        geo.active = true; geo.lat = lastLat; geo.lng = lastLng; 
        document.getElementById('removeGeoBtn').disabled = false;
        drawCircle(); 
        
        // Save Geofence to Firebase
        try {
            await updateDoc(motorRef, {
                geofence_active: true,
                geofence_lat: lastLat,
                geofence_lng: lastLng,
                geofence_radius: geo.radius
            });
            showAlert("🛡️ GEOFENCE SECURELY SET & SAVED"); 
        } catch (e) {
            showAlert("❌ FIREBASE SAVE FAILED");
        }
    };

    window.removeGeofence = async () => {
        try {
            await updateDoc(motorRef, { geofence_active: false });
            removeGeofenceLocal();
            showAlert("🗑️ GEOFENCE REMOVED"); 
        } catch (e) {
            showAlert("❌ REMOVE FAILED");
        }
    };

    function removeGeofenceLocal() {
        geo.active = false; 
        if(circle) map.removeLayer(circle); 
        circle = null; 
        document.getElementById("rangeBox").style.display="none"; 
        document.getElementById('removeGeoBtn').disabled = true;
        document.getElementById("geoDist").innerText = "0 m";
    }

    // --- INTERNAL HELPERS ---
    function updatePosition(lat, lng){
        lastLat = lat; lastLng = lng;
        vehicle.setLatLng([lat, lng]);
        
        if(tracking){
            if(path.length === 0 || map.distance(path[path.length-1], [lat, lng]) > 3){
                if(path.length > 0) totalDistance += map.distance(path[path.length-1], [lat, lng]);
                document.getElementById("travelDist").innerText = totalDistance < 1000 ? Math.round(totalDistance)+" m" : (totalDistance/1000).toFixed(2)+" km";
                path.push([lat, lng]);
                line.setLatLngs(path);
                map.panTo([lat, lng]);
            }
        }

        if(circle && geo.active){
            let dist = map.distance([lat, lng], [geo.lat, geo.lng]);
            document.getElementById("geoDist").innerText = dist < 1000 ? Math.round(dist)+" m" : (dist/1000).toFixed(2)+" km";
            
            // Automatic Engine Kill if Breach detected
            if(dist > geo.radius && !engineKilled) triggerKill();
        }
    }

    function drawCircle(){ 
        if(circle) map.removeLayer(circle); 
        circle = L.circle([geo.lat, geo.lng], {
            radius: geo.radius, color: engineKilled ? "#ef4444" : "#10b981", 
            weight: 2, fillColor: engineKilled ? "#ef4444" : "#10b981", fillOpacity: 0.15,
            className: 'geofence-active' 
        }).addTo(map); 
        document.getElementById("rangeBox").style.display = "block"; 
    }

    async function triggerKill(){ 
        engineKilled = true; 
        updateKillUI();
        showAlert("⚠️ ALERT: GEOFENCE BREACH!"); 
        await updateDoc(motorRef, { engine_status: false }); 
    }

    function updateKillUI(){
        let kBtn = document.getElementById("killBtn");
        if(engineKilled){
            kBtn.classList.replace("btn-gray","btn-red");
            kBtn.innerHTML = "<i class='bx bx-refresh-circle'></i> RESTORE";
            if(circle) circle.setStyle({color: "#ef4444", fillColor: "#ef4444"});
        } else {
            kBtn.classList.replace("btn-red","btn-gray");
            kBtn.innerHTML = "<i class='bx bx-power-off'></i> KILL SWITCH";
            if(circle) circle.setStyle({color: "#10b981", fillColor: "#10b981"});
        }
    }

    function showAlert(msg){ 
        let t=document.getElementById('toast'); t.innerText=msg; 
        t.style.display='block'; setTimeout(()=>t.style.display='none', 3000); 
    }

    document.getElementById("radius").oninput = function(){ 
        geo.radius = parseInt(this.value); 
        document.getElementById("rVal").innerText = geo.radius; 
        if(circle) circle.setRadius(geo.radius); 
    };

    // Update Firebase when radius slider is released
    document.getElementById("radius").onchange = async function(){
        if(geo.active) {
            await updateDoc(motorRef, { geofence_radius: geo.radius });
        }
    };

</script>

</body>
</html>