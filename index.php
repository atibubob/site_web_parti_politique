
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DRKK</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background:rgb(231, 231, 231) ;
      color: #333;
    }
    header {
      background:linear-gradient(169deg,rgba(29, 79, 122, 1) 18%, rgba(130, 22, 22, 1) 69%, rgba(99, 97, 32, 1) 100%);
      padding: 20px;
      text-align: center;
    }
    header h2 {
      margin: 0;
      color: #fff;
      font-family:impact;
      letter-spacing:4px;
    }
    header P {
      color: #fff;
    }
    header img {
      width: 70px;
      height:70px;
    }
    nav {
      background: #003366;
      padding: 10px;
      text-align: center;
    }
    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }
    .section {
      padding: 40px 20px;
      max-width: 1000px;
      margin: auto;
    }
    .sectionabout h2 {
      text-align: center;
      margin-bottom: 20px;
      color:red;
    }
    .sectionabout p {
      line-height: 1.6;
      text-align: justify;
      font-weight:bold;
      color:red;
      text-align:center;
    }
    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .gallery img, .gallery video {
      width: 100%;
      border-radius: 10px;
    }
    .leaders {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    .leader {
      background: white;
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      width: 200px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .leader img {
      width: 100%;
      border-radius: 10px;
    }
    footer {
      background: #004080;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
    footer a {
      color: #ddd;
      text-decoration: none;
      margin: 0 10px;
    }
    .sectionabout{
   
    }
  </style>
</head>
<body>

  <header>
    <h2>DYNAMIQUE ROLAND KIKUNDA KIKI</h1>
    <img src="uploads/DRKK.jpg" alt="Manifestation pacifique">
    <p>L'UNITE C'EST NOTRE VICTOIRE</p>
  </header>

  <nav>
    <a href="#about">Le Parti</a>
    <a href="home.php">Activités</a>
    <a href="membre.html">Membres</a>
    <a href="profil.html">mon profile</a>
  </nav>

  <section class="sectionabout" id="about">
    <h2>Notre Vision</h2>
    <p>
      Le Parti Égalité & Progrès œuvre pour une nation où chaque citoyen bénéficie
      des mêmes opportunités, sans discrimination. Nous croyons en un développement
      durable, en la participation citoyenne, et en la transparence politique.
    </p>
  </section>

  <section class="section" id="activities">
    <h2>Nos Activités</h2>
    <div class="gallery">
      <img src="uploads/p1.jpg" alt="Manifestation pacifique">
      <img src="uploads/p2.jpg" alt="Conférence éducative">
      <video src="uploads/6856828ced50f_Shrek_ndundu_-_Vinny_mundele(240p).mp4" controls poster="uploads/p1.jpg"></video>
      <img src="uploads/p3.jpg" alt="Campagne de sensibilisation">
    </div>
  </section>

  <section class="section" id="leaders">
    <h2>Nos Leaders</h2>
    <div class="leaders">
      <div class="leader">
        <img src="uploads/6851a57f870c2_8623831" alt="Présidente">
        <h3>Marie Kabila</h3>
        <p>Présidente du parti</p>
      </div>
      <div class="leader">
        <img src="uploads/685292d225ef0_beau-jeune-afro-americain-avec-tshirt-kaki.jpg" alt="Secrétaire Général">
        <h3>Jean Mbala</h3>
        <p>Secrétaire Général</p>
      </div>
      <!-- Ajoute d'autres leaders ici -->
    </div>
  </section>

  <footer id="contact">
    <p>Contactez-nous : <a href="mailto:contact@eprog.cd">contact@eprog.cd</a></p>
    <p>
      Suivez-nous :
      <a href="#">Facebook</a> |
      <a href="#">Twitter</a> |
      <a href="#">Instagram</a>
    </p>
    <p>&copy; 2025 Parti Égalité & Progrès - Tous droits réservés</p>
  </footer>

</body>
</html>
