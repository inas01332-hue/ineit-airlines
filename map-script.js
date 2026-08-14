// Wait for Leaflet to be ready before initializing
let map;
let tileLayer;
let flightData = [];
let mapLayers = []; // Stores references to markers and polylines
let activeAnimations = []; // Stores references to active animated markers
let currentTab = 'all';
let searchFilter = '';

// City coordinates cache to speed up loading
const airportCodes = {
    'dubai': 'DXB',
    'adissababa': 'ADD',
    'addis ababa': 'ADD',
    'ethiopia': 'ADD',
    'london': 'LHR',
    'gondar': 'GDQ',
    'hawasa': 'AWA',
    'china': 'PEK'
};

const defaultCities = {
    'dubai':       [25.2048, 55.2708],
    'adissababa':  [9.0300,  38.7400],
    'addis ababa': [9.0300,  38.7400],
    'ethiopia':    [9.145,   40.489],
    'london':      [51.5074, -0.1278],
    'gondar':      [12.6000, 37.4667],
    'hawasa':      [7.0500,  38.4667],
    'china':       [35.8617, 104.1954]
};

// Local storage coordinate cache
const cachedCities = JSON.parse(localStorage.getItem('ineit_cities') || '{}');
const cities = { ...defaultCities, ...cachedCities };

function saveCityCache() {
    localStorage.setItem('ineit_cities', JSON.stringify(cachedCities));
}

// Calculate bearing between two points to orient the plane icon
function getBearing(startLat, startLng, endLat, endLng) {
    const dLng = (endLng - startLng) * Math.PI / 180;
    const lat1 = startLat * Math.PI / 180;
    const lat2 = endLat * Math.PI / 180;
    const y = Math.sin(dLng) * Math.cos(lat2);
    const x = Math.cos(lat1) * Math.sin(lat2) - Math.sin(lat1) * Math.cos(lat2) * Math.cos(dLng);
    let brng = Math.atan2(y, x) * 180 / Math.PI;
    return (brng + 360) % 360;
}

// Helper to get airport codes
function getAirportCode(city) {
    const clean = (city || '').toLowerCase().trim();
    if (airportCodes[clean]) return airportCodes[clean];
    if (clean.includes('addis')) return 'ADD';
    if (clean.includes('gondar')) return 'GDQ';
    if (clean.includes('hawasa') || clean.includes('hawassa')) return 'AWA';
    return clean.slice(0, 3).toUpperCase();
}

function initMap() {
    if (typeof L === 'undefined') {
        setTimeout(initMap, 100);
        return;
    }

    // Initialize Leaflet map
    map = L.map('map', { zoomControl: false }).setView([20, 45], 3);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // Initial theme tile setup
    const isDark = document.body.classList.contains('dark-mode');
    updateTileLayer(isDark);

    // Watch for theme changes
    const themeBtn = document.getElementById('theme-toggle');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            setTimeout(() => {
                const darkNow = document.body.classList.contains('dark-mode');
                updateTileLayer(darkNow);
            }, 50);
        });
    }

    // Load flights from DB api
    fetch('api_flights.php')
        .then(res => res.json())
        .then(async flights => {
            flightData = flights;
            await resolveCoordinates(flights);
            categorizeAndRenderFlights();
        })
        .catch(err => {
            console.error("Failed to load flights:", err);
            document.getElementById('flightList').innerHTML = 
                `<div class="search-result-item" style="color:#e53935;cursor:default;">Failed to load flights schedule.</div>`;
        });

    // Start coordinate animation loop for live planes
    animatePlanes();
}

// Updates map tiles based on dark/light mode
function updateTileLayer(isDark) {
    const url = isDark 
        ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
        : 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png';
    
    if (tileLayer) {
        map.removeLayer(tileLayer);
    }

    tileLayer = L.tileLayer(url, {
        attribution: '&copy; <a href="https://carto.com/">CARTO</a> &copy; <a href="https://openstreetmap.org">OpenStreetMap</a>',
        maxZoom: 18
    }).addTo(map);
}

