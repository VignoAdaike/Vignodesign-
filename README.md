# Vigno Design — Site web (vignodesign.com)

Site complet : **espace public** (accueil animé avec profil, services, réalisations, contact, cookies)
et **espace administrateur** (projets, messages clients avec réponses, paramètres, compte).

Technologies : PHP, HTML5, CSS3, JavaScript, **Bootstrap 5.3 en local** (aucun CDN, aucune dépendance externe),
base de données **SQLite** (un simple fichier, créé automatiquement : pas de MySQL à configurer).

---

## 1. Contenu du dossier

```
vignodesign/
├── index.php, services.php, portfolio.php, contact.php,
│   politique-cookies.php, 404.php, track.php   → pages publiques
├── admin/                                      → espace administrateur
├── includes/                                   → code interne (config, base de données, sécurité…)
│   └── config.php                              → ★ réglages principaux (code d'installation, e-mails)
├── assets/
│   ├── css/ (style, animations, admin)         → styles
│   ├── js/  (main, home, admin)                → scripts
│   ├── vendor/bootstrap/                       → Bootstrap en local
│   ├── fonts/                                  → police Poppins en local
│   └── img/                                    → ★ logo-emblem.png (logo), icônes, avatar.svg, exemples de projets
├── uploads/                                    → images envoyées depuis l'admin (logo, photo, projets)
├── data/                                       → base SQLite + journaux (privé, protégé)
├── .htaccess, .user.ini, robots.txt, sitemap.xml
```

## 2. Prérequis de l'hébergement

- **PHP 7.4 ou plus** (PHP 8.1+ recommandé) avec les extensions `pdo_sqlite`, `fileinfo`, `mbstring`
  (et `gd` conseillée pour réduire automatiquement les grosses photos). Elles sont actives sur la quasi-totalité des hébergements.
