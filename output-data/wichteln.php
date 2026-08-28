<?php
require_once __DIR__ . '/../email-style.php';

$dataFile = 'data.json';
if (!file_exists($dataFile)) {
    die("Keine Einträge vorhanden.");
}

$entries = json_decode(file_get_contents($dataFile), true);
if (count($entries) < 2) {
    die("Mindestens zwei Teilnehmer werden benötigt.");
}

// Zufällig mischen
$givers = $entries;
$receivers = $entries;

function fisherYatesShuffle(&$items, $seed)
{
    @mt_srand($seed);
    for ($i = count($items) - 1; $i > 0; $i--)
    {
        $j = @mt_rand(0, $i);
        $tmp = $items[$i];
        $items[$i] = $items[$j];
        $items[$j] = $tmp;
    }
}

$seed = 1337;
fisherYatesShuffle($receivers, $seed);

// Selbst-Zuweisung verhindern
for ($i = 0; $i < count($givers); $i++) {
    if ($givers[$i]['email'] === $receivers[$i]['email']) {
        $seed += 1;
        fisherYatesShuffle($receivers, $seed);
        $i = -1; // Neustart
    }
}

// E-Mail-Funktion
function sendWichtelMail($giver, $receiver) {
    global $EMAIL_CSS;
    $htmlMail = "
    <!DOCTYPE html>
    <html lang='de'>
    <head>
    <meta charset='UTF-8'>
    <style>{$EMAIL_CSS}</style>
    </head>
    <body>
    <div class='wrapper'>
        <h1>Dein Musikwichtel-Geschenk 2026</h1>
        <p>Servus,</p>
        <p>Hier ist dein zugeteiltes Wichtel-Geschenk:</p>
        <div class='song'>
            <strong>Song:</strong> <a href='{$receiver['song']}'>{$receiver['song']}</a><br>
            <strong>Nachricht:</strong> {$receiver['message']}
        </div>
        <br>
        <p>Vielen lieben Dank für die Teilnahme am Musikwichteln und ein schönes Weihnachtsfest!</p>
        <p>p.s. Die komplette Playlist gibt's <a href='https://open.spotify.com/playlist/0x2PfRQZyalQH4mjywm7W9?si=oy1uqh8uTXOyCovjjxqekg'>hier</a>.</p>
    </div>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Musikwichteln <andi@grasserisen.de>" . "\r\n";

    @mail($giver['email'], "sonnenbrandi Musikwichteln 2026", $htmlMail, $headers);
}

// E-Mail an alle Teilnehmer senden
for ($i = 0; $i < count($givers); $i++) {
    sendWichtelMail($givers[$i], $receivers[$i]);
}

$assignments = [];

for ($i = 0; $i < count($givers); $i++) {
    $assignments[hash('sha256', strtolower($givers[$i]['email']))] = [
        'song' => $receivers[$i]['song'],
        'message' => $receivers[$i]['message'],
        'embed' => $receivers[$i]['embed'] ?? null
    ];
}

file_put_contents(
    'assignments.json',
    json_encode($assignments, JSON_PRETTY_PRINT)
);

// Ergebnis auf der Webseite anzeigen
echo "<h1>Wichtel-Zuweisungen wurden versendet!</h1>";
echo "Der Random-Seed ist {$seed}";
echo "<ul>";
for ($i = 0; $i < count($givers); $i++) {
    echo "<li><strong>{$givers[$i]['email']}</strong> → {$receivers[$i]['email']} ({$receivers[$i]['song']})</li>";
}
echo "</ul>";
echo "<p>Alle Teilnehmer haben eine E-Mail mit ihrem Wichtelpartner erhalten.</p>";
?>