// Geocode cities that are not cached using OpenStreetMap Nominatim API
async function resolveCoordinates(flights) {
    const uniqueCities = new Set();
    flights.forEach(f => {
        if (f.departure) uniqueCities.add(f.departure.toLowerCase().trim());
        if (f.destination) uniqueCities.add(f.destination.toLowerCase().trim());
    });

    for (const city of uniqueCities) {
        if (!cities[city]) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(city)}`);
                const data = await response.json();
                if (data && data.length > 0) {
                    cities[city] = [parseFloat(data[0].lat), parseFloat(data[0].lon)];
                    cachedCities[city] = cities[city];
                    saveCityCache();
                } else {
                    console.warn(`Could not geocode city: ${city}`);
                }
            } catch (e) {
                console.error(`Geocoding failed for ${city}:`, e);
            }
            // 1-second delay to respect Nominatim policy
            await new Promise(resolve => setTimeout(resolve, 1000));
        }
    }
}

// Categorizes flights and renders markers, lines, list cards
function categorizeAndRenderFlights() {
    // Clear existing map layers and animations
    mapLayers.forEach(l => l.elements.forEach(e => { try { map.removeLayer(e); } catch(_) {} }));
    mapLayers = [];
    activeAnimations = [];

    const todayStr = new Date().toISOString().split('T')[0];

    // Distribute into Live, Upcoming, Past
    let activeFlights = [];
    let upcomingFlights = [];
    let pastFlights = [];

    flightData.forEach(f => {
        if (f.date === todayStr) {
            activeFlights.push(f);
        } else if (f.date > todayStr) {
            upcomingFlights.push(f);
        } else {
            pastFlights.push(f);
        }
    });

    // Fallback: If there are no flights on exactly today, let's treat the first 2 flights in the list as Live for visual demo purposes so the user gets planes flying!
    if (activeFlights.length === 0 && flightData.length > 0) {
        const demoCount = Math.min(2, flightData.length);
        for (let i = 0; i < demoCount; i++) {
            activeFlights.push(flightData[i]);
        }
        // Remove from other categories to avoid duplicates
        upcomingFlights = upcomingFlights.filter(f => !activeFlights.includes(f));
        pastFlights = pastFlights.filter(f => !activeFlights.includes(f));
    }

    // Process all categories
    activeFlights.forEach(f => renderFlight(f, 'active'));
    upcomingFlights.forEach(f => renderFlight(f, 'upcoming'));
    pastFlights.forEach(f => renderFlight(f, 'past'));

    // Populate sidebar cards list
    updateSidebarList();
}

// Render individual flight path, markers and bind custom popups
function renderFlight(flight, status) {
    const fromClean = (flight.departure || '').toLowerCase().trim();
    const toClean = (flight.destination || '').toLowerCase().trim();
    const fromCoords = cities[fromClean];
    const toCoords = cities[toClean];

    if (!fromCoords || !toCoords) {
        console.warn(`Skipping flight ${flight.flight_no} due to missing coordinates`);
        return;
    }

    let routeLine;
    let fromMarker;
    let toMarker;
    let planeMarker = null;
    let animData = null;

    const fromCode = getAirportCode(flight.departure);
    const toCode = getAirportCode(flight.destination);
    const flightNo = (flight.flight_no || 'ET101').toUpperCase();
    const formattedPrice = '$' + Number(flight.price).toLocaleString();
    const formattedDate = flight.date;

    // Generate static mockup times based on flight index/id
    const mockHours = ['06:00', '08:30', '10:00', '12:30', '14:00', '16:30', '18:00', '20:00'];
    const timeIdx = flight.id % mockHours.length;
    const depTime = mockHours[timeIdx];

    // Status styling configurations
    let pathOptions = {};
    let markerOptions = { radius: 5, fillOpacity: 1 };
    let statusLabel = '';

    if (status === 'active') {
        pathOptions = {
            color: '#10B981', // Green line for active flights
            weight: 3.5,
            opacity: 0.8,
            className: 'active-route-line'
        };
        markerOptions = { ...markerOptions, color: '#049669', fillColor: '#10B981' };
        statusLabel = 'Live (In-Air)';
    } else if (status === 'upcoming') {
        pathOptions = {
            color: '#3B82F6', // Blue dashed line
            weight: 2.5,
            opacity: 0.7,
            dashArray: '5, 8'
        };
        markerOptions = { ...markerOptions, color: '#2563EB', fillColor: '#3B82F6' };
        statusLabel = 'Scheduled';
    } else {
        pathOptions = {
            color: '#94a3b8', // Gray thin solid line
            weight: 2,
            opacity: 0.5
        };
        markerOptions = { ...markerOptions, color: '#475569', fillColor: '#94a3b8' };
        statusLabel = 'Completed';
    }

    // Create polyline route line
    routeLine = L.polyline([fromCoords, toCoords], pathOptions).addTo(map);

    // Create start and destination circular markers
    fromMarker = L.circleMarker(fromCoords, markerOptions).addTo(map);
    toMarker = L.circleMarker(toCoords, markerOptions).addTo(map);

    // Bind popup info card layout
    const bindPopupCard = (markerOrLine, progress = 0) => {
        let telemetryHtml = '';
        if (status === 'active') {
            const alt = Math.floor(34000 + (flight.id * 150) % 4000);
            const spd = Math.floor(810 + (flight.id * 7) % 50);
            const progressPercent = Math.round(progress * 100);
            const remainingMins = Math.round((1 - progress) * 120);
            const etaStr = remainingMins > 60 
                ? `${Math.floor(remainingMins / 60)}h ${remainingMins % 60}m`
                : `${remainingMins}m`;

            telemetryHtml = `
            <div class="popup-telemetry">
                <div class="telemetry-row">
                    <span><i class="fas fa-mountain"></i> Alt: ${alt.toLocaleString()} ft</span>
                    <span><i class="fas fa-gauge-high"></i> Spd: ${spd} km/h</span>
                </div>
                <div class="progress-container">
                    <div class="progress-bar-popup" style="width: ${progressPercent}%"></div>
                </div>
                <div class="telemetry-footer">
                    <span>Progress: ${progressPercent}%</span>
                    <span>Est: ${etaStr} remaining</span>
                </div>
            </div>`;
        }

        const html = `
        <div class="flight-popup">
            <div class="popup-header popup-header-${status}">
                <span class="popup-flight-no">${flightNo}</span>
                <span class="status-badge badge-${status}">
                    ${status === 'active' ? '<span class="pulse-dot-mini"></span>' : ''}
                    ${statusLabel}
                </span>
            </div>
            <div class="popup-route">
                <div class="popup-city">
                    <span class="city-code">${fromCode}</span>
                    <span class="city-name">${flight.departure}</span>
                </div>
                <div class="popup-arrow">
                    <i class="fas fa-plane"></i>
                </div>
                <div class="popup-city">
                    <span class="city-code">${toCode}</span>
                    <span class="city-name">${flight.destination}</span>
                </div>
            </div>
            <div class="popup-details">
                <div class="detail-item">
                    <span class="lbl">DATE</span>
                    <span class="val">${formattedDate}</span>
                </div>
                <div class="detail-item">
                    <span class="lbl">DEPART</span>
                    <span class="val">${depTime}</span>
                </div>
                <div class="detail-item">
                    <span class="lbl">PRICE</span>
                    <span class="val" style="color:#0052cc;">${formattedPrice}</span>
                </div>
            </div>
            ${telemetryHtml}
        </div>`;

        markerOrLine.bindPopup(html, { closeButton: false, minWidth: 320 });
    };

    bindPopupCard(routeLine, 0);

    // Setup active plane animators
    if (status === 'active') {
        const bearing = getBearing(fromCoords[0], fromCoords[1], toCoords[0], toCoords[1]);
        const customPlaneIcon = L.divIcon({
            html: `<div class="plane-icon-wrapper" style="transform: rotate(${bearing - 45}deg);"><i class="fas fa-plane"></i></div>`,
            className: 'plane-icon-marker',
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        // Initialize plane at a random initial progress point so planes are distributed
        const initialProgress = Math.random() * 0.8 + 0.1;
        const lat = fromCoords[0] + (toCoords[0] - fromCoords[0]) * initialProgress;
        const lng = fromCoords[1] + (toCoords[1] - fromCoords[1]) * initialProgress;

        planeMarker = L.marker([lat, lng], { icon: customPlaneIcon }).addTo(map);

        animData = {
            flightId: flight.id,
            marker: planeMarker,
            start: fromCoords,
            end: toCoords,
            progress: initialProgress,
            speed: 0.00002 + (flight.id % 5) * 0.000005, // very slow, realistic glide
            reBindPopup: (prog) => bindPopupCard(planeMarker, prog)
        };

        animData.reBindPopup(initialProgress);
        activeAnimations.push(animData);
    }

    mapLayers.push({
        flightId: flight.id,
        flight: flight,
        status: status,
        elements: planeMarker ? [fromMarker, toMarker, routeLine, planeMarker] : [fromMarker, toMarker, routeLine],
        targetElement: planeMarker || routeLine,
        fromCoords,
        toCoords
    });
}

// Plane positions animation loop
function animatePlanes() {
    activeAnimations.forEach(anim => {
        anim.progress += anim.speed;
        if (anim.progress > 1.0) {
            anim.progress = 0.0; // Loop back to start
        }

        const lat = anim.start[0] + (anim.end[0] - anim.start[0]) * anim.progress;
        const lng = anim.start[1] + (anim.end[1] - anim.start[1]) * anim.progress;
        
        anim.marker.setLatLng([lat, lng]);

        // Rebind dynamic popup telemetry only when opened, or throttle it to avoid DOM thrashing
        if (anim.marker.isPopupOpen()) {
            anim.reBindPopup(anim.progress);
        }
    });

    requestAnimationFrame(animatePlanes);
}

// Populate the sidebar flight cards list with filters
function updateSidebarList() {
    const listContainer = document.getElementById('flightList');
    listContainer.innerHTML = '';

    const query = searchFilter.toLowerCase().trim();
    let count = 0;

    mapLayers.forEach(layer => {
        const matchesTab = (currentTab === 'all') || (layer.status === currentTab);
        const matchesSearch = !query || 
            layer.flight.flight_no.toLowerCase().includes(query) || 
            layer.flight.departure.toLowerCase().includes(query) || 
            layer.flight.destination.toLowerCase().includes(query) ||
            layer.status.toLowerCase().includes(query);

        const visible = matchesTab && matchesSearch;

        // Manage Leaflet Layer visibility based on filters
        layer.elements.forEach(el => {
            if (visible) {
                if (!map.hasLayer(el)) map.addLayer(el);
            } else {
                if (map.hasLayer(el)) map.removeLayer(el);
            }
        });

        if (visible) {
            count++;
            const flight = layer.flight;
            const statusClass = `status-card-${layer.status}`;
            const statusLabel = layer.status === 'active' ? '🟢 Live' : layer.status === 'upcoming' ? '🔵 Scheduled' : '⚪ Completed';
            const flightNo = (flight.flight_no || 'ET101').toUpperCase();
            
            const card = document.createElement('div');
            card.className = `flight-card-mini ${statusClass}`;
            card.id = `sidebar-card-${flight.id}`;
            card.onclick = () => focusFlight(layer.flightId);

            card.innerHTML = `
                <div class="card-header-mini">
                    <span class="card-flight-no">${flightNo}</span>
                    <span class="status-badge badge-${layer.status}">
                        ${layer.status === 'active' ? '<span class="pulse-dot-mini"></span>' : ''}
                        ${statusLabel}
                    </span>
                </div>
                <div class="card-route">
                    <span>${flight.departure}</span>
                    <i class="fas fa-long-arrow-alt-right"></i>
                    <span>${flight.destination}</span>
                </div>
                <div class="card-details-mini">
                    <span>${flight.date}</span>
                    <span class="card-price-mini">$${Number(flight.price).toLocaleString()}</span>
                </div>
            `;
            listContainer.appendChild(card);
        }
    });

    if (count === 0) {
        listContainer.innerHTML = `<div class="search-result-item" style="color:#64748b;text-align:center;padding:30px;cursor:default;">No flights found.</div>`;
    }
}

// Center the map on a route and open its info popup
function focusFlight(flightId) {
    const layer = mapLayers.find(l => l.flightId === flightId);
    if (!layer) return;

    // Highlight selected card styling in sidebar
    document.querySelectorAll('.flight-card-mini').forEach(card => card.classList.remove('selected-card'));
    const sidebarCard = document.getElementById(`sidebar-card-${flightId}`);
    if (sidebarCard) {
        sidebarCard.classList.add('selected-card');
        sidebarCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // Zoom & pan to route bounding box
    const bounds = L.latLngBounds([layer.fromCoords, layer.toCoords]);
    map.fitBounds(bounds, { padding: [80, 80], maxZoom: 6 });

    // Open popup
    setTimeout(() => {
        layer.targetElement.openPopup();
    }, 400);
}

// Switch tabs filters
window.switchTab = function(tab) {
    currentTab = tab;
    
    // Update active class on tab buttons
    document.querySelectorAll('.filter-tabs .tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    const activeBtn = Array.from(document.querySelectorAll('.filter-tabs .tab-btn')).find(btn => {
        return btn.getAttribute('onclick').includes(tab);
    });
    if (activeBtn) activeBtn.classList.add('active');

    updateSidebarList();
};

// Filter based on search input
window.filterMap = function() {
    searchFilter = document.getElementById('citySearch').value;
    updateSidebarList();
};

// Trigger Leaflet initialization on load
document.addEventListener('DOMContentLoaded', initMap);
