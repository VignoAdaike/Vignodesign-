<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$cats = categories();
$cat  = (string) ($_GET['cat'] ?? '');
if ($cat !== '' && !isset($cats[$cat])) {
    $cat = '';
}
$perPage = 12;
$pageNum = max(1, (int) ($_GET['page'] ?? 1));

$where  = 'is_published = 1' . ($cat !== '' ? ' AND category = :cat' : '');
$params = $cat !== '' ? [':cat' => $cat] : [];

$st = db()->prepare("SELECT COUNT(*) FROM projects WHERE $where");
$st->execute($params);
$total = (int) $st->fetchColumn();

$pageNum = min($pageNum, max(1, (int) ceil($total / $perPage)));
$st = db()->prepare("SELECT * FROM projects WHERE $where ORDER BY is_featured DESC, id DESC LIMIT $perPage OFFSET " . (($pageNum - 1) * $perPage));
$st->execute($params);
$items = $st->fetchAll();

$page = [
    'title' => $cat !== '' ? 'Réalisations — ' . $cats[$cat]['label'] : 'Réalisations',
    'desc'  => "Découvrez les réalisations de Vigno Design : flyers, invitations, banderoles et brochures conçus sur mesure.",
    'nav'   => 'portfolio',
    'path'  => 'portfolio.php' . ($cat !== '' ? '?cat=' . $cat : ''),
];

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="crumbs"><a href="<?= e(url('')) ?>">Accueil</a> / Réalisations</div>
        <h1>Mes réalisations</h1>
        <p>Flyers, invitations, banderoles, brochures… Parcourez mes créations et cliquez pour les agrandir.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <nav class="filter-bar" aria-label="Filtrer par catégorie">
            <a class="filter-pill<?= $cat === '' ? ' active' : '' ?>" href="<?= e(url('portfolio.php')) ?>"<?= $cat === '' ? ' aria-current="true"' : '' ?>>Tout</a>
            <?php foreach ($cats as $slug => $c): ?>
                <a class="filter-pill<?= $cat === $slug ? ' active' : '' ?>" href="<?= e(url('portfolio.php?cat=' . $slug)) ?>"<?= $cat === $slug ? ' aria-current="true"' : '' ?>><?= e($c['short']) ?></a>
            <?php endforeach; ?>
        </nav>

        <?php if ($items): ?>
            <div class="row g-3 g-lg-4 row-cols-2 row-cols-md-3 row-cols-xl-4">
                <?php foreach ($items as $i => $p): echo render_project_card($p, $i); endforeach; ?>
            </div>
            <div class="mt-4 mt-lg-5"><?= pagination_html($total, $perPage, $pageNum, $cat !== '' ? ['cat' => $cat] : []) ?></div>
        <?php else: ?>
            <div class="text-center py-5">
                <p class="lead mb-3">Aucune réalisation dans cette catégorie pour le moment.</p>
                <a class="btn btn-night" href="<?= e(url('contact.php' . ($cat !== '' ? '?service=' . $cat : ''))) ?>">Demander ce type de design</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
