<?php
session_start();

// Protect page
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GoFinder — Dashboard with Live Map</title>
    <link rel="stylesheet" href="Dashboard.css">

    <!-- Leaflet (map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha384-somehash" crossorigin=""/>

    
</head>
<body>

<div class="app">
    <aside class="sidebar">
        <div class="brand">GoFinder</div>
        <nav class="nav">
            <a href="#">Dashboard</a>
            <a href="#">Route Finder</a>
            <a href="#">Vehicles</a>
            <a href="#">Navigation Map</a>
            <a href="#">Profile</a>
        </nav>

        <div style="margin-top:auto;font-size:13px;color:#cbd5e1">
            Logged in as<br>
            <strong><?php echo isset($_SESSION['user_name'])?htmlspecialchars($_SESSION['user_name']):'User'; ?></strong>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="welcome">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
            <div class="actions">
                <a class="btn" href="#" id="centerToMe">Center to my location</a>
                <a class="btn" href="logout.php">Logout</a>
            </div>
        </div>

        <div class="content">
            <div class="col-left">
                <div class="card" style="margin-bottom:12px">
                    <strong>Live Map</strong>
                    <div style="font-size:13px;color:var(--muted)">Shows real-time vehicle positions (simulated). Connect to backend for live data.</div>
                </div>
                <div id="map"></div>
            </div>

            <aside class="col-right">
                <div class="card">
                    <h3>Route Finder</h3>
                    <p style="margin:0 0 8px 0;color:var(--muted)">Quickly search start and destination. (UI only — integrate backend)</p>
                    <form id="routeForm">
                        <input id="start" placeholder="Start (or use current location)" style="width:100%;padding:8px;margin-bottom:6px;border-radius:8px;border:1px solid #eef2f7">
                        <input id="end" placeholder="Destination" style="width:100%;padding:8px;margin-bottom:6px;border-radius:8px;border:1px solid #eef2f7">
                        <button class="btn" style="width:100%" type="button" id="findRoute">Find Route</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Available Vehicles</h3>
                    <div class="vehicles-list" id="vehiclesList">
                        <!-- populated by JS -->
                    </div>
                </div>

                <div class="card">
                    <h3>Map Controls</h3>
                    <p style="margin:0;color:var(--muted)">Use the buttons to control the map. Replace simulated feed with your /api/vehicles endpoint to show real vehicles.</p>
                    <div style="display:flex;gap:8px;margin-top:8px">
                        <button class="btn" id="toggleFeed">Pause Feed</button>
                        <button class="btn" id="refreshFeed">Refresh Now</button>
                    </div>
                </div>

            </aside>
        </div>
    </main>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha384-somehash" crossorigin=""></script>

<script>
// ---------- Configuration ----------
const VEHICLE_FEED_URL = '/api/vehicles'; // expected JSON: [{id,lat,lng,type,route,status}] — replace with your real endpoint
const MAP_FALLBACK = {lat:14.5995, lng:120.9842, zoom:13}; // Manila as fallback

// ---------- Map Initialization ----------
const map = L.map('map', {zoomControl:true}).setView([MAP_FALLBACK.lat, MAP_FALLBACK.lng], MAP_FALLBACK.zoom);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker layer group
const vehiclesLayer = L.layerGroup().addTo(map);

// Store markers by id
const markers = {};
let feedRunning = true;

// Simulated dataset (used if no backend)
function generateSimulatedVehicles() {
    const base = [{lat:14.5995,lng:120.9842},{lat:14.6042,lng:120.9786},{lat:14.592, lng:120.977}];
    const types = ['Jeepney','Bus','PUV','Tricycle'];
    const out = [];
    for (let i=1;i<=8;i++){
        const p = base[Math.floor(Math.random()*base.length)];
        out.push({id:'veh_'+i, lat: p.lat + (Math.random()-0.5)/200, lng: p.lng + (Math.random()-0.5)/200, type: types[i%types.length], route: 'R'+(10+i), status: 'running'});
    }
    return out;
}

// Fetch vehicle feed (attempt real endpoint, fallback to simulation)
async function fetchVehicleFeed(){
    try{
        const res = await fetch(VEHICLE_FEED_URL, {cache: 'no-store'});
        if (!res.ok) throw new Error('No feed');
        const data = await res.json();
        return data;
    }catch(e){
        // fallback
        return generateSimulatedVehicles();
    }
}

// Update markers on map using feed
async function updateFeed(){
    const data = await fetchVehicleFeed();
    // Update list UI
    const list = document.getElementById('vehiclesList');
    list.innerHTML = '';

    // Move existing markers & add new ones
    const seen = new Set();
    data.forEach(v => {
        seen.add(v.id);
        const latlng = [v.lat, v.lng];
        if (markers[v.id]){
            markers[v.id].setLatLng(latlng);
        } else {
            const icon = L.divIcon({className:'veh-icon',html:`<div style="padding:6px;background:#0ea5a4;color:#fff;border-radius:8px;font-size:12px">${v.type[0]}</div>`,iconSize:[28,28]});
            const m = L.marker(latlng, {icon}).addTo(vehiclesLayer).bindPopup(`<strong>${v.type}</strong><br>Route: ${v.route}`);
            markers[v.id] = m;
        }

        // Vehicle list item
        const el = document.createElement('div');
        el.className = 'vehicle';
        el.innerHTML = `<div><strong>${v.type}</strong><div class="meta">${v.route} • ${v.status}</div></div><div><button onclick="focusVehicle('${v.id}')" style="background:transparent;border:0;color:var(--accent);cursor:pointer">View</button></div>`;
        list.appendChild(el);
    });

    // Remove markers not in feed
    Object.keys(markers).forEach(id => { if (!seen.has(id)){ vehiclesLayer.removeLayer(markers[id]); delete markers[id]; } });
}

function focusVehicle(id){
    const m = markers[id];
    if (m){ map.flyTo(m.getLatLng(), 16, {duration:0.8}); m.openPopup(); }
}

// Auto refresh
let feedInterval = setInterval(()=>{ if(feedRunning) updateFeed(); }, 4000);
updateFeed();

// Controls
document.getElementById('toggleFeed').onclick = function(){ feedRunning = !feedRunning; this.textContent = feedRunning? 'Pause Feed' : 'Resume Feed'; };
document.getElementById('refreshFeed').onclick = () => updateFeed();

// Center to user
document.getElementById('centerToMe').onclick = () => {
    if (!navigator.geolocation) return alert('Geolocation not supported');
    navigator.geolocation.getCurrentPosition(pos => { map.flyTo([pos.coords.latitude,pos.coords.longitude],15); }, err=>alert('Unable to get location'));
};

// Route finder (UI only — sample)
document.getElementById('findRoute').onclick = async function(){
    const s = document.getElementById('start').value;
    const e = document.getElementById('end').value;
    if (!s || !e) return alert('Enter start and destination');
    // Here you would call your route API (e.g. /api/route?start=...&end=...)
    alert('Route search is UI-only in this demo. Integrate your routing API to show results on the map.');
};

// Simple cleanup when leaving
window.addEventListener('beforeunload', ()=>{ clearInterval(feedInterval); });

</script>

</body>
</html>