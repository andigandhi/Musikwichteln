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
shuffle($receivers);

// Verhindern, dass jemand sich selbst bekommt
for ($i = 0; $i < count($givers); $i++) {
    if ($givers[$i]['email'] === $receivers[$i]['email']) {
        shuffle($receivers);
        $i = -1; // Neustart
    }
}

echo "<h1>🎁 Wichtel-Zuweisungen</h1>";
echo "<ul>";
for ($i = 0; $i < count($givers); $i++) {
    echo "<li><strong>{$givers[$i]['name']}</strong> → {$receivers[$i]['name']} ({$receivers[$i]['song']})</li>";
}
echo "</ul>";
?>
