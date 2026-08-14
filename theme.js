// ===== DARK / LIGHT THEME TOGGLE =====
const toggleBtn = document.createElement('div');
toggleBtn.id = 'theme-toggle';
toggleBtn.innerHTML = `
    <i class="fas fa-moon dark-icon"></i>
    <i class="fas fa-sun light-icon"></i>
`;
document.body.appendChild(toggleBtn);

const style = document.createElement('style');
style.innerHTML = `
    #theme-toggle {
        position: fixed;
        bottom: 80px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(17, 87, 50, 0.95);
        color: #f5c400;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        z-index: 10000;
        backdrop-filter: blur(5px);
        transition: all 0.3s ease;
    }
    #theme-toggle:hover {
        transform: scale(1.1);
    }
    body.dark-mode #theme-toggle {
        background: #f5c400;
        color: #115732;
    }
    #theme-toggle .light-icon {
        display: none;
    }
    body.dark-mode #theme-toggle .dark-icon {
        display: none;
    }
    body.dark-mode #theme-toggle .light-icon {
        display: block;
    }
`;
document.head.appendChild(style);

const currentTheme = localStorage.getItem('ineit_theme');
if (currentTheme === 'dark') {
    document.body.classList.add('dark-mode');
}

toggleBtn.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    let theme = 'light';
    if (document.body.classList.contains('dark-mode')) {
        theme = 'dark';
    }
    localStorage.setItem('ineit_theme', theme);
});

// ===== GOOGLE TRANSLATE & LOCATION-BASED AUTO LANGUAGE DETECTION =====
(function() {
    // 1. Create translate container if not exists
    if (!document.getElementById('google_translate_element')) {
        const transDiv = document.createElement('div');
        transDiv.id = 'google_translate_element';
        transDiv.style.display = 'none';
        document.body.appendChild(transDiv);
    }

    // 2. Define global translate init function
    window.googleTranslateElementInit = function() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,am,ar,zh-CN,fr,de,it,ja,ko,pt,ru,es,sw,tr'
        }, 'google_translate_element');
    };

    // 3. Inject Google Translate script if not loaded
    if (!document.querySelector('script[src*="translate.google.com"]')) {
        const script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        document.head.appendChild(script);
    }

    // 4. Global language changer helper
    window.changeLanguage = function(lang) {
        var selectField = document.querySelector('.goog-te-combo');
        if (selectField) {
            selectField.value = lang;
            selectField.dispatchEvent(new Event('change'));
        } else {
            setTimeout(function() { changeLanguage(lang); }, 500);
        }
    };

    // 5. Inject custom language selector dropdown if not present
    function injectLanguageSelector() {
        if (document.getElementById('custom-lang-selector')) return;

        const selectorContainer = document.createElement('div');
        selectorContainer.style.cssText = "position:fixed; bottom:20px; left:20px; z-index:9999; background:white; padding:10px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.2); display:flex; align-items:center; gap:8px;";
        selectorContainer.innerHTML = `
            <i class="fas fa-globe" style="color:#1f8a4c; font-size:1.2rem;"></i>
            <select id="custom-lang-selector" style="border:1px solid #abc7b9; border-radius:8px; padding:5px 10px; font-family:'Poppins', sans-serif; color:#115732; outline:none; cursor:pointer;">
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
        `;
        document.body.appendChild(selectorContainer);

        const selector = document.getElementById('custom-lang-selector');
        selector.addEventListener('change', function() {
            changeLanguage(this.value);
        });
    }

    // Run selector injection
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', injectLanguageSelector);
    } else {
        injectLanguageSelector();
    }

    // 6. Location-based Detection
    window.addEventListener('load', function() {
        setTimeout(function() {
            let match = document.cookie.match(/googtrans=\/en\/([a-zA-Z-]+)/);
            if (!match) {
                // Fetch user country using public geo-ip API
                fetch('https://ipapi.co/json/')
                    .then(res => res.json())
                    .then(data => {
                        let detectedLang = 'en';
                        const country = data.country_code;
                        if (country === 'ET') detectedLang = 'am';
                        else if (['SA', 'AE', 'QA', 'BH', 'OM', 'KW', 'EG', 'JO'].includes(country)) detectedLang = 'ar';
                        else if (country === 'FR') detectedLang = 'fr';
                        else if (country === 'DE') detectedLang = 'de';
                        else if (country === 'IT') detectedLang = 'it';
                        else if (country === 'JP') detectedLang = 'ja';
                        else if (country === 'KR') detectedLang = 'ko';
                        else if (country === 'BR' || country === 'PT') detectedLang = 'pt';
                        else if (country === 'RU') detectedLang = 'ru';
                        else if (country === 'ES' || ['MX', 'AR', 'CO', 'CL'].includes(country)) detectedLang = 'es';
                        else if (country === 'TR') detectedLang = 'tr';
                        else if (['KE', 'TZ', 'UG'].includes(country)) detectedLang = 'sw';
                        else if (country === 'CN') detectedLang = 'zh-CN';

                        if (detectedLang !== 'en') {
                            document.cookie = "googtrans=/en/" + detectedLang + "; path=/";
                            document.cookie = "googtrans=/en/" + detectedLang + "; path=/; domain=" + window.location.hostname;
                            changeLanguage(detectedLang);
                            let sel = document.getElementById('custom-lang-selector');
                            if (sel) sel.value = detectedLang;
                        }
                    })
                    .catch(err => {
                        // Fallback to browser language
                        let browserLang = navigator.language || navigator.userLanguage;
                        let langCode = browserLang.split('-')[0];
                        let supported = ['en','am','ar','zh','fr','de','it','ja','ko','pt','ru','es','sw','tr'];
                        if (supported.includes(langCode)) {
                            if (langCode === 'zh') langCode = 'zh-CN';
                            if (langCode !== 'en') {
                                document.cookie = "googtrans=/en/" + langCode + "; path=/";
                                changeLanguage(langCode);
                                let sel = document.getElementById('custom-lang-selector');
                                if (sel) sel.value = langCode;
                            }
                        }
                    });
            } else {
                let sel = document.getElementById('custom-lang-selector');
                if (sel) sel.value = match[1];
            }
        }, 1000);
    });
})();

