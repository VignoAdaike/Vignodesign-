<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$cats   = categories();
$errors = [];
$service = (string) ($_POST['service'] ?? $_GET['service'] ?? '');
if ($service !== '' && !isset($cats[$service])) {
    $service = '';
}

if (is_post()) {
    csrf_require();

    $name    = trim((string) ($_POST['name'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $phone   = trim((string) ($_POST['phone'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $consent = !empty($_POST['consent']);

    // Pot de miel (les robots remplissent ce champ caché) : on fait semblant que tout va bien.
    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        flash('success', 'Merci ! Votre message a bien été envoyé.');
        redirect('contact.php');
    }

    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
        $errors['name'] = 'Indiquez votre nom (2 à 80 caractères).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors['email'] = 'Indiquez une adresse e-mail valide.';
    }
    if ($phone !== '' && !preg_match('/^\+?[0-9 .\-()]{6,22}$/', $phone)) {
        $errors['phone'] = 'Numéro de téléphone invalide.';
    }
    if (mb_strlen($subject) > 120) {
        $errors['subject'] = 'Objet trop long (120 caractères maximum).';
    }
    if (mb_strlen($message) < 10) {
        $errors['message'] = 'Décrivez votre besoin en quelques mots (10 caractères minimum).';
    } elseif (mb_strlen($message) > 3000) {
        $errors['message'] = 'Message trop long (3000 caractères maximum).';
    }
    if (!$consent) {
        $errors['consent'] = 'Merci de cocher cette case pour continuer.';
    }

    // Anti-spam : délai minimal de remplissage + limite d'envois par heure
    $started = (int) ($_SESSION['contact_ts'] ?? 0);
    if (!$errors && $started > 0 && (time() - $started) < 3) {
        $errors['form'] = 'Envoi trop rapide, veuillez réessayer.';
    }
    if (!$errors) {
        $st = db()->prepare("SELECT COUNT(*) FROM messages WHERE ip_hash = ? AND created_at > datetime('now', '-1 hour')");
        $st->execute([ip_hash()]);
        if ((int) $st->fetchColumn() >= 5) {
            $errors['form'] = 'Vous avez envoyé plusieurs messages récemment. Merci de réessayer plus tard ou de me contacter sur WhatsApp.';
        }
    }

    if (!$errors) {
        $st = db()->prepare(
            'INSERT INTO messages (name, email, phone, service, subject, message, ip_hash) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([$name, $email, $phone, $service, $subject, $message, ip_hash()]);

        // Notification à l'administrateur (sans bloquer si l'envoi échoue)
        $notify = setting('contact_email');
        if ($notify !== '') {
            $body = "Nouveau message reçu sur " . SITE_DOMAIN . "\n\n"
                  . "Nom : $name\nE-mail : $email\nTéléphone : " . ($phone ?: '—') . "\n"
                  . "Service : " . ($service !== '' ? category_label($service) : '—') . "\n"
                  . "Objet : " . ($subject ?: '—') . "\n\n$message\n\n"
                  . "Répondre depuis l'espace admin : " . abs_url('admin/messages.php');
            send_mail($notify, 'Nouveau message de ' . $name, $body, $email);
        }

        unset($_SESSION['contact_ts']);
        flash('success', 'Merci ' . $name . ' ! Votre message a bien été envoyé, je vous réponds très vite.');
        redirect('contact.php');
    }
} else {
    $_SESSION['contact_ts'] = time();
}
if (is_post() && $errors) {
    $_SESSION['contact_ts'] = time() - 3; // permet de renvoyer sans attendre après une erreur de saisie
}

$page = [
    'title' => 'Contact',
    'desc'  => "Contactez Vigno Design à Garoua pour votre flyer, invitation, banderole ou brochure : demande de devis par formulaire, e-mail ou WhatsApp.",
    'nav'   => 'contact',
    'path'  => 'contact.php',
];

$phone = setting('phone');
$mail  = setting('contact_email');
$inv = static fn (string $k): string => isset($errors[$k]) ? ' is-invalid' : '';

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="crumbs"><a href="<?= e(url('')) ?>">Accueil</a> / Contact</div>
        <h1>Parlons de votre projet</h1>
        <p>Décrivez-moi votre besoin et recevez une proposition adaptée. Je réponds dès que possible.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <!-- Coordonnées -->
            <div class="col-lg-5 order-2 order-lg-1">
                <div class="contact-info reveal">
                    <h2>Mes coordonnées</h2>
                    <p>Vous préférez discuter directement ? Écrivez-moi sur WhatsApp, c'est le plus rapide.</p>

                    <div class="info-row">
                        <span class="info-ico"><?= icon('whatsapp', '', 22) ?></span>
                        <div><small>WhatsApp</small>
                            <a href="<?= e(whatsapp_link('', "Bonjour, j'aimerais discuter d'un projet de design.")) ?>" target="_blank" rel="noopener noreferrer">Démarrer la discussion</a></div>
                    </div>
                    <?php if ($phone !== ''): ?>
                        <div class="info-row">
                            <span class="info-ico"><?= icon('phone', '', 22) ?></span>
                            <div><small>Téléphone</small><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($mail !== ''): ?>
                        <div class="info-row">
                            <span class="info-ico"><?= icon('mail', '', 22) ?></span>
                            <div><small>E-mail</small><a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a></div>
                        </div>
                    <?php endif; ?>
                    <div class="info-row">
                        <span class="info-ico"><?= icon('pin', '', 22) ?></span>
                        <div><small>Studio</small><span class="val"><?= e(setting('address')) ?></span>
                            <small class="mt-1">Je travaille depuis mon studio et échange avec vous à distance.</small></div>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="col-lg-7 order-1 order-lg-2">
                <div class="contact-card">
                    <h2 class="h4 mb-3">Envoyer un message</h2>

                    <?php if (isset($errors['form'])): ?>
                        <div class="alert alert-danger" role="alert"><?= e($errors['form']) ?></div>
                    <?php elseif ($errors): ?>
                        <div class="alert alert-danger" role="alert">Veuillez corriger les champs signalés ci-dessous.</div>
                    <?php endif; ?>

                    <form method="post" action="<?= e(url('contact.php')) ?>" class="needs-validation" novalidate data-once>
                        <?= csrf_field() ?>
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Ne pas remplir</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Nom complet *</label>
                                <input class="form-control<?= $inv('name') ?>" type="text" id="name" name="name" value="<?= old('name') ?>" required minlength="2" maxlength="80" autocomplete="name">
                                <div class="invalid-feedback"><?= e($errors['name'] ?? 'Indiquez votre nom.') ?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">E-mail *</label>
                                <input class="form-control<?= $inv('email') ?>" type="email" id="email" name="email" value="<?= old('email') ?>" required maxlength="150" autocomplete="email" inputmode="email">
                                <div class="invalid-feedback"><?= e($errors['email'] ?? 'Indiquez une adresse e-mail valide.') ?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Téléphone / WhatsApp</label>
                                <input class="form-control<?= $inv('phone') ?>" type="tel" id="phone" name="phone" value="<?= old('phone') ?>" maxlength="22" autocomplete="tel" inputmode="tel" placeholder="+237 6 00 00 00 00">
                                <div class="invalid-feedback"><?= e($errors['phone'] ?? 'Numéro invalide.') ?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="service">Type de design</label>
                                <select class="form-select" id="service" name="service">
                                    <option value="">Choisir…</option>
                                    <?php foreach ($cats as $slug => $c): ?>
                                        <option value="<?= e($slug) ?>"<?= $service === $slug ? ' selected' : '' ?>><?= e($c['label']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="subject">Objet</label>
                                <input class="form-control<?= $inv('subject') ?>" type="text" id="subject" name="subject" value="<?= old('subject') ?>" maxlength="120" placeholder="Ex. : Flyer pour l'anniversaire de ma fille">
                                <div class="invalid-feedback"><?= e($errors['subject'] ?? '') ?></div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message">Votre message *</label>
                                <textarea class="form-control<?= $inv('message') ?>" id="message" name="message" required minlength="10" maxlength="3000" placeholder="Date de l'événement, textes à afficher, couleurs souhaitées…"><?= old('message') ?></textarea>
                                <div class="invalid-feedback"><?= e($errors['message'] ?? 'Décrivez votre besoin (10 caractères minimum).') ?></div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input<?= $inv('consent') ?>" type="checkbox" id="consent" name="consent" value="1" required <?= !empty($_POST['consent']) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="consent">J'accepte que mes informations soient utilisées pour répondre à ma demande. *</label>
                                    <div class="invalid-feedback"><?= e($errors['consent'] ?? 'Merci de cocher cette case.') ?></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-gold btn-lg w-100"><?= icon('send', '', 20) ?> Envoyer le message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
