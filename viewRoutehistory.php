<?php
session_start();
if(!isset($_SESSION['loggedin'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MotorGuard | Route Analytics</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #38bdf8;
            --bg: #0b0f1a;
            --sidebar-bg: rgba(15, 23, 42, 0.9);
            --card-bg: rgba(30, 41, 59, 0.5);
            --text: #f8fafc;
            --accent: #ef4444;
        }

        body, html { 
            margin: 0; padding: 0; height: 100%; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg); color: var(--text);
            overflow: hidden;
        }

        .app-wrapper { display: flex; height: 100vh; width: 100vw; }

        .sidebar {
            width: 400px;
            background: var(--sidebar-bg);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.05);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: 0.3s;
        }

        #map { flex-grow: 1; height: 100%; background: #111; }

        .sidebar-header { padding: 25px; background: rgba(0,0,0,0.2); }

        .back-link {
            text-decoration: none; color: var(--primary);
            display: flex; align-items: center; gap: 8px;
            font-size: 14px; font-weight: 600; margin-bottom: 20px;
        }

        .stats-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

        .mini-stat {
            background: var(--card-bg); padding: 15px;
            border-radius: 16px; border: 1px solid rgba(255,255,255,0.05);
            text-align: center;
        }

        .mini-stat i { color: var(--primary); font-size: 20px; }
        .mini-stat div { font-size: 18px; font-weight: 800; margin: 4px 0; }
        .mini-stat span { font-size: 10px; color: #94a3b8; text-transform: uppercase; }

        .trip-list { flex-grow: 1; overflow-y: auto; padding: 20px; padding-bottom: 100px; }
        .trip-list::-webkit-scrollbar { width: 5px; }
        .trip-list::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        .trip-card {
            background: var(--card-bg); padding: 16px;
            border-radius: 18px; border: 1px solid rgba(255,255,255,0.03);
            margin-bottom: 12px; cursor: pointer; transition: 0.2s;
            display: flex; justify-content: space-between; align-items: center;
        }

        .trip-card:hover { background: rgba(56, 189, 248, 0.1); transform: translateX(5px); }
        .trip-card.active { border: 1px solid var(--primary); background: rgba(56, 189, 248, 0.15); }

        .trip-info h4 { margin: 0; font-size: 14px; color: var(--text); }
        .trip-info p { margin: 4px 0 0; font-size: 11px; color: #94a3b8; }

        .floating-controls {
            position: absolute; bottom: 30px; right: 30px;
            background: #1e293b; padding: 20px; border-radius: 24px;
            width: 300px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            z-index: 2000; display: none;
            border: 1px solid rgba(255,255,255,0.1);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .btn-play {
            width: 100%; padding: 12px; border-radius: 12px; border: none;
            background: var(--primary); color: var(--bg); font-weight: 700;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        .btn-del {
            background: transparent; color: var(--accent); border: none;
            font-size: 12px; cursor: pointer; margin-top: 15px; width: 100%;
        }

        @media (max-width: 850px) {
            .app-wrapper { flex-direction: column; }
            .sidebar { width: 100%; height: 50%; order: 2; border-right: none; }
            #map { height: 50%; order: 1; }
            .floating-controls { left: 50%; transform: translateX(-50%); width: 85%; }
        }
    </style>
</head>
<body>

    <div class="app-wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="back-link"><i class='bx bx-left-arrow-alt'></i> Dashboard</a>
                <h2 style="font-size: 20px; margin: 0 0 20px 0;">Route Analytics</h2>
                
                <div class="stats-row">
                    <div class="mini-stat">
                        <i class='bx bx-map-alt'></i>
                        <div id="totalTrips">0</div>
                        <span>Trips</span>
                    </div>
                    <div class="mini-stat">
                        <i class='bx bx-tachometer'></i>
                        <div id="totalDist">0.0</div>
                        <span>Total KM</span>
                    </div>
                </div>
            </div>
            <div class="trip-list" id="tripList"></div>
        </div>
        <div id="map"></div>
    </div>

    <div id="controls" class="floating-controls">
        <div style="text-align: center; margin-bottom: 15px;">
            <div id="tripLabel" style="font-weight: 700; color: var(--primary);">Trip #0</div>
            <div id="tripDate" style="font-size: 11px; color: #94a3b8;">-- -- --</div>
        </div>
        <button class="btn-play" onclick="playRoute()"><i class='bx bx-play-circle'></i> START REPLAY</button>
        <button class="btn-del" id="deleteBtn"><i class='bx bx-trash'></i> Delete Record</button>
        <button class="btn-del" style="color: #94a3b8; margin-top: 5px;" onclick="closeControls()">Close Panel</button>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-app.js";
        import { getFirestore, collection, query, where, getDocs, deleteDoc, doc } from "https://www.gstatic.com/firebasejs/10.0.0/firebase-firestore.js";

        const firebaseConfig = {
            apiKey: "PASTE_YOUR_API_KEY_HERE",
            authDomain: "motoguard-903ec.firebaseapp.com",
            projectId: "motoguard-903ec",
            storageBucket: "motoguard-903ec.appspot.com",
            messagingSenderId: "114004786032778733085",
            appId: "PASTE_YOUR_APP_ID_HERE"
        };

        const app = initializeApp(firebaseConfig);
        const db = getFirestore(app);

        // Map Setup
        let map = L.map('map', { zoomControl: false }).setView([15.400, 120.961], 14);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        let pathLine = L.polyline([], { color: '#38bdf8', weight: 4, opacity: 0.8 }).addTo(map);
        let bikeMarker = L.marker([0,0], {
            icon: L.divIcon({
                html: '<i class="bx bxs-navigation" style="color: #38bdf8; font-size: 24px; transform: rotate(45deg); filter: drop-shadow(0 0 5px #38bdf8);"></i>',
                className: 'custom-marker'
            })
        }).addTo(map);

        let playTimer = null;
        let activeDocId = null;

        async function loadTripsFromFirebase() {
            const listDiv = document.getElementById("tripList");
            listDiv.innerHTML = "<div style='text-align:center; padding:20px;'>Loading logs...</div>";
            
            try {
                // I-fetch ang lahat ng logs base sa Device ID mo
                const q = query(collection(db, "route_history"), where("device_id", "==", "867856037576599"));
                const querySnapshot = await getDocs(q);
                
                let trips = [];
                querySnapshot.forEach((doc) => {
                    trips.push({ id: doc.id, ...doc.data() });
                });

                // 1. I-calculate ang Total Distance KM
                let totalDistance = 0;
                if (trips.length > 1) {
                    for (let i = 0; i < trips.length - 1; i++) {
                        const p1 = L.latLng(trips[i].latitude, trips[i].longitude);
                        const p2 = L.latLng(trips[i+1].latitude, trips[i+1].longitude);
                        totalDistance += p1.distanceTo(p2); 
                    }
                }
                document.getElementById("totalDist").innerText = (totalDistance / 1000).toFixed(2);
                document.getElementById("totalTrips").innerText = trips.length;

                // 2. I-display ang listahan ng logs
                listDiv.innerHTML = "";
                trips.forEach((trip, index) => {
                    let card = document.createElement("div");
                    card.className = "trip-card";
                    card.innerHTML = `
                        <div class="trip-info">
                            <h4>Log Entry #${index + 1}</h4>
                            <p><i class='bx bx-map-pin'></i> Lat: ${trip.latitude.toFixed(4)}, Lng: ${trip.longitude.toFixed(4)}</p>
                        </div>
                        <i class='bx bx-chevron-right' style='color:var(--primary)'></i>
                    `;
                    card.onclick = () => selectTrip(trip);
                    listDiv.appendChild(card);
                });
            } catch (error) {
                console.error("Error loading trips:", error);
                listDiv.innerHTML = "Error loading data.";
            }
        }

        function selectTrip(trip) {
            stopReplay();
            activeDocId = trip.id;
            
            const point = [trip.latitude, trip.longitude];
            
            pathLine.setLatLngs([point]); 
            bikeMarker.setLatLng(point);
            map.setView(point, 17);
            
            document.getElementById("controls").style.display = "block";
            document.getElementById("tripLabel").innerText = "Log ID: " + trip.id.substring(0,6);
            document.getElementById("tripDate").innerText = "Location Verified";
        }

        window.playRoute = function() {
            alert("Replay feature works best when multiple points are grouped. Showing static location.");
        };

        window.stopReplay = function() { clearInterval(playTimer); };
        
        window.closeControls = function() { 
            document.getElementById("controls").style.display = "none"; 
        };

        document.getElementById("deleteBtn").onclick = async function() {
            if(confirm("Delete this log from Firestore?")) {
                await deleteDoc(doc(db, "route_history", activeDocId));
                location.reload();
            }
        };

        loadTripsFromFirebase();
    </script>
</body>
</html>