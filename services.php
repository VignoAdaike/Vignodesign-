<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$page = [
    'title' => 'Services',
    'desc'  => "Flyers d'anniversaire, faire-part de mariage, invitations, banderoles, brochures scolaires, universitaires, d'entreprise et religieuses : découvrez les services de Vigno Design à Garoua.",
    'nav'   => 'services',
    'path'  => 'services.php',
];
$cats = categories();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="crumbs"><a href="<?= e(url('')) ?>">Accueil</a> / Services</div>
        <h1>Mes services de design</h1>
        <p>Des créations sur mesure pour vos événements, votre école, votre entreprise ou votre communauté.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
            <?php foreach ($cats as $slug => $c): ?>
                <div class="col reveal">
                    <div class="service-card">
                        <span class="service-icon"><?= icon($c['icon'], '', 26) ?></span>
                        <h2 class="h5"><?= e($c['label']) ?></h2>
                        <p><?= e($c['desc']) ?></p>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <?php if ($slug !== 'autres'): ?>
                                <a class="btn btn-ghost-dark btn-sm" href="<?= e(url('portfolio.php?cat=' . $slug)) ?>">Exemples</a>
                            <?php endif; ?>
                            <a class="btn btn-gold btn-sm" href="<?= e(url('contact.php?service=' . $slug)) ?>">Demander ce design</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-ice" aria-labelledby="faq-title">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Questions fréquentes</span>
            <h2 id="faq-title">Avant de commencer</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faq">
                    <?php
                    $faq = [
                        ['Comment passer commande ?', "Écrivez-moi via le formulaire de contact ou sur WhatsApp en décrivant votre besoin : type de support, date de l'événement, textes à afficher et vos idées de couleurs. Je reviens vers vous avec une proposition."],
                        ['Quels fichiers vais-je recevoir ?', "Vous recevez votre design en version numérique, prête à être imprimée ou partagée sur les réseaux sociaux (WhatsApp, Facebook, Instagram, TikTok…). Précisez-moi simplement l'usage prévu."],
                        ['Puis-je demander des modifications ?', "Oui. Après la première proposition, vous me donnez vos retours et nous ajustons le visuel ensemble jusqu'à obtenir le résultat souhaité."],
                        ['Combien coûte une création ?', "Le tarif dépend du type de support et de sa complexité. Contactez-moi avec les détails de votre projet pour recevoir un devis adapté."],
                        ['Travaillez-vous à distance ?', "Oui, je conçois mes designs depuis mon studio à Garoua et j'échange avec vous par WhatsApp, appel ou e-mail, où que vous soyez."],
                    ];
                    foreach ($faq as $i => [$q, $a]): $id = 'faq' . $i; ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button<?= $i > 0 ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#<?= $id ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="<?= $id ?>">
                                    <?= e($q) ?>
                                </button>
                            </h3>
                            <div id="<?= $id ?>" class="accordion-collapse collapse<?= $i === 0 ? ' show' : '' ?>" data-bs-parent="#faq">
                                <div class="accordion-body"><?= e($a) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section pb-0">
    <div class="container">
        <div class="cta-band reveal">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2>Prêt à donner vie à votre idée ?</h2>
                    <p>Parlez-moi de votre projet, je m'occupe du design.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-night btn-lg" href="<?= e(url('contact.php')) ?>">Demander un devis <?= icon('arrow', '', 18) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
