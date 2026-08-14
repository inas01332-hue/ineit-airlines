<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Route Map - Ineit Airlines</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css?v=8">
    <link rel="stylesheet" href="map-style.css?v=2">
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar">
    <div class="logo">
      <svg style="width:60px;height:60px;filter:drop-shadow(0 4px 6px rgba(0,0,0,0.15));" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <path d="M15 75 Q45 85 85 40 Q55 40 15 75" fill="#ffffff"/> <!-- Gold swoosh -->
        <path d="M10 70 Q40 80 80 35 Q50 35 10 70" fill="#e8f0fe" opacity="0.6"/> <!-- Caramel swoosh -->
        <path d="M25 55 L90 25 L65 60 L55 50 Z" fill="#e8f0fe"/> <!-- Espresso plane silhouette -->
        <path d="M60 12 L63 20 L71 20 L65 25 L67 33 L60 28 L53 33 L55 25 L49 20 L57 20 Z" fill="#ffffff"/> <!-- Gold star -->
      </svg>
      <div style="display: flex; flex-direction: column; align-items: flex-start; justify-content: center; line-height: 1;">
        <span style="font-size: 28px; font-weight: 800; color: #ffffff; letter-spacing: 2px;"><span class="notranslate">INEIT</span></span>
        <span style="font-size: 11px; font-weight: 400; color: #e8f0fe; letter-spacing: 4px; margin-top: 2px;">AIRLINES</span>
      </div>
    </div>
                <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="explore.php">Explore</a></li>
      <li><a href="reservation.html">Reservation</a></li>
      <li class="dropdown">
        <a href="#" class="active">Services &#9662;</a>
        <div class="dropdown-content">
          <a href="status.php">Flight Status</a>
          <a href="baggage.html">Baggage</a>
          <a href="flight-map.php">Flight Map</a>
          <a href="reccomendation.html">Hotel Recommendation</a>
        </div>
      </li>
      <li><a href="about.html">About</a></li>
      <li><a href="passenger_login.php" class="admin-button active" style="margin-right: 5px;">Passenger Login</a></li>
      <li><a href="admin_login.php" class="admin-button">Admin Login</a></li>
    </ul>
  </nav>

  <div class="map-page-container">
    <div class="map-header">
        <h1><i class="fas fa-broadcast-tower pulsing-radar"></i> Live Flight Tracker</h1>
        <p>Explore <span class="notranslate">Ineit Airlines</span>' active network, scheduled routes, and completed journeys in real-time.</p>
    </div>
    
    <div class="map-dashboard">
        <!-- Sidebar controls and flight list -->
        <div class="map-sidebar">
            <div class="sidebar-search">
                <i class="fas fa-search"></i>
                <input type="text" id="citySearch" placeholder="Search flight, city, or status..." onkeyup="filterMap()">
            </div>
            
            <div class="filter-tabs">
                <button class="tab-btn active" onclick="switchTab('all')">All</button>
                <button class="tab-btn" onclick="switchTab('active')"> Live</button>
                <button class="tab-btn" onclick="switchTab('upcoming')"> Scheduled</button>
                <button class="tab-btn" onclick="switchTab('past')"> Past</button>
            </div>
            
            <div class="flight-list" id="flightList">
                <div class="search-result-item" style="color:#64748b;text-align:center;padding:30px;cursor:default;">
                    <i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i> Loading flights schedule...
                </div>
            </div>
        </div>
        
        <!-- Map and overlays -->
        <div class="map-main">
            <div id="map"></div>
            <!-- Map legend overlay inside map container -->
            <div class="map-legend">
                <h4>Flight Status</h4>
                <div class="legend-item"><span class="legend-color color-active"></span> Live (In-Air)</div>
                <div class="legend-item"><span class="legend-color color-upcoming"></span> Scheduled</div>
                <div class="legend-item"><span class="legend-color color-past"></span> Completed</div>
            </div>
        </div>
    </div>
    
    <div class="map-info">
        <div class="info-card">
            <h3><i class="fas fa-route" style="margin-right: 10px; color: var(--primary);"></i>Interactive Tracking</h3>
            <p>Click on any flight route or plane on the map, or select a flight from the sidebar list, to see details, schedules, and live telemetry.</p>
        </div>
        <div class="info-card">
            <h3><i class="fas fa-bolt" style="margin-right: 10px; color: var(--primary);"></i>Real-time Updates</h3>
            <p>Active flights automatically glide along their paths. Telemetry details fluctuate dynamically to provide a realistic simulator experience.</p>
        </div>
    </div>
  </div>

  <!-- ===== FOOTER ===== -->
  <footer>
    &copy; 2026 <span class="notranslate">Ineit Airlines</span> | All Rights Reserved
  </footer>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="map-script.js"></script>

      <!-- Custom Language Selector -->
  <div style="position:fixed; bottom:20px; right:20px; z-index:9999; background:white; padding:10px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.2); display:flex; align-items:center; gap:8px;">
    <i class="fas fa-globe" style="color:#0056b3; font-size:1.2rem;"></i>
    <select id="custom-lang-selector" onchange="changeLanguage(this.value)" style="border:1px solid #a8b8d8; border-radius:8px; padding:5px 10px; font-family:'Poppins', sans-serif; color:#003d80; outline:none; cursor:pointer;">
      <option value="en">English</option>
      <option value="am">Amharic</option>
      <option value="ar">Arabic</option>
      <option value="zh-CN">Chinese (Simplified)</option>
      <option value="fr">French</option>
      <option value="de">German</option>
      <option value="it">Italian</option>
      <option value="ja">Japanese</option>
      <option value="ko">Korean</option>
      <option value="pt">Portuguese</option>
      <option value="ru">Russian</option>
      <option value="es">Spanish</option>
      <option value="sw">Swahili</option>
      <option value="tr">Turkish</option>
    </select>
  </div>
  <div id="google_translate_element" style="display:none;"></div>
<script type="text/javascript">
// Google Translate Integration
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'en,am,ar,zh-CN,fr,de,it,ja,ko,pt,ru,es,sw,tr'}, 'google_translate_element');
}
function changeLanguage(lang) {
  var selectField = document.querySelector('.goog-te-combo');
  if (selectField) {
    selectField.value = lang;
    selectField.dispatchEvent(new Event('change'));
  } else {
    setTimeout(function() { changeLanguage(lang); }, 500);
  }
}
window.addEventListener('load', function() {
  setTimeout(function() {
    let match = document.cookie.match(/googtrans=\/en\/([a-zA-Z-]+)/);
    let sel = document.getElementById('custom-lang-selector');
    if (match && match[1] && sel) {
      sel.value = match[1];
    }
  }, 500);
});
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script src="theme.js"></script>
</body>
</html>















