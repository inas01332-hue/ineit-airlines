$customWidget = @"
  <!-- Custom Language Selector -->
  <div style="position:fixed; bottom:20px; right:20px; z-index:9999; background:white; padding:10px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.2); display:flex; align-items:center; gap:8px;">
    <i class="fas fa-globe" style="color:#8c6239; font-size:1.2rem;"></i>
    <select id="custom-lang-selector" onchange="changeLanguage(this.value)" style="border:1px solid #eae5dc; border-radius:8px; padding:5px 10px; font-family:'Poppins', sans-serif; color:#3d2314; outline:none; cursor:pointer;">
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
"@

$customJs = @"
// Google Translate Integration
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', autoDisplay: false}, 'google_translate_element');
}
function changeLanguage(lang) {
  document.cookie = "googtrans=/en/" + lang + "; path=/;";
  document.cookie = "googtrans=/en/" + lang + "; path=/; domain=" + window.location.hostname;
  window.location.reload();
}
window.addEventListener('load', function() {
  let match = document.cookie.match(/googtrans=\/en\/([a-zA-Z-]+)/);
  if (match && match[1]) {
    let sel = document.getElementById('custom-lang-selector');
    if(sel) sel.value = match[1];
  }
});
"@

$files = Get-ChildItem -Path "C:\xampp\htdocs\redu" -Include *.html, *.php -Recurse

foreach ($f in $files) {
    $content = Get-Content $f.FullName -Raw

    $changed = $false

    if ($content -match '<div\s+id="google_translate_element"') {
        # 1. Replace the Google Translate div
        $content = $content -replace '(?s)<div\s+id="google_translate_element"[^>]*>.*?</div>', $customWidget
        
        # 2. Replace the old googleTranslateElementInit function
        $content = $content -replace '(?s)(//\s*Google Translate[\r\n]*)?function\s+googleTranslateElementInit\s*\(\)\s*\{[^\}]*\}', $customJs
        
        Set-Content $f.FullName $content
        Write-Host "Updated $($f.Name)"
    }
}
