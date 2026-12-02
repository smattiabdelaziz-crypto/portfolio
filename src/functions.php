<?php
declare(strict_types=1);

// Ne jamais utiliser un chemin fourni par le visiteur pour lire les données.
const DATA_DIR = __DIR__ . '/../data';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function lire_json(string $nom): array
{
    $contenu = @file_get_contents(DATA_DIR . '/' . $nom);
    if ($contenu === false) {
        return [];
    }
    $donnees = json_decode($contenu, true);
    return is_array($donnees) ? $donnees : [];
}

function url_sure(mixed $url): string
{
    if (!is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return '';
    }
    $schema = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return $schema === 'https' && !parse_url($url, PHP_URL_USER) ? $url : '';
}

function date_fr(mixed $date): string
{
    if (!is_string($date) || $date === '') {
        return 'Date non disponible';
    }
    try {
        return (new DateTimeImmutable($date))->setTimezone(new DateTimeZone('Europe/Paris'))->format('d/m/Y');
    } catch (Exception) {
        return 'Date non disponible';
    }
}

function champ(array $donnees, string $nom): string
{
    return isset($donnees[$nom]) && is_string($donnees[$nom]) ? trim($donnees[$nom]) : '';
}

function longueur(string $texte): int
{
    return preg_match_all('/./us', $texte) ?: 0;
}

function valider_contact(array $donnees): array
{
    $nom = champ($donnees, 'nom');
    $email = champ($donnees, 'email');
    $message = champ($donnees, 'message');
    $erreurs = [];
    if (!preg_match('//u', $nom) || longueur($nom) < 2 || longueur($nom) > 80 || preg_match('/[\r\n\x00-\x1F]/u', $nom)) {
        $erreurs['nom'] = 'Indique un nom de 2 à 80 caractères, sur une seule ligne.';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
        $erreurs['email'] = 'Indique une adresse e-mail valide.';
    }
    if (!preg_match('//u', $message) || longueur($message) < 10 || longueur($message) > 3000 || str_contains($message, "\0")) {
        $erreurs['message'] = 'Écris un message de 10 à 3 000 caractères.';
    }
    if (champ($donnees, 'website') !== '') {
        $erreurs['formulaire'] = 'Le message n’a pas pu être envoyé.';
    }
    return $erreurs;
}

function cellule_csv(string $valeur): string
{
    // Empêche une saisie d'être interprétée comme une formule dans un tableur.
    return preg_match('/^[\s\x00-\x1F]*[=+@-]/u', $valeur) ? "'" . $valeur : $valeur;
}

function enregistrer_contact(array $donnees, string $chemin): bool
{
    if (valider_contact($donnees)) {
        return false;
    }
    $ligne = [gmdate('c'), cellule_csv(champ($donnees, 'nom')), cellule_csv(champ($donnees, 'email')), cellule_csv(champ($donnees, 'message'))];
    $tampon = fopen('php://temp', 'w+');
    fputcsv($tampon, $ligne, ',', '"', '');
    rewind($tampon);
    $ligneCsv = stream_get_contents($tampon);
    fclose($tampon);
    $fichier = @fopen($chemin, 'c+');
    if ($fichier === false) {
        return false;
    }
    $ok = false;
    if (flock($fichier, LOCK_EX)) {
        $taille = fstat($fichier)['size'];
        $ajout = ($taille === 0 ? "date,nom,email,message\n" : '') . $ligneCsv;
        // Bornes globales, y compris si un robot renouvelle sa session :
        // 1 Mio au maximum et dix messages acceptés par minute pour le site.
        $recents = 0;
        if ($taille + strlen($ajout) <= 1024 * 1024) {
            rewind($fichier);
            while (($ligne = fgetcsv($fichier, 0, ',', '"', '')) !== false) {
                $date = strtotime($ligne[0] ?? '');
                if ($date !== false && $date >= time() - 60) {
                    $recents++;
                }
            }
        }
        if ($taille + strlen($ajout) > 1024 * 1024 || $recents >= 10) {
            flock($fichier, LOCK_UN);
            fclose($fichier);
            return false;
        }
        fseek($fichier, 0, SEEK_END);
        $ok = fwrite($fichier, $ajout) === strlen($ajout);
        fflush($fichier);
        flock($fichier, LOCK_UN);
    }
    fclose($fichier);
    @chmod($chemin, 0600);
    return $ok;
}
