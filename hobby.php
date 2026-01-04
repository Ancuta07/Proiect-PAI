<?php
session_start();
if (!isset($_SESSION['user'])) { 
    header("Location: login.php");
    exit; 
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Proiect PAI - <?= isset($page_title)? $page_title : 'Panou' ?></title>

  <link rel="stylesheet" href="style.css">
  <script defer src="menu.js"></script>
</head>
<body class="hobby-page">
  <div class="hobby-container">
    <header class="header">
      <div class="brand"></div>
      <nav class="nav" role="navigation" aria-label="Meniu principal">
        <a href="index.php">Home</a>
        <a href="cv.php">CV</a>
        <a href="portofoliu.php">Portofoliu</a>
        <a href="hobby.php">Hobby</a>
        <a href="map.php">Map</a>
        <a class="btn-primary" href="logout.php">Logout</a>
      </nav>
      <!-- mobile -->
      <button id="mobileBtn" class="mobile-toggle" aria-expanded="false">
        ☰ Meniu
      </button>
      <div id="mobileMenu" class="mobile-menu" style="display:none; right:20px;">
        <a href="index.php">Home</a>
        <a href="cv.php">CV</a>
        <a href="portofoliu.php">Portofoliu</a>
        <a href="hobby.php">Hobby</a>
        <a href="map.php">Map</a>
        <a href="logout.php">Logout</a>
      </div>
    </header>
    
   <!-- page content starts here -->
    <div class="hobby-wrapper">
      <h1>Hobby-urile Mele</h1>
      <p class="hobby-intro">Activități care mă inspiră și mă ajută să mă dezvolt constant</p>
      
      <div class="hobbies-grid">
        
        <!-- Hobby 1 - Drumeții -->
        <div class="hobby-card">
          <div class="hobby-image-container">
            <img src="hiking.jpeg" alt="Drumeții montane" class="hobby-img">
            <div class="hobby-overlay">
              <span class="hobby-icon">🏔️</span>
            </div>
          </div>
          <div class="hobby-content">
            <h3>Drumeții Montane și Activități în Aer Liber</h3>
            <p>Pasiunea mea pentru natură mă duce des pe potecile montane. Drumeția îmi oferă o evadare din rutina zilnică și șansa de a explora peisaje spectaculoase. Fiecare traseu este o nouă aventură care îmi îmbunătățește rezistența fizică și mentală.</p>
          </div>
        </div>

        <!-- Hobby 2 - Sport -->
        <div class="hobby-card">
          <div class="hobby-image-container">
            <img src="sport.jpeg" alt="Sport și fitness" class="hobby-img">
            <div class="hobby-overlay">
              <span class="hobby-icon">💪</span>
            </div>
          </div>
          <div class="hobby-content">
            <h3>Activități Sportive și Stil de Viață Activ</h3>
            <p>Menținerea unui stil de viață activ este esențială pentru mine. Practic diverse activități sportive care mă ajută să rămân energică și sănătoasă. Sportul îmi oferă disciplină, încredere și o stare de bine constantă.</p>
          </div>
        </div>

        <!-- Hobby 3 - Călătorii -->
        <div class="hobby-card">
          <div class="hobby-image-container">
            <img src="travel.jpeg" alt="Călătorii" class="hobby-img">
            <div class="hobby-overlay">
              <span class="hobby-icon">✈️</span>
            </div>
          </div>
          <div class="hobby-content">
            <h3>Călătorii și Explorarea de Culturi Noi</h3>
            <p>Călătoriile îmi lărgesc orizonturile și îmi oferă perspective noi asupra vieții. Îmi place să descopăr tradiții diferite, să gust bucate locale și să interacționez cu oameni din întreaga lume. Fiecare destinație îmi îmbogățește experiența personală.</p>
          </div>
        </div>

        <!-- Hobby 4 - Protecția animalelor -->
        <div class="hobby-card">
          <div class="hobby-image-container">
            <img src="animals.jpeg" alt="Protecția animalelor" class="hobby-img">
            <div class="hobby-overlay">
              <span class="hobby-icon">🐾</span>
            </div>
          </div>
          <div class="hobby-content">
            <h3>Protecția și Bunăstarea Animalelor</h3>
            <p>Am o dragoste profundă pentru animale și un interes activ în protecția lor. Consider că fiecare ființă merită respect și grijă. Mă implic în activități care promovează bunăstarea animalelor și încerc să contribui la crearea unui mediu mai bun pentru ele.</p>
          </div>
        </div>

        <!-- Hobby 5 - Snowboarding -->
        <div class="hobby-card">
          <div class="hobby-image-container">
            <img src="snowboard.jpeg" alt="Snowboarding" class="hobby-img">
            <div class="hobby-overlay">
              <span class="hobby-icon">🏂</span>
            </div>
          </div>
          <div class="hobby-content">
            <h3>Snowboarding</h3>
            <p>Iarna îmi aduce una dintre cele mai mari bucurii - snowboarding-ul. Adrenalina coborârii pe pârtie, peisajele înzăpezite și libertatea mișcării fac din acest sport o pasiune pe care o urmăresc cu entuziasm în fiecare sezon de iarnă.</p>
          </div>
        </div>

      </div>
    </div>
    <footer class="footer">
      © <?= date('Y') ?> Ciocirtau Ancuta • Programarea Aplicațiilor Internet
    </footer>
  </div>
</body>
</html>