$files = Get-ChildItem -Path "C:\xampp\htdocs\redu" -Include *.php,*.html -Recurse

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    
    if ($content -match '(?s)<ul class="nav-links">.*?</ul>') {
        $fileName = $file.Name
        
        $activeHome = if ($fileName -eq "index.php") { ' class="active"' } else { '' }
        $activeExplore = if ($fileName -eq "explore.php") { ' class="active"' } else { '' }
        $activeRes = if ($fileName -eq "reservation.html") { ' class="active"' } else { '' }
        $activeBag = if ($fileName -eq "baggage.html") { ' class="active"' } else { '' }
        $activeStat = if ($fileName -eq "status.php") { ' class="active"' } else { '' }
        $activeMap = if ($fileName -eq "flight-map.php") { ' class="active"' } else { '' }
        $activeHotel = if ($fileName -eq "reccomendation.html") { ' class="active"' } else { '' }
        $activeAbout = if ($fileName -eq "about.html") { ' class="active"' } else { '' }
        $activeAdmin = if ($fileName -eq "admin_login.php") { ' class="admin-button active"' } else { ' class="admin-button"' }

        $newNav = @"
    <ul class="nav-links">
      <li><a href="index.php"$activeHome>Home</a></li>
      <li><a href="explore.php"$activeExplore>Explore</a></li>
      <li><a href="reservation.html"$activeRes>Reservation</a></li>
      <li><a href="baggage.html"$activeBag>Baggage</a></li>
      <li><a href="status.php"$activeStat>Status</a></li>
      <li><a href="flight-map.php"$activeMap>Flight Map</a></li>
      <li><a href="reccomendation.html"$activeHotel>Hotel Recommendation</a></li>
      <li><a href="about.html"$activeAbout>About</a></li>
      <li><a href="admin_login.php"$activeAdmin>Admin Login</a></li>
    </ul>
"@

        $content = $content -replace '(?s)<ul class="nav-links">.*?</ul>', $newNav
        Set-Content $file.FullName -Value $content
        Write-Host "Updated navbar in $fileName"
    }
}
