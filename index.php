<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Clinix - Prise de Rendez-vous Médical</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      color: #f1f1f1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    /* Header sticky transparent */
    nav.navbar {
      background: transparent !important;
      position: sticky;
      top: 0;
      z-index: 999;
      padding: 1rem 2rem;
      transition: background-color 0.4s ease;
    }
    nav.navbar.scrolled {
      background-color: #112d4e !important;
      box-shadow: 0 2px 8px rgba(0,0,0,0.5);
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: #f9f9f9 !important;
      letter-spacing: 2px;
    }
    .nav-link {
      color: #cbd5e0 !important;
      font-weight: 600;
      margin-right: 1.5rem;
      transition: color 0.3s ease;
      font-size: 1.1rem;
    }
    .nav-link:hover {
      color: #ff7e5f !important;
    }
    /* Hero section */
    .hero {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 5rem 1rem;
      background: linear-gradient(135deg, #3a6073 0%, #16222a 100%);
      box-shadow: inset 0 0 100px rgba(0,0,0,0.3);
      border-radius: 20px;
      max-width: 900px;
      margin: 3rem auto 5rem;
      color: #f1f1f1;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 1rem;
      letter-spacing: 3px;
      animation: fadeInDown 1s ease forwards;
      opacity: 0;
    }
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 2.5rem;
      max-width: 600px;
      animation: fadeInUp 1s ease 0.5s forwards;
      opacity: 0;
    }
    .hero .btn-primary {
      font-size: 1.25rem;
      font-weight: 700;
      padding: 1rem 2.5rem;
      border-radius: 50px;
      background: linear-gradient(90deg, #ff7e5f, #feb47b);
      border: none;
      transition: background 0.4s ease;
      animation: fadeInUp 1s ease 1s forwards;
      opacity: 0;
    }
    .hero .btn-primary:hover {
      background: linear-gradient(90deg, #feb47b, #ff7e5f);
      color: #222;
    }
    /* Footer */
    footer {
      background-color: #112d4e;
      padding: 1.5rem 0;
      text-align: center;
      color: #b0bec5;
      font-weight: 500;
      font-size: 0.9rem;
    }
    /* Animations */
    @keyframes fadeInDown {
      0% {
        opacity: 0;
        transform: translateY(-30px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    /* Responsive */
    @media (max-width: 576px) {
      .hero h1 {
        font-size: 2.5rem;
        letter-spacing: 1.5px;
      }
      .hero p {
        font-size: 1rem;
      }
      .nav-link {
        font-size: 1rem;
        margin-right: 1rem;
      }
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="#">Clinix</a>
    <button class="navbar-toggler btn btn-outline-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarMenu">
      <ul class="navbar-nav">
        <li class="nav-item"><a href="./patients/inscription.php" class="nav-link">S’inscrire</a></li>
        <li class="nav-item"><a href="monapp/login.php" class="nav-link">Se connecter</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="demandeDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Demande d'inscription
          </a>
          <ul class="dropdown-menu" aria-labelledby="demandeDropdown">
            <li><a class="dropdown-item" href="medecins/inscriptionmed.php">Médecin</a></li>
            <li><a class="dropdown-item" href="secretaires/inscriptionsec.php">Secrétaire</a></li>
          </ul>
        </li>
        <li class="nav-item"><a href="administrateur/login.php" class="nav-link">Admin</a></li>
      </ul>
      </ul>

    </div>
  </nav>

  <section class="hero shadow-lg">
    <h1>Bienvenue sur Clinix</h1>
    <p>Votre plateforme sécurisée pour prendre rendez-vous avec des professionnels de santé, simplement et rapidement.</p>
    <a href="inscription_patient.php" class="btn btn-primary">En Savoir Plus</a>
  </section>

  <footer>
    &copy; 2025 Clinix - Tous droits réservés
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
  <script>
    // je change l'apparence de la barre de navigation 
    window.addEventListener('scroll', () => {//ecouter levt du scroll
      const navbar = document.querySelector('nav.navbar');
      if(window.scrollY > 30) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
  </script>
  </body>
</html>
