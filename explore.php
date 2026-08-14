<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Destinations | Ineit Airlines</title>
    <meta name="description" content="Discover extraordinary destinations with Ineit Airlines. From ancient Ethiopian heritage sites to global business hubs and dream vacation spots.">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css?v=8">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; background: var(--bg-light); color: var(--text); }

        /* ===== HERO - Addis Ababa Showcase ===== */
        .explore-hero {
            height: 85vh;
            position: relative;
            overflow: hidden;
            display: flex; flex-direction: column; justify-content: flex-end; align-items: center;
            color: #fff; text-align: center; padding: 0 20px 80px;
        }
        .explore-hero::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(7,21,51,0.2) 0%,
                rgba(7,21,51,0.55) 40%,
                rgba(7,21,51,0.92) 100%
            );
            z-index: 1;
        }
        .explore-hero-bg {
            position: absolute; inset: 0;
            background-image: url('addis_ababa.png');
            background-size: cover; background-position: center 40%;
            animation: heroZoom 25s ease infinite alternate;
        }
        @keyframes heroZoom { from { transform: scale(1); } to { transform: scale(1.08); } }

        .hero-badge {
            position: relative; z-index: 2;
            background: rgba(0,123,255,0.15);
            border: 1px solid rgba(0,123,255,0.4);
            backdrop-filter: blur(10px);
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #007bff;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease 0.2s both;
        }
        .explore-hero h1 {
            position: relative; z-index: 2;
            font-size: 4.5rem;
            font-weight: 900;
            letter-spacing: 6px;
            text-transform: uppercase;
            text-shadow: 0 10px 40px rgba(0,0,0,0.6);
            margin-bottom: 15px;
            line-height: 1.1;
            animation: fadeInUp 1s ease 0.4s both;
        }
        .explore-hero h1 span { color: #007bff; }
        .explore-hero p {
            position: relative; z-index: 2;
            font-size: 1.2rem;
            max-width: 700px;
            opacity: .85;
            font-weight: 300;
            line-height: 1.7;
            animation: fadeInUp 1s ease 0.6s both;
        }
        .hero-location {
            position: relative; z-index: 2;
            margin-top: 25px;
            display: flex; align-items: center; gap: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            opacity: 0.9;
            animation: fadeInUp 1s ease 0.8s both;
        }
        .hero-location i { color: #007bff; font-size: 1.1rem; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== CATEGORY SECTIONS ===== */
        .category-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 40px 20px;
        }
        .category-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 50px;
        }
        .category-icon {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--gold));
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 10px 30px rgba(0,86,179,0.15);
        }
        .category-text h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--dark);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin: 0 0 6px;
        }
        .category-text p {
            color: var(--gray);
            font-size: 1rem;
            margin: 0;
            font-weight: 400;
        }

        /* ===== WIDE DESTINATION CARDS ===== */
        .destinations-wide {
            display: flex;
            flex-direction: column;
            gap: 40px;
            padding-bottom: 40px;
        }
        .dest-card-wide {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 420px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(7,21,51,0.05);
            border: 1px solid rgba(0,86,179,0.06);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .dest-card-wide:hover {
            transform: translateY(-10px);
            box-shadow: 0 40px 80px rgba(0,86,179,0.12);
        }
        .dest-card-wide:nth-child(even) {
            direction: rtl;
        }
        .dest-card-wide:nth-child(even) > * {
            direction: ltr;
        }

        .dest-card-img {
            position: relative;
            overflow: hidden;
        }
        .dest-card-img img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 1.2s ease;
        }
        .dest-card-wide:hover .dest-card-img img {
            transform: scale(1.08);
        }
        .dest-badge {
            position: absolute;
            top: 20px; left: 20px;
            background: rgba(7,21,51,0.85);
            backdrop-filter: blur(8px);
            color: #fff;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .dest-card-wide:nth-child(even) .dest-badge {
            left: auto;
            right: 20px;
        }

        .dest-card-body {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .dest-card-body .dest-tag {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--gold));
            color: #fff;
            padding: 5px 16px;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 18px;
            width: fit-content;
        }
        .dest-card-body h3 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            margin: 0 0 12px;
            letter-spacing: 1px;
        }
        .dest-card-body .dest-desc {
            color: var(--text);
            line-height: 1.8;
            font-size: 0.98rem;
            margin-bottom: 25px;
            font-weight: 400;
        }
        .dest-highlights {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }
        .dest-highlight-chip {
            background: rgba(0,86,179,0.08);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            display: flex; align-items: center; gap: 6px;
        }
        .dest-highlight-chip i { font-size: 0.7rem; color: var(--gold); }

        .dest-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid rgba(0,86,179,0.08);
            padding-top: 25px;
        }
        .dest-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: #28a745;
        }
        .dest-price span {
            font-size: 0.8rem;
            color: var(--gray);
            font-weight: 400;
            display: block;
        }
        .dest-book-btn {
            background: linear-gradient(135deg, var(--primary), #003d80);
            color: #fff;
            padding: 14px 32px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: all 0.4s ease;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 25px rgba(7,21,51,0.12);
        }
        .dest-book-btn:hover {
            background: linear-gradient(135deg, var(--gold), var(--primary));
            transform: translateX(5px);
            box-shadow: 0 12px 35px rgba(0,123,255,0.2);
        }

        /* ===== DIVIDER ===== */
        .section-divider {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
        }
        .section-divider hr {
            border: none;
            height: 2px;
            background: linear-gradient(to right, transparent, rgba(0,86,179,0.08), transparent);
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 40px;
            background: var(--dark);
            color: var(--gray);
            font-size: 14px;
            margin-top: 60px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .dest-card-wide {
                grid-template-columns: 1fr;
            }
            .dest-card-wide:nth-child(even) {
                direction: ltr;
            }
            .dest-card-img { height: 320px; }
            .dest-card-body { padding: 35px; }
            .dest-card-body h3 { font-size: 1.6rem; }
        }
        @media (max-width: 768px) {
            .explore-hero { height: 70vh; padding-bottom: 50px; }
            .explore-hero h1 { font-size: 2.5rem; letter-spacing: 3px; }
            .category-section { padding: 50px 20px 10px; }
            .category-header { flex-direction: column; text-align: center; gap: 12px; }
            .category-text h2 { font-size: 1.5rem; }
            .dest-card-img { height: 260px; }
            .dest-card-body { padding: 25px; }
            .dest-card-footer { flex-direction: column; gap: 15px; align-items: flex-start; }
        }
    </style>
</head>
<body>

  <nav class="navbar">
    <div class="logo">
      <svg style="width:60px;height:60px;" viewBox="0 0 100 100">
        <path d="M15 75 Q45 85 85 40 Q55 40 15 75" fill="#ffffff"/>
        <path d="M10 70 Q40 80 80 35 Q50 35 10 70" fill="#e8f0fe" opacity="0.6"/>
        <path d="M25 55 L90 25 L65 60 L55 50 Z" fill="#e8f0fe"/>
        <path d="M60 12 L63 20 L71 20 L65 25 L67 33 L60 28 L53 33 L55 25 L49 20 L57 20 Z" fill="#ffffff"/>
      </svg>
      <div style="display:flex;flex-direction:column;line-height:1;">
        <span style="font-size:28px;font-weight:800;color:#fff;letter-spacing:2px;"><span class="notranslate">INEIT</span></span>
        <span style="font-size:11px;color:#007bff;letter-spacing:4px;">AIRLINES</span>
      </div>
    </div>
                <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="explore.php" class="active">Explore</a></li>
      <li><a href="reservation.html">Reservation</a></li>
      <li class="dropdown">
        <a href="#">Services &#9662;</a>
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

  <!-- ===== HERO: ADDIS ABABA SHOWCASE ===== -->
  <section class="explore-hero">
    <div class="explore-hero-bg"></div>
    <div class="hero-badge"><i class="fas fa-compass"></i> &nbsp; Explore The World With Us</div>
    <h1>Discover <span>The World</span><br>With Us</h1>
    <p>From the glittering skyline of Addis Ababa to ancient wonders and global capitals — let <span class="notranslate">Ineit Airlines</span> take you there.</p>
    <div class="hero-location">
      <i class="fas fa-map-marker-alt"></i> Addis Ababa, Ethiopia — The Heart of Africa
    </div>
  </section>

  <!-- ═══════════════════════════════════════════ -->
  <!-- CATEGORY 1: BEST FOR CULTURE & HERITAGE     -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="category-section">
    <div class="category-header">
      <div class="category-icon"><i class="fas fa-landmark"></i></div>
      <div class="category-text">
        <h2>Best for Culture & Heritage</h2>
        <p>Walk through millennia of history — ancient churches, royal castles, and living traditions.</p>
      </div>
    </div>

    <div class="destinations-wide">
      <!-- Lalibela -->
      <div class="dest-card-wide">
        <div class="dest-card-img">
          <img src="lalibela.png" alt="Lalibela Rock-Hewn Churches" onerror="this.src='hotel1.png'">
          <span class="dest-badge"><i class="fas fa-star"></i> &nbsp; UNESCO World Heritage</span>
        </div>
        <div class="dest-card-body">
          <div class="dest-tag">Must-See Heritage</div>
          <h3>Lalibela, Ethiopia</h3>
          <p class="dest-desc">Home to 11 extraordinary medieval monolithic rock-cut churches carved directly into volcanic rock in the 12th century. Often called the "Eighth Wonder of the World," Lalibela is one of Africa's most sacred pilgrimage sites and a place of profound spiritual power.</p>
          <div class="dest-highlights">
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Rock-Hewn Churches</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Pilgrimage Site</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Mountain Scenery</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Ancient History</span>
          </div>
          <div class="dest-card-footer">
            <div class="dest-price">From 230,000 <span>ETB / round trip</span></div>
            <a href="reservation.html?destination=Lalibela" class="dest-book-btn">Book Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Gondar -->
      <div class="dest-card-wide">
        <div class="dest-card-img">
          <img src="gondar.png" alt="Gondar Royal Enclosure" onerror="this.src='hotel2.png'">
          <span class="dest-badge"><i class="fas fa-crown"></i> &nbsp; The Camelot of Africa</span>
        </div>
        <div class="dest-card-body">
          <div class="dest-tag">Royal Heritage</div>
          <h3>Gondar, Ethiopia</h3>
          <p class="dest-desc">The legendary "Camelot of Africa" — a city of imposing medieval castles, grand banquet halls, and stunning highland scenery. Explore the magnificent Fasil Ghebbi royal fortress compound and witness the vibrant Timkat festival celebrated here for centuries.</p>
          <div class="dest-highlights">
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Fasil Ghebbi Castle</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Timkat Festival</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Simien Mountains</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Royal History</span>
          </div>
          <div class="dest-card-footer">
            <div class="dest-price">From 230,000 <span>ETB / round trip</span></div>
            <a href="reservation.html?destination=Gondar" class="dest-book-btn">Book Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- London -->
      <div class="dest-card-wide">
        <div class="dest-card-img">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/67/London_Skyline_%28125508655%29.jpeg/1280px-London_Skyline_%28125508655%29.jpeg" alt="London Skyline" onerror="this.src='hotel3.png'">
          <span class="dest-badge"><i class="fas fa-theater-masks"></i> &nbsp; Historic Capital</span>
        </div>
        <div class="dest-card-body">
          <div class="dest-tag">Living History</div>
          <h3>London, United Kingdom</h3>
          <p class="dest-desc">Where centuries of history meet modern grandeur. Walk past Big Ben and the Houses of Parliament, explore the British Museum's world-class collections, and experience one of the greatest cultural capitals on the planet — all connected by the iconic River Thames.</p>
          <div class="dest-highlights">
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> British Museum</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Buckingham Palace</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> West End Theatre</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Tower of London</span>
          </div>
          <div class="dest-card-footer">
            <div class="dest-price">From 347,000 <span>ETB / round trip</span></div>
            <a href="reservation.html?destination=London" class="dest-book-btn">Book Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section-divider"><hr></div>

  <!-- ═══════════════════════════════════════════ -->
  <!-- CATEGORY 2: BEST FOR VACATION & LEISURE     -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="category-section">
    <div class="category-header">
      <div class="category-icon"><i class="fas fa-umbrella-beach"></i></div>
      <div class="category-text">
        <h2>Best for Vacation & Leisure</h2>
        <p>Escape the everyday — sun-kissed getaways, romantic cities, and unforgettable experiences.</p>
      </div>
    </div>

    <div class="destinations-wide">
      <!-- Paris -->
      <div class="dest-card-wide">
        <div class="dest-card-img">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/47/New_eiffel_tower_from_trocadero.jpg/1280px-New_eiffel_tower_from_trocadero.jpg" alt="Paris Eiffel Tower" onerror="this.src='hotel1.png'">
          <span class="dest-badge"><i class="fas fa-heart"></i> &nbsp; Most Romantic City</span>
        </div>
        <div class="dest-card-body">
          <div class="dest-tag">Dream Getaway</div>
          <h3>Paris, France</h3>
          <p class="dest-desc">The City of Light beckons with its timeless allure. Stroll along the Seine at sunset, climb the Eiffel Tower for panoramic views, lose yourself in the Louvre, and indulge in world-renowned French cuisine in charming sidewalk cafés. Paris is not just a destination — it's a feeling.</p>
          <div class="dest-highlights">
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Eiffel Tower</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Louvre Museum</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> French Cuisine</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> River Seine Cruises</span>
          </div>
          <div class="dest-card-footer">
            <div class="dest-price">From 520,000 <span>ETB / round trip</span></div>
            <a href="reservation.html?destination=Paris" class="dest-book-btn">Book Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Addis Ababa (Leisure) -->
      <div class="dest-card-wide">
        <div class="dest-card-img">
          <img src="addis_ababa.png" alt="Addis Ababa Skyline at Night" onerror="this.src='hotel4.png'">
          <span class="dest-badge"><i class="fas fa-gem"></i> &nbsp; Capital of Africa</span>
        </div>
        <div class="dest-card-body">
          <div class="dest-tag">Vibrant Capital</div>
          <h3>Addis Ababa, Ethiopia</h3>
          <p class="dest-desc">Africa's diplomatic capital is a cosmopolitan jewel nestled at 2,400 meters above sea level. Experience the birthplace of coffee in traditional ceremonies, explore the National Museum's Lucy exhibit, shop at Merkato — Africa's largest open-air market — and enjoy a thriving nightlife and restaurant scene.</p>
          <div class="dest-highlights">
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Coffee Birthplace</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> National Museum</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Merkato Market</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Entoto Mountains</span>
          </div>
          <div class="dest-card-footer">
            <div class="dest-price">From 350,000 <span>ETB / round trip</span></div>
            <a href="reservation.html?destination=Addis Ababa" class="dest-book-btn">Book Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section-divider"><hr></div>

  <!-- ═══════════════════════════════════════════ -->
  <!-- CATEGORY 3: BEST FOR BUSINESS & TRADE       -->
  <!-- ═══════════════════════════════════════════ -->
  <div class="category-section">
    <div class="category-header">
      <div class="category-icon"><i class="fas fa-briefcase"></i></div>
      <div class="category-text">
        <h2>Best for Business & Trade</h2>
        <p>World-class commerce hubs — luxury, connectivity, and opportunity at every turn.</p>
      </div>
    </div>

    <div class="destinations-wide">
      <!-- Dubai -->
      <div class="dest-card-wide">
        <div class="dest-card-img">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Dubai_Marina_Skyline.jpg/1280px-Dubai_Marina_Skyline.jpg" alt="Dubai Marina Skyline" onerror="this.src='hotel2.png'">
          <span class="dest-badge"><i class="fas fa-building"></i> &nbsp; Global Business Hub</span>
        </div>
        <div class="dest-card-body">
          <div class="dest-tag">Trade & Luxury</div>
          <h3>Dubai, UAE</h3>
          <p class="dest-desc">Where visionary ambition meets limitless luxury. Dubai is one of the world's fastest-growing business and trade centers, home to the iconic Burj Khalifa, world-class free trade zones, international expos, and a tax-free economy that attracts entrepreneurs and investors from every continent.</p>
          <div class="dest-highlights">
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Burj Khalifa</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Free Trade Zones</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Luxury Shopping</span>
            <span class="dest-highlight-chip"><i class="fas fa-check"></i> Desert Safari</span>
          </div>
          <div class="dest-card-footer">
            <div class="dest-price">From 780,000 <span>ETB / round trip</span></div>
            <a href="reservation.html?destination=Dubai" class="dest-book-btn">Book Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer>&copy; 2026 <span class="notranslate">Ineit Airlines</span> | All Rights Reserved</footer>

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