// ===== DYNAMIC NAVBAR FOR PASSENGER LOGIN STATE =====
(function() {
    function updateNavbar() {
        const navLinks = document.querySelector('.nav-links');
        if (!navLinks) return;

        fetch('api_session.php')
            .then(res => res.json())
            .then(data => {
                // Remove existing auth related links from the HTML to render them cleanly
                Array.from(navLinks.children).forEach(li => {
                    const a = li.querySelector('a');
                    if (a) {
                        const href = a.getAttribute('href');
                        if (href && (href.includes('admin_login.php') || href.includes('passenger_login.php') || href.includes('passenger_register.php') || href.includes('passenger_dashboard.php') || href.includes('passenger_logout.php'))) {
                            li.remove();
                        }
                    }
                });

                if (data.logged_in) {
                    // Logged in: Show Dashboard & Logout
                    const dashLi = document.createElement('li');
                    dashLi.innerHTML = `<a href="passenger_dashboard.php" class="admin-button active">Dashboard</a>`;
                    navLinks.appendChild(dashLi);

                    const logoutLi = document.createElement('li');
                    logoutLi.innerHTML = `<a href="passenger_logout.php" style="color: #ff6b6b !important; font-weight: 600;">Logout</a>`;
                    navLinks.appendChild(logoutLi);
                } else {
                    // Not logged in: Show Login and Admin Login
                    const loginLi = document.createElement('li');
                    loginLi.innerHTML = `<a href="passenger_login.php" class="admin-button active" style="background: var(--gold) !important; color: var(--dark) !important; margin-right: 5px;">Passenger Login</a>`;
                    navLinks.appendChild(loginLi);

                    const adminLi = document.createElement('li');
                    adminLi.innerHTML = `<a href="admin_login.php" class="admin-button">Admin Login</a>`;
                    navLinks.appendChild(adminLi);
                }
            })
            .catch(err => console.error("Session check failed:", err));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', updateNavbar);
    } else {
        updateNavbar();
    }
})();


