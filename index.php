<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$page = [
    'title' => '',
    'nav'   => 'home',
    'path'  => '',
];

$cats = categories();

// Mots qui s'écrivent dans le héros ("Je crée vos …")
$rotatorWords = [
    "flyers d'anniversaire", 'faire-part de mariage', "cartes d'invitation", 'banderoles',
    'brochures scolaires', 'brochures universitaires', "brochures d'entreprise", 'supports religieux',
];

// Projets mis en avant (les plus récents d'abord)
$featured = db()->query(
    'SELECT * FROM projects WHERE is_published = 1 ORDER BY is_featured DESC, id DESC LIMIT 6'
)->fetchAll();
$heroCards = array_slice($featured, 0, 3);

// Profil
$ownerName  = setting('owner_name');
$ownerTitle = setting('owner_title');
$ownerBio   = setting('owner_bio');
/* ====== LIEN DE LA PHOTO DE PROFIL ======
   Espace admin > Paramètres > Profil (ou remplacez assets/img/avatar.svg) */
$photoUrl   = setting('owner_photo') !== '' ? img_url(setting('owner_photo')) : asset('assets/img/avatar.svg');

$years    = max(0, (int) setting('years_experience', '0'));
$projects = stat_projects();
$visitors = stat_visitors();
$clients  = trim(setting('clients_count'));
$hasClients = $clients !== '' && ctype_digit($clients) && (int) $clients > 0;

$stats = [
    ['clock',  $years,    plural($years, "Année d'expérience", "Années d'expérience")],
    ['layers', $projects, plural($projects, 'Projet réalisé', 'Projets réalisés')],
    ['eye',    $visitors, plural($visitors, 'Visiteur', 'Visiteurs')],
];
if ($hasClients) {
    $stats[] = ['users', (int) $clients, plural((int) $clients, 'Client satisfait', 'Clients satisfaits')];
}

include __DIR__ . '/includes/header.php';
?>

<!-- ================= HÉROS ================= -->
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-orb o1" aria-hidden="true"></div>
    <div class="hero-orb o2" aria-hidden="true"></div>
    <div class="hero-particles" id="heroParticles" aria-hidden="true"></div>
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <span class="hero-badge"><?= icon('sparkles', '', 16) ?> Studio de design graphique · <?= e(setting('address')) ?></span>
                <h1 id="hero-title"><?= e(setting('hero_title')) ?></h1>
                <p class="hero-rotator">
                    <span class="visually-hidden">Je crée vos flyers d'anniversaire, faire-part de mariage, invitations, banderoles et brochures.</span>
                    <span aria-hidden="true">Je crée vos <span class="rotator-word" id="rotator" data-words="<?= e(json_encode($rotatorWords, JSON_UNESCAPED_UNICODE)) ?>"><?= e($rotatorWords[0]) ?></span><span class="caret"></span></span>
                </p>
                <p class="lead"><?= e(setting('hero_subtitle')) ?></p>
                <div class="hero-actions d-flex flex-wrap gap-2 gap-sm-3">
                    <a class="btn btn-gold btn-lg btn-shine" href="<?= e(url('portfolio.php')) ?>">Voir mes réalisations <?= icon('arrow', '', 18) ?></a>
                    <a class="btn btn-ghost-light btn-lg" href="<?= e(url('contact.php')) ?>">Demander un devis</a>
                </div>
                <ul class="hero-points">
                    <li><?= icon('check', '', 16) ?> Création sur mesure</li>
                    <li><?= icon('check', '', 16) ?> Fichiers prêts à imprimer ou à partager</li>
                    <li><?= icon('check', '', 16) ?> Échanges simples par WhatsApp</li>
                </ul>
            </div>
            <div class="col-lg-5">
                <?php if ($heroCards): ?>
                    <div class="hero-stack" aria-hidden="true">
                        <?php foreach ($heroCards as $hc): ?>
                            <div class="hero-card"><img src="<?= e(img_url((string) $hc['image'])) ?>" alt="" width="400" height="500"></div>
                        <?php endforeach; ?>
                        <span class="hero-spark"><?= icon('palette', '', 32) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ================= PROFIL ================= -->