- Apache avec `.htaccess` (cas de la plupart des hébergements mutualisés / cPanel). Pour Nginx, voir le §9.
- Un certificat HTTPS (gratuit via Let's Encrypt / AutoSSL chez la plupart des hébergeurs).

## 3. Mise en ligne (cPanel / FTP) — pas à pas

1. **Avant d'envoyer** : ouvrez `includes/config.php` et vérifiez/changez le `SETUP_CODE` (code demandé une seule fois pour créer votre compte admin).
   Renseignez aussi `MAIL_FROM` (par ex. `no-reply@vignodesign.com`).
2. Dans cPanel > **Gestionnaire de fichiers** (ou via FTP/FileZilla), envoyez **tout le contenu** du dossier `vignodesign/`
   dans le dossier racine du domaine (`public_html/`). *Pensez à afficher les fichiers cachés pour voir `.htaccess`.*
3. Vérifiez les **permissions** : les dossiers `data/` et `uploads/` (et leurs sous-dossiers) doivent être **inscriptibles** par PHP
   (généralement `755`, ou `775` si une erreur d'écriture apparaît).
4. Activez le **HTTPS** (cPanel > SSL/TLS Status > Run AutoSSL), puis ouvrez `https://vignodesign.com`.
5. Allez sur **`https://vignodesign.com/admin/`** : au premier accès, créez votre compte administrateur
   (code d'installation + nom d'utilisateur + e-mail + mot de passe d'au moins 10 caractères avec lettres et chiffres).
6. Dans **Paramètres**, renseignez votre photo, votre nom, vos chiffres, votre téléphone/WhatsApp, vos liens de réseaux sociaux.
7. Dans **Projets**, ajoutez vos réalisations, puis cliquez sur « Supprimer les exemples ».

> ⚠️ Si `https://vignodesign.com/data/vignodesign.sqlite` **télécharge un fichier** au lieu d'afficher une erreur « Interdit »,
> votre hébergeur n'applique pas les `.htaccess` : contactez-le ou utilisez la configuration Nginx du §9.

## 4. Où mettre mon logo, ma photo et mes projets ?

| Élément | Méthode simple (recommandée) | Méthode par fichier |
|---|---|---|
| **Logo** | Admin › Paramètres › *Logo* | Remplacer `assets/img/logo-emblem.png` (et `favicon-32.png`, `apple-touch-icon.png`, `icon-192.png`, `og-image.jpg`) |
| **Photo de profil** | Admin › Paramètres › *Photo de profil* | Remplacer `assets/img/avatar.svg` |
| **Projets** | Admin › Projets › *Nouveau projet* (titre, catégorie, image) | — |
| **Nom, métier, présentation** | Admin › Paramètres › *Profil* | — |
| **Années d'expérience, projets réalisés, clients, visiteurs** | Admin › Paramètres › *Chiffres* | — |

Dans le code, les endroits « lien du logo » et « lien de la photo » sont repérés par un commentaire `LIEN DU LOGO` (`includes/header.php`)
et `LIEN DE LA PHOTO DE PROFIL` (`index.php`).

## 5. Messages des clients et réponses

- Chaque message du formulaire de contact est **enregistré** dans l'admin › Messages et vous reçoit aussi **par e-mail** (adresse « E-mail de contact »).
- Dans un message, vous pouvez : répondre **par e-mail** (modèles rapides inclus), répondre **sur WhatsApp** (bouton direct si le client a laissé son numéro),
  archiver, marquer non lu ou supprimer.
- Pour que vos réponses **n'arrivent pas en spam**, configurez le SMTP dans `includes/config.php` :

```php
define('SMTP_HOST', 'mail.vignodesign.com');   // serveur sortant donné par votre hébergeur
define('SMTP_PORT', 587);
define('SMTP_USER', 'contact@vignodesign.com'); // une vraie boîte e-mail créée dans cPanel
define('SMTP_PASS', 'votre-mot-de-passe');
define('SMTP_SECURE', 'tls');                   // 'tls' (587), 'ssl' (465) ou ''
define('MAIL_FROM', 'contact@vignodesign.com'); // doit être une adresse de votre domaine
```
  Sans SMTP, le site utilise la fonction `mail()` du serveur ; si elle échoue, l'admin vous l'indique et vous pouvez répondre par WhatsApp ou depuis votre messagerie.
- Astuce : pour garder vos réglages hors de `config.php`, créez `includes/config.local.php` avec les mêmes `define(...)`.

## 6. Cookies et visiteurs

- À la première visite, une **bannière** demande d'accepter ou de refuser les cookies ; le choix est mémorisé 6 mois (page « Politique de cookies » incluse, avec bouton pour changer d'avis).
- Le **nombre de visiteurs** (affiché dans le profil de l'accueil) ne compte que les personnes ayant **accepté** les cookies, de façon **anonyme** (empreinte non réversible, 1 visiteur = 1 fois). Le champ « Visiteurs déjà comptés » (Paramètres) permet d'ajouter un chiffre de départ.

## 7. Sécurité mise en place

Mots de passe chiffrés (`password_hash`), jetons **CSRF** sur tous les formulaires, requêtes SQL préparées, échappement de toutes les sorties,
blocage après 5 connexions ratées (15 min), expiration de session après 2 h d'inactivité, cookies de session `HttpOnly`/`SameSite`,
en-têtes de sécurité (CSP, `X-Frame-Options`, HSTS en HTTPS…), vérification réelle du type des images envoyées, exécution de scripts interdite dans `uploads/`,
dossiers `data/` et `includes/` fermés au web, champ anti-spam invisible + limite d'envois sur le formulaire de contact, espace admin non indexé par Google.

Recommandations : choisissez un mot de passe long et unique, ne partagez pas votre code d'installation, et faites une sauvegarde régulière (§8).

## 8. Sauvegarde et mise à jour

- **À sauvegarder** : le dossier `data/` (base de données : messages, projets, paramètres, comptes) et le dossier `uploads/` (vos images).
- Pour mettre à jour le code, remplacez les fichiers **sauf** `data/`, `uploads/` et `includes/config.php`/`config.local.php`.
- Le site crée/migre sa base tout seul : aucune commande à lancer.

## 9. Configuration Nginx (si votre hébergeur n'utilise pas Apache)

```nginx
server {
    server_name vignodesign.com;
    root /var/www/vignodesign;
    index index.php;
    client_max_body_size 12M;

    location ~ ^/(data|includes)/ { deny all; }
    location ~ ^/uploads/.*\.(php|phtml|phar)$ { deny all; }
    location ~ /\.            { deny all; }
    location ~* \.(sqlite|sqlite3|db|log|md|ini)$ { deny all; }

    location / { try_files $uri $uri/ =404; }
    error_page 404 /404.php;

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;   # adapter à votre version de PHP
    }
}
```

## 10. Tester sur votre PC avant la mise en ligne

Avec PHP installé : ouvrez un terminal dans le dossier du site et lancez `php -S localhost:8000`, puis allez sur <http://localhost:8000>.
(Avec XAMPP/WAMP/Laragon : copiez le dossier dans `htdocs`/`www` ; le site fonctionne aussi dans un sous-dossier.)

## 11. Dépannage rapide

| Problème | Solution |
|---|---|
| Page blanche / « Oups, un problème » | Regardez `data/app.log` et `data/php-error.log` ; vérifiez que `data/` est inscriptible. Mettez `DEBUG` à `true` dans `config.php` *temporairement*. |
| « Impossible d'enregistrer le fichier » à l'envoi d'image | Rendez `uploads/` et ses sous-dossiers inscriptibles (755/775). |
| « Fichier trop volumineux » | Le serveur limite la taille : demandez à l'hébergeur d'augmenter `upload_max_filesize` (le fichier `.user.ini` fournit 10 Mo). |
| Les réponses aux clients n'arrivent pas | Configurez le SMTP (§5) et vérifiez le dossier spam. |
| J'ai oublié mon mot de passe admin | Supprimez uniquement la ligne de votre compte dans la table `admins` (outil SQLite, ex. DB Browser) : la page d'installation réapparaît. |
| Le site est dans un sous-dossier et la page 404 ne s'affiche pas | Corrigez la ligne `ErrorDocument` du `.htaccess`. |

## 12. Licences des composants

Bootstrap 5.3 (MIT) · police Poppins (SIL Open Font License) · icônes SVG intégrées (dessinées pour ce projet).
