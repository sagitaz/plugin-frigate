<?php
require_once __DIR__ . '/../../../../core/php/core.inc.php';
include_file('core', 'authentification', 'php');

# Seule cible admise : l'API du serveur Frigate configuré
$url = frigate::proxyTarget(urldecode((string) ($_GET['url'] ?? '')));

# Accès : session Jeedom, ou clé de la caméra (lien « SNAPSHOT LIVE » appelé par les applications), qui n'ouvre
# que l'image en direct de cette caméra (voir frigate::proxyKeyCamera() et frigate::proxyCameraKey())
if (!isConnect()) {
    $camera = $url === null ? null : frigate::proxyKeyCamera($url);
    if ($camera === null || !hash_equals(frigate::proxyCameraKey($camera), (string) init('key'))) {
        header('HTTP/1.1 403 Forbidden');
        exit;
    }
} elseif (!frigate::sessionSeesAllCameras()) {
    # Profil restreint : seulement l'image en direct des caméras sur lesquelles l'utilisateur a des droits
    $camera = $url === null ? null : frigate::proxyKeyCamera($url);
    if ($camera === null || !frigate::sessionCanSeeCamera($camera)) {
        header('HTTP/1.1 403 Forbidden');
        exit;
    }
}
$fullSession = isConnect() && frigate::sessionSeesAllCameras();
@session_write_close();

if ($url === null) {
    error_log('URL non valide ou non fournie');
    header('HTTP/1.1 404 Not Found');
    exit;
}

# Sans session complète, seuls les paramètres d'affichage connus de l'image en direct sont transmis, bornés
if (!$fullSession) {
    $url = frigate::proxyLiveUrl($url);
}

# Vérifie si le client a déjà l'élément demandé
if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) or isset($_SERVER['HTTP_IF_NONE_MATCH'])) {
    header('HTTP/1.1 304 Not Modified');
    exit;
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
curl_setopt($ch, CURLOPT_TIMEOUT, 15); # une image ; le proxy est joignable avec la seule clé d'une caméra
curl_setopt($ch, CURLOPT_BUFFERSIZE, 12800);
curl_setopt($ch, CURLOPT_NOPROGRESS, false);
curl_setopt($ch, CURLOPT_PROGRESSFUNCTION, function ($DownloadSize, $Downloaded, $UploadSize, $Uploaded) {
    return ($Downloaded > 1024 * 4096) ? 1 : 0;
}); # max 4096kb
$response = curl_exec($ch);

if (curl_errno($ch)) {
    error_log('Erreur cURL: ' . curl_error($ch));
    header('HTTP/1.1 404 Not Found');
    exit;
}

$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($http_code != 200) {
    error_log('HTTP Code non 200: ' . $http_code);
    header('HTTP/1.1 404 Not Found');
    exit;
}

$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

$header_blocks = array_filter(preg_split('#\n\s*\n#Uis', substr($response, 0, $header_size)));

if (isset($header_blocks[array_key_last($header_blocks)])) {
    $header_array = explode("\n", $header_blocks[array_key_last($header_blocks)]);
} else {
    error_log('Pas de headers trouvés');
    header('HTTP/1.1 404 Not Found');
    exit;
}

$body = substr($response, $header_size);

$headers = [];
foreach ($header_array as $header_value) {
    $header_pieces = explode(': ', $header_value);
    if (count($header_pieces) == 2) {
        $headers[strtolower($header_pieces[0])] = trim($header_pieces[1]);
    }
}

if (array_key_exists('content-type', $headers)) {
    $ct = $headers['content-type'];
    if (preg_match('#^image/(png|jpe?g|gif|webp|x-icon|vnd\.microsoft\.icon)\s*(;|$)#', strtolower($ct)) !== 1) {
        error_log('Type de contenu non autorisé: ' . $ct);
        header('HTTP/1.1 404 Not Found');
        exit;
    }
    header('Content-Type: ' . $ct);
    header('X-Content-Type-Options: nosniff');
} else {
    error_log('Type de contenu non trouvé');
    header('HTTP/1.1 404 Not Found');
    exit;
}

if (array_key_exists('content-length', $headers)) {
    header('Content-Length: ' . $headers['content-length']);
}
if (array_key_exists('expires', $headers)) {
    header('Expires: ' . $headers['expires']);
}
if (array_key_exists('cache-control', $headers)) {
    header('Cache-Control: ' . $headers['cache-control']);
}
if (array_key_exists('last-modified', $headers)) {
    header('Last-Modified: ' . $headers['last-modified']);
}
echo $body;
exit;
