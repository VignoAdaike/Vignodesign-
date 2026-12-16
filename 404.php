<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

http_response_code(404);
$page = [
    'title'   => 'Page introuvable',
    'nav'     => '',
    'path'    => '404.php',
    'noindex' => true,
];

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container text-center" style="max-width:640px">
        <p class="display-1 fw-bold mb-0" style="color:var(--vd-gold-d)">404</p>
        <h1 class="h2 mb-3">Cette page est introuvable</h1>
        <p class="text-muted mb-4">La page que vous cherchez n'existe pas ou a été déplacée. Pas d'inquiétude : retrouvez mes créations depuis l'accueil.</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a class="btn btn-night btn-lg" href="<?= e(url('')) ?>">Retour à l'accueil</a>
            <a class="btn btn-ghost-dark btn-lg" href="<?= e(url('portfolio.php')) ?>">Voir les réalisations</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
