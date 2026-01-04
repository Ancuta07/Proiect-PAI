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


<body class="cv-page">
  
  <div class="cv-container">
   
    <header class="header">

     <div class="brand">
 
  
</div>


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

<main class="cv-container">
 <div class="cv-wrapper">


  <section class="cv-profile">
  <img src="poza2.jpg" alt="Poza profil" class="cv-profile-photo">

  <div class="cv-profile-info">
    <h1>Numele Tău</h1>
     <p class="cv-role">Student / Junior Software & Web Development</p>

    <p class="cv-text">
   <ul class="cv-list">
          <li><strong>Data nașterii:</strong> 12.05.2002</li>
          <li><strong>Naționalitate:</strong> Română</li>
          <li><strong>Adresă:</strong> Brașov, România</li>
          <li><strong>Email:</strong> nume.prenume@email.com</li>
          <li><strong>Telefon:</strong> +40 7xx xxx xxx</li>
        </ul>
    </p>


   
    <p class="cv-text">
      Student motivat, aflat în căutarea unei oportunități profesionale care să îmi permită aplicarea
      cunoștințelor tehnice dobândite în cadrul studiilor universitare și dezvoltarea continuă a
      competențelor în domeniul IT.
    </p>
  </div>
</section>

    <section class="cv-card">
  <h2 class="cv-section-title">Educație</h2>

  <div class="cv-timeline">

    <div class="cv-timeline-item">
      <div class="cv-timeline-year">2022 – 2026</div>
      <div class="cv-timeline-content">
        <h3>Licență</h3>
        <p>Universitatea Transilvania din Brașov</p>
        <p><strong>Facultatea:</strong> Inginerie Electrică și Știința Calculatoarelor</p>
        <p><strong>Specializarea:</strong> Telecomunicații și Tehnologii Informaționale</p>
      </div>
    </div>

    <div class="cv-timeline-item">
      <div class="cv-timeline-year">2001 – 2005</div>
      <div class="cv-timeline-content">
        <h3>Diplomă de Bacalaureat</h3>
        <p>Colegiul Tehnic Feroviar Brașov</p>
        <p><strong>Specializarea:</strong> Automatizare</p>
      </div>
    </div>

  </div>
</section>
<section class="cv-card">
  <h2 class="cv-section-title">Experiență extracuriculară</h2>

  <p class="cv-text">
    Practică de vară în cadrul companiei Capgemini, axată pe proiectarea și implementarea
    sistemelor digitale. În cadrul stagiului am utilizat mediul de dezvoltare Vivado și
    limbajul Verilog pentru implementarea și testarea proiectelor pe platforme FPGA,
    inclusiv aplicații cu afișare VGA.
    <br><br>
    Activitatea s-a desfășurat într-un cadru organizat, sub coordonarea unei echipe de
    specialiști, contribuind la dezvoltarea abilităților de lucru în echipă,
    analiză și rezolvare a problemelor tehnice.
  </p>
</section>

<section class="cv-card">
  <h2 class="cv-section-title">Competențe</h2>

  <h3>Competențe tehnice</h3>
  <ul class="cv-list">
    <li>Programare: C++, Java (nivel introductiv)</li>
  <li>Dezvoltare web: HTML, CSS (nivel de bază)</li>
  <li>Framework-uri & mobile: React, React Native</li>
  <li>Baze de date & API: SQL Developer, Postman</li>
  <li>Sisteme de operare: Linux, Ubuntu</li>
  <li>Rețelistică: Cisco Packet Tracer</li>
  <li>Electronică & simulare: Proteus, OrCAD, Vivado</li>
  <li>Programare hardware & embedded: Arduino, FPGA</li>
  <li>Simulare și modelare: MATLAB, Proteus, OrCAD</li>
</ul>
  <h3>Competențe personale</h3>
  <ul class="cv-list">
    <li>Capacitate de învățare rapidă</li>
    <li>Gândire analitică și atenție la detalii</li>
    <li>Abilități de lucru în echipă</li>
    <li>Responsabilitate și organizare</li>
    <li>Dorință de dezvoltare profesională în domeniul IT</li>
  </ul>
</section>




<section class="cv-card">
  <h2 class="cv-section-title">Proiecte academice</h2>

  <ul class="cv-list">
    <li>Telefonie și Fluxuri Multimedia – proiect academic</li>
    <li>Coș de gunoi inteligent – sistem embedded</li>
    <li>Proiect de inginerie audio</li>
    <li>Rețele de calculatoare – simularea unei clinici medicale pe 4 etaje</li>
    <li>Aplicație de rezervări – React și React Native</li>
    <li>TaskFlow – aplicație dezvoltată în echipă folosind React și React Native</li>
  </ul>
</section>

<!-- LIMBI STRĂINE -->
 <section class="cv-card">
  <h2 class="cv-section-title">Limbi străine</h2>
  <ul class="cv-list">
    <li>Română – limbă maternă</li>
    <li>Engleză – nivel mediu</li>
    <li>Germană – nivel începător</li>
  </ul>
</section>

<section class="cv-card">
  <h2 class="cv-section-title">Interese și hobby-uri</h2>

  <ul class="cv-list">
    <li>Drumeții montane și activități în aer liber</li>
    <li>Activități sportive și menținerea unui stil de viață activ</li>
    <li>Călătorii și explorarea de culturi noi</li>
    <li>Interes pentru protecția și bunăstarea animalelor</li>
    <li>Snowboarding</li>
  </ul>
</section>


      <section class="cv-card center">
        <p>Aici poți descărca CV-ul tău în format PDF.</p>
        <button onclick="generatePDF()" class="btn-primary">
          Descarcă CV (PDF)
        </button>
      </section>

    </main>

    <footer class="footer">
      © <?= date('Y') ?> Ciocirtau Ancuta • Programarea Aplicațiilor Internet
    </footer>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
 <script>
function generatePDF() {
  // Scroll sus pentru a fi sigur că începe de la top
  window.scrollTo(0, 0);
  
  const element = document.querySelector('.cv-wrapper');
  
  // Ascunde header-ul și butonul temporar
  const header = document.querySelector('.header');
  const downloadSection = document.querySelector('.cv-card.center');
  
  if (header) header.style.display = 'none';
  if (downloadSection) downloadSection.style.display = 'none';
  
  // Așteaptă puțin ca DOM-ul să se actualizeze
  setTimeout(() => {
    const opt = {
      margin: [10, 10, 10, 10],
      filename: 'CV_Ciocirtau_Ancuta.pdf',
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { 
        scale: 2,
        useCORS: true,
        logging: true,
        scrollY: 0,
        scrollX: 0,
        y: 0,
        windowHeight: element.scrollHeight + element.offsetTop
      },
      jsPDF: { 
        unit: 'mm', 
        format: 'a4', 
        orientation: 'portrait'
      },
      pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
    };
    
    html2pdf().set(opt).from(element).save().then(() => {
      // Arată din nou header-ul și butonul
      if (header) header.style.display = '';
      if (downloadSection) downloadSection.style.display = '';
    });
  }, 100);
}
</script>
</body>
</html>