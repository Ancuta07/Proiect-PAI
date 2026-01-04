<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

// --- Adăugare punct nou ---
if (isset($_POST['addPoint'])) {
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];
    $desc = $_POST['descr'];

    $stmt = $cnx->prepare("INSERT INTO points (lat, `long`, description) VALUES (?, ?, ?)");
    $stmt->bind_param("dds", $lat, $lng, $desc);
    $stmt->execute();
    $stmt->close();

    header("Location: map.php");
    exit;
}

// --- Preluare puncte pentru hartă ---
$points = $cnx->query("SELECT * FROM points");

$page_title = "Harta";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Harta</title>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD5puzdjnFXiBbC3BQpKuJ7dC-nbw-xgz8"></script>
  <link rel="stylesheet" href="style.css">

    <script>
  function initMap() {
      var map = new google.maps.Map(document.getElementById('harta'), {
          zoom: 6,
          center: {lat: 45.0, lng: 25.0}
      });

      <?php if ($points): while ($p = $points->fetch_assoc()): ?>
      new google.maps.Marker({
          position: {lat: <?= $p['lat'] ?>, lng: <?= $p['long'] ?>},
          map: map,
          title: "<?= htmlspecialchars($p['description']) ?>"
      });
      <?php endwhile; endif; ?>
  }
  </script>
</head>
<body onload="initMap()">

<div class="container">

    <!-- HEADER + NAV -->
    <header class="header">
      <div class="brand">
        <div class="logo">PAI</div>
        
      </div>

      <nav class="nav">
        <a href="index.php">Home</a>
        <a href="cv.php">CV</a>
        <a href="portofoliu.php">Portofoliu</a>
        <a href="hobby.php">Hobby</a>
        <a href="map.php">Map</a>
        <a class="btn-primary" href="logout.php">Logout</a>
      </nav>

      <button id="mobileBtn" class="mobile-toggle">☰ Meniu</button>
      <div id="mobileMenu" class="mobile-menu" style="display:none;">
        <a href="index.php">Home</a>
        <a href="cv.php">CV</a>
        <a href="portofoliu.php">Portofoliu</a>
        <a href="hobby.php">Hobby</a>
        <a href="map.php">Map</a>
        <a href="logout.php">Logout</a>
      </div>
    </header>

    <!-- CONȚINUT PAGINĂ -->
    <div class="card">
      <div class="page-title">
        <h1>Harta călătoriilor mele</h1>
        <div class="text-muted">Bine ai venit, <?= htmlspecialchars($_SESSION['user']) ?></div>
      </div>

      <!-- Harta -->
      <div class="map-wrapper" id="harta"></div>
    </div>

    <!-- Formular pentru adăugarea punctelor -->
    <div class="card" style="margin-top:20px;">
      <h2>Adăugare punct nou</h2>
<form method="POST">
  <label>Latitudine:</label><br>
  <input type="text" name="lat" required><br><br>

  <label>Longitudine:</label><br>
  <input type="text" name="lng" required><br><br>

  <label>Descriere:</label><br>
  <input type="text" name="descr" required><br><br>

  <button class="btn-primary" type="submit" name="addPoint">Adaugă punct</button>
</form>

    </div>

    <footer class="footer">
      © <?= date('Y') ?> Ciocirtau Ancuta • Programarea Aplicațiilor Internet
    </footer>

</div>
</body>
</html>