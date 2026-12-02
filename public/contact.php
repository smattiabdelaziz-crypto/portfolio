<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/functions.php';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax', 'path' => '/']);
session_start();
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$erreurs = [];
$valeurs = ['nom' => '', 'email' => '', 'message' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = ['nom' => champ($_POST, 'nom'), 'email' => champ($_POST, 'email'), 'message' => champ($_POST, 'message')];
    $erreurs = valider_contact($_POST);
    if (!hash_equals($_SESSION['csrf'], champ($_POST, 'csrf'))) {
        $erreurs['formulaire'] = 'La session du formulaire a expiré. Recharge la page et réessaie.';
    }
    if (time() - ($_SESSION['dernier_envoi'] ?? 0) < 60) {
        $erreurs['formulaire'] = 'Patiente une minute avant d’envoyer un nouveau message.';
    }
    if (!$erreurs) {
        if (enregistrer_contact($_POST, DATA_DIR . '/messages.csv')) {
            $_SESSION['dernier_envoi'] = time();
            $_SESSION['contact_reussi'] = true;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: /contact.php', true, 303);
            exit;
        }
        $erreurs['formulaire'] = 'L’enregistrement est momentanément indisponible. Réessaie plus tard.';
    }
    http_response_code(422);
}
$succes = $_SESSION['contact_reussi'] ?? false;
unset($_SESSION['contact_reussi']);
$page = 'contact';
$titre = 'Prenons contact';
require __DIR__ . '/../src/header.php';
?>
<section class="container page-intro"><p class="eyebrow">ÇA COMMENCE PAR UN BONJOUR</p><h1>Faisons connaissance<span class="accent">.</span></h1><p class="page-lead">Une question, une idée ou une occasion d’apprendre ?<br>Je serai ravi d’en discuter.</p></section>
<section class="container contact-layout page-content">
    <div class="contact-aside"><h2>Le début d’un échange.</h2><p>Je construis mon parcours dans le développement, avec de la curiosité et l’envie de contribuer à des projets concrets.</p><dl class="contact-details"><div><dt>MA FORMATION</dt><dd>Institut G4 Lyon<br>Conception & développement d’applications</dd></div><div><dt>RETROUVONS-NOUS AUSSI</dt><dd><a class="text-link" href="<?= e(url_sure($config['linkedin'] ?? '')) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a></dd></div></dl><div class="privacy-note"><strong>À propos de ce formulaire</strong><p>Ton nom, ton e-mail et ton message sont enregistrés dans un espace privé pour permettre cet échange. Aucun e-mail n’est envoyé automatiquement. Pour un contact direct ou une demande de suppression de ton message, retrouve-moi sur LinkedIn. N’envoie pas d’informations sensibles.</p></div></div>
    <div class="contact-form-panel">
        <?php if ($succes): ?><div class="notice success" role="status"><strong>Merci pour ton message !</strong><p>Il a bien été enregistré dans le projet. Aucun e-mail n’a été envoyé.</p></div><?php endif; ?>
        <?php if ($erreurs): ?><div class="notice error" role="alert"><strong>Quelques éléments sont à vérifier.</strong><ul><?php foreach ($erreurs as $erreur): ?><li><?= e($erreur) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form action="/contact.php" method="post">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <div class="honeypot" aria-hidden="true"><label for="website">Laisser vide</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
            <div class="form-row"><div class="field"><label for="nom">Ton nom <span>(obligatoire)</span></label><input id="nom" name="nom" autocomplete="name" minlength="2" maxlength="80" required value="<?= e($valeurs['nom']) ?>"<?= isset($erreurs['nom']) ? ' aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>><?php if (isset($erreurs['nom'])): ?><small id="erreur-nom" class="field-error"><?= e($erreurs['nom']) ?></small><?php endif; ?></div><div class="field"><label for="email">Ton e-mail <span>(obligatoire)</span></label><input id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= e($valeurs['email']) ?>"<?= isset($erreurs['email']) ? ' aria-invalid="true" aria-describedby="erreur-email"' : '' ?>><?php if (isset($erreurs['email'])): ?><small id="erreur-email" class="field-error"><?= e($erreurs['email']) ?></small><?php endif; ?></div></div>
            <div class="field"><label for="message">Ton message <span>(obligatoire)</span></label><textarea id="message" name="message" rows="7" minlength="10" maxlength="3000" required placeholder="Parle-moi de ton idée…" aria-describedby="message-aide<?= isset($erreurs['message']) ? ' erreur-message' : '' ?>"<?= isset($erreurs['message']) ? ' aria-invalid="true"' : '' ?>><?= e($valeurs['message']) ?></textarea><small id="message-aide">De 10 à 3 000 caractères.</small><?php if (isset($erreurs['message'])): ?><small id="erreur-message" class="field-error"><?= e($erreurs['message']) ?></small><?php endif; ?></div>
            <div class="form-submit"><p>Tous les champs sont obligatoires.</p><button class="button primary" type="submit">Enregistrer mon message</button></div>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../src/footer.php'; ?>