<section class="section" id="profil" aria-labelledby="profil-title">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-md-5 col-lg-4 reveal reveal-left">
                <div class="profile-photo-wrap">
                    <img class="profile-photo" src="<?= e($photoUrl) ?>" alt="Photo de <?= e($ownerName) ?>" width="400" height="400">
                </div>
            </div>
            <div class="col-md-7 col-lg-8 reveal reveal-right">
                <span class="eyebrow">Le designer</span>
                <h2 class="profile-name" id="profil-title"><?= e($ownerName) ?></h2>
                <p class="profile-role"><?= e($ownerTitle) ?> · <?= e(SITE_NAME) ?></p>
                <p class="profile-bio"><?= nl2br(e($ownerBio)) ?></p>

                <div class="stat-grid<?= count($stats) === 4 ? ' stat-4' : '' ?>">
                    <?php foreach ($stats as [$ico, $num, $label]): ?>
                        <div class="stat">
                            <span class="stat-icon"><?= icon($ico, '', 20) ?></span>
                            <span class="stat-num counter" data-target="<?= (int) $num ?>"><?= (int) $num ?></span>
                            <span class="stat-label"><?= e($label) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-night" href="<?= e(url('contact.php')) ?>"><?= icon('mail', '', 18) ?> Me contacter</a>
                    <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('', "Bonjour, j'ai vu votre site et j'aimerais discuter d'un projet de design.")) ?>" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp', '', 18) ?> WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= BANDEAU DÉFILANT ================= -->


<!-- ================= SERVICES ================= -->
<section class="section section-ice" aria-labelledby="services-title">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Ce que je fais</span>
            <h2 id="services-title">Des supports pour chaque occasion</h2>
            <p>Du faire-part de mariage à la brochure d'entreprise, chaque création est pensée pour vous ressembler.</p>
        </div>
        <div class="row g-3 g-lg-4 row-cols-1 row-cols-sm-2 row-cols-lg-3">
            <?php $si = 0; foreach ($cats as $slug => $c): ?>
                <div class="col reveal reveal-zoom" style="--d:<?= ($si++ % 3) * 90 ?>ms">
                    <a class="service-card" href="<?= e($slug === 'autres' ? url('contact.php?service=autres') : url('portfolio.php?cat=' . $slug)) ?>">
                        <span class="service-icon"><?= icon($c['icon'], '', 26) ?></span>
                        <h3><?= e($c['label']) ?></h3>
                        <p><?= e($c['desc']) ?></p>
                        <span class="service-link"><?= $slug === 'autres' ? 'Me décrire mon besoin' : 'Voir des exemples' ?> <?= icon('arrow', '', 16) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= RÉALISATIONS ================= -->
<section class="section" aria-labelledby="work-title">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Portfolio</span>
            <h2 id="work-title">Mes dernières réalisations</h2>
            <p>Un aperçu de mes créations récentes. Cliquez sur un visuel pour l'agrandir.</p>
        </div>
        <?php if ($featured): ?>
            <div class="row g-3 g-lg-4 row-cols-2 row-cols-lg-3">
                <?php foreach ($featured as $i => $p): echo render_project_card($p, $i); endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">Les réalisations arrivent bientôt.</p>
        <?php endif; ?>
        <div class="text-center mt-4 mt-lg-5">
            <a class="btn btn-night btn-lg" href="<?= e(url('portfolio.php')) ?>">Voir toutes les réalisations <?= icon('arrow', '', 18) ?></a>
        </div>
    </div>
</section>

<!-- ================= ÉTAPES ================= -->
<section class="section section-night" aria-labelledby="steps-title">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Comment ça se passe</span>
            <h2 id="steps-title">Une collaboration simple, en 4 étapes</h2>
            <p>Je travaille à distance depuis mon studio : pas de déplacement, juste de bons échanges.</p>
        </div>
        <div class="row g-3 g-lg-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
            <?php
            $steps = [
                ['Le brief', 'Vous me décrivez votre besoin (événement, textes, couleurs, photos) par WhatsApp ou via le formulaire.'],
                ['La création', 'Je conçois votre visuel sur ordinateur, depuis mon studio, en respectant votre univers.'],
                ['Les ajustements', 'Vous me donnez vos retours et nous affinons le design ensemble.'],
                ['La livraison', 'Vous recevez vos fichiers, prêts à être imprimés ou partagés en ligne.'],
            ];
            foreach ($steps as $i => [$t, $d]): ?>
                <div class="col reveal" style="--d:<?= $i * 120 ?>ms">
                    <div class="step">
                        <div class="step-num"><?= $i + 1 ?></div>
                        <h3><?= e($t) ?></h3>
                        <p><?= e($d) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= APPEL À L'ACTION ================= -->
<section class="section pb-0">
    <div class="container">
        <div class="cta-band reveal">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2>Un événement, un projet ? Parlons-en !</h2>
                    <p>Dites-moi ce dont vous avez besoin : je vous réponds rapidement avec une proposition adaptée.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-night btn-lg" href="<?= e(url('contact.php')) ?>">Demander un devis <?= icon('arrow', '', 18) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $extraScripts = ['assets/js/home.js']; include __DIR__ . '/includes/footer.php'; ?>
