
@extends('layouts.app')

@section('title', 'Accueil | Portfolio')

@section('content')

<header class="navbar">
    <a href="#" class="logo">Aziza<span>.</span></a>

    <nav>
        <a href="#home">Accueil</a>
        <a href="#about">À propos</a>
        <a href="#skills">Compétences</a>
        <a href="#projects">Projets</a>
        <a href="#contact">Contact</a>
    </nav>
</header>

<main>
    <section class="hero" id="home">

        <div class="hero-content">

            <p class="subtitle">BIENVENUE SUR MON PORTFOLIO</p>

            <h1>
                Bonjour, je suis
                <span>Aziza El Hamyani</span>
            </h1>

            <h2>Développeuse Web Junior</h2>

            <p class="description">
                Passionnée par le développement web,
                je crée des applications modernes,
                interactives et responsives.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="btn-primary">
                    Voir mes projets
                </a>

                <a href="#contact" class="btn-outline">
                    Me contacter
                </a>
            </div>

        </div>

        <div class="hero-image">
    <img
        src="{{ asset('images/profile.jpg') }}"
        alt="Photo professionnelle de Aziza El Hamyani"
        class="profile-image"
    >
</div>

    </section>

    
<section class="about" id="about">

    <div class="section-header">
        <p class="subtitle">DÉCOUVREZ MON PARCOURS</p>
        <h2>À propos de <span>moi</span></h2>
    </div>

    <div class="about-container">

        <div class="about-content">
            <h3>Développeuse Web Junior</h3>

            <p>
                Je suis une développeuse Web Junior passionnée
                par la création d'applications web modernes
                et interactives.
            </p>

            <p>
                Je possède des connaissances en HTML, CSS,
                JavaScript, PHP et MySQL. Je développe également
                mes compétences avec le framework Laravel.
            </p>

            <p>
                Sérieuse, motivée et curieuse, je souhaite
                continuer à apprendre, relever de nouveaux défis
                et développer mes compétences dans un environnement
                professionnel.
            </p>

            <a href="#contact" class="btn-primary">
                Collaborons ensemble
            </a>
        </div>

        <div class="about-cards">

            <div class="about-card">
                <span class="card-icon">🎓</span>
                <h3>Formation</h3>
                <p>Formation Solicode</p>
            </div>

            <div class="about-card">
                <span class="card-icon">💻</span>
                <h3>Développement</h3>
                <p>Frontend & Backend</p>
            </div>

            <div class="about-card">
                <span class="card-icon">🚀</span>
                <h3>Objectif</h3>
                <p>Stage en développement Web</p>
            </div>

        </div>

    </div>

</section>


   
<section class="skills" id="skills">

    <div class="section-header">
        <p class="subtitle">CE QUE JE SAIS FAIRE</p>
        <h2>Mes <span>compétences</span></h2>
        <p class="section-description">
            Les technologies et outils que j'utilise
            pour développer des applications web.
        </p>
    </div>

    <div class="skills-grid">

        <div class="skill-card">
            <div class="skill-icon">🌐</div>
            <h3>HTML5</h3>
            <p>Structure des pages web.</p>
        </div>

        <div class="skill-card">
            <div class="skill-icon">🎨</div>
            <h3>CSS3</h3>
            <p>Design et responsive design.</p>
        </div>

        <div class="skill-card">
            <div class="skill-icon">⚡</div>
            <h3>JavaScript</h3>
            <p>Interactions et dynamisme.</p>
        </div>

        <div class="skill-card">
            <div class="skill-icon">🐘</div>
            <h3>PHP</h3>
            <p>Développement Backend.</p>
        </div>

        <div class="skill-card">
            <div class="skill-icon">🗄️</div>
            <h3>MySQL</h3>
            <p>Gestion des bases de données.</p>
        </div>

        <div class="skill-card">
            <div class="skill-icon">🚀</div>
            <h3>Laravel</h3>
            <p>Développement d'applications web.</p>
        </div>

        <div class="skill-card">
            <div class="skill-icon">🔧</div>
            <h3>Git & GitHub</h3>
            <p>Gestion et partage du code.</p>
        </div>

    </div>

</section>


   
<section class="projects" id="projects">

    <div class="section-header">
        <p class="subtitle">MES RÉALISATIONS</p>
        <h2>Mes <span>projets</span></h2>
        <p class="section-description">
            Découvrez quelques projets réalisés durant mon parcours
            de formation en développement web.
        </p>
    </div>

    <div class="projects-grid">

        <!-- Projet 1 -->
        <article class="project-card">
            <div class="project-number">01</div>
            <div class="project-icon">🧺</div>

            <h3>Artisanry</h3>

            <p>
                Une plateforme e-commerce dédiée à la vente
                de produits de vannerie artisanale marocaine.
                Elle permet aux artisans de présenter leurs
                produits et de gérer leurs commandes.
            </p>

            <div class="project-tags">
                <span>HTML</span>
                <span>CSS</span>
                <span>PHP</span>
                <span>MySQL</span>
            </div>
        </article>

        <!-- Projet 2 -->
        <article class="project-card">
            <div class="project-number">02</div>
            <div class="project-icon">📚</div>

            <h3>Gestion des cours</h3>

            <p>
                Une application web permettant de gérer
                les cours, les formateurs et les matières
                à travers une API PHP et une base de données.
            </p>

            <div class="project-tags">
                <span>PHP</span>
                <span>MySQL</span>
                <span>JavaScript</span>
                <span>API</span>
            </div>
        </article>

        <!-- Projet 3 -->
        <article class="project-card">
            <div class="project-number">03</div>
            <div class="project-icon">⚡</div>

            <h3>Application Laravel</h3>

            <p>
                Un exercice de développement avec Laravel
                permettant de calculer la somme de deux
                nombres et de vérifier le résultat avec PHPUnit.
            </p>

            <div class="project-tags">
                <span>Laravel</span>
                <span>PHP</span>
                <span>PHPUnit</span>
            </div>
        </article>

    </div>

</section>


    <section id="contact">
        <h2>Me contacter</h2>
    </section>

</main>

@endsection
