
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bivince Mumbaka Buluku | Portfolio professionnel</title>
    <meta name="description" content="Portfolio professionnel de Bivince Mumbaka Buluku, licencié en informatique, option génie logiciel.">

    <style>
        :root {
            --background: #080b12;
            --surface: #101725;
            --surface-light: #141f30;
            --blue: #168cff;
            --blue-light: #49a8ff;
            --white: #f5f7fa;
            --muted: #bdc7d5;
            --border: #1c2b42;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--white);
            line-height: 1.7;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
        }

        /* NAVIGATION */

        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(8, 11, 18, .96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 15px 7%;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            color: var(--blue);
            font-size: 22px;
            font-weight: bold;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 19px;
            list-style: none;
        }

        .nav-links a {
            color: var(--white);
            font-size: 14px;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid var(--border);
            color: white;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 24px;
            cursor: pointer;
        }

        /* SECTIONS */

        section {
            padding: 90px 8%;
            scroll-margin-top: 75px;
        }

        .section-title {
            font-size: clamp(27px, 4vw, 36px);
            text-align: center;
            margin-bottom: 15px;
        }

        .section-title span,
        .blue {
            color: var(--blue);
        }

        .section-subtitle {
            color: var(--muted);
            text-align: center;
            max-width: 700px;
            margin: 0 auto 40px;
        }

        /* ACCUEIL */

        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            background:
                radial-gradient(circle at 80% 30%, rgba(22,140,255,.12), transparent 35%);
        }

        .hero-content {
            flex: 1;
        }

        .hero-label {
            display: inline-block;
            color: var(--blue-light);
            background: rgba(22,140,255,.10);
            border: 1px solid rgba(22,140,255,.30);
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 13px;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 58px);
            line-height: 1.2;
            margin: 12px 0;
        }

        .hero h1 span {
            color: var(--blue);
        }

        .hero h2 {
            font-size: 22px;
            color: var(--muted);
            margin-bottom: 20px;
            font-weight: 500;
        }

        .hero-description {
            color: var(--muted);
            max-width: 650px;
            margin-bottom: 25px;
        }

        .hero-photo-container {
            position: relative;
            flex-shrink: 0;
        }

        .profile-photo {
            width: 310px;
            height: 360px;
            object-fit: cover;
            border-radius: 25px;
            border: 3px solid var(--blue);
            box-shadow: 0 0 45px rgba(22,140,255,.20);
        }

        .photo-decoration {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid rgba(22,140,255,.35);
            border-radius: 25px;
            top: 15px;
            left: 15px;
            z-index: -1;
        }

        /* BOUTONS */

        .btn {
            display: inline-block;
            padding: 12px 22px;
            margin: 6px 6px 6px 0;
            border-radius: 8px;
            background: var(--blue);
            color: white;
            font-weight: bold;
            transition: .3s;
            border: 1px solid var(--blue);
        }

        .btn:hover {
            background: #006bd1;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(22,140,255,.20);
        }

        .btn-outline {
            background: transparent;
            color: var(--blue);
        }

        .btn-outline:hover {
            color: white;
        }

        .btn-whatsapp {
            background: #168cff;
        }

        /* A PROPOS */

        .about-content {
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .about-content p {
            color: var(--muted);
            margin-bottom: 17px;
        }

        /* CARTES */

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: linear-gradient(145deg, var(--surface), #0c1320);
            border: 1px solid var(--border);
            padding: 27px;
            border-radius: 15px;
            transition: .35s;
        }

        .card:hover {
            transform: translateY(-7px);
            border-color: var(--blue);
            box-shadow: 0 12px 30px rgba(22,140,255,.10);
        }

        .card-icon {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .card h3 {
            color: var(--blue-light);
            margin-bottom: 13px;
            font-size: 19px;
        }

        .card p,
        .card li {
            color: var(--muted);
            font-size: 15px;
        }

        .card ul {
            padding-left: 20px;
        }

        .card li {
            margin-bottom: 5px;
        }

        /* COMPETENCES */

        .skill-tag {
            display: inline-block;
            padding: 7px 12px;
            margin: 5px 3px;
            border-radius: 6px;
            color: #dceeff;
            background: rgba(22,140,255,.12);
            border: 1px solid rgba(22,140,255,.25);
            font-size: 13px;
        }

        /* EXPERIENCES */

        .experience-date {
            color: var(--blue-light);
            font-size: 13px;
            margin-bottom: 8px;
            display: block;
        }

        /* FORMATION */

        .education-card {
            border-left: 3px solid var(--blue);
        }

        /* CV */

        .cv-section {
            text-align: center;
        }

        .cv-description {
            color: var(--muted);
            margin-bottom: 25px;
        }

        .cv-image-container {
            max-width: 850px;
            margin: 30px auto;
            padding: 12px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(22,140,255,.15);
        }

        .cv-image {
            display: block;
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        /* CONTACT */

        .contact-box {
            max-width: 750px;
            margin: auto;
            padding: 35px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            text-align: center;
        }

        .contact-box p {
            color: var(--muted);
            margin: 12px 0;
        }

        /* FOOTER */

        footer {
            padding: 30px 15px;
            text-align: center;
            background: #05070c;
            color: #8994a5;
            border-top: 1px solid var(--border);
        }

        footer span {
            color: var(--blue);
        }

        /* ANIMATIONS */

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            header {
                padding: 14px 5%;
            }

            .menu-toggle {
                display: block;
            }

            nav {
                flex-wrap: wrap;
            }

            .nav-links {
                display: none;
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 0;
                padding: 10px 0;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links li a {
                display: block;
                padding: 10px;
                border-bottom: 1px solid var(--border);
            }

            section {
                padding: 65px 6%;
            }

            .hero {
                min-height: auto;
                flex-direction: column-reverse;
                text-align: center;
                gap: 35px;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .profile-photo {
                width: 250px;
                height: 290px;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 18px;
            }

            .hero h2 {
                font-size: 19px;
            }

            .hero h1 {
                font-size: 35px;
            }

            section {
                padding: 55px 5%;
            }

            .card {
                padding: 22px;
            }

            .contact-box {
                padding: 25px 15px;
            }

            .btn {
                padding: 11px 15px;
                font-size: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

<header>
    <nav class="container">
        <div class="logo">BIVINCE MB.</div>

        <button
            class="menu-toggle"
            id="menuToggle"
            aria-label="Ouvrir le menu"
            aria-expanded="false"
            aria-controls="navLinks">
            ☰
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="#accueil">Accueil</a></li>
            <li><a href="#apropos">À propos</a></li>
            <li><a href="#competences">Compétences</a></li>
            <li><a href="#realisations">Projets</a></li>
            <li><a href="#experiences">Expériences</a></li>
            <li><a href="#formation">Formation</a></li>
            <li><a href="#cv">Mon CV</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<main>

    <!-- ACCUEIL -->

    <section class="hero" id="accueil">

        <div class="hero-content reveal">

            <span class="hero-label">BIENVENUE SUR MON PORTFOLIO</span>

            <h1>
                Je suis <span>Bivince Mumbaka Buluku</span>
            </h1>

            <h2>Développeur en génie logiciel</h2>

            <p class="hero-description">
                Licencié en informatique, passionné par le développement
                logiciel, les bases de données et les nouvelles technologies.
                Je m'intéresse à la conception de solutions numériques
                adaptées aux besoins réels.
            </p>

            <a href="#realisations" class="btn">
                Découvrir mes projets
            </a>

            <a href="#cv" class="btn btn-outline">
                Voir mon CV
            </a>

        </div>

        <div class="hero-photo-container reveal">

            <img
                src="{{ asset('images/bivince.jpg') }}"
                alt="Photo de Bivince Mumbaka Buluku"
                class="profile-photo">

            <div class="photo-decoration"></div>

        </div>

    </section>

    <!-- A PROPOS -->

    <section id="apropos">

        <h2 class="section-title">À <span>propos</span> de moi</h2>

        <p class="section-subtitle">
            Découvrez mon profil, mes centres d'intérêt et ma vision professionnelle.
        </p>

        <div class="about-content reveal">

            <p>
                Je suis <strong>Bivince Mumbaka Buluku</strong>,
                licencié en informatique, option génie logiciel,
                à la Faculté des Sciences de l'Université de Bandundu.
            </p>

            <p>
                Mon parcours m'a permis de développer des connaissances
                dans le domaine du développement informatique,
                de la gestion des bases de données et des réseaux.
            </p>

            <p>
                J'ai également acquis une expérience dans la formation
                en informatique et participé à des activités liées
                à la mise en place de solutions informatiques.
            </p>

            <p>
                Mon ambition est de continuer à apprendre, de renforcer
                mes compétences et de contribuer à la transformation
                numérique à travers des projets utiles et innovants.
            </p>

        </div>

    </section>

    <!-- COMPETENCES -->

    <section id="competences">

        <h2 class="section-title">Mes <span>compétences</span></h2>

        <p class="section-subtitle">
            Les technologies, outils et domaines informatiques
            que j'utilise ou que j'étudie.
        </p>

        <div class="cards">

            <div class="card reveal">
                <div class="card-icon">💻</div>
                <h3>Développement web</h3>

                <span class="skill-tag">HTML</span>
                <span class="skill-tag">CSS</span>
                <span class="skill-tag">JavaScript</span>
                <span class="skill-tag">PHP</span>
                <span class="skill-tag">Laravel</span>
            </div>

            <div class="card reveal">
                <div class="card-icon">🗄️</div>
                <h3>Bases de données</h3>

                <span class="skill-tag">PostgreSQL</span>
                <span class="skill-tag">MySQL</span>
                <span class="skill-tag">phpMyAdmin</span>

                <p style="margin-top:12px;">
                    Conception, organisation et gestion
                    de bases de données.
                </p>
            </div>

            <div class="card reveal">
                <div class="card-icon">🛠️</div>
                <h3>Outils informatiques</h3>

                <span class="skill-tag">Visual Studio Code</span>
                <span class="skill-tag">Python</span>
                <span class="skill-tag">Microsoft Office</span>
                <span class="skill-tag">Réseaux LAN</span>
            </div>

            <div class="card reveal">
                <div class="card-icon">🚀</div>
                <h3>Domaines d'intérêt</h3>

                <span class="skill-tag">Intelligence artificielle</span>
                <span class="skill-tag">Développement mobile</span>
                <span class="skill-tag">Domotique</span>
                <span class="skill-tag">Transformation numérique</span>
            </div>

        </div>

    </section>

    <!-- REALISATIONS -->

    <section id="realisations">

        <h2 class="section-title">Mes <span>réalisations</span></h2>

        <p class="section-subtitle">
            Quelques travaux académiques et personnels
            réalisés dans le domaine informatique.
        </p>

        <div class="cards">

            <div class="card reveal">
                <div class="card-icon">🏠</div>
                <h3>Maison intelligente</h3>

                <p>
                    Conception et présentation d'un projet académique
                    de domotique portant sur une maison intelligente.
                </p>
            </div>

            <div class="card reveal">
                <div class="card-icon">🗃️</div>
                <h3>Gestion de bases de données</h3>

                <p>
                    Réalisation de projets personnels et académiques
                    portant sur la conception et la gestion de bases
                    de données avec phpMyAdmin.
                </p>
            </div>

            <div class="card reveal">
                <div class="card-icon">🌐</div>
                <h3>Système d'information et réseau LAN</h3>

                <p>
                    Participation à la mise en place d'un système
                    d'information et à la création d'un réseau LAN
                    au sein du service informatique de la DGRAD Kwilu.
                </p>
            </div>

        </div>

    </section>

    <!-- EXPERIENCES PROFESSIONNELLES -->

    <section id="experiences">

        <h2 class="section-title">Mes <span>expériences</span></h2>

        <p class="section-subtitle">
            Mon expérience professionnelle et mes activités pratiques.
        </p>

        <div class="cards">

            <div class="card reveal">
                <div class="card-icon">👨‍🏫</div>

                <span class="experience-date">2 ans d'expérience</span>

                <h3>Ingénieur formateur — NGB Creative</h3>

                <p>
                    Formation des apprenants à l'utilisation
                    de différents logiciels de bureautique
                    et outils informatiques.
                </p>
            </div>

            <div class="card reveal">
                <div class="card-icon">🏢</div>

                <span class="experience-date">Stage professionnel — 2024</span>

                <h3>DGRAD Kwilu — Service informatique</h3>

                <p>
                    Participation à la mise en place d'un système
                    d'information et à la création d'un réseau
                    informatique local (LAN) au sein du service.
                </p>
            </div>

        </div>

    </section>

    <!-- FORMATION -->

    <section id="formation">

        <h2 class="section-title">Mon <span>parcours académique</span></h2>

        <p class="section-subtitle">
            Mon parcours universitaire et mes formations complémentaires.
        </p>

        <div class="cards">

            <div class="card education-card reveal">
                <div class="card-icon">🎓</div>

                <h3>Licence en informatique</h3>

                <p><strong>Option :</strong> Génie logiciel</p>
                <p>Faculté des Sciences</p>
                <p>Université de Bandundu</p>
            </div>

            <div class="card education-card reveal">
                <div class="card-icon">🤖</div>

                <h3>Master 1 en Intelligence artificielle</h3>

                <p>Inscrit pour l'année académique 2026–2027.</p>
                <p>Université de Bandundu</p>
            </div>

            <div class="card education-card reveal">
                <div class="card-icon">📚</div>

                <h3>Formations complémentaires</h3>

                <p>
                    Conception et déploiement des applications mobiles.
                </p>

                <p>
                    Informatique, logiciels de bureautique
                    et bases de données.
                </p>
            </div>

        </div>

    </section>

    <!-- CV -->

    <section id="cv" class="cv-section">

        <h2 class="section-title">Mon <span>Curriculum Vitae</span></h2>

        <p class="cv-description">
            Découvrez mon CV directement sur cette page.
        </p>

        <div class="cv-image-container reveal">

            <img
                src="{{ asset('images/cv-page-1.png') }}"
                alt="CV de Bivince Mumbaka Buluku"
                class="cv-image">

        </div>

        <a
            href="{{ asset('images/cv-page-1.png') }}"
            download="CV-Bivince-Mumbaka-Buluku.png"
            class="btn">
            Télécharger mon CV
        </a>

    </section>

    <!-- CONTACT -->

    <section id="contact" class="contact">

        <h2 class="section-title">Me <span>contacter</span></h2>

        <p class="section-subtitle">
            Vous avez un projet, une proposition professionnelle
            ou une question ? N'hésitez pas à me contacter.
        </p>

        <div class="contact-box reveal">

            <p>
                <strong>Téléphone / WhatsApp :</strong><br>
                +243 832 833 411
            </p>

            <p>
                <strong>Localisation :</strong><br>
                Kinshasa, République démocratique du Congo
            </p>

            <a
                href="https://wa.me/243832833411"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-whatsapp">
                Me contacter sur WhatsApp
            </a>

        </div>

    </section>

</main>

<!-- PIED DE PAGE -->

<footer>

    <p>
        © {{ date('Y') }} <span>Bivince Mumbaka Buluku</span>
        — Portfolio professionnel.
    </p>

    <p>Tous droits réservés.</p>

</footer>

<script>
    // Menu mobile
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', function () {
        const isOpen = navLinks.classList.toggle('active');

        menuToggle.setAttribute('aria-expanded', isOpen);
        menuToggle.textContent = isOpen ? '✕' : '☰';
    });

    // Fermer le menu après avoir sélectionné une rubrique
    document.querySelectorAll('.nav-links a').forEach(function (link) {
        link.addEventListener('click', function () {
            navLinks.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.textContent = '☰';
        });
    });

    // Apparition progressive des éléments au défilement
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        revealElements.forEach(function (element) {
            observer.observe(element);
        });
    } else {
        revealElements.forEach(function (element) {
            element.classList.add('visible');
        });
    }
</script>

</body>
</html>
