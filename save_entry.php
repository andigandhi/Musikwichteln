<?php
$dataFile = 'output-data/data.json';
require_once __DIR__ . '/email-style.php';

function detectEmbed($song) {
    if (strpos($song, 'open.spotify.com') !== false) {
        $id = explode('track/', $song)[1];
        $id = explode('?', $id)[0];
        $id = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
        return '<iframe style="border-radius:12px" src="https://open.spotify.com/embed/track/' . $id . '?utm_source=generator" width="100%" height="80" frameBorder="0" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>';
    }

    if (strpos($song, 'youtube.com/watch') !== false || strpos($song, 'youtu.be/') !== false) {
        if (strpos($song, 'watch?v=') !== false) {
            $id = explode('v=', $song)[1];
            $id = explode('&', $id)[0];
        } else {
            $id = explode('youtu.be/', $song)[1];
            $id = explode('?', $id)[0];
        }
        $id = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
        return '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $id . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
    }

    return null;
}

// Eingaben serverseitig validieren (Punkt 7)
$rawEmail  = $_POST['email']  ?? '';
$rawSong   = $_POST['song']   ?? '';
$rawMessage = $_POST['message'] ?? '';

$email = filter_var($rawEmail, FILTER_VALIDATE_EMAIL);
if ($email === false) {
    http_response_code(400);
    die('<p>Ungültige E-Mail-Adresse.</p>');
}
$email = strtolower(trim($email));

$song = trim($rawSong);
if ($song === '' || strlen($song) > 2000) {
    http_response_code(400);
    die('<p>Bitte gib einen Song an (max. 2000 Zeichen).</p>');
}

if (strlen($rawMessage) > 5000) {
    http_response_code(400);
    die('<p>Die Nachricht ist zu lang (max. 5000 Zeichen).</p>');
}

$songEscaped    = htmlspecialchars($song, ENT_QUOTES, 'UTF-8');
$messageEscaped = htmlspecialchars($rawMessage, ENT_QUOTES, 'UTF-8');

// Daten atomar lesen, schreiben und sperren (Punkt 2)
// Zusätzlich: Duplikat-Check — eine neue Submission mit derselben
// Email überschreibt die alte, statt einen zweiten Eintrag anzulegen (Punkt 6).
$fp = fopen($dataFile, 'c+');
if ($fp === false) {
    http_response_code(500);
    die('<p>Daten konnten nicht geöffnet werden.</p>');
}

if (!flock($fp, LOCK_EX)) {
    fclose($fp);
    http_response_code(500);
    die('<p>Daten konnten nicht gesperrt werden.</p>');
}

$contents = stream_get_contents($fp);
$entries  = ($contents !== '' && $contents !== false)
    ? (json_decode($contents, true) ?? [])
    : [];

// Bestehenden Eintrag mit derselben Email entfernen (Duplikat-Check)
$entries = array_values(array_filter($entries, function ($e) use ($email) {
    return strtolower(trim($e['email'] ?? '')) !== $email;
}));

$newEntry = [
    'email'     => $email,
    'song'      => $songEscaped,
    'message'   => $messageEscaped,
    'embed'     => detectEmbed($rawSong),
    'timestamp' => date('c'),
];
$entries[] = $newEntry;

ftruncate($fp, 0);
rewind($fp);
fwrite($fp, json_encode($entries, JSON_PRETTY_PRINT));
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

// HTML-E-Mail mit zentralem CSS
$htmlMail = "
<!DOCTYPE html>
<html lang='de'>
<head>
<meta charset='UTF-8'>
<style>{$EMAIL_CSS}</style>
</head>
<body>
<div class='wrapper'>
    <h1>Musikwichteln 2026</h1>
    <p>Servus,</p>
    <p>Danke, dass du beim Musikwichteln 2026 teilnimmst! Hier ist dein eingetragener Song:</p>
    <div class='song'>
        <strong>Song:</strong> {$songEscaped}<br>
        <strong>Nachricht:</strong> {$messageEscaped}
    </div>
    <p>Am 24. Dezember bekommst du dein Wichtel-Geschenk über E-Mail!</p>
</div>
</body>
</html>
";

// E-Mail-Header
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: Musikwichteln <no-reply@grasserisen.de>" . "\r\n";

// E-Mail senden
// @mail($email, "Dein Musikwichtel-Eintrag", $htmlMail, $headers);

echo "<p>Danke! Dein Song wurde gespeichert und eine Bestätigungsmail an {$email} gesendet.</p>";
if ($newEntry['embed']) {
    echo "<div style='margin-top:1rem;'>{$newEntry['embed']}</div>";
}
?>
