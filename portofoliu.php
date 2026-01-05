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

<body class="portofoliu">
  <div class="portofoliu-container">
    <header class="header">
      <div class="brand">
    
        
</div>

      <nav class="nav" role="navigation" aria-label="Meniu principal">
        <a href="index.php">Home</a>
        <a href="cv.php">CV</a>
        <a href="portofoliu.php">Portofoliu</a>
        <a href="hobby.php">Hobby</a>
        <a href="map.php">Hartă</a>
        <a class="btn-primary" href="logout.php">Logout</a>
      </nav>

      <!-- mobile -->
      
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
<main class="portofoliu-container">
<div class="portofoliu-wrapper">
      <h1>Portofoliu</h1>
      
      <ul class="projects-list">
        
        <!-- Proiect 1 -->
        <li class="project-item project-1">
  <div class="project-content">
    <h3>Proiect - Telefonie și Fluxuri Multimedia</h3>
    <p>Proiectul are ca scop proiectarea unei rețele celulare pentru telefonie mobilă, care acoperă ruta Brașov – Sânpetru – Bod – Hăghig, folosind aplicația Radio Mobile. Frecvența de operare este 900 MHz, corespunzând standardului GSM. Rețeaua va fi simulată pentru a verifica acoperirea și parametrii de propagare.</p>
  </div>
  <div class="portfoliu-images">
    <img src="poza5.jpg" alt="Hartă acoperire rețea" class="portfoliu-img">
  </div>
</li>

        <!-- Proiect 2 -->
<li class="project-item project-2">
  <div class="project-content">
    <h3>Proiect - Coș de Gunoi Inteligent</h3>
    <p>Sistem IoT automat pentru gestionarea deșeurilor, echipat cu senzori ultrasonici pentru detectarea miscarii și servomotor pentru deschiderea capacului. Dispozitivul trimite notificări când coșul sesizeaza miscare și deschide capacul pentru a putea accesa utilitatea acestuia. Implementat folosind Arduino/ESP32 si alimentat cu o baterie de 9V.</p>
  </div>
  <div class="portfoliu-images">
    <img src="poza3.jpg" alt="Coș de gunoi inteligent - hardware" class="portfoliu-img">
    <img src="poza4.jpg" alt="Coș de gunoi inteligent - funcționalitate" class="portfoliu-img">
  </div>
</li>

       <!-- Proiect 3 -->
<li class="project-item project-3">
  <div class="project-content">
    <h3>Proiectarea unui circuit electronic destinat reglării digitale a intensității sonore în trepte și afișarea acestuia</h3>
    <p>Circuit electronic pentru controlul volumului audio cu reglare digitală în trepte. Sistemul utilizează un microcontroler pentru gestionarea nivelului de intensitate sonoră, afișaj LCD pentru vizualizarea volumului curent și butoane pentru ajustare. Implementarea include amplificator audio, rezistențe digitale și interfață de control intuitivă.</p>
  </div>
  <div class="portfoliu-images">
    <img src="poza6.jpg" alt="Circuit electronic volum" class="portfoliu-img">
    
  </div>
</li>

        <!-- Proiect 4 -->
       <li class="project-item project-4">
  <div class="project-content">
    <h3>Retele de Calculatoare - Simularea unei clinici medicale pe 4 etaje</h3>
    <p>Scopul acestui proiect este proiectarea și configurarea unei rețele complexe, similare cu o situație reală, pentru o clinică medicală organizată pe 4 etaje, utilizând tehnologii de comutare și rutare moderne (VLAN, STP, SSH, HTTPS, OSPF).</p>
  </div>
  <div class="portfoliu-images">
    <img src="poza7.jpg" alt="Circuit electronic volum" class="portfoliu-img">
    
  </div>
</li>

        <!-- Proiect 5 -->
       <li class="project-item project-5">
  <div class="project-content">
    <h3>Aplicatie Rezervari cu React si React Native</h3>
    <p>Platformă full-stack pentru gestionarea rezervărilor in saloane de infrumusetare, dezvoltată cu React pentru interfața web și React Native pentru aplicația mobilă. Sistemul include autentificare utilizatori, calendar interactiv pentru selectarea datelor, harta cu orasele unde se gasesc saloanele si o interfata cu imagini pentru a putea vizualiza locatiile. Backend implementat cu Node.js și MongoDB pentru sincronizare în timp real între platforme.</p>
  </div>
  <div class="portfoliu-images">
    <img src="poza8.jpeg" alt="Circuit electronic volum" class="portfoliu-img">
    
  </div>
</li>

 <!-- Proiect 6 -->
<li class="project-item project-6">
  <div class="project-content">
    <h3>Task Flow - proiect in echipa cu React si React native</h3>
    <p>Aplicație colaborativă de management proiecte și task-uri, dezvoltată în echipă folosind React și React Native. Permite crearea, stergerea, prioritizarea task-urilor. Utilizează Firebase pentru sincronizare live pentru managementul stării aplicației pe ambele platforme.</p>
  </div>
  <div class="portfoliu-images">
    <img src="poza9.jpeg" alt="Circuit electronic volum" class="portfoliu-img">
    
  </div>
</li>
</div>
</main>
  <footer class="footer">
      © <?= date('Y') ?> Ciocîrtău Ancuța • Programarea Aplicațiilor Internet
  </footer>
</div>
</body>
</html>
