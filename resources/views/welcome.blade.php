
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bivince Mumbaka Buluku | Portfolio</title>

    <meta name="description" content="Portfolio professionnel de Bivince Mumbaka Buluku, développeur en génie logiciel et passionné d'intelligence artificielle.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #050810;
            --surface: #0c1220;
            --blue: #1685ff;
            --blue-light: #50a8ff;
            --white: #ffffff;
            --gray: #a1a9b8;
            --border: rgba(255,255,255,0.09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            line-height: 1.7;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* NAVIGATION */

        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(5,8,16,0.92);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
        }

        nav {
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
        }

        .logo span {
            color: var(--blue);
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: var(--gray);
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--blue-light);
        }

        .menu-toggle {
            display: none;
            background: none;
            color: white;
            border: none;
            font-size: 28px;
            cursor: pointer;
        }

        /* ACCUEIL */

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 130px 0 70px;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 65px;
        }

        .tag {
            display: inline-block;
            padding: 8px 16px;
            border: 1px solid rgba(22,133,255,0.4);
            border-radius: 30px;
            color: var(--blue-light);
            background: rgba(22,133,255,0.08);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 65px);
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: var(--blue);
        }

        .hero-description {
            color: var(--gray);
            font-size: 16px;
            max-width: 580px;
            margin-bottom: 30px;
        }

        .buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
        }

        .btn-primary:hover {
            background: #0067d8;
            transform: translateY(-3px);
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: white;
        }

        .btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue-light);
        }

        /* PHOTO */

        .hero-image {
            display: flex;
            justify-content: center;
            position: relative;
        }

        .photo-frame {
            width: 360px;
            height: 460px;
            border-radius: 25px;
            padding: 5px;
            background: linear-gradient(145deg, var(--blue), #101b32, #50a8ff);
            box-shadow: 0 0 60px rgba(22,133,255,0.18);
            animation: floating 5s ease-in-out infinite;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 35%;
            border-radius: 21px;
            display: block;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* SECTIONS */

        section:not(.hero) {
            padding: 100px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 55px;
        }

        .section-title h2 {
            font-size: 36px;
            margin-bottom: 12px;
        }

        .section-title h2 span {
            color: var(--blue);
        }

        .section-title p {
            color: var(--gray);
            font-size: 14px;
        }

        /* A PROPOS */

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-text h3 {
            font-size: 26px;
            margin-bottom: 20px;
        }

        .about-text p {
            color: var(--gray);
            margin-bottom: 18px;
        }

        .about-info {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 30px;
            border-radius: 15px;
        }

        .info-item {
            padding: 13px 0;
            border-bottom: 1px solid var(--border);
            color: var(--gray);
            font-size: 14px;
        }

        .info-item:last-child {
            border: none;
        }

        .info-item strong {
            color: white;
        }

        /* COMPETENCES */

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .skill-card {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 30px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .skill-card:hover {
            border-color: var(--blue);
            transform: translateY(-6px);
        }

        .skill-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .skill-card h3 {
            margin-bottom: 12px;
            font-size: 19px;
        }

        .skill-card p {
            color: var(--gray);
            font-size: 14px;
        }

        /* PROJETS */

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .project-card {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 30px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .project-card:hover {
            border-color: var(--blue);
            transform: translateY(-5px);
        }

        .project-card .number {
            color: var(--blue);
            font-size: 14px;
            font-weight: 700;
        }

        .project-card h3 {
            font-size: 21px;
            margin: 15px 0;
        }

        .project-card p {
            color: var(--gray);
            font-size: 14px;
        }

        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .project-tags span {
            color: var(--blue-light);
            background: rgba(22,133,255,0.1);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        /* CONTACT */

        .contact-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 45px;
            text-align: center;
            max-width: 750px;
            margin: auto;
        }

        .contact-box h3 {
            font-size: 26px;
            margin-bottom: 15px;
        }

        .contact-box p {
            color: var(--gray);
            margin-bottom: 25px;
        }

        /* FOOTER */

        footer {
            padding: 30px 0;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--gray);
            font-size: 13px;
        }

        footer span {
            color: var(--blue);
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .buttons {
                justify-content: center;
            }

            .hero-image {
                grid-row: 1;
            }

            .photo-frame {
                width: 290px;
                height: 370px;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .skills-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 80px;
                left: 0;
                width: 100%;
                background: #0c1220;
                padding: 25px;
                flex-direction: column;
                gap: 20px;
                border-bottom: 1px solid var(--border);
            }

            .nav-links.active {
                display: flex;
            }

            .skills-grid,
            .projects-grid {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 29px;
            }

            section:not(.hero) {
                padding: 70px 0;
            }

            .contact-box {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <nav>
            <a href="#accueil" class="logo">BIVINCE<span>.</span></a>

            <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu">
                ☰
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#apropos">À propos</a></li>
                <li><a href="#competences">Compétences</a></li>
                <li><a href="#projets">Projets</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <!-- ACCUEIL -->

    <section class="hero" id="accueil">
        <div class="container hero-content">

            <div class="hero-text">
                <span class="tag">Bienvenue dans mon univers numérique</span>

                <h1>
                    Bonjour, je suis<br>
                    <span>Bivince Mumbaka Buluku</span>
                </h1>

                <p class="hero-description">
                    Développeur en génie logiciel, passionné par les nouvelles
                    technologies, le développement web, les bases de données
                    et l'intelligence artificielle.
                    Je transforme les idées en solutions numériques.
                </p>

                <div class="buttons">
                    <a href="#projets" class="btn btn-primary">
                        Découvrir mes projets
                    </a>

                    <a href="#contact" class="btn btn-outline">
                        Me contacter
                    </a>
                </div>
            </div>

            <div class="hero-image">
                <div class="photo-frame">
                    <img src="{{ asset('images/bivince.jpg') }}"
                         alt="Portrait de Bivince Mumbaka Buluku">
                </div>
            </div>

        </div>
    </section>

    <!-- A PROPOS -->

    <section id="apropos">
        <div class="container">

            <div class="section-title">
                <h2>À propos de <span>moi</span></h2>
                <p>Découvrez mon parcours et mon univers professionnel.</p>
            </div>

            <div class="about-content">

                <div class="about-text">
                    <h3>Un développeur passionné par l'innovation</h3>

                    <p>
                        Je suis Bivince Mumbaka Buluku, licencié en informatique,
                        option génie logiciel, à la Faculté des Sciences de
                        l'Université de Bandundu.
                    </p>

                    <p>
                        Je m'intéresse particulièrement à la conception
                        d'applications, au développement web, à la gestion
                        des bases de données et à l'intelligence artificielle.
                    </p>

                    <p>
                        Mon ambition est de concevoir des solutions informatiques
                        modernes, utiles et adaptées aux besoins de la société.
                    </p>
                </div>

                <div class="about-info">
                    <div class="info-item">
                        <strong>Nom complet :</strong> Bivince Mumbaka Buluku
                    </div>

                    <div class="info-item">
                        <strong>Formation :</strong> Génie logiciel
                    </div>

                    <div class="info-item">
                        <strong>Université :</strong> Université de Bandundu
                    </div>

                    <div class="info-item">
                        <strong>Spécialisation :</strong> Développement logiciel
                    </div>

                    <div class="info-item">
                        <strong>Études actuelles :</strong> Master 1 Intelligence artificielle
                    </div>

                    <div class="info-item">
                        <strong>Localisation :</strong> Kinshasa, RDC
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- COMPETENCES -->

    <section id="competences">
        <div class="container">

            <div class="section-title">
                <h2>Mes <span>compétences</span></h2>
                <p>Les domaines informatiques qui constituent mon univers.</p>
            </div>

            <div class="skills-grid">

                <div class="skill-card">
                    <div class="skill-icon">💻</div>
                    <h3>Développement web</h3>
                    <p>PHP, Laravel, HTML, CSS et JavaScript.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">🗄️</div>
                    <h3>Bases de données</h3>
                    <p>PostgreSQL, phpMyAdmin et gestion des données.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">🐍</div>
                    <h3>Programmation</h3>
                    <p>Python et conception de solutions informatiques.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">🤖</div>
                    <h3>Intelligence artificielle</h3>
                    <p>Apprentissage des concepts et des technologies de l'IA.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">🌐</div>
                    <h3>Réseaux informatiques</h3>
                    <p>Installation et configuration de réseaux locaux (LAN).</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">⚙️</div>
                    <h3>Outils informatiques</h3>
                    <p>Visual Studio Code, XAMPP et outils bureautiques.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- PROJETS -->

    <section id="projets">
        <div class="container">

            <div class="section-title">
                <h2>Mes <span>réalisations</span></h2>
                <p>Quelques projets et expériences de mon parcours informatique.</p>
            </div>

            <div class="projects-grid">

                <div class="project-card">
                    <span class="number">PROJET 01</span>
                    <h3>Maison intelligente</h3>
                    <p>
                        Projet de domotique présenté et défendu dans le cadre
                        de mon parcours en informatique. Une approche de
                        l'automatisation et du contrôle intelligent d'un habitat.
                    </p>

                    <div class="project-tags">
                        <span>Domotique</span>
                        <span>Innovation</span>
                        <span>Technologie</span>
                    </div>
                </div>

                <div class="project-card">
                    <span class="number">PROJET 02</span>
                    <h3>Gestion de bases de données</h3>
                    <p>
                        Travaux personnels et académiques autour de la création,
                        de l'organisation et de la gestion de bases de données.
                    </p>

                    <div class="project-tags">
                        <span>SQL</span>
                        <span>phpMyAdmin</span>
                        <span>PostgreSQL</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CONTACT -->

    <section id="contact">
        <div class="container">

            <div class="section-title">
                <h2>Entrons en <span>contact</span></h2>
                <p>Une idée, une collaboration ou un projet informatique ?</p>
            </div>

            <div class="contact-box">
                <h3>Construisons quelque chose d'exceptionnel.</h3>

                <p>
                    Je suis ouvert aux échanges professionnels,
                    aux collaborations et aux opportunités dans le domaine
                    des technologies numériques.
                </p>

                <a href="mailto:bmmumbaka@gmail.com"
                   class="btn btn-primary">
                    Envoyer un e-mail
                </a>
            </div>

        </div>
    </section>

</main>

<!-- FOOTER -->

<footer>
    <div class="container">
        <p>
            © <span id="year"></span>
            <span>Bivince Mumbaka Buluku</span>.
            Tous droits réservés.
        </p>
    </div>
</footer>

<script>
    // Menu mobile

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', function () {
        navLinks.classList.toggle('active');
    });

    // Fermer le menu après un clic

    document.querySelectorAll('.nav-links a').forEach(function(link) {
        link.addEventListener('click', function() {
            navLinks.classList.remove('active');
        });
    });

    // Année automatique

    document.getElementById('year').textContent =
        new Date().getFullYear();
</script>

</body>
</html>
