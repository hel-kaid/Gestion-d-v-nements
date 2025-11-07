<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <style>
        .category-card {
            padding: 20px;
            border-radius: 16px;
            color: white;
            text-align: center;
            height: 100%;
            transition: transform 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }


        .category-ai {
            background-color: #0d6efd;
        }

        .category-iot {
            background-color: #198754;
        }

        .category-web {
            background-color: #fd7e14;
        }

        .category-mobile {
            background-color: #6f42c1;
        }

        .category-card .bi {
            font-size: 2rem;
            margin-bottom: 10px;
        }
    </style>
    <?php
    include 'navbar.php';
    ?>

    <div class="container my-5">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <div class="position-relative">
                    <img src="images/img.jpg" alt="Join Exciting Events" class="img-fluid rounded">
                    <div class="position-absolute top-0 start-0 w-100 h-100 rounded"
                        style="background: rgba(0, 0, 0, 0.3); pointer-events: none;"></div>
                </div>
            </div>

            <div class="col-md-6">
                <h2 class="fs-1 fw-bold text-primary">Transformez votre avenir grâce aux Événements</h2>
                <p class="text-secondary">
                    La <span class="fw-bold fs-5">Platforme d'Événements</span> est bien plus qu’un simple agenda
                    d’activités : c’est un véritable tremplin pour votre réussite. En participant à nos conférences,
                    ateliers et rencontres digitales, vous développez vos compétences, élargissez votre réseau et
                    accédez à de nouvelles opportunités professionnelles.
                    <br><br>
                    Chaque événement est une occasion unique d’apprendre, d’échanger avec des experts du secteur et de
                    prendre confiance en vos capacités. Que vous soyez étudiant, jeune professionnel ou porteur de
                    projet, ces expériences vous aident à bâtir un parcours solide vers l’avenir.
                </p>
                <a href="/projet/registrations/events.php" class="btn btn-primary fw-semibold px-4 py-2">Voir les Événements</a>
            </div>

            </p>

        </div>
    </div>
    </div>

    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="display-5 fw-bold text-primary mb-3">Pourquoi participer ?</h2>
            <p class="lead text-muted mb-5">Découvrez, connectez-vous, et développez vos compétences en rejoignant nos
                événements uniques.</p>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <i class="bi bi-calendar-event-fill text-primary fs-2 mb-3"></i>
                    <h5 class="fw-bold mb-3">Événements Variés</h5>
                    <p class="text-muted">Des conférences, ateliers pratiques, meetups et hackathons ouverts à tous.</p>
                </div>
                <div class="col-md-6 col-lg-3">
                    <i class="bi bi-laptop text-success fs-2 mb-3"></i>
                    <h5 class="fw-bold mb-3">100% Digital</h5>
                    <p class="text-muted">Participez à distance depuis chez vous via nos plateformes modernes.</p>
                </div>
                <div class="col-md-6 col-lg-3">
                    <i class="bi bi-people-fill text-info fs-2 mb-3"></i>
                    <h5 class="fw-bold mb-3">Communauté Active</h5>
                    <p class="text-muted">Rejoignez une communauté de passionnés et d’experts du digital.</p>
                </div>
                <div class="col-md-6 col-lg-3">
                    <i class="bi bi-award-fill text-warning fs-2 mb-3"></i>
                    <h5 class="fw-bold mb-3">Certificats</h5>
                    <p class="text-muted">Recevez des attestations de participation à la fin de chaque événement.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <h2 class="display-4 fw-bold text-warning mb-2" data-count="25">0</h2>
                    <p class="lead mb-0">Événements Annuels</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h2 class="display-4 fw-bold text-warning mb-2" data-count="500">0</h2>
                    <p class="lead mb-0">Participants</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h2 class="display-4 fw-bold text-warning mb-2" data-count="10">0</h2>
                    <p class="lead mb-0">Thématiques</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h2 class="display-4 fw-bold text-warning mb-2" data-count="100">0</h2>
                    <p class="lead mb-0">% d'Engagement</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="display-5 fw-bold text-primary mb-3">Types d'Événements</h2>
            <p class="lead text-muted">Trouvez le type d'événement qui correspond à vos objectifs.</p>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="category-card category-ai">
                        <i class="bi bi-mic text-white fs-2"></i>
                        <h5 class="fw-bold text-white">Tech Talks</h5>
                        <p class="text-white">Échanges avec des experts du numérique.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="category-card category-iot">
                        <i class="bi bi-tools text-white fs-2"></i>
                        <h5 class="fw-bold text-white">Workshops</h5>
                        <p class="text-white">Ateliers pratiques pour monter en compétence.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="category-card category-web">
                        <i class="bi bi-lightbulb text-white fs-2"></i>
                        <h5 class="fw-bold text-white">Hackathons</h5>
                        <p class="text-white">Défis intensifs pour créer en équipe.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="category-card category-mobile">
                        <i class="bi bi-chat-dots text-white fs-2"></i>
                        <h5 class="fw-bold text-white">Meetups</h5>
                        <p class="text-white">Rencontres entre passionnés et professionnels.</p>
                    </div>
                </div>
            </div>
        </div>




        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <?php
        include 'footer.php' ?>
        <script>


            function animateCounters() {
                const counters = document.querySelectorAll('[data-count]');

                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-count'));
                    const duration = 2000; // 2 seconds
                    const increment = target / (duration / 16); // 60fps
                    let current = 0;

                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        counter.textContent = Math.floor(current);
                    }, 16);
                });
            }

            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.target.querySelector('[data-count]')) {
                            animateCounters();
                            observer.unobserve(entry.target);
                        }
                    }
                });
            }, observerOptions);

            // Observe statistics section
            const statsSection = document.querySelector('.py-5.bg-primary');
            if (statsSection) {
                observer.observe(statsSection);
            }




        </script>
</body>

</html>