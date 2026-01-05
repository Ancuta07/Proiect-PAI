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
<body class="home-page">


<main class="home-hero">
  <div class="hero-center">
    <h1>Proiect PAI</h1>
    <p class="hero-name">Ciocîrtău Ancuța</p>

    <div class="hero-actions">
  <div class="hero-buttons">
    <a href="cv.php" class="hero-btn">CV</a>
    <a href="portofoliu.php" class="hero-btn">Portofoliu</a>
    <a href="hobby.php" class="hero-btn">Hobby-uri</a>
    <a href="map.php" class="hero-btn">Hartă</a>
  </div>

  <div class="logout-center">
    <a href="logout.php" class="hero-btn logout-btn">Logout</a>
  </div>
</div>


      <!-- mobile -->
      <button id="mobileBtn" class="mobile-toggle" aria-expanded="false">
        ☰ Meniu
      </button>
      <div id="mobileMenu" class="mobile-menu" style="display:none; right:20px;">
        <a href="index.php">Home</a>
        <a href="cv.php">CV</a>
        <a href="portofoliu.php">Portofoliu</a>
        <a href="hobby.php">Hobby</a>
        <a href="map.php">Hartă</a>
        <a href="logout.php">Logout</a>
      </div>
    </header>

    <!-- page content starts here -->


    <footer class="footer">
      © <?= date('Y') ?> Ciocîrtău Ancuța • Programarea Aplicațiilor Internet
    </footer>
  </div>
</body>
</html>

</body>
</html>

