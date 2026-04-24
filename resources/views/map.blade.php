<!DOCTYPE html>
<html>
<head>
    <title>Map Marker App</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        #map { height: 100vh; width: 100%; }

        #modal {
            display: none;
            position: fixed;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            z-index: 1000;
            border-radius: 8px;
        }

        #errorMsg { 
            color: red; 
            font-size: 12px; 
            margin-top: 6px; /* ✅ spacing added */
        }

        #overlay {
            display:none;
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background: rgba(0,0,0,0.3);
            z-index: 999;
        }
    </style>
</head>
<body>

<input type="text" id="searchInput" placeholder="Search marker..."
    onkeyup="handleSearchKey(event)"
    style="position:absolute; top:10px; left:50%; transform:translateX(-50%);
    padding:8px; width:250px; z-index:1000; border-radius:5px; border:1px solid #ccc;">    

<div id="map"></div>

<div id="overlay" onclick="closeModal()"></div>

<div id="modal">
    <h4>Add Marker</h4>

    <!-- ✅ added oninput -->
    <input type="text" id="labelInput" placeholder="Enter label" oninput="clearError()">

    <div id="errorMsg"></div>

    <br><br>

    <button onclick="saveMarker()" id="saveBtn">Save</button>
    <button onclick="closeModal()">Cancel</button>
</div>

<script>
let map;
let clickedLat = null;
let clickedLng = null;
let isSaving = false;
let activeInfoWindow = null;
let markerMap = {};
let markerDataMap = {};

function initMap() {
    const defaultLocation = { lat: 51.5074, lng: -0.1278 };

    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 5,
        center: defaultLocation,
    });

    loadMarkers();

    map.addListener("click", function (e) {
        clickedLat = e.latLng.lat();
        clickedLng = e.latLng.lng();
        openModal();
    });

    document.addEventListener("keydown", function(e){
        if(e.key === "Escape") closeModal();
    });
}

function openModal() {
    document.getElementById("modal").style.display = "block";
    document.getElementById("overlay").style.display = "block";
    document.getElementById("labelInput").value = "";
    document.getElementById("errorMsg").innerText = "";
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
    document.getElementById("overlay").style.display = "none";
}

// ✅ NEW FUNCTION (remove error while typing)
function clearError() {
    document.getElementById("errorMsg").innerText = "";
}

function saveMarker() {
    if (isSaving) return;

    const label = document.getElementById("labelInput").value.trim();
    const error = document.getElementById("errorMsg");

    if (label === "") {
        error.innerText = "Label is required";
        return;
    }

    error.innerText = "";
    isSaving = true;

    fetch('/api/markers', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            latitude: clickedLat,
            longitude: clickedLng,
            label: label
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.status) {
            addMarker(res.data);
            closeModal();
        } else {
            error.innerText = res.message;
        }
    })
    .catch(() => {
        error.innerText = "Something went wrong";
    })
    .finally(() => {
        isSaving = false;
    });
}

function loadMarkers() {
    fetch('/api/markers')
        .then(res => res.json())
        .then(res => {
            if (res.status) {
                res.data.forEach(m => addMarker(m));
            }
        });
}

function handleSearchKey() {
    filterMarkers();
}

function addMarker(data) {
    const marker = new google.maps.Marker({
        position: {
            lat: parseFloat(data.latitude),
            lng: parseFloat(data.longitude)
        },
        map: map,
    });

    markerMap[data.id] = marker;
    markerDataMap[data.id] = data;

    const info = new google.maps.InfoWindow({
        content: `
            <div style="font-family:Arial; min-width:180px;">
                <div style="font-weight:bold; margin-bottom:8px;">
                    ${data.label}
                </div>

                <div style="font-size:12px; margin-bottom:10px;">
                    <b>Lat:</b> ${parseFloat(data.latitude).toFixed(5)}<br>
                    <b>Lng:</b> ${parseFloat(data.longitude).toFixed(5)}
                </div>

                <div style="text-align:center;">
                    <button onclick="handleDelete(${data.id})"
                        style="padding:5px 10px; background:#e74c3c; color:white; border:none; border-radius:4px; margin-right:5px;">
                        Delete
                    </button>

                    <button onclick="closeInfoWindow()"
                        style="padding:5px 10px; background:#bdc3c7; border:none; border-radius:4px;">
                        Cancel
                    </button>
                </div>
            </div>
        `
    });

    marker.addListener("click", function () {
        if (activeInfoWindow) activeInfoWindow.close();
        info.open(map, marker);
        activeInfoWindow = info;
    });
}

function filterMarkers() {
    const search = document.getElementById("searchInput").value.toLowerCase();

    Object.keys(markerMap).forEach(id => {
        const marker = markerMap[id];
        const data = markerDataMap[id];

        if (data.label.toLowerCase().includes(search)) {
            marker.setMap(map);
        } else {
            marker.setMap(null);
        }
    });
}

function handleDelete(id) {
    fetch(`/api/markers/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(res => res.json())
    .then(res => {
        if (res.status) {
            if (markerMap[id]) {
                markerMap[id].setMap(null);
                delete markerMap[id];
            }
            closeInfoWindow();
        }
    })
    .catch(() => {
        alert("Delete failed");
    });
}

function closeInfoWindow() {
    if (activeInfoWindow) {
        activeInfoWindow.close();
        activeInfoWindow = null;
    }
}
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAoZ5H7jaisuzFmopvAGeIIT9alhsKo3R8&callback=initMap" async defer></script>

</body>
</html>