<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ineit Airlines - Fly with Comfort</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css?v=8">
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
      <li><a href="index.php" class="active">Home</a></li>
      <li><a href="explore.php">Explore</a></li>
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

  <!-- ===== IMAGE SLIDER ===== -->
  <div class="slider-container">
    <div class="slide">
      <img src="ethiopian_plane.png" alt="Ineit Airlines Plane">
    </div>
    <div class="slide">
      <img src="ineit_plane.jpg" alt="Airlines Image 2">
    </div>
    <div class="slide">
      <img src="ethiopian_plane.png" alt="Airlines Image 3">
    </div>

    <div class="slider-overlay">
      <h1>Fly with Comfort</h1>
      <p>Experience world-class travel with ease and elegance through <span class="notranslate">Ineit Airlines</span>  where your journey begins the smart way.</p>
      <a href="reservation.html" class="btn-primary">Book Now</a>
    </div>

    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>

    <div class="dots">
      <span class="dot" onclick="currentSlide(1)"></span>
      <span class="dot" onclick="currentSlide(2)"></span>
      <span class="dot" onclick="currentSlide(3)"></span>
    </div>
  </div>

  <!-- ===== WHY CHOOSE US ===== -->
  <section class="why-choose">
    <h2>Why Choose <span class="notranslate">Ineit Airlines</span>?</h2>
    <p>We redefine air travel by blending comfort, technology, and reliability. From booking to landing, every step of your journey is designed to be simple and enjoyable.</p>

    <div class="features">
      <div class="feature-box">
        <h3> Seamless Booking</h3>
        <p>Book your flight in just a few clicks with our easy-to-use reservation system. Real-time updates and instant confirmation make flying stress-free.</p>
      </div>
      <div class="feature-box">
        <h3> Superior Comfort</h3>
        <p>Enjoy spacious seating, premium in-flight meals, and top-notch entertainment that make your flight as relaxing as your destination.</p>
      </div>
      <div class="feature-box">
        <h3> Secure & Transparent</h3>
        <p>We prioritize your privacy and trust. Every booking and payment is handled with full transparency and advanced security encryption.</p>
      </div>
      <div class="feature-box">
        <h3> Global Connectivity</h3>
        <p>With a growing network of destinations and trusted partners, <span class="notranslate">Ineit Airlines</span> connects you to the world with confidence and care.</p>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    &copy; 2026 <span class="notranslate">Ineit Airlines</span> | All Rights Reserved
  </footer>

  <!-- ===== SLIDER SCRIPT ===== -->
  <script>
    let slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) { showSlides(slideIndex += n); }
    function currentSlide(n) { showSlides(slideIndex = n); }

    function showSlides(n) {
      let i;
      const slides = document.getElementsByClassName("slide");
      const dots = document.getElementsByClassName("dot");
      if (n > slides.length) { slideIndex = 1 }
      if (n < 1) { slideIndex = slides.length }
      for (i = 0; i < slides.length; i++) slides[i].style.display = "none";
      for (i = 0; i < dots.length; i++) dots[i].className = dots[i].className.replace(" active", "");
      slides[slideIndex - 1].style.display = "block";
      dots[slideIndex - 1].className += " active";
    }

    setInterval(() => plusSlides(1), 5000);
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






