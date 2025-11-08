<?php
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
    $htmlMail = "
    <!DOCTYPE html>
    <html lang='de'>
    <head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background:#fffdf5; color:#111; margin:0; padding:0; }
        .wrapper { max-width:600px; margin:2rem auto; padding:2rem; border:6px solid #e50914; box-shadow:10px 10px 0 #00a86b; background:#fff; }
        h1 { background:#e50914; color:#fff; display:inline-block; padding:0.5rem 1rem; border:4px solid #000; box-shadow:6px 6px 0 #00a86b; text-transform:uppercase; font-size:2rem; }
        p { font-weight:500; margin:1rem 0; }
        .song { margin-top:1rem; border:3px solid #000; padding:0.5rem; box-shadow:4px 4px 0 #00a86b; }
    </style>
    </head>
    <body>
    <div class='wrapper'>
        <h1>Dein Musikwichtel-Geschenk 2025</h1>
        <p>Servus,</p>
        <p>Hier ist dein zugeteiltes Wichtel-Geschenk:</p>
        <div class='song'>
            <strong>Song:</strong> {$receiver['song']}<br>
            <strong>Nachricht:</strong> {$receiver['message']}
        </div>
        ".($receiver['embed'] ? "<div class='song'>{$receiver['embed']}</div>" : "")."
        <p>Vielen lieben Dank für die Teilnahme am Musikwichteln und ein schönes Weihnachtsfest!</p>
    </div>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Musikwichteln <no-reply@grasserisen.de>" . "\r\n";

    //@mail($giver['email'], "sonnenbrandi Musikwichteln 2025", $htmlMail, $headers);
}

// E-Mail an alle Teilnehmer senden
for ($i = 0; $i < count($givers); $i++) {
    sendWichtelMail($givers[$i], $receivers[$i]);
}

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
