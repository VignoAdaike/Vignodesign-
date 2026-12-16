<?php
/**
 * Enregistre une visite anonyme juste après l'acceptation des cookies.
 * (Appelé en arrière-plan par assets/js/main.js — ne renvoie aucun contenu.)
 */
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

if (is_post()) {
    track_visit();
}
http_response_code(204);
