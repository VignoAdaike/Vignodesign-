<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$page = [
    'title' => 'Politique de cookies',
    'desc'  => 'Informations sur les cookies utilisés par le site Vigno Design et sur la gestion de votre choix.',
    'nav'   => '',
    'path'  => 'politique-cookies.php',
];

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="crumbs"><a href="<?= e(url('')) ?>">Accueil</a> / Politique de cookies</div>
        <h1>Politique de cookies</h1>
        <p>Transparence sur les cookies utilisés par <?= e(SITE_DOMAIN) ?> et sur votre choix.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <h2>Qu'est-ce qu'un cookie ?</h2>
            <p>Un cookie est un petit fichier enregistré sur votre téléphone ou votre ordinateur lorsque vous visitez un site. Il permet de mémoriser des informations simples, comme votre choix concernant les cookies.</p>

            <h2>Les cookies utilisés sur ce site</h2>
            <div class="table-wrap">
                <table class="table cookie-table mb-0">
                    <thead><tr><th>Nom</th><th>Rôle</th><th>Durée</th></tr></thead>
                    <tbody>
                        <tr><td><code>vd_session</code></td><td>Cookie technique indispensable : sécurise les formulaires et la session.</td><td>Durée de la visite</td></tr>
                        <tr><td><code>vd_cookie_consent</code></td><td>Mémorise votre choix (accepter ou refuser).</td><td>6 mois</td></tr>
                    </tbody>
                </table>
            </div>

            <h2>Comptage des visites</h2>
            <p>Si vous acceptez les cookies, le site compte votre visite de façon <strong>anonyme</strong> : une empreinte non réversible est calculée afin d'éviter de compter plusieurs fois la même personne. Aucune donnée personnelle (nom, adresse IP en clair) n'est enregistrée à cette fin, et aucune information n'est transmise à des services publicitaires ou à des tiers. Si vous refusez, aucune visite n'est comptabilisée.</p>

            <h2>Formulaire de contact</h2>
            <p>Les informations saisies dans le formulaire de contact (nom, e-mail, téléphone, message) servent uniquement à répondre à votre demande. Elles ne sont ni revendues ni partagées.</p>

            <h2>Modifier votre choix</h2>
            <p>Vous pouvez changer d'avis à tout moment. Vous pouvez aussi supprimer les cookies depuis les paramètres de votre navigateur.</p>
            <button type="button" class="btn btn-night" data-cookie-settings><?= icon('cookie', '', 18) ?> Modifier mon choix</button>

            <h2>Contact</h2>
            <p>Pour toute question : <a href="<?= e(url('contact.php')) ?>">formulaire de contact</a>.</p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
