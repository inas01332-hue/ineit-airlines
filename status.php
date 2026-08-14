<?php
include("db.php");

// Check if DB is connected
$dbOk = ($conn && !mysqli_connect_errno());

$query = "SELECT * FROM flights ORDER BY date ASC, id DESC LIMIT 20";
$result = $dbOk ? mysqli_query($conn, $query) : false;
$rows = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
}

$statuses = [
    ['label' => 'ON TIME',    'class' => 'on-time'],
    ['label' => 'BOARDING',   'class' => 'boarding'],
    ['label' => 'DELAYED',    'class' => 'delayed'],
    ['label' => 'FINAL CALL', 'class' => 'boarding'],
    ['label' => 'DEPARTED',   'class' => 'on-time'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Flight Status | Ineit Airlines</title>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css?v=8">
    <style>
        .status-hero {
            text-align: center;
            padding: 60px 20px 20px;
        }
        .status-hero h1 { color: var(--dark); font-size: 2.5rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 5px; }
        .status-hero p  { color: var(--gray); margin: 0; }
        
        body.dark-mode .status-hero h1 {
            background: linear-gradient(90deg, var(--gold), #e8f0fe);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        body.dark-mode .status-hero p { color: #a8b8d8; }
        
        .live-dot { display: inline-block; width: 10px; height: 10px; background: #28a745; border-radius: 50%; margin-right: 8px; animation: pulse 1.5s ease infinite; }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.4)} }

        .board-wrapper {
            max-width: 1100px;
            margin: 0 auto 60px;
            padding: 20px;
        }
        
        .board-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(7,21,51,0.04);
            overflow: hidden;
            border: 1px solid #a8b8d8;
        }

        body.dark-mode .board-card {
            background: #0b1a3e;
            border-color: #1e3a6e;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .board-header {
            display: grid;
            grid-template-columns: 120px 1fr 1fr 110px 180px;
            gap: 10px;
            background: rgba(0, 123, 255, 0.05);
            padding: 16px 25px;
            color: var(--dark);
            font-size: .9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #a8b8d8;
        }

        body.dark-mode .board-header {
            background: rgba(0,0,0,0.2);
            border-bottom: 2px solid #1e3a6e;
            color: #a8b8d8;
        }

        .status-row {
            display: grid;
            grid-template-columns: 120px 1fr 1fr 110px 180px;
            gap: 10px;
            padding: 16px 25px;
            border-bottom: 1px solid #a8b8d8;
            align-items: center;
            transition: background .3s;
            animation: rowFadeIn .5s ease both;
        }
        .status-row:last-child { border-bottom: none; }
        .status-row:hover { background: var(--bg-light); }
        
        body.dark-mode .status-row {
            border-bottom: 1px solid #1e3a6e;
        }
        body.dark-mode .status-row:hover {
            background: #102a5c;
        }

        @keyframes rowFadeIn { from{opacity:0;transform:translateX(-10px)} to{opacity:1;transform:translateX(0)} }

        .flight-no { font-family: 'Share Tech Mono', monospace; color: var(--dark); font-size: 1.1rem; font-weight: 700; }
        .city-name  { color: var(--text); font-size: 1rem; font-family: 'Share Tech Mono', monospace; font-weight:600;}
        .time-val   { font-family: 'Share Tech Mono', monospace; color: var(--primary); font-size: 1.1rem; font-weight:600;}
        
        body.dark-mode .flight-no { color: var(--gold); }
        body.dark-mode .city-name { color: #f5f2eb; }
        body.dark-mode .time-val { color: #ffffff; }

        .no-flights { text-align: center; padding: 60px 20px; color: var(--text); }
        .no-flights i { font-size: 3rem; display: block; margin-bottom: 15px; color: var(--gray); }

        .status-badge {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-align: center;
            font-family: 'Share Tech Mono', monospace;
        }
        .on-time  { background: rgba(40,167,69,.1);  color: #28a745; border: 1px solid #28a745; }
        .delayed  { background: rgba(229,57,53,.1);  color: #e53935; border: 1px solid #e53935; }
        .boarding { background: rgba(217,160,91,.15);  color: var(--primary); border: 1px solid var(--primary); }
        
        body.dark-mode .boarding { color: var(--gold); border-color: var(--gold);}

        .date-chip {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 50px;
            background: #a8b8d8;
            color: #5c4e46;
            font-size: .75rem;
            margin-left: 8px;
        }
        
        body.dark-mode .date-chip {
            background: #1e3a6e;
            color: #a8b8d8;
        }

        @media(max-width:768px){
            .board-header, .status-row { grid-template-columns: 80px 1fr 1fr 90px; }
            .board-header div:nth-child(4), .status-row div:nth-child(4) { display: none; }
        }
    </style>
</head>
<body>

  <nav class="navbar">
    <div class="logo">
      <svg style="width:60px;height:60px;" viewBox="0 0 100 100">
        <path d="M15 75 Q45 85 85 40 Q55 40 15 75" fill="#ffffff"/> <!-- Gold swoosh -->
        <path d="M10 70 Q40 80 80 35 Q50 35 10 70" fill="#e8f0fe" opacity="0.6"/> <!-- Caramel swoosh -->
        <path d="M25 55 L90 25 L65 60 L55 50 Z" fill="#e8f0fe"/> <!-- Espresso plane silhouette -->
        <path d="M60 12 L63 20 L71 20 L65 25 L67 33 L60 28 L53 33 L55 25 L49 20 L57 20 Z" fill="#ffffff"/> <!-- Gold star -->
      </svg>
      <div style="display:flex;flex-direction:column;line-height:1;">
        <span style="font-size:28px;font-weight:800;color:#fff;letter-spacing:2px;"><span class="notranslate">INEIT</span></span>
        <span style="font-size:11px;color:#007bff;letter-spacing:4px;">AIRLINES</span>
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

  <div class="status-hero">
    <h1><span class="live-dot"></span>Live Flight Status</h1>
    <p>Real-time updates  refreshes automatically every 30 seconds</p>
  </div>

  <div class="board-wrapper">

    <?php if (!$dbOk): ?>
      <div class="no-flights"><i class="fas fa-exclamation-triangle"></i>Database connection failed. Please make sure MySQL is running in XAMPP.</div>
    <?php elseif (empty($rows)): ?>
      <div class="no-flights"><i class="fas fa-plane-slash"></i>No flights scheduled at this time.</div>
    <?php else: ?>

    <div class="board-card">
        <div class="board-header">
            <div>Flight</div>
            <div>From</div>
            <div>To</div>
            <div>Time</div>
            <div>Status</div>
        </div>

        <div class="board-body">
    <?php
    $today = date('Y-m-d');
    foreach ($rows as $i => $row) {
        $s     = $statuses[array_rand($statuses)];
        $label = $s['label'];
        $cls   = $s['class'];

        // Flights in the past are always DEPARTED
        if ($row['date'] < $today) {
            $label = 'DEPARTED';
            $cls   = 'on-time';
        } elseif ($row['date'] == $today) {
            // Today's flights: cycle through realistic statuses
            $idx   = $i % 3;
            $label = ['BOARDING', 'ON TIME', 'FINAL CALL'][$idx];
            $cls   = ['boarding', 'on-time', 'boarding'][$idx];
        }

        // Generate a realistic departure time
        $baseHour = 6 + ($i * 2) % 16;
        $mins     = ['00','15','30','45'][$i % 4];
        $timeStr  = sprintf('%02d:%s', $baseHour, $mins);

        $delay = ($i + 1) * 250; // stagger animation
        echo "<div class='status-row' style='animation-delay:{$delay}ms;'>";
        echo "  <div class='flight-no'>" . htmlspecialchars($row['flight_no']) . "</div>";
        echo "  <div class='city-name'>" . strtoupper(htmlspecialchars($row['departure'])) . "<span class='date-chip'>" . $row['date'] . "</span></div>";
        echo "  <div class='city-name'>" . strtoupper(htmlspecialchars($row['destination'])) . "</div>";
        echo "  <div class='time-val'>" . $timeStr . "</div>";
        echo "  <div><span class='status-badge {$cls}'>{$label}</span></div>";
        echo "</div>";
    }
    ?>
    </div>
    </div>

    <?php endif; ?>
  </div>

  <script>
    // Auto-refresh every 30 seconds
    setTimeout(() => location.reload(), 30000);
  </script>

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
  <script>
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
  <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script src="theme.js"></script>
</body>
</html>
